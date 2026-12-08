<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegressionTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private Book $book;

    private Member $member;

    private User $admin;

    private User $officer;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('library.fine_per_day', 1000);

        $this->category = Category::create(['category_name' => 'Fiction']);
        $this->book = Book::create([
            'title' => 'Test Book', 'writer' => 'Writer', 'publisher' => 'Press',
            'publication_year' => 2024, 'stock' => 5, 'category_id' => $this->category->id,
        ]);
        $this->member = Member::create([
            'name' => 'Test Member', 'nim' => '1234567890', 'email' => 'member@example.test',
            'phone_num' => '081234567890', 'address' => 'Address', 'status' => 'active',
        ]);
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->officer = User::factory()->create(['role' => 'officer']);
    }

    private function loanPayload(array $extra = []): array
    {
        return array_merge([
            'member_id' => $this->member->id,
            'user_id' => $this->officer->id,
            'loan_date' => now()->toDateString(),
            'return_date' => now()->addDays(5)->toDateString(),
            'book_ids' => [$this->book->id],
        ], $extra);
    }

    private function createLoan(array $extra = []): Loan
    {
        return app(LoanService::class)->create($this->loanPayload($extra));
    }

    public function test_member_update_saves_changes_instead_of_returning_500(): void
    {
        $this->actingAs($this->admin)->put("/members/{$this->member->id}", [
            'name' => 'Updated Member',
            'nim' => $this->member->nim,
            'email' => $this->member->email,
            'phone_num' => $this->member->phone_num,
            'address' => $this->member->address,
            'status' => 'active',
        ])->assertRedirect(route('members.index'));

        $this->assertDatabaseHas('members', [
            'id' => $this->member->id,
            'name' => 'Updated Member',
        ]);
    }

    public function test_book_with_loan_history_cannot_be_deleted_and_cover_is_kept(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('covers/keep.png', 'image');
        $this->book->update(['cover' => 'covers/keep.png']);
        $this->createLoan();

        $this->actingAs($this->admin)
            ->from('/books')
            ->delete("/books/{$this->book->id}")
            ->assertRedirect('/books')
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('books', ['id' => $this->book->id]);
        Storage::disk('public')->assertExists('covers/keep.png');
    }

    public function test_member_with_loan_history_cannot_be_deleted(): void
    {
        $this->createLoan();

        $this->actingAs($this->admin)
            ->from('/members')
            ->delete("/members/{$this->member->id}")
            ->assertRedirect('/members')
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('members', ['id' => $this->member->id]);
    }

    public function test_category_with_books_cannot_be_deleted(): void
    {
        $this->actingAs($this->admin)
            ->from('/categories')
            ->delete("/categories/{$this->category->id}")
            ->assertRedirect('/categories')
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('categories', ['id' => $this->category->id]);
    }

    public function test_returning_twice_does_not_change_fine_or_return_date(): void
    {
        $loan = $this->createLoan([
            'loan_date' => now()->subDays(10)->toDateString(),
            'return_date' => now()->subDays(3)->toDateString(),
        ]);

        $first = app(LoanService::class)->returnLoan($loan->fresh());
        $firstFine = (float) $first->fine_amount;
        $firstDate = $first->date_returned->toDateString();

        $this->travel(2)->days();

        $second = app(LoanService::class)->returnLoan($loan->fresh());

        $this->assertSame($firstFine, (float) $second->fine_amount);
        $this->assertSame($firstDate, $second->date_returned->toDateString());
        $this->assertSame(5, $this->book->fresh()->stock);
    }

    public function test_loan_update_cannot_forge_status_or_skip_stock_bookkeeping(): void
    {
        $loan = $this->createLoan();

        $this->actingAs($this->admin)->put("/loans/{$loan->id}", [
            'loan_date' => now()->toDateString(),
            'return_date' => now()->addDays(5)->toDateString(),
            'status' => 'returned',
        ])->assertRedirect(route('loans.index'));

        $loan->refresh();

        $this->assertSame('borrowed', $loan->status);
        $this->assertNull($loan->date_returned);
        $this->assertSame(4, $this->book->fresh()->stock);
    }

    public function test_returned_loan_cannot_be_edited(): void
    {
        $loan = $this->createLoan();
        app(LoanService::class)->returnLoan($loan->fresh());

        $this->actingAs($this->admin)
            ->from('/loans')
            ->put("/loans/{$loan->id}", [
                'loan_date' => now()->toDateString(),
                'return_date' => now()->addDays(10)->toDateString(),
            ])
            ->assertRedirect('/loans')
            ->assertSessionHasErrors('loan');

        $this->assertSame('returned', $loan->fresh()->status);
    }

    public function test_loan_is_attributed_to_the_authenticated_api_user(): void
    {
        $token = $this->officer->createToken('tests')->plainTextToken;

        $response = $this->postJson('/api/loans', [
            'member_id' => $this->member->id,
            'user_id' => $this->admin->id,
            'loan_date' => now()->toDateString(),
            'return_date' => now()->addDays(5)->toDateString(),
            'book_ids' => [$this->book->id],
        ], [
            'Accept' => 'application/json',
            'Authorization' => 'Bearer '.$token,
        ])->assertCreated();

        $this->assertDatabaseHas('loans', [
            'id' => $response->json('data.id'),
            'user_id' => $this->officer->id,
        ]);
    }

    public function test_inactive_member_cannot_borrow(): void
    {
        $this->member->update(['status' => 'non-active']);

        $this->actingAs($this->officer)
            ->post('/loans', $this->loanPayload())
            ->assertSessionHasErrors('member_id');

        $this->assertDatabaseCount('loans', 0);
    }

    public function test_invalid_filters_are_ignored(): void
    {
        $this->actingAs($this->officer)
            ->get('/books?category_id=abc&min_stock=abc')
            ->assertOk();

        $this->actingAs($this->officer)
            ->get('/loans?from=abc&to=13/99/2026')
            ->assertOk();
    }

    public function test_search_treats_like_wildcards_as_literal_characters(): void
    {
        Book::create([
            'title' => '100% Clean', 'writer' => 'Writer', 'publisher' => 'Press',
            'publication_year' => 2024, 'stock' => 1, 'category_id' => $this->category->id,
        ]);
        Book::create([
            'title' => 'Clean Code', 'writer' => 'Writer', 'publisher' => 'Press',
            'publication_year' => 2024, 'stock' => 1, 'category_id' => $this->category->id,
        ]);

        $this->actingAs($this->officer)
            ->get('/books?search=%25')
            ->assertOk()
            ->assertSee('100% Clean')
            ->assertDontSee('Clean Code');
    }

    public function test_csv_export_includes_every_page_and_escapes_formulas(): void
    {
        Http::fake(function (ClientRequest $request) {
            $page = (int) ($request['page'] ?? 1);

            $data = $page === 1
                ? [[
                    'id' => 1,
                    'member' => ['name' => '=SUM(A1:A2)'],
                    'officer' => ['name' => 'Officer'],
                    'books' => [['title' => 'Book One']],
                    'loan_date' => '2026-01-01',
                    'return_date' => '2026-01-08',
                    'status' => 'borrowed',
                    'fine_amount' => 0,
                ]]
                : [[
                    'id' => 2,
                    'member' => ['name' => 'Member Two'],
                    'officer' => ['name' => 'Officer'],
                    'books' => [['title' => 'Book Two']],
                    'loan_date' => '2026-02-01',
                    'return_date' => '2026-02-08',
                    'status' => 'returned',
                    'fine_amount' => 0,
                ]];

            return Http::response([
                'data' => $data,
                'meta' => ['current_page' => $page, 'last_page' => 2],
            ], 200);
        });

        config([
            'services.internal_api.base_url' => 'http://internal.test',
            'services.internal_api.token' => 'test-token',
        ]);

        $response = $this->actingAs($this->officer)->get(route('loans.report.csv'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('Book One', $response->getContent());
        $this->assertStringContainsString('Book Two', $response->getContent());
        $this->assertStringContainsString("'=SUM(A1:A2)", $response->getContent());
    }

    public function test_api_book_delete_with_loan_history_returns_422(): void
    {
        $token = $this->admin->createToken('tests')->plainTextToken;
        $this->createLoan();

        $this->deleteJson("/api/books/{$this->book->id}", [], [
            'Accept' => 'application/json',
            'Authorization' => 'Bearer '.$token,
        ])->assertStatus(422);

        $this->assertDatabaseHas('books', ['id' => $this->book->id]);
    }

    public function test_password_change_revokes_existing_api_tokens(): void
    {
        $user = User::factory()->create([
            'role' => 'officer',
            'password' => Hash::make('old-password'),
        ]);
        $user->createToken('tests');

        $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertRedirect();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_active_loans_include_late_loans_in_stats(): void
    {
        $loan = $this->createLoan();
        $loan->update(['status' => 'late']);

        $token = $this->admin->createToken('tests')->plainTextToken;

        $this->getJson('/api/stats', [
            'Accept' => 'application/json',
            'Authorization' => 'Bearer '.$token,
        ])->assertOk()
            ->assertJsonPath('active_loans', 1)
            ->assertJsonPath('unpaid_fines', 0);
    }

    public function test_api_book_update_keeps_its_own_isbn(): void
    {
        $book = Book::create([
            'title' => 'ISBN Book', 'writer' => 'Writer', 'publisher' => 'Press',
            'publication_year' => 2024, 'isbn' => '9780132350884',
            'stock' => 5, 'category_id' => $this->category->id,
        ]);
        $token = $this->admin->createToken('tests')->plainTextToken;

        $this->putJson("/api/books/{$book->id}", [
            'title' => 'ISBN Book Updated',
            'writer' => $book->writer,
            'publisher' => $book->publisher,
            'publication_year' => 2024,
            'isbn' => $book->isbn,
            'stock' => 5,
            'category_id' => $this->category->id,
        ], [
            'Accept' => 'application/json',
            'Authorization' => 'Bearer '.$token,
        ])->assertOk()->assertJsonPath('data.title', 'ISBN Book Updated');
    }

    public function test_dashboard_renders_internal_api_statistics(): void
    {
        config([
            'services.internal_api.base_url' => 'http://internal.test',
            'services.internal_api.token' => 'test-token',
        ]);

        Http::fake([
            'http://internal.test/api/stats' => Http::response([
                'total_books' => 3,
                'total_members' => 2,
                'active_loans' => 1,
                'overdue_loans' => 0,
                'total_fines' => 1000,
                'unpaid_fines' => 500,
            ]),
            'http://internal.test/api/analytics/monthly-loans' => Http::response([
                ['label' => 'Dec 2026', 'total' => 1],
            ]),
            'http://internal.test/api/analytics/top-books' => Http::response([
                ['title' => 'Test Book', 'total' => 1],
            ]),
            'http://internal.test/api/analytics/loans-by-status' => Http::response(['borrowed' => 1]),
            'http://internal.test/api/analytics/loans-by-category' => Http::response(['Fiction' => 1]),
        ]);

        $this->actingAs($this->officer)
            ->get('/')
            ->assertOk()
            ->assertSee('Total Books')
            ->assertSee('Unpaid: 500.00')
            ->assertSee('Loans per month:')
            ->assertSee('Borrowed titles by category:');
    }

    public function test_dashboard_shows_a_warning_when_internal_api_fails(): void
    {
        config([
            'services.internal_api.base_url' => 'http://internal.test',
            'services.internal_api.token' => 'test-token',
        ]);

        Http::fake(['*' => Http::response([], 500)]);

        $this->actingAs($this->officer)
            ->get('/')
            ->assertOk()
            ->assertSee('temporarily unavailable')
            ->assertSee('No loans in the last six months.')
            ->assertSee('No borrowing activity yet.')
            ->assertSee('No loans to summarise yet.')
            ->assertSee('No category activity yet.');
    }
}

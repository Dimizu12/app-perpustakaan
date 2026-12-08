<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ViewSmokeTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private Book $book;

    private Member $member;

    private User $admin;

    private User $officer;

    private Loan $activeLoan;

    private Loan $returnedLoan;

    protected function setUp(): void
    {
        parent::setUp();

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

        $payload = [
            'member_id' => $this->member->id,
            'user_id' => $this->officer->id,
            'loan_date' => now()->toDateString(),
            'return_date' => now()->addDays(5)->toDateString(),
            'book_ids' => [$this->book->id],
        ];

        $this->activeLoan = app(LoanService::class)->create($payload);
        $this->returnedLoan = app(LoanService::class)->create($payload);
        app(LoanService::class)->returnLoan($this->returnedLoan->fresh());
    }

    public function test_authenticated_pages_render(): void
    {
        Http::fake([
            '*/api/stats' => Http::response([
                'total_books' => 1,
                'total_members' => 1,
                'active_loans' => 1,
                'overdue_loans' => 0,
                'total_fines' => 0,
                'unpaid_fines' => 0,
            ]),
            '*/api/analytics/*' => Http::response([]),
            '*/api/loans*' => Http::response([
                'data' => [],
                'meta' => ['current_page' => 1, 'last_page' => 1],
            ]),
        ]);

        $pages = [
            '/',
            '/books',
            '/books/create',
            "/books/{$this->book->id}",
            "/books/{$this->book->id}/edit",
            '/members',
            '/members/create',
            "/members/{$this->member->id}",
            "/members/{$this->member->id}/edit",
            '/loans',
            '/loans/create',
            "/loans/{$this->activeLoan->id}",
            "/loans/{$this->activeLoan->id}/edit",
            "/loans/{$this->returnedLoan->id}",
            '/loans/report',
            '/categories',
            '/categories/create',
            "/categories/{$this->category->id}/edit",
            '/users',
            '/users/create',
            "/users/{$this->officer->id}/edit",
            '/profile',
        ];

        foreach ($pages as $page) {
            $this->actingAs($this->admin)->get($page)->assertOk();
        }
    }
}

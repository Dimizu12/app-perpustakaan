<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LookupTest extends TestCase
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

        $this->category = Category::create(['category_name' => 'Fiction']);
        $this->book = Book::create([
            'title' => 'Test Book', 'writer' => 'Test Writer', 'publisher' => 'Press',
            'publication_year' => 2024, 'isbn' => '9780132350884',
            'stock' => 5, 'category_id' => $this->category->id,
        ]);
        $this->member = Member::create([
            'name' => 'Test Member', 'nim' => '1234567890', 'email' => 'member@example.test',
            'phone_num' => '081234567890', 'address' => 'Address', 'status' => 'active',
        ]);
        $this->admin = User::factory()->create([
            'name' => 'Alice Admin',
            'email' => 'alice@example.test',
            'role' => 'admin',
        ]);
        $this->officer = User::factory()->create([
            'name' => 'Bob Officer',
            'email' => 'bob@example.test',
            'role' => 'officer',
        ]);
    }

    public function test_guest_cannot_use_lookups(): void
    {
        $this->getJson('/lookup/members?q=test')->assertUnauthorized();
        $this->getJson('/lookup/books?q=test')->assertUnauthorized();
        $this->getJson('/lookup/staff?q=test')->assertUnauthorized();
    }

    public function test_member_lookup_matches_name_nim_and_email(): void
    {
        foreach (['Test Member', '1234567890', 'member@example'] as $term) {
            $this->actingAs($this->admin)
                ->getJson('/lookup/members?q='.urlencode($term))
                ->assertOk()
                ->assertJsonPath('data.0.id', $this->member->id)
                ->assertJsonPath('data.0.label', 'Test Member');
        }
    }

    public function test_member_lookup_can_filter_by_status(): void
    {
        Member::create([
            'name' => 'Inactive Person', 'nim' => '9999999999', 'email' => 'inactive@example.test',
            'phone_num' => '081234567891', 'address' => 'Address', 'status' => 'non-active',
        ]);

        $this->actingAs($this->admin)
            ->getJson('/lookup/members?q=Person&status=active')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->actingAs($this->admin)
            ->getJson('/lookup/members?q=Person&status=non-active')
            ->assertOk()
            ->assertJsonPath('data.0.label', 'Inactive Person');
    }

    public function test_book_lookup_matches_title_writer_and_isbn_and_reports_stock(): void
    {
        foreach (['Test Book', 'Test Writer', '9780132350884'] as $term) {
            $this->actingAs($this->admin)
                ->getJson('/lookup/books?q='.urlencode($term))
                ->assertOk()
                ->assertJsonPath('data.0.id', $this->book->id)
                ->assertJsonPath('data.0.label', 'Test Book')
                ->assertJsonPath('data.0.stock', 5);
        }
    }

    public function test_staff_lookup_matches_name_and_email(): void
    {
        foreach (['Bob Officer', 'bob@example'] as $term) {
            $this->actingAs($this->admin)
                ->getJson('/lookup/staff?q='.urlencode($term))
                ->assertOk()
                ->assertJsonPath('data.0.id', $this->officer->id)
                ->assertJsonPath('data.0.label', 'Bob Officer');
        }
    }

    public function test_lookup_ignores_short_terms(): void
    {
        $this->actingAs($this->admin)
            ->getJson('/lookup/members?q=a')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_lookup_treats_like_wildcards_literally(): void
    {
        Book::create([
            'title' => '100% Clean', 'writer' => 'Writer', 'publisher' => 'Press',
            'publication_year' => 2024, 'stock' => 1, 'category_id' => $this->category->id,
        ]);
        Book::create([
            'title' => 'Clean Code', 'writer' => 'Writer', 'publisher' => 'Press',
            'publication_year' => 2024, 'stock' => 1, 'category_id' => $this->category->id,
        ]);

        $this->actingAs($this->admin)
            ->getJson('/lookup/books?q='.urlencode('0%'))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.label', '100% Clean');
    }

    public function test_loan_create_page_uses_async_lookups(): void
    {
        $this->actingAs($this->admin)
            ->get('/loans/create')
            ->assertOk()
            ->assertSee('data-combobox', false)
            ->assertSee(route('lookup.members'), false)
            ->assertSee(route('lookup.books'), false)
            ->assertSee('Search members by name, NIM, or email')
            ->assertSee('Search books by title, writer, or ISBN')
            ->assertSee('No members match that search.');
    }

    public function test_loans_can_be_filtered_by_staff(): void
    {
        $otherMember = Member::create([
            'name' => 'Other Member', 'nim' => '5555555555', 'email' => 'other@example.test',
            'phone_num' => '081234567892', 'address' => 'Address', 'status' => 'active',
        ]);

        $service = app(LoanService::class);

        $service->create([
            'member_id' => $this->member->id,
            'user_id' => $this->admin->id,
            'loan_date' => now()->toDateString(),
            'return_date' => now()->addDays(5)->toDateString(),
            'book_ids' => [$this->book->id],
        ]);

        $service->create([
            'member_id' => $otherMember->id,
            'user_id' => $this->officer->id,
            'loan_date' => now()->toDateString(),
            'return_date' => now()->addDays(5)->toDateString(),
            'book_ids' => [$this->book->id],
        ]);

        $this->actingAs($this->admin)
            ->get('/loans?user_id='.$this->admin->id)
            ->assertOk()
            ->assertSee('Test Member')
            ->assertDontSee('Other Member')
            ->assertSee('Filter by staff');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create(['role' => 'admin']);
        $this->token = $user->createToken('tests')->plainTextToken;
    }

    private function headers(): array
    {
        return [
            'Accept' => 'application/json',
            'Authorization' => 'Bearer '.$this->token,
        ];
    }

    private function createBook(): Book
    {
        $category = Category::create(['category_name' => 'Fiction']);

        return Book::create([
            'title' => 'Genetics Modern', 'writer' => 'Writer', 'publisher' => 'Press',
            'publication_year' => 2024, 'stock' => 4, 'category_id' => $category->id,
        ]);
    }

    public function test_endpoints_require_a_bearer_token(): void
    {
        $this->getJson('/api/books')->assertUnauthorized();
        $this->getJson('/api/stats')->assertUnauthorized();
        $this->postJson('/api/books', [])->assertUnauthorized();
    }

    public function test_books_index_returns_paginated_resource(): void
    {
        $this->createBook();

        $this->getJson('/api/books', $this->headers())
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'title', 'category' => ['id', 'category_name'], 'cover_url']], 'links', 'meta']);
    }

    public function test_book_create_returns_201_and_validation_returns_422(): void
    {
        $category = Category::create(['category_name' => 'Fiction']);

        $this->postJson('/api/books', [
            'title' => 'API Book', 'writer' => 'Writer', 'publisher' => 'Press',
            'publication_year' => 2024, 'stock' => 2, 'category_id' => $category->id,
        ], $this->headers())->assertCreated();

        $this->postJson('/api/books', [], $this->headers())->assertUnprocessable();
    }

    public function test_missing_book_returns_404(): void
    {
        $this->getJson('/api/books/999', $this->headers())->assertNotFound();
    }

    public function test_search_is_case_insensitive(): void
    {
        $this->createBook();

        foreach (['genetics', 'GENETICS', 'GeNeTiCs'] as $term) {
            $this->getJson('/api/books?search='.$term, $this->headers())
                ->assertOk()
                ->assertJsonPath('meta.total', 1)
                ->assertJsonPath('data.0.title', 'Genetics Modern');
        }
    }

    public function test_analytics_endpoints_return_structured_data(): void
    {
        $this->getJson('/api/analytics/monthly-loans', $this->headers())
            ->assertOk()->assertJsonCount(6);

        $this->getJson('/api/analytics/top-books', $this->headers())->assertOk();
        $this->getJson('/api/analytics/loans-by-status', $this->headers())->assertOk();
        $this->getJson('/api/analytics/loans-by-category', $this->headers())->assertOk();
    }

    public function test_api_loan_create_and_return_work(): void
    {
        config()->set('library.fine_per_day', 1000);
        $book = $this->createBook();
        $member = Member::create([
            'name' => 'Test Member', 'nim' => '1234567890', 'email' => 'member@example.test',
            'phone_num' => '081234567890', 'address' => 'Address', 'status' => 'active',
        ]);
        $officer = User::where('role', 'admin')->firstOrFail();

        $response = $this->postJson('/api/loans', [
            'member_id' => $member->id,
            'user_id' => $officer->id,
            'loan_date' => now()->subDays(10)->toDateString(),
            'return_date' => now()->subDays(3)->toDateString(),
            'book_ids' => [$book->id],
        ], $this->headers())->assertCreated();

        $loanId = $response->json('data.id');
        $this->assertSame('borrowed', $response->json('data.status'));

        $this->putJson("/api/loans/{$loanId}/return", [], $this->headers())
            ->assertOk()
            ->assertJsonPath('data.status', 'late')
            ->assertJsonPath('data.fine_amount', 3000);
    }
}

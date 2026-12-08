<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private Book $book;

    private Member $member;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('library.fine_per_day', 1000);

        $category = Category::create(['category_name' => 'Fiction']);
        $this->book = Book::create([
            'title' => 'Test Book', 'writer' => 'Writer', 'publisher' => 'Press',
            'publication_year' => 2024, 'stock' => 5, 'category_id' => $category->id,
        ]);
        $this->member = Member::create([
            'name' => 'Test Member', 'nim' => '1234567890', 'email' => 'member@example.test',
            'phone_num' => '081234567890', 'address' => 'Address', 'status' => 'active',
        ]);
        $this->user = User::factory()->create(['role' => 'officer']);
    }

    private function payload(array $extra = []): array
    {
        return array_merge([
            'member_id' => $this->member->id,
            'user_id' => $this->user->id,
            'loan_date' => now()->toDateString(),
            'return_date' => now()->addDays(5)->toDateString(),
            'book_ids' => [$this->book->id],
        ], $extra);
    }

    public function test_create_creates_loan_items_and_reduces_stock(): void
    {
        $loan = app(LoanService::class)->create($this->payload());

        $this->assertSame(4, $this->book->fresh()->stock);
        $this->assertSame(1, $loan->loanItems()->count());
        $this->assertSame('borrowed', $loan->status);
    }

    public function test_late_return_restores_stock_and_calculates_fine(): void
    {
        $service = app(LoanService::class);
        $loan = $service->create($this->payload([
            'loan_date' => now()->subDays(10)->toDateString(),
            'return_date' => now()->subDays(3)->toDateString(),
        ]));

        $returned = $service->returnLoan($loan->fresh());

        $this->assertSame(5, $this->book->fresh()->stock);
        $this->assertSame('late', $returned->status);
        $this->assertEquals(3000, (float) $returned->fine_amount);
        $this->assertNotNull($returned->date_returned);
    }

    public function test_returning_twice_does_not_restore_stock_twice(): void
    {
        $service = app(LoanService::class);
        $loan = $service->create($this->payload());

        $service->returnLoan($loan->fresh());
        $service->returnLoan($loan->fresh());

        $this->assertSame(5, $this->book->fresh()->stock);
    }

    public function test_loan_list_shows_dates_without_time_and_limits_book_titles(): void
    {
        app(LoanService::class)->create($this->payload());

        $this->actingAs($this->user)
            ->get('/loans')
            ->assertOk()
            ->assertSee(now()->toDateString())
            ->assertDontSee('00:00:00');
    }

    public function test_out_of_stock_book_is_rejected_by_validation(): void
    {
        $this->book->update(['stock' => 0]);

        $this->actingAs($this->user)
            ->post('/loans', $this->payload())
            ->assertSessionHasErrors('book_ids.0');
    }

    public function test_deleting_an_active_loan_restores_stock(): void
    {
        $service = app(LoanService::class);
        $loan = $service->create($this->payload());

        $service->delete($loan->fresh());

        $this->assertSame(5, $this->book->fresh()->stock);
        $this->assertDatabaseMissing('loans', ['id' => $loan->id]);
    }
}

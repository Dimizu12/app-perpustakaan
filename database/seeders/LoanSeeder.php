<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        $memberIds = Member::pluck('id');
        $userIds = User::pluck('id');
        $bookIds = Book::pluck('id');

        for ($i = 0; $i < 10; $i++) {
            $loanDate = now()->subDays(fake()->numberBetween(1, 30));
            $returnDate = $loanDate->copy()->addDays(7);
            $status = fake()->randomElement(['borrowed', 'returned', 'returned', 'late']);

            // Negative subDays means the book came back after the due date.
            $dateReturned = $status === 'returned'
                ? $returnDate->copy()->subDays(fake()->numberBetween(-2, 3))->toDateString()
                : null;

            $fine = 0;
            if ($dateReturned !== null) {
                $due = Carbon::parse($returnDate->toDateString())->startOfDay();
                $returned = Carbon::parse($dateReturned)->startOfDay();
                if ($returned->gt($due)) {
                    $fine = abs($returned->diffInDays($due)) * (float) config('library.fine_per_day');
                }
            }

            $loan = Loan::create([
                'member_id' => $memberIds->random(),
                'user_id' => $userIds->random(),
                'loan_date' => $loanDate->toDateString(),
                'return_date' => $returnDate->toDateString(),
                'date_returned' => $dateReturned,
                'status' => $status,
                'fine_amount' => $fine,
                'fine_paid' => $fine > 0 ? fake()->boolean(30) : false,
            ]);

            $selectedBookIds = $bookIds->random(fake()->numberBetween(1, min(3, $bookIds->count())));

            foreach ($selectedBookIds as $bookId) {
                $loan->loanItems()->create(['book_id' => $bookId]);

                // Active loans must reduce stock, matching LoanService::create().
                if ($dateReturned === null) {
                    Book::whereKey($bookId)->where('stock', '>', 0)->decrement('stock');
                }
            }
        }
    }
}

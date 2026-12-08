<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanService
{
    /**
     * Create a loan, its items, and reduce the stock of every borrowed book.
     * Books are locked and re-checked inside the transaction so concurrent
     * requests cannot over-borrow the last copy.
     */
    public function create(array $validated): Loan
    {
        return DB::transaction(function () use ($validated) {
            $bookIds = array_map('intval', $validated['book_ids']);

            if (count($bookIds) !== count(array_unique($bookIds))) {
                throw ValidationException::withMessages([
                    'book_ids' => 'The same book cannot be selected twice.',
                ]);
            }

            $member = Member::find($validated['member_id']);

            if (! $member || $member->status !== 'active') {
                throw ValidationException::withMessages([
                    'member_id' => 'The selected member is inactive or does not exist.',
                ]);
            }

            $books = Book::whereIn('id', $bookIds)->lockForUpdate()->get()->keyBy('id');

            foreach ($bookIds as $bookId) {
                if (! $books->has($bookId) || $books->get($bookId)->stock < 1) {
                    throw ValidationException::withMessages([
                        'book_ids' => 'One or more selected books are out of stock.',
                    ]);
                }
            }

            $loan = Loan::create([
                'member_id' => $validated['member_id'],
                'user_id' => $validated['user_id'],
                'loan_date' => $validated['loan_date'],
                'return_date' => $validated['return_date'],
            ]);

            foreach ($bookIds as $bookId) {
                $loan->loanItems()->create(['book_id' => $bookId]);
                $books->get($bookId)->decrement('stock');
            }

            // Refresh so DB defaults (status, fine_amount) are present in the response.
            return $loan->refresh()->load(['member', 'user', 'loanItems.book']);
        });
    }

    /**
     * Return a loan: restore stock once, calculate the fine, and close it.
     * A loan that has already been returned is returned unchanged, so retries
     * never restore stock twice or increase the fine.
     */
    public function returnLoan(Loan $loan): Loan
    {
        return DB::transaction(function () use ($loan) {
            $loan = Loan::whereKey($loan->getKey())->lockForUpdate()->firstOrFail();
            $loan->load('loanItems');

            if ($loan->date_returned !== null) {
                return $loan->load(['member', 'user', 'loanItems.book']);
            }

            foreach ($loan->loanItems as $item) {
                Book::whereKey($item->book_id)->increment('stock');
            }

            $fine = $this->calculateFine($loan, now());

            $loan->update([
                'date_returned' => now()->toDateString(),
                'status' => $fine > 0 ? 'late' : 'returned',
                'fine_amount' => $fine,
            ]);

            return $loan->refresh()->load(['member', 'user', 'loanItems.book']);
        });
    }

    /**
     * Delete a loan. Stock is restored only if the loan was never returned.
     */
    public function delete(Loan $loan): void
    {
        DB::transaction(function () use ($loan) {
            $loan = Loan::whereKey($loan->getKey())->lockForUpdate()->firstOrFail();
            $loan->load('loanItems');

            if ($loan->date_returned === null) {
                foreach ($loan->loanItems as $item) {
                    Book::whereKey($item->book_id)->increment('stock');
                }
            }

            $loan->loanItems()->delete();
            $loan->delete();
        });
    }

    public function calculateFine(Loan $loan, ?Carbon $at = null): float
    {
        return $this->daysLate($loan, $at ?? now()) * (float) config('library.fine_per_day');
    }

    private function daysLate(Loan $loan, Carbon $at): int
    {
        $due = $loan->return_date?->copy()->startOfDay();
        $today = $at->copy()->startOfDay();

        if (! $due || ! $today->gt($due)) {
            return 0;
        }

        return abs($today->diffInDays($due));
    }
}

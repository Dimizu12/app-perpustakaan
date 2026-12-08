<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Q4DemoSeeder extends Seeder
{
    private const BOOK_COUNT = 80;

    private const MEMBER_COUNT = 35;

    private const OFFICER_COUNT = 11;

    private const LOAN_COUNT = 146;

    private const FINE_PER_DAY = 1000;

    public function run(): void
    {
        if (User::where('email', 'q4.admin@library.test')->exists()) {
            $this->command?->warn('Q4 demo data already exists. Skipping.');

            return;
        }

        if (Category::count() === 0) {
            $this->call(CategorySeeder::class);
        }

        DB::transaction(function (): void {
            $categories = Category::pluck('id');

            $books = collect();
            $usedTitles = [];

            for ($i = 0; $i < self::BOOK_COUNT; $i++) {
                $book = Book::factory()->make([
                    'category_id' => $categories->random(),
                    'stock' => fake()->numberBetween(8, 16),
                ]);

                $baseTitle = $book->title;

                if (isset($usedTitles[$baseTitle])) {
                    $usedTitles[$baseTitle]++;
                    $book->title = $baseTitle.' (Vol. '.$usedTitles[$baseTitle].')';
                } else {
                    $usedTitles[$baseTitle] = 1;
                }

                $book->save();
                $books->push($book);
            }

            $memberStatuses = array_merge(
                array_fill(0, 30, 'active'),
                array_fill(0, 5, 'non-active')
            );
            shuffle($memberStatuses);

            $members = collect();

            for ($i = 1; $i <= self::MEMBER_COUNT; $i++) {
                $members->push(Member::factory()->create([
                    'nim' => 'Q4M'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                    'email' => "q4.member{$i}@example.test",
                    'status' => $memberStatuses[$i - 1],
                ]));
            }

            $admin = User::factory()->create([
                'name' => 'Q4 Admin',
                'email' => 'q4.admin@library.test',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]);

            $staff = collect([$admin]);

            for ($i = 1; $i <= self::OFFICER_COUNT; $i++) {
                $staff->push(User::factory()->create([
                    'email' => "q4.officer{$i}@library.test",
                    'role' => 'officer',
                    'password' => Hash::make('password'),
                ]));
            }

            $activeMembers = $members->where('status', 'active')->values();
            $activeStaff = $staff->values();
            $bookIds = $books->pluck('id')->values();
            $stock = $books->pluck('stock', 'id')->map(fn ($value): int => (int) $value)->all();

            $today = now()->startOfDay();
            $q4Start = Carbon::create(2026, 10, 1)->startOfDay();
            $q4End = Carbon::create(2026, 12, 31)->endOfDay();
            $end = $today->between($q4Start, $q4End) ? $today->copy() : $q4End;

            for ($i = 0; $i < self::LOAN_COUNT; $i++) {
                $loanDate = Carbon::createFromTimestamp(
                    fake()->numberBetween($q4Start->timestamp, $end->timestamp)
                )->startOfDay();

                $dueDate = $loanDate->copy()->addDays(fake()->numberBetween(5, 21));
                $isReturned = fake()->boolean(65);

                $dateReturned = null;
                $status = 'borrowed';
                $fine = 0.0;
                $finePaid = false;

                if ($isReturned) {
                    $latestReturn = $dueDate->copy()->addDays(10);

                    if ($latestReturn->gt($today)) {
                        $latestReturn = $today->copy();
                    }

                    if ($latestReturn->lt($loanDate)) {
                        $latestReturn = $loanDate->copy();
                    }

                    $dateReturned = Carbon::createFromTimestamp(
                        fake()->numberBetween(
                            $loanDate->timestamp,
                            $latestReturn->endOfDay()->timestamp
                        )
                    )->startOfDay();

                    $daysLate = $dateReturned->gt($dueDate)
                        ? (int) abs($dateReturned->diffInDays($dueDate))
                        : 0;

                    $fine = $daysLate * self::FINE_PER_DAY;
                    $finePaid = $fine > 0 && fake()->boolean(55);
                    $status = $daysLate > 0 ? 'late' : 'returned';
                } else {
                    $status = $dueDate->lt($today) ? 'late' : 'borrowed';
                }

                $loan = Loan::create([
                    'member_id' => $activeMembers->random()->id,
                    'user_id' => $activeStaff->random()->id,
                    'loan_date' => $loanDate->toDateString(),
                    'return_date' => $dueDate->toDateString(),
                    'date_returned' => $dateReturned?->toDateString(),
                    'status' => $status,
                    'fine_amount' => $fine,
                    'fine_paid' => $finePaid,
                ]);

                $wantedBooks = fake()->randomElement([1, 1, 1, 1, 1, 1, 2, 2, 2, 3, 3, 4]);

                if ($dateReturned === null) {
                    $availableBooks = array_keys(array_filter($stock, fn (int $value): bool => $value > 0));
                } else {
                    $availableBooks = $bookIds->all();
                }

                shuffle($availableBooks);
                $selectedBooks = array_slice($availableBooks, 0, min($wantedBooks, count($availableBooks)));

                foreach ($selectedBooks as $bookId) {
                    $loan->loanItems()->create(['book_id' => $bookId]);

                    if ($dateReturned === null) {
                        $stock[$bookId]--;
                        Book::whereKey($bookId)->where('stock', '>', 0)->decrement('stock');
                    }
                }
            }

            $this->command?->info(
                'Added '.self::BOOK_COUNT.' books, '.self::MEMBER_COUNT.' members, 1 admin, '
                .self::OFFICER_COUNT.' officers, and '.self::LOAN_COUNT.' Q4 2026 loans.'
            );
        });
    }
}

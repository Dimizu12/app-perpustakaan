<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /** Loan counts for the last six months. */
    public function monthlyLoans()
    {
        $months = collect(range(5, 0))->map(function (int $monthsAgo): array {
            $date = now()->subMonthsNoOverflow($monthsAgo);

            return [
                'label' => $date->format('M Y'),
                'total' => Loan::whereYear('loan_date', $date->year)
                    ->whereMonth('loan_date', $date->month)
                    ->count(),
            ];
        });

        return response()->json($months);
    }

    /** Most borrowed books, using withCount() instead of loading every loan item. */
    public function topBooks()
    {
        $books = Book::withCount('loanItems')
            ->orderByDesc('loan_items_count')
            ->limit(5)
            ->get(['id', 'title']);

        return response()->json($books->map(fn (Book $book): array => [
            'title' => $book->title,
            'total' => $book->loan_items_count,
        ]));
    }

    public function loansByStatus()
    {
        $rows = Loan::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return response()->json($rows);
    }

    public function loansByCategory()
    {
        $rows = DB::table('loan_items')
            ->join('books', 'loan_items.book_id', '=', 'books.id')
            ->join('categories', 'books.category_id', '=', 'categories.id')
            ->selectRaw('categories.category_name as category, count(*) as total')
            ->groupBy('categories.id', 'categories.category_name')
            ->orderByDesc('total')
            ->get();

        return response()->json($rows->pluck('total', 'category'));
    }
}

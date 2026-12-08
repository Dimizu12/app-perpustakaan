<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;

class StatsController extends Controller
{
    public function index()
    {
        return response()->json([
            'total_books' => Book::count(),
            'total_members' => Member::count(),
            'active_loans' => Loan::whereNull('date_returned')->count(),
            'overdue_loans' => Loan::whereNull('date_returned')
                ->where('return_date', '<', now()->toDateString())
                ->count(),
            'total_fines' => (float) Loan::sum('fine_amount'),
            'unpaid_fines' => (float) Loan::where('fine_paid', false)->sum('fine_amount'),
        ]);
    }
}

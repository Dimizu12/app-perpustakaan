<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    public function index()
    {
        return response()->json([
            'total_books' => Book::count(),
            'total_members' => Member::count(),
            'active_loans' => Loan::where('status', 'borrowed')->count(),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_books' => 0,
            'total_members' => 0,
            'active_loans' => 0,
            'overdue_loans' => 0,
            'total_fines' => 0,
            'unpaid_fines' => 0,
        ];
        $monthly = [];
        $topBooks = [];
        $byStatus = [];
        $byCategory = [];
        $apiError = false;

        $base = config('services.internal_api.base_url');
        $token = config('services.internal_api.token');

        try {
            // Fetch every dashboard dataset in parallel through the internal API.
            $responses = Http::pool(function (Pool $pool) use ($base, $token) {
                $pool->as('stats')->withToken($token)->timeout(5)->get($base.'/api/stats');
                $pool->as('monthly')->withToken($token)->timeout(5)->get($base.'/api/analytics/monthly-loans');
                $pool->as('top_books')->withToken($token)->timeout(5)->get($base.'/api/analytics/top-books');
                $pool->as('by_status')->withToken($token)->timeout(5)->get($base.'/api/analytics/loans-by-status');
                $pool->as('by_category')->withToken($token)->timeout(5)->get($base.'/api/analytics/loans-by-category');
            });

            $datasets = [
                'stats' => 'stats',
                'monthly' => 'monthly',
                'top_books' => 'topBooks',
                'by_status' => 'byStatus',
                'by_category' => 'byCategory',
            ];

            foreach ($datasets as $key => $variable) {
                if (! $responses[$key]->successful()) {
                    $apiError = true;
                    Log::warning("Dashboard API endpoint [{$key}] returned HTTP {$responses[$key]->status()}.");

                    continue;
                }

                ${$variable} = $responses[$key]->json();
            }
        } catch (ConnectionException $e) {
            $apiError = true;
            Log::warning('Dashboard API is unreachable: '.$e->getMessage());
        }

        return view('dashboard', compact('stats', 'monthly', 'topBooks', 'byStatus', 'byCategory', 'apiError'));
    }
}

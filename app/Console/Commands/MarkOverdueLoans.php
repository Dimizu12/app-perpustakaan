<?php

namespace App\Console\Commands;

use App\Models\Loan;
use Illuminate\Console\Command;

class MarkOverdueLoans extends Command
{
    protected $signature = 'loans:mark-overdue';

    protected $description = 'Mark active loans whose due date has passed as late';

    public function handle(): int
    {
        $count = Loan::whereNull('date_returned')
            ->where('return_date', '<', now()->toDateString())
            ->where('status', '!=', 'late')
            ->update(['status' => 'late']);

        $this->info("{$count} loan(s) marked as late.");

        return self::SUCCESS;
    }
}

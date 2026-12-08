<?php

namespace App\Providers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use App\Policies\BookPolicy;
use App\Policies\LoanPolicy;
use App\Policies\MemberPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Administrative abilities: admin only.
        Gate::define('manage-categories', fn (User $user): bool => $user->role === 'admin');
        Gate::define('manage-users', fn (User $user): bool => $user->role === 'admin');

        // Model policies replace the single "admin" middleware for everyday CRUD.
        // Book/Member/Loan are intentionally permissive for all authenticated
        // staff; admin-only abilities are the Gates above and LoanPolicy@payFine.
        Gate::policy(Book::class, BookPolicy::class);
        Gate::policy(Member::class, MemberPolicy::class);
        Gate::policy(Loan::class, LoanPolicy::class);
    }
}

<?php

namespace App\Policies;

use App\Models\Loan;
use App\Models\User;

class LoanPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Loan $loan): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Loan $loan): bool
    {
        return true;
    }

    public function delete(User $user, Loan $loan): bool
    {
        return true;
    }

    public function returnBook(User $user, Loan $loan): bool
    {
        return true;
    }

    /** Only an admin may settle a fine. */
    public function payFine(User $user, Loan $loan): bool
    {
        return $user->role === 'admin';
    }
}

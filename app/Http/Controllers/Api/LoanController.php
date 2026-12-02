<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LoanResource;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['member', 'user', 'loanItems.book'])->paginate(10);

        return LoanResource::collection($loans);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|integer|exists:members,id',
            'user_id' => 'required|integer|exists:users,id',
            'loan_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:loan_date',
            'book_ids' => 'required|array|min:1',
            'book_ids.*' => 'integer|exists:books,id',
        ], [
            'member_id.required' => 'The member is required.',
            'user_id.required' => 'The officer (user_id) is required.',
            'user_id.exists' => 'The selected officer is invalid.',
            'loan_date.required' => 'The loan date is required.',
            'return_date.required' => 'The return date is required.',
            'return_date.after_or_equal' => 'The return date cannot be earlier than the loan date.',
            'book_ids.required' => 'Select at least one book.',
        ]);

        $loan = Loan::create([
            'member_id' => $validated['member_id'],
            'user_id' => $validated['user_id'],
            'loan_date' => $validated['loan_date'],
            'return_date' => $validated['return_date'],
        ]);

        foreach ($validated['book_ids'] as $bookId) {
            $loan->loanItems()->create(['book_id' => $bookId]);
        }

        $loan->refresh()->load(['member', 'user', 'loanItems.book']);

        return (new LoanResource($loan))->response()->setStatusCode(201);
    }

    public function returnBook(string $id)
    {
        $loan = Loan::with(['member', 'user', 'loanItems.book'])->findOrFail($id);

        $loan->update([
            'status' => 'returned',
            'date_returned' => now()->toDateString(),
        ]);

        return new LoanResource($loan);
    }
}

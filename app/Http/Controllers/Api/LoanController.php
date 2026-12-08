<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Resources\LoanResource;
use App\Models\Loan;
use App\Queries\LoanQuery;
use App\Services\LoanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LoanController extends Controller
{
    public function __construct(private readonly LoanService $loans) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Loan::class);

        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $loans = LoanQuery::apply(Loan::with(['member', 'user', 'loanItems.book']), $request)
            ->paginate($perPage)
            ->withQueryString();

        return LoanResource::collection($loans);
    }

    public function store(StoreLoanRequest $request)
    {
        Gate::authorize('create', Loan::class);

        $loan = $this->loans->create($request->validated());

        return (new LoanResource($loan))->response()->setStatusCode(201);
    }

    public function returnBook(string $id)
    {
        $loan = Loan::findOrFail($id);
        Gate::authorize('returnBook', $loan);

        return new LoanResource($this->loans->returnLoan($loan));
    }
}

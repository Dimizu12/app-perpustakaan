<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use App\Queries\LoanQuery;
use App\Services\LoanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LoanController extends Controller
{
    public function __construct(private readonly LoanService $loans) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Loan::class);

        $loans = LoanQuery::apply(Loan::with(['member', 'user', 'loanItems.book']), $request)
            ->paginate(10)
            ->appends($request->query());

        $rawStaffId = $request->query('user_id');
        $staffId = is_scalar($rawStaffId) ? filter_var($rawStaffId, FILTER_VALIDATE_INT) : false;
        $selectedStaff = $staffId !== false ? User::find($staffId) : null;
        $selectedStaffOption = $selectedStaff ? [
            'id' => $selectedStaff->id,
            'label' => $selectedStaff->name,
            'meta' => $selectedStaff->email.' · '.ucfirst($selectedStaff->role),
        ] : null;

        return view('loans.index', compact('loans', 'selectedStaffOption'));
    }

    public function report(Request $request)
    {
        $body = $this->fetchReport($request);

        return view('loans.report', [
            'loans' => $body['data'] ?? [],
            'meta' => $body['meta'] ?? null,
            'error' => $body['error'] ?? null,
        ]);
    }

    public function exportCsv(Request $request)
    {
        $loans = $this->fetchAllReportRows();

        $handle = fopen('php://temp', 'w+');
        fputcsv($handle, ['ID', 'Member', 'Officer', 'Books', 'Loan Date', 'Due Date', 'Status', 'Fine']);

        foreach ($loans as $loan) {
            fputcsv($handle, [
                $loan['id'],
                $this->csvCell($loan['member']['name'] ?? '-'),
                $this->csvCell($loan['officer']['name'] ?? '-'),
                $this->csvCell(collect($loan['books'] ?? [])->pluck('title')->implode(', ')),
                $loan['loan_date'],
                $loan['return_date'],
                $this->csvCell($loan['status']),
                number_format((float) ($loan['fine_amount'] ?? 0), 2),
            ]);
        }

        rewind($handle);
        $contents = stream_get_contents($handle);
        fclose($handle);

        return response($contents, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="loan-report.csv"',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $loans = $this->fetchAllReportRows();

        return Pdf::loadView('loans.report-pdf', ['loans' => $loans])
            ->download('loan-report.pdf');
    }

    /** Fetch the current page of report data from this app's own API. */
    private function fetchReport(Request $request): array
    {
        $page = max(1, (int) $request->query('page', 1));

        return $this->fetchReportPage($page);
    }

    /** Fetch every page so exports contain the whole report, not just page 1. */
    private function fetchAllReportRows(): array
    {
        $first = $this->fetchReportPage(1, 100);

        if ($first['error'] !== null) {
            abort(503, $first['error']);
        }

        $rows = $first['data'] ?? [];
        $lastPage = (int) ($first['meta']['last_page'] ?? 1);

        for ($page = 2; $page <= $lastPage; $page++) {
            $next = $this->fetchReportPage($page, 100);

            if ($next['error'] !== null) {
                abort(503, $next['error']);
            }

            $rows = array_merge($rows, $next['data'] ?? []);
        }

        return $rows;
    }

    private function fetchReportPage(int $page, int $perPage = 10): array
    {
        try {
            $response = Http::withToken(config('services.internal_api.token'))
                ->acceptJson()
                ->timeout(10)
                ->get(config('services.internal_api.base_url').'/api/loans', [
                    'page' => $page,
                    'per_page' => $perPage,
                ]);
        } catch (ConnectionException $e) {
            Log::warning('Loan report API is unreachable: '.$e->getMessage());

            return ['data' => [], 'meta' => null, 'error' => 'The report API is currently unavailable.'];
        }

        if (! $response->successful()) {
            Log::warning("Loan report API returned HTTP {$response->status()}.");

            return ['data' => [], 'meta' => null, 'error' => "The report API returned HTTP {$response->status()}."];
        }

        $body = $response->json();

        if (! is_array($body)) {
            Log::warning('Loan report API returned an invalid JSON payload.');

            return ['data' => [], 'meta' => null, 'error' => 'The report API returned an invalid response.'];
        }

        $body['error'] = null;

        return $body;
    }

    /** Prevent spreadsheet formula injection in exported text cells. */
    private function csvCell(mixed $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@]/', $value) === 1 ? "'".$value : $value;
    }

    public function create()
    {
        Gate::authorize('create', Loan::class);

        $rawMemberId = old('member_id');
        $memberId = is_scalar($rawMemberId) ? filter_var($rawMemberId, FILTER_VALIDATE_INT) : false;
        $selectedMember = $memberId !== false ? Member::find($memberId) : null;
        $selectedMemberOption = $selectedMember ? [
            'id' => $selectedMember->id,
            'label' => $selectedMember->name,
            'meta' => $selectedMember->nim.' · '.$selectedMember->email,
        ] : null;

        $bookIds = collect((array) old('book_ids', []))
            ->filter(fn ($id) => is_scalar($id) && filter_var($id, FILTER_VALIDATE_INT) !== false)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $selectedBookOptions = $bookIds->isEmpty()
            ? []
            : Book::whereIn('id', $bookIds)->get()->map(fn (Book $book): array => [
                'id' => $book->id,
                'label' => $book->title,
                'meta' => $book->writer.($book->isbn ? ' · '.$book->isbn : ''),
            ])->values()->all();

        return view('loans.create', compact('selectedMemberOption', 'selectedBookOptions'));
    }

    public function store(StoreLoanRequest $request)
    {
        Gate::authorize('create', Loan::class);

        $this->loans->create($request->validated());

        return redirect()->route('loans.index')
            ->with('success', 'Loan transaction successfully created. Book stock has been reduced.');
    }

    public function show(string $id)
    {
        $loan = Loan::with(['member', 'user', 'loanItems.book'])->findOrFail($id);
        Gate::authorize('view', $loan);

        return view('loans.show', compact('loan'));
    }

    public function edit(string $id)
    {
        $loan = Loan::with(['member', 'user', 'loanItems.book'])->findOrFail($id);
        Gate::authorize('update', $loan);

        if ($loan->date_returned !== null) {
            return redirect()->route('loans.show', $loan)
                ->withErrors(['loan' => 'Returned loans cannot be edited.']);
        }

        return view('loans.edit', compact('loan'));
    }

    public function update(Request $request, string $id)
    {
        $loan = Loan::findOrFail($id);
        Gate::authorize('update', $loan);

        if ($loan->date_returned !== null) {
            return back()->withErrors(['loan' => 'Returned loans cannot be edited.']);
        }

        $validated = $request->validate([
            'loan_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:loan_date',
        ], [
            'return_date.required' => 'The return date is required.',
            'return_date.after_or_equal' => 'The return date cannot be earlier than the loan date.',
        ]);

        $loan->update($validated);

        return redirect()->route('loans.index')
            ->with('success', 'Loan transaction successfully updated.');
    }

    public function destroy(string $id)
    {
        $loan = Loan::findOrFail($id);
        Gate::authorize('delete', $loan);

        $wasActive = $loan->date_returned === null;

        $this->loans->delete($loan);

        $message = $wasActive
            ? 'Loan transaction successfully deleted. Book stock has been restored.'
            : 'Loan transaction successfully deleted.';

        return redirect()->route('loans.index')->with('success', $message);
    }

    public function returnBook(string $id)
    {
        $target = Loan::findOrFail($id);
        Gate::authorize('returnBook', $target);

        if ($target->date_returned !== null) {
            return back()->withErrors(['loan' => 'This loan has already been returned.']);
        }

        $loan = $this->loans->returnLoan($target);

        $message = 'Book successfully returned. Stock has been restored.';
        if ((float) $loan->fine_amount > 0) {
            $message .= ' Late fine: '.$loan->fine_amount.'.';
        }

        return redirect()->route('loans.index')->with('success', $message);
    }

    public function payFine(string $id)
    {
        $loan = Loan::findOrFail($id);
        Gate::authorize('payFine', $loan);

        if ((float) $loan->fine_amount <= 0) {
            return back()->withErrors(['fine' => 'This loan has no fine to pay.']);
        }

        if ($loan->fine_paid) {
            return back()->with('success', 'This fine has already been paid.');
        }

        $loan->update(['fine_paid' => true]);

        return back()->with('success', 'Fine marked as paid.');
    }
}

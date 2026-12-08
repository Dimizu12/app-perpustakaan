{{-- File: resources/views/loans/report-pdf.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Loan Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #0f172a; margin: 28px; }
        h1 { font-size: 20px; margin: 0 0 4px; letter-spacing: -0.02em; }
        p.subtitle { color: #64748b; margin: 0 0 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 14px; }
        th, td { padding: 7px 8px; text-align: left; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        th { background: #f8fafc; font-size: 9px; text-transform: uppercase; letter-spacing: 0.04em; color: #64748b; }
        tr:nth-child(even) td { background: #fcfdff; }
        .muted { color: #64748b; }
        .total { margin-top: 16px; color: #64748b; }
    </style>
</head>
<body>
    <h1>Loan Report</h1>
    <p class="subtitle">Campus Digital Library — generated {{ now()->toDateString() }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Member</th>
                <th>Officer</th>
                <th>Books</th>
                <th>Loan Date</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Fine</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan['id'] }}</td>
                    <td>{{ $loan['member']['name'] ?? '-' }}</td>
                    <td>{{ $loan['officer']['name'] ?? '-' }}</td>
                    <td>{{ collect($loan['books'] ?? [])->pluck('title')->implode(', ') }}</td>
                    <td>{{ $loan['loan_date'] }}</td>
                    <td>{{ $loan['return_date'] }}</td>
                    <td>{{ ucfirst($loan['status']) }}</td>
                    <td>{{ number_format((float) ($loan['fine_amount'] ?? 0), 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="muted">No loans yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="total">{{ count($loans) }} {{ \Illuminate\Support\Str::plural('loan', count($loans)) }} in this report.</p>
</body>
</html>

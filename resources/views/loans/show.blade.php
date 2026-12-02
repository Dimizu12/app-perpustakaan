{{-- File: resources/views/loans/show.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Loan Details</title>
    <style>
        body { font-family: sans-serif; margin: 40px; max-width: 600px; }
        table { border-collapse: collapse; width: 100%; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        .info th { width: 160px; background: #f3f4f6; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 13px; font-weight: bold; }
        .badge-returned { background: #d1fae5; color: #065f46; }
        .badge-borrowed { background: #fef3c7; color: #92400e; }
        .badge-late { background: #fee2e2; color: #b91c1c; }
    </style>
</head>
<body>
    <h1>Loan Details</h1>
    <p><a href="{{ route('loans.index') }}">&larr; Back to loan list</a></p>

    <table class="info">
        <tr>
            <th>Member</th>
            <td>{{ $loan['member']['name'] }} ({{ $loan['member']['nim'] }})</td>
        </tr>
        <tr>
            <th>Officer</th>
            <td>{{ $loan['user']['name'] }}</td>
        </tr>
        <tr>
            <th>Loan Date</th>
            <td>{{ $loan['loan_date'] }}</td>
        </tr>
        <tr>
            <th>Return Date</th>
            <td>{{ $loan['return_date'] }}</td>
        </tr>
        <tr>
            <th>Date Returned</th>
            <td>{{ $loan['date_returned'] ?? '-' }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                <span class="badge badge-{{ $loan['status'] }}">{{ ucfirst($loan['status']) }}</span>
            </td>
        </tr>
    </table>

    <h2>Borrowed Books</h2>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Writer</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($loan['loanItems'] as $item)
                <tr>
                    <td>{{ $item['book']['title'] }}</td>
                    <td>{{ $item['book']['writer'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

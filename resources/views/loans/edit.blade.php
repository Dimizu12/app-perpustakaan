{{-- File: resources/views/loans/edit.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Peminjaman</title>
    <style>
        body { font-family: sans-serif; margin: 40px; max-width: 500px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select { width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box; }
        .error { color: #b91c1c; font-size: 14px; margin-top: 4px; }
        .btn { margin-top: 20px; padding: 8px 16px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .readonly { background: #f3f4f6; padding: 8px; border-radius: 4px; margin-top: 4px; }
    </style>
</head>
<body>
    <h1>Edit Peminjaman</h1>
    <p><a href="{{ route('loans.index') }}">&larr; Kembali ke daftar peminjaman</a></p>

    <label>Anggota</label>
    <div class="readonly">{{ $loan['member']['name'] }} ({{ $loan['member']['nim'] }})</div>

    <label>Petugas</label>
    <div class="readonly">{{ $loan['user']['name'] }}</div>

    <label>Buku</label>
    <div class="readonly">
        @foreach ($loan['loanItems'] as $item)
            {{ $item['book']['title'] }}@if (!$loop->last), @endif
        @endforeach
    </div>

    <form action="{{ route('loans.update', $loan['id']) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="loan_date" value="{{ $loan['loan_date'] }}">

        <label for="return_date">Tanggal Kembali</label>
        <input type="date" name="return_date" id="return_date" value="{{ old('return_date', $loan['return_date']) }}">
        @error('return_date')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="status">Status</label>
        <select name="status" id="status">
            <option value="borrowed" @selected(old('status', $loan['status']) == 'borrowed')>Dipinjam</option>
            <option value="returned" @selected(old('status', $loan['status']) == 'returned')>Dikembalikan</option>
            <option value="late" @selected(old('status', $loan['status']) == 'late')>Terlambat</option>
        </select>
        @error('status')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn">Perbarui</button>
    </form>
</body>
</html>

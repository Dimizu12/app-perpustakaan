{{-- File: resources/views/members/edit.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Member</title>
    <style>
        body { font-family: sans-serif; margin: 40px; max-width: 500px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box; }
        .error { color: #b91c1c; font-size: 14px; margin-top: 4px; }
        .btn { margin-top: 20px; padding: 8px 16px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Edit Member</h1>
    <p><a href="{{ route('members.index') }}">&larr; Back to member list</a></p>

    <form action="{{ route('members.update', $member['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Name</label>
        <input type="text" name="name" id="name" value="{{ old('name', $member['name']) }}">
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="nim">NIM</label>
        <input type="text" name="nim" id="nim" value="{{ old('nim', $member['nim']) }}">
        @error('nim')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email', $member['email']) }}">
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="phone_num">Phone Number</label>
        <input type="text" name="phone_num" id="phone_num" value="{{ old('phone_num', $member['phone_num']) }}">
        @error('phone_num')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="address">Address</label>
        <textarea name="address" id="address" rows="3">{{ old('address', $member['address']) }}</textarea>
        @error('address')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="status">Status</label>
        <select name="status" id="status">
            <option value="">-- Select Status --</option>
            <option value="active" @selected(old('status', $member['status']) == 'active')>Active</option>
            <option value="non-active" @selected(old('status', $member['status']) == 'non-active')>Non-Active</option>
        </select>
        @error('status')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn">Update</button>
    </form>
</body>
</html>

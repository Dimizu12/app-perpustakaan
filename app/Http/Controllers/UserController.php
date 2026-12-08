<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        Gate::authorize('manage-users');
    }

    public function index()
    {
        $users = User::orderBy('id')->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('users.index')
            ->with('success', 'Staff account successfully created.');
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);

        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, string $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validated();

        if ($user->role === 'admin' && $data['role'] !== 'admin' && $this->adminCount() <= 1) {
            abort(422, 'At least one admin account must remain.');
        }

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'Staff account successfully updated.');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            abort(403, 'You cannot delete your own account.');
        }

        if ($user->role === 'admin' && $this->adminCount() <= 1) {
            abort(422, 'At least one admin account must remain.');
        }

        if (Loan::where('user_id', $user->id)->exists()) {
            abort(422, 'This staff member has loan history and cannot be deleted.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Staff account successfully deleted.');
    }

    private function adminCount(): int
    {
        return User::where('role', 'admin')->count();
    }
}

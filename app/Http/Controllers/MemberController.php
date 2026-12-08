<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;
use App\Models\Member;
use App\Queries\MemberQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Member::class);

        $members = MemberQuery::apply(Member::query(), $request)
            ->paginate(10)
            ->appends($request->query());

        return view('members.index', compact('members'));
    }

    public function create()
    {
        Gate::authorize('create', Member::class);

        return view('members.create');
    }

    public function store(StoreMemberRequest $request)
    {
        Gate::authorize('create', Member::class);

        $validated = $request->validated();

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', "Member \"{$validated['name']}\" successfully added.");
    }

    public function show(string $id)
    {
        $member = Member::with(['loans.loanItems.book', 'loans.user'])->findOrFail($id);
        Gate::authorize('view', $member);

        return view('members.show', compact('member'));
    }

    public function edit(string $id)
    {
        $member = Member::findOrFail($id);
        Gate::authorize('update', $member);

        return view('members.edit', compact('member'));
    }

    public function update(StoreMemberRequest $request, string $id)
    {
        $member = Member::findOrFail($id);
        Gate::authorize('update', $member);

        $validated = $request->validated();

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', "Member \"{$validated['name']}\" successfully updated.");
    }

    public function destroy(string $id)
    {
        $member = Member::findOrFail($id);
        Gate::authorize('delete', $member);

        if ($member->loans()->exists()) {
            return back()->withErrors([
                'delete' => 'This member has loan history and cannot be deleted.',
            ]);
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Member successfully deleted.');
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use App\Queries\MemberQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Member::class);

        $perPage = min(max((int) $request->query('per_page', 10), 1), 100);
        $members = MemberQuery::apply(Member::query(), $request)
            ->paginate($perPage)
            ->withQueryString();

        return MemberResource::collection($members);
    }

    public function show(string $id)
    {
        $member = Member::findOrFail($id);
        Gate::authorize('view', $member);

        return new MemberResource($member);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\User;
use App\Support\LikePattern;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LookupController extends Controller
{
    public function members(Request $request): JsonResponse
    {
        $term = $this->term($request);

        if ($term === null) {
            return response()->json(['data' => []]);
        }

        $like = LikePattern::make($term);

        $query = Member::query()
            ->where(function ($query) use ($like): void {
                $query->whereRaw("LOWER(name) LIKE ? ESCAPE '\\'", [$like])
                    ->orWhereRaw("LOWER(nim) LIKE ? ESCAPE '\\'", [$like])
                    ->orWhereRaw("LOWER(email) LIKE ? ESCAPE '\\'", [$like]);
            });

        $status = $request->query('status');

        if (in_array($status, ['active', 'non-active'], true)) {
            $query->where('status', $status);
        }

        $members = $query->orderBy('name')->limit(20)->get(['id', 'name', 'nim', 'email', 'status']);

        return response()->json([
            'data' => $members->map(fn (Member $member): array => [
                'id' => $member->id,
                'label' => $member->name,
                'meta' => $member->nim.' · '.$member->email,
                'status' => $member->status,
            ])->values(),
        ]);
    }

    public function books(Request $request): JsonResponse
    {
        $term = $this->term($request);

        if ($term === null) {
            return response()->json(['data' => []]);
        }

        $like = LikePattern::make($term);

        $books = Book::query()
            ->where(function ($query) use ($like): void {
                $query->whereRaw("LOWER(title) LIKE ? ESCAPE '\\'", [$like])
                    ->orWhereRaw("LOWER(writer) LIKE ? ESCAPE '\\'", [$like])
                    ->orWhereRaw("LOWER(isbn) LIKE ? ESCAPE '\\'", [$like]);
            })
            ->orderBy('title')
            ->limit(20)
            ->get(['id', 'title', 'writer', 'isbn', 'stock']);

        return response()->json([
            'data' => $books->map(fn (Book $book): array => [
                'id' => $book->id,
                'label' => $book->title,
                'meta' => $book->writer.($book->isbn ? ' · '.$book->isbn : ''),
                'stock' => $book->stock,
            ])->values(),
        ]);
    }

    public function staff(Request $request): JsonResponse
    {
        $term = $this->term($request);

        if ($term === null) {
            return response()->json(['data' => []]);
        }

        $like = LikePattern::make($term);

        $staff = User::query()
            ->where(function ($query) use ($like): void {
                $query->whereRaw("LOWER(name) LIKE ? ESCAPE '\\'", [$like])
                    ->orWhereRaw("LOWER(email) LIKE ? ESCAPE '\\'", [$like]);
            })
            ->orderBy('name')
            ->limit(20)
            ->get(['id', 'name', 'email', 'role']);

        return response()->json([
            'data' => $staff->map(fn (User $user): array => [
                'id' => $user->id,
                'label' => $user->name,
                'meta' => $user->email.' · '.ucfirst($user->role),
            ])->values(),
        ]);
    }

    private function term(Request $request): ?string
    {
        $raw = $request->query('q', '');
        $term = is_string($raw) ? trim($raw) : '';

        // A single character would read too much of a multi-million-row table.
        if (mb_strlen($term) < 2) {
            return null;
        }

        return $term;
    }
}

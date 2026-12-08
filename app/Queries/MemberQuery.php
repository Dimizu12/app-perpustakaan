<?php

namespace App\Queries;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class MemberQuery
{
    private const SORTABLE = ['id', 'name', 'nim', 'status'];

    public static function apply(Builder $query, Request $request): Builder
    {
        $search = $request->query('search', '');
        $search = is_string($search) ? trim($search) : '';

        $direction = $request->query('direction') === 'desc' ? 'desc' : 'asc';
        $sort = $request->query('sort');

        $rawStatus = $request->query('status');
        $status = is_string($rawStatus) && $rawStatus !== '' ? mb_strtolower($rawStatus) : null;

        return $query
            ->when($search !== '', function (Builder $q) use ($search): void {
                $lower = '%'.mb_strtolower(self::escapeLike($search)).'%';
                $exact = '%'.self::escapeLike($search).'%';

                $q->where(function (Builder $q2) use ($lower): void {
                    $q2->whereRaw("LOWER(name) LIKE ? ESCAPE '\\'", [$lower])
                        ->orWhereRaw("LOWER(nim) LIKE ? ESCAPE '\\'", [$lower])
                        ->orWhereRaw("LOWER(email) LIKE ? ESCAPE '\\'", [$lower]);
                })->orderByRaw(
                    "CASE WHEN name LIKE ? ESCAPE '\\' OR nim LIKE ? ESCAPE '\\' OR email LIKE ? ESCAPE '\\' THEN 0 ELSE 1 END ASC",
                    [$exact, $exact, $exact]
                );
            })
            ->when(
                $status !== null,
                fn (Builder $q): Builder => $q->whereRaw('LOWER(status) = ?', [$status])
            )
            ->when(
                in_array($sort, self::SORTABLE, true),
                fn (Builder $q): Builder => $q->orderBy($sort, $direction),
                fn (Builder $q): Builder => $q->orderBy('id')
            );
    }

    private static function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}

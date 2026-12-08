<?php

namespace App\Queries;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LoanQuery
{
    private const SORTABLE = ['id', 'loan_date', 'return_date', 'status'];

    public static function apply(Builder $query, Request $request): Builder
    {
        $direction = $request->query('direction') === 'desc' ? 'desc' : 'asc';
        $sort = $request->query('sort');

        $from = self::parseDate($request->query('from'));
        $to = self::parseDate($request->query('to'));

        $rawStatus = $request->query('status');
        $status = is_string($rawStatus) && $rawStatus !== '' ? mb_strtolower($rawStatus) : null;

        $rawUserId = $request->query('user_id');
        $userId = is_scalar($rawUserId) ? filter_var($rawUserId, FILTER_VALIDATE_INT) : false;

        return $query
            ->when(
                $status !== null,
                fn (Builder $q): Builder => $q->whereRaw('LOWER(status) = ?', [$status])
            )
            ->when(
                $userId !== false,
                fn (Builder $q): Builder => $q->where('user_id', $userId)
            )
            ->when(
                $from !== null,
                fn (Builder $q): Builder => $q->whereDate('loan_date', '>=', $from)
            )
            ->when(
                $to !== null,
                fn (Builder $q): Builder => $q->whereDate('loan_date', '<=', $to)
            )
            ->when(
                in_array($sort, self::SORTABLE, true),
                fn (Builder $q): Builder => $q->orderBy($sort, $direction),
                fn (Builder $q): Builder => $q->orderBy('id')
            );
    }

    /** Ignore malformed date filters instead of letting PostgreSQL throw a 500. */
    private static function parseDate(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::parse($value)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }
}

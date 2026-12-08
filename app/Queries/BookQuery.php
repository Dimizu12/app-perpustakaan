<?php

namespace App\Queries;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class BookQuery
{
    /** Whitelist prevents arbitrary column names reaching ORDER BY. */
    private const SORTABLE = ['id', 'title', 'writer', 'publication_year', 'stock'];

    public static function apply(Builder $query, Request $request): Builder
    {
        $search = $request->query('search', '');
        $search = is_string($search) ? trim($search) : '';

        $title = $request->query('title', '');
        $title = is_string($title) ? trim($title) : '';

        $direction = $request->query('direction') === 'desc' ? 'desc' : 'asc';
        $sort = $request->query('sort');

        $rawCategory = $request->query('category_id');
        $categoryId = is_scalar($rawCategory) ? filter_var($rawCategory, FILTER_VALIDATE_INT) : false;

        $rawMinStock = $request->query('min_stock');
        $minStock = is_scalar($rawMinStock) ? filter_var($rawMinStock, FILTER_VALIDATE_INT) : false;

        return $query
            ->when($search !== '', function (Builder $q) use ($search): void {
                $lower = '%'.mb_strtolower(self::escapeLike($search)).'%';
                $exact = '%'.self::escapeLike($search).'%';

                // Match in any case, then rank rows matching the original case first.
                $q->where(function (Builder $q2) use ($lower): void {
                    $q2->whereRaw("LOWER(title) LIKE ? ESCAPE '\\'", [$lower])
                        ->orWhereRaw("LOWER(writer) LIKE ? ESCAPE '\\'", [$lower])
                        ->orWhereRaw("LOWER(publisher) LIKE ? ESCAPE '\\'", [$lower]);
                })->orderByRaw(
                    "CASE WHEN title LIKE ? ESCAPE '\\' OR writer LIKE ? ESCAPE '\\' OR publisher LIKE ? ESCAPE '\\' THEN 0 ELSE 1 END ASC",
                    [$exact, $exact, $exact]
                );
            })
            ->when($title !== '', fn (Builder $q): Builder => $q->whereRaw(
                "LOWER(title) LIKE ? ESCAPE '\\'",
                ['%'.mb_strtolower(self::escapeLike($title)).'%']
            ))
            ->when($categoryId !== false, fn (Builder $q): Builder => $q->where('category_id', $categoryId))
            ->when($minStock !== false, fn (Builder $q): Builder => $q->where('stock', '>=', $minStock))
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

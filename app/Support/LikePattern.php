<?php

namespace App\Support;

final class LikePattern
{
    /** Build a case-insensitive contains pattern and escape LIKE wildcards. */
    public static function make(string $term): string
    {
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower(trim($term)));

        return '%'.$escaped.'%';
    }
}

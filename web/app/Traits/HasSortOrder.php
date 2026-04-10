<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasSortOrder
{
    public function initializeHasSortOrder(): void
    {
        $this->mergeFillable(['sort_order']);
    }

    public function scopeOrdered(Builder $query, string $direction = 'asc'): Builder
    {
        return $query->orderBy('sort_order', $direction);
    }

    public static function getNextSortOrder(?int $parentId = null, ?string $parentColumn = null): int
    {
        $query = static::query();

        if ($parentId && $parentColumn) {
            $query->where($parentColumn, $parentId);
        }

        return ($query->max('sort_order') ?? 0) + 1;
    }
}

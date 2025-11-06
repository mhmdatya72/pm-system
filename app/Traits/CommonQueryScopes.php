<?php

namespace App\Traits;

/**
 * Common query scopes trait for filtering and searching models.
 */
trait CommonQueryScopes
{
    /**
     * Filter by status.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string|null  $status
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFilterByStatus($query, ?string $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }

        return $query;
    }

    /**
     * Search by title.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string|null  $search
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearchByTitle($query, ?string $search)
    {
        if ($search) {
            return $query->where('title', 'like', "%{$search}%");
        }

        return $query;
    }
}


<?php

namespace App\Domain\Master;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

final class ScopedIndex
{
    /**
     * @param  Builder<Model>  $query
     * @param  list<string>  $sortable
     * @return LengthAwarePaginator<int, Model>
     */
    public function paginate(Builder $query, Request $request, array $sortable, string $defaultSort, string $searchColumn = 'name'): LengthAwarePaginator
    {
        $size = (int) $request->query('ukuran', 15);

        if (! in_array($size, [15, 50, 100], true)) {
            $size = 15;
        }

        $sort = (string) $request->query('sort', $defaultSort);

        if (! in_array($sort, $sortable, true)) {
            $sort = $defaultSort;
        }

        $direction = $request->query('arah') === 'desc' ? 'desc' : 'asc';
        $term = trim((string) $request->query('q', ''));

        if ($this->sensitive($term)) {
            $request->query->remove('q');
            $term = '';
        }

        if ($term !== '') {
            $query->where($searchColumn, 'like', '%'.$term.'%');
        }

        return $query
            ->orderBy($sort, $direction)
            ->orderBy('id')
            ->paginate($size, ['*'], 'halaman')
            ->withQueryString();
    }

    private function sensitive(string $term): bool
    {
        return preg_match('/^\d{16}$/', $term) === 1
            || preg_match('/^(\+62|0)\d{8,15}$/', $term) === 1;
    }
}

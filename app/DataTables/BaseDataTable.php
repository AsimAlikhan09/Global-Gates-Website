<?php

namespace App\DataTables;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

abstract class BaseDataTable
{
    /**
     * Column configuration — the single source of truth for table layout and sorting.
     *
     * Each entry: title, name (database column), value (row key), type,
     * plus optional searchable / map / class / href / label keys.
     *
     * @return array<int, array<string, mixed>>
     */
    abstract public function headers(): array;

    abstract public function query(Request $request): Builder;

    /**
     * The default sort column is the third header's database name.
     */
    public function json(Request $request): JsonResponse
    {
        $headers = $this->headers();

        return DataTables::of(
            $this->query($request)->orderBy(
                $request->sort_by ?? $headers[2]['name'],
                $request->sort_direction ?? 'desc',
            )
        )->toJson();
    }
}

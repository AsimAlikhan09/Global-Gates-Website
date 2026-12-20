<?php

namespace App\DataTables;

use App\Models\Story;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class StoryDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'stories.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Name', 'name' => 'stories.name', 'value' => 'name', 'type' => 'text'],
            ['title' => 'Created', 'name' => 'stories.created_at', 'value' => 'created_at', 'type' => 'date'],
            ['title' => 'Country', 'name' => 'countries.name', 'value' => 'country_name', 'type' => 'text'],
            ['title' => 'Program', 'name' => 'programs.name', 'value' => 'program_name', 'type' => 'text'],
            ['title' => 'Published', 'name' => 'stories.is_published', 'value' => 'is_published', 'type' => 'bool'],
            ['title' => '', 'name' => 'stories.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.stories.edit', ':id'), 'label' => 'Edit'],
        ];
    }

    public function query(Request $request): Builder
    {
        return Story::query()
            ->leftJoin('countries', 'countries.id', '=', 'stories.country_id')
            ->leftJoin('programs', 'programs.id', '=', 'stories.program_id')
            ->select(['stories.id', 'stories.name', 'stories.created_at', 'stories.is_published', 'countries.name as country_name', 'programs.name as program_name'])
            ->when($request->program_id, function ($q, $programId) {
                $q->where('stories.program_id', $programId);
            })
            ->when($request->filled('is_published'), function ($q) {
                $q->where('stories.is_published', $request->boolean('is_published'));
            });
    }
}

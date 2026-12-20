<?php

namespace App\DataTables;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class FaqDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'faqs.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Question', 'name' => 'faqs.question', 'value' => 'question', 'type' => 'text'],
            ['title' => 'Created', 'name' => 'faqs.created_at', 'value' => 'created_at', 'type' => 'date'],
            ['title' => 'Program', 'name' => 'programs.name', 'value' => 'program_name', 'type' => 'text'],
            ['title' => 'Sort', 'name' => 'faqs.sort_order', 'value' => 'sort_order', 'type' => 'number'],
            ['title' => '', 'name' => 'faqs.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.faqs.edit', ':id'), 'label' => 'Edit'],
        ];
    }

    public function query(Request $request): Builder
    {
        return Faq::query()
            ->leftJoin('programs', 'programs.id', '=', 'faqs.program_id')
            ->select(['faqs.id', 'faqs.question', 'faqs.created_at', 'faqs.sort_order', 'programs.name as program_name'])
            ->when($request->program_id, function ($q, $programId) {
                $q->where('faqs.program_id', $programId);
            });
    }
}

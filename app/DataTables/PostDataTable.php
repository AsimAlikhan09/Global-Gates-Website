<?php

namespace App\DataTables;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PostDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'posts.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Title', 'name' => 'posts.title', 'value' => 'title', 'type' => 'text'],
            ['title' => 'Created', 'name' => 'posts.created_at', 'value' => 'created_at', 'type' => 'date'],
            ['title' => 'Category', 'name' => 'posts.category', 'value' => 'category', 'type' => 'text'],
            ['title' => 'Status', 'name' => 'posts.published_at', 'value' => 'state', 'type' => 'map', 'searchable' => false,
                'map' => ['draft' => 'Draft', 'scheduled' => 'Scheduled', 'published' => 'Published'],
                'class' => ['draft' => 'bg-slate-200 text-slate-600', 'scheduled' => 'bg-amber-100 text-amber-700', 'published' => 'bg-emerald-100 text-emerald-700'],
            ],
            ['title' => 'Goes live', 'name' => 'posts.published_at', 'value' => 'published_at', 'type' => 'date', 'searchable' => false],
            ['title' => '', 'name' => 'posts.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.posts.edit', ':id'), 'label' => 'Edit'],
        ];
    }

    public function query(Request $request): Builder
    {
        return Post::query()
            ->select(['posts.id', 'posts.title', 'posts.created_at', 'posts.category', 'posts.published_at'])
            ->selectRaw(
                "CASE WHEN posts.published_at IS NULL THEN 'draft'
                    WHEN posts.published_at > ? THEN 'scheduled' ELSE 'published' END as state",
                [now()],
            )
            ->when($request->category, function ($q, $category) {
                $q->where('posts.category', $category);
            })
            ->when($request->state, function ($q, $state) {
                switch ($state) {
                    case 'draft':
                        $q->whereNull('posts.published_at');
                        break;
                    case 'scheduled':
                        $q->where('posts.published_at', '>', now());
                        break;
                    case 'published':
                        $q->where('posts.published_at', '<=', now());
                        break;
                }
            });
    }
}

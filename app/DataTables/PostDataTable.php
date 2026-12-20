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
            ['title' => 'Slug', 'name' => 'posts.slug', 'value' => 'slug', 'type' => 'text'],
            ['title' => 'Published', 'name' => 'posts.published_at', 'value' => 'published_at', 'type' => 'date'],
            ['title' => '', 'name' => 'posts.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.posts.edit', ':id'), 'label' => 'Edit'],
        ];
    }

    public function query(Request $request): Builder
    {
        return Post::query()
            ->select(['posts.id', 'posts.title', 'posts.created_at', 'posts.slug', 'posts.published_at']);
    }
}

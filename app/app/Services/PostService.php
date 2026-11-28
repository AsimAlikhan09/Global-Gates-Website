<?php

namespace App\Services;

use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Models\Post;
use App\Support\ContentCache;

class PostService
{
    public function create(StorePostRequest $request): Post
    {
        ContentCache::flush();

        return Post::query()->create($request->validated());
    }

    public function update(UpdatePostRequest $request, Post $post): Post
    {
        $post->update($request->validated());
        ContentCache::flush();

        return $post;
    }

    public function delete(Post $post): void
    {
        $post->delete();
        ContentCache::flush();
    }
}

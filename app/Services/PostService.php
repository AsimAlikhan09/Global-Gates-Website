<?php

namespace App\Services;

use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class PostService
{
    public function __construct(private ImageService $images) {}

    /**
     * Categories already in use, suggested while typing.
     */
    public function categories(): Collection
    {
        return Post::query()->whereNotNull('posts.category')->distinct()->orderBy('posts.category')->pluck('posts.category');
    }

    public function create(PostRequest $request): Post
    {
        return $this->save($request, new Post);
    }

    public function update(PostRequest $request, Post $post): Post
    {
        return $this->save($request, $post);
    }

    public function delete(Post $post): void
    {
        $post->delete();
        $this->images->delete($post->cover);
    }

    private function save(PostRequest $request, Post $post): Post
    {
        $old = $post->cover;

        $post->fill($request->safe()->except(['cover', 'remove_cover', 'author', 'scene', 'published_at']));
        // The office types Pakistan time, the application clock runs in UTC.
        $post->published_at = $request->filled('published_at') ? Carbon::parse($request->validated('published_at'), 'Asia/Karachi')->utc() : null;
        $post->meta = ['author' => $request->validated('author'), 'scene' => $request->validated('scene')];

        if ($request->hasFile('cover')) {
            $post->cover = $this->images->store($request->file('cover'), 'posts');
        } elseif ($request->boolean('remove_cover')) {
            $post->cover = null;
        }

        $post->save();

        if ($old !== $post->cover) {
            $this->images->delete($old);
        }

        return $post;
    }
}

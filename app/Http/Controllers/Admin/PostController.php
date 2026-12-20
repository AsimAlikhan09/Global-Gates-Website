<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\DataTables\PostDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Services\ContentService;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(private PostService $posts) {}

    public function index(PostDataTable $table): View
    {
        return view('admin.posts.index', ['headers' => $table->headers(), 'categories' => $this->posts->categories()]);
    }

    public function datatable(Request $request, PostDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function create(): View
    {
        return view('admin.posts.create', ['categories' => $this->posts->categories()]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $this->posts->create($request);

        return ResponseHelper::redirect('admin.posts.index', 'Post saved.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', ['post' => $post, 'categories' => $this->posts->categories()]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $this->posts->update($request, $post);

        return ResponseHelper::redirect('admin.posts.index', 'Post saved.');
    }

    /**
     * The article as visitors will see it, before it is published.
     */
    public function preview(Post $post, ContentService $content): View
    {
        return view('public.blog.show', ['post' => $post, 'more' => $content->morePosts($post), 'preview' => true]);
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->posts->delete($post);

        return ResponseHelper::redirect('admin.posts.index', 'Post deleted.');
    }
}

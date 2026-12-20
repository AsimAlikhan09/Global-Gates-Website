<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\ContentService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(private ContentService $content) {}

    public function index(Request $request): View
    {
        return view('public.blog.index', [
            'posts' => $this->content->posts(9, $request->query('category')),
            'categories' => $this->content->postCategories(),
        ]);
    }

    public function show(string $slug): View
    {
        $post = $this->content->post($slug);

        return view('public.blog.show', [
            'post' => $post,
            'more' => $this->content->morePosts($post),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\ContentService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private ContentService $content) {}

    public function __invoke(): View
    {
        return view('public.home', [
            'faqs' => $this->content->generalFaqs(),
            'posts' => $this->content->posts(3),
        ]);
    }
}

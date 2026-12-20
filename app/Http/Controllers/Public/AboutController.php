<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\ContentService;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __construct(private ContentService $content) {}

    public function __invoke(): View
    {
        return view('public.about', [
            'team' => $this->content->team(),
            'faqs' => $this->content->faqs(),
        ]);
    }
}

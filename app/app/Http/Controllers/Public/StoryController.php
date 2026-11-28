<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\ContentService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoryController extends Controller
{
    public function __construct(private ContentService $content) {}

    public function __invoke(Request $request): View
    {
        return view('public.stories.index', [
            'stories' => $this->content->stories((int) $request->integer('per_page', 9)),
        ]);
    }
}

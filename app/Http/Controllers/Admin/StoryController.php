<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\DataTables\StoryDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoryRequest;
use App\Models\Story;
use App\Services\StoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoryController extends Controller
{
    public function __construct(private StoryService $stories) {}

    public function index(StoryDataTable $table): View
    {
        return view('admin.stories.index', ['headers' => $table->headers()]);
    }

    public function datatable(Request $request, StoryDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function create(): View
    {
        return view('admin.stories.create', $this->stories->formOptions());
    }

    public function store(StoryRequest $request): RedirectResponse
    {
        $this->stories->create($request);

        return ResponseHelper::redirect('admin.stories.index', 'Story saved.');
    }

    public function edit(Story $story): View
    {
        return view('admin.stories.edit', ['story' => $story] + $this->stories->formOptions());
    }

    public function update(StoryRequest $request, Story $story): RedirectResponse
    {
        $this->stories->update($request, $story);

        return ResponseHelper::redirect('admin.stories.index', 'Story updated.');
    }

    public function destroy(Story $story): RedirectResponse
    {
        $this->stories->delete($story);

        return ResponseHelper::redirect('admin.stories.index', 'Story deleted.');
    }
}

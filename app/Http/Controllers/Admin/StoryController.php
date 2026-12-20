<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\StoryDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStoryRequest;
use App\Http\Requests\Admin\UpdateStoryRequest;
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

    public function store(StoreStoryRequest $request): RedirectResponse
    {
        $this->stories->create($request);

        return redirect()->route('admin.stories.index')->with('status', 'Story saved.');
    }

    public function edit(Story $story): View
    {
        return view('admin.stories.edit', ['story' => $story] + $this->stories->formOptions());
    }

    public function update(UpdateStoryRequest $request, Story $story): RedirectResponse
    {
        $this->stories->update($request, $story);

        return redirect()->route('admin.stories.index')->with('status', 'Story updated.');
    }

    public function destroy(Story $story): RedirectResponse
    {
        $this->stories->delete($story);

        return redirect()->route('admin.stories.index')->with('status', 'Story deleted.');
    }
}

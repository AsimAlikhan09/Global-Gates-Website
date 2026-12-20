<?php

namespace App\Services;

use App\Http\Requests\Admin\StoreStoryRequest;
use App\Http\Requests\Admin\UpdateStoryRequest;
use App\Models\Country;
use App\Models\Program;
use App\Models\Story;
use App\Support\ContentCache;

class StoryService
{
    /**
     * Select options for the create/edit form.
     *
     * @return array<string, mixed>
     */
    public function formOptions(): array
    {
        return [
            'programs' => Program::query()->select(['id', 'name'])->orderBy('name')->get(),
            'countries' => Country::query()->select(['id', 'name'])->orderBy('name')->get(),
        ];
    }

    public function create(StoreStoryRequest $request): Story
    {
        ContentCache::flush();

        return Story::query()->create($request->validated());
    }

    public function update(UpdateStoryRequest $request, Story $story): Story
    {
        $story->update($request->validated());
        ContentCache::flush();

        return $story;
    }

    public function delete(Story $story): void
    {
        $story->delete();
        ContentCache::flush();
    }
}

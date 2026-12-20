<?php

namespace App\Services;

use App\Http\Requests\Admin\StoryRequest;
use App\Models\Country;
use App\Models\Program;
use App\Models\Story;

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

    public function create(StoryRequest $request): Story
    {
        return Story::query()->create($request->validated());
    }

    public function update(StoryRequest $request, Story $story): Story
    {
        $story->update($request->validated());
        return $story;
    }

    public function delete(Story $story): void
    {
        $story->delete();
    }
}

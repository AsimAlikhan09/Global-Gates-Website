<?php

namespace App\Services;

use App\Http\Requests\Admin\StoreFaqRequest;
use App\Http\Requests\Admin\UpdateFaqRequest;
use App\Models\Faq;
use App\Models\Program;
use App\Support\ContentCache;

class FaqService
{
    /**
     * @return array<string, mixed>
     */
    public function formOptions(): array
    {
        return [
            'programs' => Program::query()->select(['id', 'name'])->orderBy('name')->get(),
        ];
    }

    public function create(StoreFaqRequest $request): Faq
    {
        ContentCache::flush();

        return Faq::query()->create($request->validated());
    }

    public function update(UpdateFaqRequest $request, Faq $faq): Faq
    {
        $faq->update($request->validated());
        ContentCache::flush();

        return $faq;
    }

    public function delete(Faq $faq): void
    {
        $faq->delete();
        ContentCache::flush();
    }
}

<?php

namespace App\Services;

use App\Http\Requests\Admin\FaqRequest;
use App\Models\Faq;
use App\Models\Program;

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

    public function create(FaqRequest $request): Faq
    {
        return Faq::query()->create($request->validated());
    }

    public function update(FaqRequest $request, Faq $faq): Faq
    {
        $faq->update($request->validated());
        return $faq;
    }

    public function delete(Faq $faq): void
    {
        $faq->delete();
    }
}

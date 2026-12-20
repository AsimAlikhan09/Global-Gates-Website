<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Support\Str;

trait PreparesContent
{
    /**
     * A clean web address: the typed slug, or one made from the title when left empty.
     */
    protected function slugFrom(string $field): string
    {
        return Str::slug((string) ($this->input('slug') ?: $this->input($field)));
    }

    /**
     * A "one per line" text area as a list, without empty lines.
     *
     * @return array<int, string>
     */
    protected function lines(string $field): array
    {
        return preg_split('/\s*\R\s*/u', trim((string) $this->input($field)), -1, PREG_SPLIT_NO_EMPTY);
    }
}

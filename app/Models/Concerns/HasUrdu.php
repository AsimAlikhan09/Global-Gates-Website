<?php

namespace App\Models\Concerns;

trait HasUrdu
{
    /**
     * A field in the visitor's language, falling back to English while the Urdu text is missing.
     */
    public function tr(string $field): mixed
    {
        return app()->getLocale() === 'ur' && filled($this->{$field.'_ur'})
            ? $this->{$field.'_ur'}
            : $this->{$field};
    }
}

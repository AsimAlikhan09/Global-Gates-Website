<?php

namespace App\Models\Concerns;

use App\Services\ActivityService;
use App\Support\ContentCache;
use Illuminate\Support\Str;

/**
 * Content edited in the admin panel: every change refreshes the website cache
 * after it is stored, and is recorded in the activity log.
 */
trait ManagedContent
{
    protected static function bootManagedContent(): void
    {
        static::created(fn (self $model) => $model->contentChanged('created'));
        static::updated(fn (self $model) => $model->contentChanged('updated'));
        static::deleted(fn (self $model) => $model->contentChanged('deleted'));
    }

    private function contentChanged(string $event): void
    {
        ContentCache::flush();

        if (auth()->check()) {
            app(ActivityService::class)->log(Str::snake(class_basename($this)).'.'.$event, $this, [
                'name' => $this->name ?? $this->title ?? $this->question ?? null,
            ]);
        }
    }
}

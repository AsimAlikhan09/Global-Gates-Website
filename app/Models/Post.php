<?php

namespace App\Models;

use App\Models\Concerns\ManagedContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory, ManagedContent;

    protected $fillable = ['title', 'slug', 'category', 'excerpt', 'cover', 'body', 'published_at', 'meta', 'meta_title', 'meta_description'];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'meta' => 'array',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function author(): string
    {
        return $this->meta['author'] ?? 'Global Gates Consultant';
    }

    /**
     * Cover photo key. Set meta.scene to choose one; otherwise articles rotate through the set.
     */
    public function scene(): string
    {
        return $this->meta['scene'] ?? ['pk', 'nz', 'au', 'us', 'ie'][$this->id % 5];
    }
}

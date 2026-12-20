<?php

namespace App\Models;

use App\Models\Concerns\ManagedContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Story extends Model
{
    use HasFactory, ManagedContent;

    protected $fillable = [
        'name', 'program_id', 'country_id', 'summary', 'proof_media',
        'consent_at', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'consent_at' => 'datetime',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('stories.is_published', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('stories.sort_order')->orderBy('stories.name');
    }
}

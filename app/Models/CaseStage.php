<?php

namespace App\Models;

use App\Models\Concerns\ManagedContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CaseStage extends Model
{
    use ManagedContent;

    protected $fillable = ['program_id', 'name', 'client_message', 'sort_order'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function cases(): HasMany
    {
        return $this->hasMany(CaseFile::class, 'stage_id');
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order');
    }
}

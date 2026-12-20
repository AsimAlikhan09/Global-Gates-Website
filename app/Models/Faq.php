<?php

namespace App\Models;

use App\Models\Concerns\ManagedContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Faq extends Model
{
    use HasFactory, ManagedContent;

    protected $fillable = ['program_id', 'question', 'answer', 'sort_order'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('faqs.sort_order')->orderBy('faqs.question');
    }
}

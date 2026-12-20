<?php

namespace App\Models;

use App\Enums\LeadBand;
use App\Enums\LeadStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'phone', 'email', 'program_id', 'form_version', 'score', 'band', 'answers',
        'status', 'source', 'assigned_to', 'utm_source', 'utm_medium', 'utm_campaign',
    ];

    protected function casts(): array
    {
        return [
            'answers' => 'array',
            'band' => LeadBand::class,
            'status' => LeadStatus::class,
            'score' => 'integer',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(LeadNote::class)->latest();
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class)->latest('slot_at');
    }

    public function caseFile(): HasOne
    {
        return $this->hasOne(CaseFile::class);
    }

    public function scopeStatus(Builder $query, string $status): void
    {
        $query->where('leads.status', $status);
    }
}

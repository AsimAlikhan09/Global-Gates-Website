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
        'name', 'phone', 'email', 'program_id', 'service_id', 'package_id', 'form_version', 'score', 'band', 'answers',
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

    /**
     * The last ten digits of a phone number, whatever way it was typed.
     */
    public static function phoneKey(string $phone): string
    {
        return substr(preg_replace('/\D/', '', $phone), -10);
    }

    protected static function booted(): void
    {
        static::saving(fn (self $lead) => $lead->phone_key = self::phoneKey((string) $lead->phone));
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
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

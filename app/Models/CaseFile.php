<?php

namespace App\Models;

use App\Enums\CaseStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CaseFile extends Model
{
    use SoftDeletes;

    protected $table = 'cases';

    protected $fillable = ['lead_id', 'program_id', 'case_code', 'stage_id', 'status'];

    protected function casts(): array
    {
        return ['status' => CaseStatus::class];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(CaseStage::class, 'stage_id');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(CaseUpdate::class, 'case_id')->latest();
    }

    public function otps(): HasMany
    {
        return $this->hasMany(CaseOtp::class, 'case_id');
    }
}

<?php

namespace App\Models;

use App\Enums\ConsultationMode;
use App\Enums\ConsultationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Consultation extends Model
{
    protected $fillable = ['lead_id', 'slot_at', 'mode', 'status', 'notes'];

    protected function casts(): array
    {
        return [
            'slot_at' => 'datetime',
            'mode' => ConsultationMode::class,
            'status' => ConsultationStatus::class,
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}

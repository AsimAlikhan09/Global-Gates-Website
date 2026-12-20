<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseUpdate extends Model
{
    protected $fillable = ['case_id', 'stage_id', 'message'];

    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class, 'case_id');
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(CaseStage::class, 'stage_id');
    }
}

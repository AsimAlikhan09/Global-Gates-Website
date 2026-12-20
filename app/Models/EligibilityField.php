<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EligibilityField extends Model
{
    protected $fillable = ['form_id', 'key', 'label', 'type', 'options', 'rules', 'weight', 'depends_on', 'sort_order'];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'rules' => 'array',
            'weight' => 'integer',
        ];
    }

    public function form(): BelongsTo
    {
        return $this->belongsTo(EligibilityForm::class, 'form_id');
    }
}

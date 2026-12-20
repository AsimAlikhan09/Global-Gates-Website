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

    /**
     * English comes from the office's own wording; Urdu from the translation when there is one.
     */
    public function question(): string
    {
        return app()->getLocale() === 'en' ? $this->label : (trans('site.fields')[$this->key] ?? $this->label);
    }

    /**
     * Whether this answer earns the question's points.
     */
    public function accepts(?string $answer): bool
    {
        return $answer !== null && collect($this->rules['qualifying'] ?? [])->containsStrict($answer);
    }
}

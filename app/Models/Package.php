<?php

namespace App\Models;

use App\Models\Concerns\HasUrdu;
use App\Models\Concerns\ManagedContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    use HasUrdu, ManagedContent;

    public const CURRENCIES = ['PKR', 'USD', 'AUD', 'NZD', 'EUR'];

    protected $fillable = [
        'service_id', 'name', 'name_ur', 'summary', 'summary_ur', 'features', 'features_ur', 'price', 'currency',
        'duration', 'duration_ur', 'is_featured', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'features_ur' => 'array',
            'price' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    /**
     * "PKR 45,000", or null when the price is given on request.
     */
    public function priceLabel(): ?string
    {
        return $this->price === null ? null : $this->currency.' '.number_format((float) $this->price, fmod((float) $this->price, 1) ? 2 : 0);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('packages.is_active', true);
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasUrdu;
use App\Models\Concerns\ManagedContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasUrdu, ManagedContent;

    /** Icons offered in the admin form; each exists in components/icon.blade.php. */
    public const ICONS = ['map', 'graduation', 'briefcase', 'passport', 'plane', 'globe', 'users', 'doc', 'building', 'stamp', 'shield', 'star'];

    protected $fillable = [
        'name', 'name_ur', 'slug', 'icon', 'scene', 'summary', 'summary_ur', 'body', 'body_ur',
        'highlights', 'highlights_ur', 'meta_title', 'meta_description', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['highlights' => 'array', 'highlights_ur' => 'array', 'is_active' => 'boolean'];
    }

    public function packages(): HasMany
    {
        return $this->hasMany(Package::class)->orderBy('packages.sort_order')->orderBy('packages.id');
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class)->orderBy('programs.sort_order');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('services.is_active', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('services.sort_order')->orderBy('services.name');
    }
}

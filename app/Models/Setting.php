<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * Sensible placeholders so the site renders before any settings are saved.
     *
     * @var array<string, string>
     */
    public const DEFAULTS = [
        'company_name' => 'Global Gates Consultant',
        'license_number' => 'LICENSE-NO-PLACEHOLDER',
        'phone' => '+92 300 0000000',
        'whatsapp' => '92300000000',
        'email' => 'hello@globalgates.example',
        'address' => 'Lahore, Pakistan',
    ];
}

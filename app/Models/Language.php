<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Language extends Model
{
    protected $fillable = [
        'locale',
        'name',
        'native_name',
        'flag',
        'direction',
        'is_active',
        'is_default',
        'is_system',
        'sort_order',
        'installed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_default' => 'boolean',
            'is_system' => 'boolean',
            'sort_order' => 'integer',
            'installed_at' => 'datetime',
        ];
    }

    /**
     * Một ngôn ngữ có nhiều bản dịch.
     */
    public function translations(): HasMany
    {
        return $this->hasMany(Translation::class);
    }
}

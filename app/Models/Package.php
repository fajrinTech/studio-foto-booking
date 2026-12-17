<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    public const CATEGORIES = [
        'Prewedding',
        'Wedding',
        'Wisuda',
        'Keluarga',
        'Produk',
        'Event',
        'Lainnya',
    ];

    protected $fillable = [
        'name',
        'category',
        'price',
        'duration_hours',
        'description',
        'photo',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'duration_hours' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function photographers(): BelongsToMany
    {
        return $this->belongsToMany(Photographer::class, 'photographer_package')->withTimestamps();
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}

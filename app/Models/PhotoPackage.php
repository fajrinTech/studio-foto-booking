<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhotoPackage extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'category', 'description', 'price', 'duration_minutes', 'is_active'];

    protected function casts(): array
    {
        return ['price' => 'integer', 'duration_minutes' => 'integer', 'is_active' => 'boolean'];
    }
}

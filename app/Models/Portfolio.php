<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Portfolio extends Model
{
    use HasFactory;

    public const CATEGORIES = ['Wedding', 'Graduation', 'Prewedding', 'Product', 'Family', 'Portrait'];

    protected $fillable = [
        'title', 'category', 'description', 'image_path', 'photographer_id', 'is_featured',
    ];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean'];
    }

    public function photographer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'photographer_id');
    }

    public function imageUrl(): string
    {
        return str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')
            ? $this->image_path
            : asset('storage/'.$this->image_path);
    }
}

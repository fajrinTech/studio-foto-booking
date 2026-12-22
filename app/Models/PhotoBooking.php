<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhotoBooking extends Model
{
    use HasFactory;

    public const STATUSES = ['Menunggu', 'Dijadwalkan', 'Sedang Pemotretan', 'Editing', 'Selesai'];

    protected $fillable = [
        'customer_name', 'customer_email', 'package_name', 'photographer_name', 'total_price', 'payment_status', 'payment_note', 'customer_note', 'shoot_at', 'location', 'status',
        'result_url', 'result_file', 'result_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'shoot_at' => 'datetime',
            'result_sent_at' => 'datetime',
            'total_price' => 'integer',
        ];
    }
}

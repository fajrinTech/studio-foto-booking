<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const TYPE_DP = 'dp';

    public const TYPE_FINAL = 'pelunasan';

    public const STATUS_PENDING = 'menunggu';

    public const STATUS_APPROVED = 'diterima';

    public const STATUS_REJECTED = 'ditolak';

    public const TYPE_LABELS = [
        self::TYPE_DP => 'DP (30%)',
        self::TYPE_FINAL => 'Pelunasan',
    ];

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'Menunggu Verifikasi',
        self::STATUS_APPROVED => 'Diterima',
        self::STATUS_REJECTED => 'Ditolak',
    ];

    protected $fillable = [
        'booking_id',
        'type',
        'amount',
        'proof_path',
        'status',
        'rejection_reason',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function typeLabel(): string
    {
        return self::TYPE_LABELS[$this->type] ?? $this->type;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-amber-100 text-amber-900 border-amber-300',
            self::STATUS_APPROVED => 'bg-emerald-100 text-emerald-900 border-emerald-300',
            self::STATUS_REJECTED => 'bg-red-100 text-red-900 border-red-300',
            default => 'bg-stone-100 text-stone-800 border-stone-300',
        };
    }
}

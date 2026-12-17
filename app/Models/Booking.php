<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Booking extends Model
{
    public const DP_PERCENT = 30;

    public const OPEN_HOUR = 6;

    public const CLOSE_HOUR = 22;

    public const STATUS_PENDING_PAYMENT = 'menunggu_pembayaran';

    public const STATUS_CONFIRMED = 'dikonfirmasi';

    public const STATUS_SHOT_DONE = 'selesai_pemotretan';

    public const STATUS_DELIVERED = 'hasil_dikirim';

    public const STATUS_COMPLETED = 'selesai';

    public const STATUS_CANCELLED = 'dibatalkan';

    public const STATUS_LABELS = [
        self::STATUS_PENDING_PAYMENT => 'Menunggu Pembayaran',
        self::STATUS_CONFIRMED => 'Dikonfirmasi',
        self::STATUS_SHOT_DONE => 'Selesai Pemotretan',
        self::STATUS_DELIVERED => 'Hasil Dikirim',
        self::STATUS_COMPLETED => 'Selesai',
        self::STATUS_CANCELLED => 'Dibatalkan',
    ];

    public const FLOW_STEPS = [
        self::STATUS_PENDING_PAYMENT,
        self::STATUS_CONFIRMED,
        self::STATUS_SHOT_DONE,
        self::STATUS_DELIVERED,
        self::STATUS_COMPLETED,
    ];

    public const ALLOWED_TRANSITIONS = [
        self::STATUS_PENDING_PAYMENT => [self::STATUS_CONFIRMED, self::STATUS_CANCELLED],
        self::STATUS_CONFIRMED => [self::STATUS_SHOT_DONE, self::STATUS_CANCELLED],
        self::STATUS_SHOT_DONE => [self::STATUS_DELIVERED, self::STATUS_CANCELLED],
        self::STATUS_DELIVERED => [self::STATUS_COMPLETED],
        self::STATUS_COMPLETED => [],
        self::STATUS_CANCELLED => [],
    ];

    protected $fillable = [
        'booking_code',
        'user_id',
        'package_id',
        'photographer_id',
        'shoot_date',
        'start_time',
        'end_time',
        'location',
        'notes',
        'total_price',
        'dp_amount',
        'status',
        'result_link',
        'result_file',
    ];

    protected function casts(): array
    {
        return [
            'shoot_date' => 'date',
            'total_price' => 'integer',
            'dp_amount' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function photographer(): BelongsTo
    {
        return $this->belongsTo(Photographer::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public static function calculateDp(int $totalPrice): int
    {
        return (int) round($totalPrice * self::DP_PERCENT / 100);
    }

    public static function generateCode(): string
    {
        do {
            $code = 'BK-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
        } while (self::where('booking_code', $code)->exists());

        return $code;
    }

    public static function hasScheduleConflict(
        int $photographerId,
        string $shootDate,
        string $startTime,
        string $endTime,
        ?int $ignoreBookingId = null,
    ): bool {
        return self::query()
            ->where('photographer_id', $photographerId)
            ->whereDate('shoot_date', $shootDate)
            ->where('status', '!=', self::STATUS_CANCELLED)
            ->when($ignoreBookingId, fn ($q) => $q->whereKeyNot($ignoreBookingId))
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();
    }

    /**
     * @return list<string>
     */
    public function allowedNextStatuses(): array
    {
        return self::ALLOWED_TRANSITIONS[$this->status] ?? [];
    }

    public function canTransitionTo(string $targetStatus): bool
    {
        return in_array($targetStatus, $this->allowedNextStatuses(), true);
    }

    public function verifiedPaidAmount(): int
    {
        if ($this->relationLoaded('payments')) {
            return (int) $this->payments->where('status', Payment::STATUS_APPROVED)->sum('amount');
        }

        return (int) $this->payments()->where('status', Payment::STATUS_APPROVED)->sum('amount');
    }

    public function remainingAmount(): int
    {
        return max(0, $this->total_price - $this->verifiedPaidAmount());
    }

    public function canBeCancelledByCustomer(): bool
    {
        return $this->status === self::STATUS_PENDING_PAYMENT && $this->verifiedPaidAmount() === 0;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_PAYMENT => 'bg-amber-100 text-amber-900 border-amber-300',
            self::STATUS_CONFIRMED, self::STATUS_COMPLETED => 'bg-emerald-100 text-emerald-900 border-emerald-300',
            self::STATUS_SHOT_DONE, self::STATUS_DELIVERED => 'bg-sky-100 text-sky-900 border-sky-300',
            self::STATUS_CANCELLED => 'bg-red-100 text-red-900 border-red-300',
            default => 'bg-stone-100 text-stone-800 border-stone-300',
        };
    }

    public function formattedTimeRange(): string
    {
        return substr((string) $this->start_time, 0, 5).' - '.substr((string) $this->end_time, 0, 5);
    }
}

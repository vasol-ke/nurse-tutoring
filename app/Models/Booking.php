<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Booking extends Model
{
    public const STATUS_PENDING_PAYMENT = 'pending_payment';
    public const STATUS_PAID = 'paid';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_REFUNDED = 'refunded';

    public const STATUSES = [
        self::STATUS_PENDING_PAYMENT => 'Awaiting payment',
        self::STATUS_PAID => 'Paid',
        self::STATUS_CONFIRMED => 'Confirmed',
        self::STATUS_COMPLETED => 'Completed',
        self::STATUS_CANCELLED => 'Cancelled',
        self::STATUS_REFUNDED => 'Refunded',
    ];

    /** Statuses that hold a tutor's time in a slot. */
    public const ACTIVE_STATUSES = [
        self::STATUS_PENDING_PAYMENT,
        self::STATUS_PAID,
        self::STATUS_CONFIRMED,
    ];

    protected $fillable = [
        'user_id', 'service_id', 'tutor_id', 'session_type', 'hours', 'scheduled_at', 'timezone',
        'topic', 'notes', 'rate_cents', 'amount_cents', 'currency', 'status',
        'stripe_checkout_session_id', 'stripe_payment_intent_id', 'paid_at',
        'meeting_link', 'admin_notes', 'integrity_agreed_at',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'paid_at' => 'datetime',
            'integrity_agreed_at' => 'datetime',
            'hours' => 'integer',
            'rate_cents' => 'integer',
            'amount_cents' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            $booking->reference ??= static::newReference();
        });
    }

    public static function newReference(): string
    {
        do {
            $reference = 'EW-'.Str::upper(Str::random(8));
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function canBeReviewed(): bool
    {
        return $this->status === self::STATUS_COMPLETED && ! $this->review()->exists();
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function sessionTypeLabel(): string
    {
        return config("everwell.session_types.{$this->session_type}", $this->session_type);
    }

    /** Session start shown in the client's chosen time zone. */
    public function localStart(): Carbon
    {
        return $this->scheduled_at->copy()->setTimezone($this->timezone);
    }

    public function isPaid(): bool
    {
        return $this->paid_at !== null;
    }

    public function markPaid(?string $paymentIntentId = null): bool
    {
        // A late payment on a booking that timed out still counts as paid, so
        // the team sees it and can honour or refund it.
        if ($this->paid_at !== null
            || ! in_array($this->status, [self::STATUS_PENDING_PAYMENT, self::STATUS_CANCELLED], true)) {
            return false;
        }

        $this->forceFill([
            'status' => self::STATUS_PAID,
            'paid_at' => now(),
            'stripe_payment_intent_id' => $paymentIntentId ?? $this->stripe_payment_intent_id,
        ])->save();

        return true;
    }
}

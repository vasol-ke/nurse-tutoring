<?php

namespace App\Models;

use App\Services\Payments\Payable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class DocumentRequest extends Model implements Payable
{
    public const STATUS_PENDING_PAYMENT = 'pending_payment';
    public const STATUS_PAID = 'paid';
    public const STATUS_IN_REVIEW = 'in_review';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_REFUNDED = 'refunded';

    public const STATUSES = [
        self::STATUS_PENDING_PAYMENT => 'Awaiting payment',
        self::STATUS_PAID => 'Paid, in queue',
        self::STATUS_IN_REVIEW => 'Tutor reviewing',
        self::STATUS_DELIVERED => 'Feedback delivered',
        self::STATUS_CANCELLED => 'Cancelled',
        self::STATUS_REFUNDED => 'Refunded',
    ];

    protected $fillable = [
        'user_id', 'service_id', 'tutor_id', 'support_type', 'turnaround', 'title', 'course',
        'citation_style', 'word_count', 'questions', 'due_date', 'amount_cents', 'currency',
        'status', 'stripe_checkout_session_id', 'stripe_payment_intent_id', 'paid_at',
        'due_back_at', 'delivered_at', 'feedback_summary', 'admin_notes', 'integrity_agreed_at',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'due_back_at' => 'datetime',
            'delivered_at' => 'datetime',
            'integrity_agreed_at' => 'datetime',
            'due_date' => 'date',
            'word_count' => 'integer',
            'amount_cents' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (DocumentRequest $request) {
            if (! $request->reference) {
                do {
                    $ref = 'WR-'.Str::upper(Str::random(8));
                } while (static::where('reference', $ref)->exists());
                $request->reference = $ref;
            }
        });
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

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'attachable')->latest();
    }

    public function clientDocuments(): MorphMany
    {
        return $this->documents()->whereIn('role', ['draft', 'brief']);
    }

    public function feedbackDocuments(): MorphMany
    {
        return $this->documents()->where('role', 'feedback');
    }

    public function typeLabel(): string
    {
        return config("everwell.support_types.{$this->support_type}.label", $this->support_type);
    }

    public function turnaroundLabel(): string
    {
        return config("everwell.turnarounds.{$this->turnaround}.label", $this->turnaround);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /** Status CSS class shared with bookings. */
    public function statusClass(): string
    {
        return match ($this->status) {
            self::STATUS_IN_REVIEW => 'paid',
            self::STATUS_DELIVERED => 'completed',
            default => $this->status,
        };
    }

    public function isPaid(): bool
    {
        return $this->paid_at !== null;
    }

    public function markPaid(?string $paymentIntentId = null): bool
    {
        if ($this->paid_at !== null
            || ! in_array($this->status, [self::STATUS_PENDING_PAYMENT, self::STATUS_CANCELLED], true)) {
            return false;
        }

        $hours = (int) config("everwell.turnarounds.{$this->turnaround}.hours", 120);

        $this->forceFill([
            'status' => self::STATUS_PAID,
            'paid_at' => now(),
            'due_back_at' => now()->addHours($hours),
            'stripe_payment_intent_id' => $paymentIntentId ?? $this->stripe_payment_intent_id,
        ])->save();

        return true;
    }

    public function checkoutReference(): string
    {
        return $this->reference;
    }

    public function checkoutKind(): string
    {
        return 'document';
    }

    public function checkoutEmail(): string
    {
        return $this->user->email;
    }

    public function checkoutCurrency(): string
    {
        return $this->currency;
    }

    public function checkoutLineItem(): array
    {
        $words = $this->word_count ? ' · '.number_format($this->word_count).' words' : '';

        return [
            'name' => $this->typeLabel(),
            'description' => $this->turnaroundLabel().$words.' · feedback and guidance only',
            'unit_amount' => $this->amount_cents,
            'quantity' => 1,
        ];
    }

    public function checkoutSuccessUrl(): string
    {
        return route('requests.success', $this);
    }

    public function checkoutCancelUrl(): string
    {
        return route('requests.show', $this).'?cancelled=1';
    }
}

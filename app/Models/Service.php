<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'category_id', 'code', 'name', 'slug', 'description',
        'tier', 'hourly_rate_cents', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'hourly_rate_cents' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_published', true);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** The hourly rate clients pay, in cents: the service override or its tier rate. */
    public function effectiveRateCents(): int
    {
        return $this->hourly_rate_cents
            ?? (int) config("everwell.tiers.{$this->tier}.rate_cents", 0);
    }

    public function tierLabel(): string
    {
        return config("everwell.tiers.{$this->tier}.label", ucfirst($this->tier));
    }
}

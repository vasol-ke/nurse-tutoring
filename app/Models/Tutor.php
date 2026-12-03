<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Tutor extends Model
{
    protected $fillable = [
        'name', 'slug', 'credentials', 'headline', 'bio', 'years_experience',
        'specialties', 'photo_url', 'license_verified', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'license_verified' => 'boolean',
            'is_active' => 'boolean',
            'years_experience' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Tutor $tutor) {
            if (blank($tutor->slug)) {
                $base = Str::slug($tutor->name) ?: 'tutor';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->whereKeyNot($tutor->id)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $tutor->slug = $slug;
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('name');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_published', true);
    }

    /** @return array<int, string> */
    public function specialtyList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->specialties))));
    }

    public function initials(): string
    {
        return collect(explode(' ', $this->name))->filter()->take(2)
            ->map(fn ($part) => Str::upper(Str::substr($part, 0, 1)))->join('');
    }
}

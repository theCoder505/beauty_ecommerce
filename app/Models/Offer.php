<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Offer extends Model
{
    public const CACHE_KEY = 'active_offers_all';

    protected $fillable = [
        'title',
        'slug',
        'offer_type',
        'badge_text',
        'description',
        'discount_type',
        'discount_value',
        'apply_to',
        'is_active',
        'starts_at',
        'ends_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'is_active'      => 'boolean',
            'starts_at'      => 'datetime',
            'ends_at'        => 'datetime',
            'sort_order'     => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::clearCache());
        static::deleted(fn () => static::clearCache());
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'offer_product')->withTimestamps();
    }

    public function scopeLive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }

    public function isLive(): bool
    {
        if (! $this->is_active) {
            return false;
        }
        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }
        if ($this->ends_at && $this->ends_at->isPast()) {
            return false;
        }

        return true;
    }

    public function isUpcoming(): bool
    {
        return $this->is_active && $this->starts_at && $this->starts_at->isFuture();
    }

    public function isExpired(): bool
    {
        return $this->ends_at && $this->ends_at->isPast();
    }

    public function appliesToProduct(int $productId): bool
    {
        if ($this->apply_to === 'all') {
            return true;
        }

        if ($this->relationLoaded('products')) {
            return $this->products->contains('id', $productId);
        }

        return $this->products()->where('products.id', $productId)->exists();
    }

    public function calculateDiscountedPrice(float $regularPrice): ?float
    {
        $val = (float) ($this->discount_value ?? 0);
        if ($val <= 0) {
            return null;
        }

        return match ($this->discount_type) {
            'percentage' => max(0.0, round($regularPrice * (1 - min(100.0, $val) / 100), 2)),
            'fixed'      => max(0.0, round($regularPrice - $val, 2)),
            default      => null,
        };
    }

    public function getDisplayBadgeAttribute(): string
    {
        if (! empty($this->badge_text)) {
            return $this->badge_text;
        }

        $val = (float) ($this->discount_value ?? 0);
        if ($this->discount_type === 'percentage' && $val > 0) {
            return rtrim(rtrim((string) $val, '0'), '.') . '% OFF';
        }
        if ($this->discount_type === 'fixed' && $val > 0) {
            $currency = app(\App\Services\SettingService::class)->get('currency_symbol', '৳');
            return $currency . number_format($val) . ' OFF';
        }

        return $this->offer_type === 'special' ? 'Special Offer' : 'Offer';
    }

    /**
     * Get all currently live offers (cached active offers filtered by live timestamps).
     */
    public static function liveOffersCached(): Collection
    {
        try {
            if (! Schema::hasTable('offers')) {
                return collect();
            }

            $active = Cache::remember(self::CACHE_KEY, 60, function () {
                return static::where('is_active', true)
                    ->with(['products:id'])
                    ->orderBy('sort_order')
                    ->orderByDesc('id')
                    ->get();
            });

            return $active->filter(fn (self $offer) => $offer->isLive())->values();
        } catch (\Throwable) {
            return collect();
        }
    }

    public static function liveOffersForProduct(int $productId): Collection
    {
        return static::liveOffersCached()
            ->filter(fn (self $offer) => $offer->appliesToProduct($productId))
            ->values();
    }
}

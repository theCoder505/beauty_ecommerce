<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Product;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analyticsService,
    ) {}

    public function index(Request $request): View
    {
        $this->analyticsService->trackVisit();

        $liveOffers = Offer::liveOffersCached();
        $selectedSlug = $request->query('offer');
        $filterType = $request->query('type', 'all');
        $selectedOffer = $selectedSlug ? $liveOffers->firstWhere('slug', $selectedSlug) : null;

        $query = Product::where('is_active', true)
            ->with(['category', 'images'])
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews')
            ->withCount('orderItems');

        if ($selectedOffer) {
            if ($selectedOffer->apply_to !== 'all') {
                $ids = $selectedOffer->products->pluck('id')->all();
                $query->whereIn('id', $ids ?: [0]);
            }
        } elseif ($filterType === 'special') {
            $specialOffers = $liveOffers->where('offer_type', 'special');
            $hasAllSpecial = $specialOffers->contains('apply_to', 'all');

            if (! $hasAllSpecial) {
                $specialIds = $specialOffers->flatMap(fn ($o) => $o->products->pluck('id'))->unique()->values()->all();
                $query->whereIn('id', $specialIds ?: [0]);
            }
        } elseif ($filterType === 'discount') {
            $discountOffers = $liveOffers->where('offer_type', 'discount');
            $hasAllDiscount = $discountOffers->contains('apply_to', 'all');

            if (! $hasAllDiscount) {
                $discountIds = $discountOffers->flatMap(fn ($o) => $o->products->pluck('id'))->unique()->values()->all();
                $query->where(function ($q) use ($discountIds) {
                    $q->where(function ($q2) {
                        $q2->whereNotNull('sale_price')->whereColumn('sale_price', '<', 'price');
                    });
                    if (! empty($discountIds)) {
                        $q->orWhereIn('id', $discountIds);
                    }
                });
            }
        } else {
            $hasAllOffer = $liveOffers->contains('apply_to', 'all');

            if (! $hasAllOffer) {
                $offerProductIds = $liveOffers->flatMap(fn ($o) => $o->products->pluck('id'))->unique()->values()->all();
                $query->where(function ($q) use ($offerProductIds) {
                    $q->where(function ($q2) {
                        $q2->whereNotNull('sale_price')->whereColumn('sale_price', '<', 'price');
                    });
                    if (! empty($offerProductIds)) {
                        $q->orWhereIn('id', $offerProductIds);
                    }
                });
            }
        }

        $sort = $request->query('sort', 'newest');
        match ($sort) {
            'price_asc'  => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
            'popular'    => $query->orderByDesc('order_items_count'),
            default      => $query->latest(),
        };

        $products = $query->paginate(16)->withQueryString();

        return view('users.pages.offers', compact(
            'products',
            'liveOffers',
            'selectedOffer',
            'filterType',
            'sort',
        ));
    }
}

@extends('users.layouts.app')

@php
    $currency = app(\App\Services\SettingService::class)->get('currency_symbol', '৳');
    $siteName = app(\App\Services\SettingService::class)->get('site_name', config('app.name'));
@endphp


@section('content')
    <style>
        .navigation nav .sm\:hidden {
            display: flex;
        }

        .navigation nav .sm\:hidden .cursor-not-allowed {
            opacity: 0.5;
        }
    </style>


    {{-- Page Banner --}}
    <section class="relative overflow-hidden text-white py-12 sm:py-16"
        style="background: linear-gradient(105deg, #fa7e8c 0%, #ee4680 30%, #e1276f 60%, #7d0b48 100%);">
        <div class="absolute inset-0 pointer-events-none select-none overflow-hidden">
            <div class="absolute -top-20 -right-16 w-72 h-72 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-20 left-1/4 w-64 h-64 rounded-full bg-pink-300/15 blur-3xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div
                class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-white text-xs font-semibold tracking-wide mb-3">
                <span>✦</span>
                <span>Exclusive Deals &amp; Promotions</span>
            </div>
            <h1 class="font-serif text-3xl sm:text-5xl font-extrabold tracking-tight text-white">
                {{ $selectedOffer ? $selectedOffer->title : 'Offers & Special Deals' }}
            </h1>
            <p class="text-pink-50/90 text-sm sm:text-base max-w-2xl mx-auto mt-3 leading-relaxed">
                @if ($selectedOffer && $selectedOffer->description)
                    {{ $selectedOffer->description }}
                @else
                    Discover discounted favorites and limited-time special offers curated for your beauty routine.
                @endif
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        {{-- Active Offer Filter Tabs & Sorting --}}
        <div
            class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white dark:bg-gray-800 rounded-2xl p-4 border border-pink-100 dark:border-gray-700 shadow-xs">
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('offers.index') }}"
                    class="px-4 py-2 rounded-full text-xs font-bold transition {{ !$selectedOffer && $filterType === 'all' ? 'bg-[#ff1475] text-white shadow-sm' : 'bg-pink-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-pink-100 dark:hover:bg-gray-600' }}">
                    All Offers
                </a>
                <a href="{{ route('offers.index', ['type' => 'special']) }}"
                    class="px-4 py-2 rounded-full text-xs font-bold transition {{ !$selectedOffer && $filterType === 'special' ? 'bg-[#ff1475] text-white shadow-sm' : 'bg-pink-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-pink-100 dark:hover:bg-gray-600' }}">
                    ✦ Special Offers
                </a>
                <a href="{{ route('offers.index', ['type' => 'discount']) }}"
                    class="px-4 py-2 rounded-full text-xs font-bold transition {{ !$selectedOffer && $filterType === 'discount' ? 'bg-[#ff1475] text-white shadow-sm' : 'bg-pink-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-pink-100 dark:hover:bg-gray-600' }}">
                    🏷️ Discounts
                </a>

                @foreach ($liveOffers as $offer)
                    <a href="{{ route('offers.index', ['offer' => $offer->slug]) }}"
                        class="px-4 py-2 rounded-full text-xs font-bold transition inline-flex items-center gap-1.5 {{ $selectedOffer && $selectedOffer->id === $offer->id ? 'bg-[#e1276f] text-white shadow-sm' : 'bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200 border border-pink-200 dark:border-gray-600 hover:border-[#e1276f] hover:text-[#e1276f]' }}">
                        <span>{{ $offer->title }}</span>
                        <span
                            class="text-[10px] px-1.5 py-0.5 rounded-full {{ $selectedOffer && $selectedOffer->id === $offer->id ? 'bg-white/25 text-white' : 'bg-pink-100 dark:bg-pink-950 text-[#e1276f] dark:text-pink-300' }}">
                            {{ $offer->display_badge }}
                        </span>
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('offers.index') }}" class="flex items-center gap-2 shrink-0">
                @if ($selectedOffer)
                    <input type="hidden" name="offer" value="{{ $selectedOffer->slug }}">
                @elseif ($filterType !== 'all')
                    <input type="hidden" name="type" value="{{ $filterType }}">
                @endif
                <label for="offers-sort" class="text-xs font-semibold text-gray-500 dark:text-gray-400">Sort:</label>
                <select id="offers-sort" name="sort" onchange="this.form.submit()"
                    class="px-3 py-2 rounded-xl border border-pink-100 dark:border-gray-700 bg-white dark:bg-gray-900 text-xs font-semibold text-gray-700 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-[#e1276f]">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Most Popular</option>
                    <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                </select>
            </form>
        </div>

        {{-- Selected Offer Highlight Bar --}}
        @if ($selectedOffer)
            <div
                class="bg-[#fff5f7] dark:bg-pink-950/20 border border-pink-200 dark:border-pink-900/50 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#ff1475] text-white">
                            {{ $selectedOffer->display_badge }}
                        </span>
                        <h2 class="font-bold text-lg text-gray-900 dark:text-white">{{ $selectedOffer->title }}</h2>
                    </div>
                    @if ($selectedOffer->description)
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">{{ $selectedOffer->description }}</p>
                    @endif
                </div>
                <div class="text-xs text-gray-500 dark:text-gray-400 shrink-0">
                    @if ($selectedOffer->ends_at)
                        <span>Valid until <strong
                                class="text-gray-800 dark:text-gray-200">{{ $selectedOffer->ends_at->format('M j, Y') }}</strong></span>
                    @else
                        <span>Limited time offer</span>
                    @endif
                </div>
            </div>
        @endif

        {{-- Products Grid --}}
        @if ($products->isEmpty())
            <div
                class="bg-white dark:bg-gray-800 rounded-3xl border border-pink-100 dark:border-gray-700 py-20 px-6 text-center shadow-xs">
                <div
                    class="w-16 h-16 rounded-2xl bg-pink-50 dark:bg-pink-950/40 text-[#e1276f] flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                </div>
                <h2 class="font-serif text-xl font-bold text-gray-900 dark:text-white">No offer products available right now
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 max-w-md mx-auto">
                    Check back soon for new discounts and special deals, or explore our full collection in the shop.
                </p>
                <a href="{{ route('shop.index') }}"
                    class="mt-6 inline-flex items-center gap-2 bg-[#ff1475] hover:bg-[#e00062] text-white font-bold px-7 py-3 rounded-full text-sm shadow-md transition">
                    <span>Browse All Products</span>
                    <span>&rarr;</span>
                </a>
            </div>
        @else
            <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                <span>Showing <strong class="text-gray-800 dark:text-gray-200">{{ $products->total() }}</strong>
                    {{ Str::plural('offer product', $products->total()) }}</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5">
                @foreach ($products as $product)
                    @include('users.partials.product-card', [
                        'product' => $product,
                        'currency' => $currency,
                    ])
                @endforeach
            </div>

            <div class="">
                @if ($products->hasPages())
                    <div class="mt-8 navigation">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
@endsection

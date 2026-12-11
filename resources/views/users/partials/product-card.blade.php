@php
    $currency = app(\App\Services\SettingService::class)->get('currency_symbol', '৳');
    $isWishlisted = auth()->check() ? app(\App\Services\WishlistService::class)->isWishlisted($product->id) : false;
@endphp
<div data-product-id="{{ $product->id }}" id="product-card-{{ $product->id }}" class="product-card group bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-sm hover:shadow-xl hover:shadow-pink-500/10 border border-pink-100 dark:border-gray-700 transition duration-300 flex flex-col">
    {{-- Image --}}
    <div class="relative overflow-hidden aspect-square bg-[#fff8fa] dark:bg-gray-700 border-b border-pink-50">
        <a href="{{ route('products.show', $product->slug) }}">
            <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}"
                class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
        </a>
        {{-- Sale / Offer badge --}}
        @php $activeOffer = $product->active_offer; @endphp
        @if($product->is_on_sale)
        <span class="absolute top-3 left-3 bg-[#ff1475] text-white text-[10px] font-bold px-2 py-1 rounded-lg shadow-xs">
            -{{ $product->discount_percent }}%
        </span>
        @elseif($activeOffer)
        <span class="absolute top-3 left-3 bg-linear-to-r from-[#ff1475] to-[#b3145c] text-white text-[10px] font-bold px-2 py-1 rounded-lg shadow-xs">
            {{ $activeOffer->display_badge }}
        </span>
        @endif
        @if($activeOffer && $product->is_on_sale && $activeOffer->offer_type === 'special')
        <span class="absolute bottom-3 left-3 bg-white/95 dark:bg-gray-900/95 text-[#e1276f] dark:text-pink-300 text-[10px] font-bold px-2 py-0.5 rounded-lg border border-pink-200 dark:border-pink-800 shadow-xs">
            ✦ {{ $activeOffer->display_badge }}
        </span>
        @endif
        {{-- Featured badge --}}
        @if($product->is_featured)
        <span class="absolute top-3 right-3 bg-[#e1276f] text-white text-[10px] font-bold px-2 py-1 rounded-lg shadow-xs">
            Featured
        </span>
        @endif
        {{-- Wishlist button (AJAX) --}}
        <button
            type="button"
            onclick="event.stopPropagation(); toggleWishlist({{ $product->id }}, this)"
            class="absolute bottom-3 right-3 bg-white/90 dark:bg-gray-800/90 backdrop-blur p-2 rounded-full shadow-md transition duration-200 {{ $isWishlisted ? 'text-[#e1276f] opacity-100' : 'text-gray-400 hover:text-[#e1276f] opacity-90 sm:opacity-0 sm:group-hover:opacity-100' }}"
            title="{{ $isWishlisted ? 'Remove from wishlist' : 'Add to wishlist' }}"
            aria-label="Wishlist">
            <svg class="w-4 h-4 {{ $isWishlisted ? 'fill-current' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
        </button>
    </div>

    {{-- Info --}}
    <div class="p-4 flex flex-col flex-1">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#e1276f] mb-1">{{ $product->category->name ?? '' }}</p>
        <h3 class="font-semibold text-sm text-gray-900 dark:text-gray-100 leading-tight line-clamp-2 mb-2">
            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-[#e1276f] dark:hover:text-pink-400 transition">{{ $product->name }}</a>
        </h3>

        {{-- Description for List View --}}
        @if(!empty($product->description))
        <p class="product-list-desc hidden text-xs text-gray-500 dark:text-gray-400 mb-3 line-clamp-2 leading-relaxed">
            {{ Str::limit(strip_tags($product->description), 160) }}
        </p>
        @endif

        {{-- Rating --}}
        @php $avg = $product->approved_reviews_avg_rating ?? $product->average_rating ?? 0; $count = $product->approved_reviews_count ?? 0; @endphp
        <div class="flex items-center gap-1 mb-2">
            @for($i = 1; $i <= 5; $i++)
            <svg class="w-3.5 h-3.5 {{ $i <= round($avg) ? 'text-amber-400 fill-current' : 'text-amber-400 dark:text-gray-500 fill-none' }} stroke-current" viewBox="0 0 20 20" aria-hidden="true"><path stroke-width="1.25" stroke-linejoin="round" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            @endfor
            <span class="text-[11px] text-gray-400">({{ $count }})</span>
        </div>

        {{-- Price + Cart (AJAX) --}}
        <div class="flex flex-wrap items-center justify-between mt-auto pt-2">
            <div>
                <span class="font-bold text-gray-900 dark:text-pink-400 text-base">{{ $currency }}{{ number_format($product->current_price) }}</span>
                @if($product->is_on_sale)
                <span class="text-xs text-gray-400 font-medium line-through ml-1">{{ $currency }}{{ number_format($product->price) }}</span>
                @endif
            </div>

            @if($product->stock > 0)
            <button
                type="button"
                onclick="addToCartAjax({{ $product->id }}, 1, this)"
                class="bg-[#ff1475] text-white text-xs font-bold px-3 py-1.5 rounded-lg mt-2 hover:bg-[#e00062] transition active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-1 shadow-md shadow-pink-900/10 w-full lg:w-auto justify-center"
                aria-label="Add {{ $product->name }} to cart">
                <span class="hidden lg:block font-bold text-sm leading-none">+</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span class="">Add Cart</span>
            </button>
            @else
            <button
                type="button"
                disabled
                class="bg-gray-200 dark:bg-gray-700 text-gray-400 dark:text-gray-500 text-xs font-semibold px-3 py-1.5 rounded-lg cursor-not-allowed">
                Out of Stock
            </button>
            @endif
        </div>
    </div>
</div>


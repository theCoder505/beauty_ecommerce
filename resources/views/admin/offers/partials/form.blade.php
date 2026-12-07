@php
    $currency = app(\App\Services\SettingService::class)->get('currency_symbol', '৳');
    $selectedIds = collect(old('product_ids', $selectedProductIds ?? []))->map(fn ($id) => (int) $id)->all();
@endphp

{{-- Offer Details Card --}}
<div class="bg-white dark:bg-gray-900 rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-gray-800 shadow-sm space-y-5">
    <h3 class="text-base font-semibold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-3">Offer Details</h3>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">Offer Title *</label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $offer->title ?? '') }}"
                   required
                   placeholder="e.g. Summer Glow Sale, Eid Special Offer"
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">Badge Label</label>
            <input type="text"
                   name="badge_text"
                   value="{{ old('badge_text', $offer->badge_text ?? '') }}"
                   placeholder="e.g. 20% OFF, Special Offer, Buy 1 Get 1"
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-600 focus:outline-none">
            <p class="text-[11px] text-gray-400 mt-1">Optional custom tag shown on offer cards. Auto-generates if blank.</p>
        </div>
    </div>

    {{-- Offer Type --}}
    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">Offer Category *</label>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition text-xs"
                   :class="offerType === 'discount' ? 'border-brand-700 bg-brand-50/40 text-brand-700 dark:bg-brand-900/30 dark:text-brand-300' : 'border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300'">
                <input type="radio" name="offer_type" value="discount" x-model="offerType" class="text-brand-700 focus:ring-brand-600">
                <div>
                    <p class="font-bold">🏷️ Discount Offer</p>
                    <p class="text-[11px] text-gray-400">Regular markdowns, seasonal sales &amp; percentage/fixed discounts</p>
                </div>
            </label>
            <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition text-xs"
                   :class="offerType === 'special' ? 'border-brand-700 bg-brand-50/40 text-brand-700 dark:bg-brand-900/30 dark:text-brand-300' : 'border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300'">
                <input type="radio" name="offer_type" value="special" x-model="offerType" class="text-brand-700 focus:ring-brand-600">
                <div>
                    <p class="font-bold">✦ Special Offer</p>
                    <p class="text-[11px] text-gray-400">Flash deals, special campaigns, bundles, or featured promos</p>
                </div>
            </label>
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">Description</label>
        <textarea name="description"
                  rows="2"
                  placeholder="Optional short note displayed on the Offers page..."
                  class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-600 focus:outline-none">{{ old('description', $offer->description ?? '') }}</textarea>
    </div>

    {{-- Discount Pricing --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2">
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">Discount Method *</label>
            <select name="discount_type" x-model="discountType"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-600 focus:outline-none">
                <option value="percentage">Percentage Discount (%)</option>
                <option value="fixed">Fixed Amount Discount ({{ $currency }})</option>
                <option value="none">Special Highlight Only (Keep existing product price)</option>
            </select>
        </div>

        <div x-show="discountType !== 'none'" x-cloak>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                <span x-text="discountType === 'percentage' ? 'Discount Percentage (%) *' : 'Discount Amount ({{ $currency }}) *'"></span>
            </label>
            <input type="number"
                   name="discount_value"
                   value="{{ old('discount_value', $offer->discount_value ?? '') }}"
                   min="0.01"
                   step="any"
                   :required="discountType !== 'none'"
                   placeholder="e.g. 20 or 150"
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm font-bold text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-600 focus:outline-none">
            <p class="text-[11px] text-gray-400 mt-1">
                Automatically lowers the product's selling price on the Offers page, product page, cart, and checkout.
            </p>
        </div>
    </div>
</div>

{{-- Product Applicability Card --}}
<div class="bg-white dark:bg-gray-900 rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-gray-800 shadow-sm space-y-5">
    <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3">
        <h3 class="text-base font-semibold text-gray-900 dark:text-white">Product Selection</h3>
        <span x-show="applyTo === 'specific'" x-cloak class="text-xs font-semibold text-brand-700 dark:text-brand-300">
            <span x-text="selectedCount"></span> selected
        </span>
    </div>

    <div class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition text-xs font-semibold"
                   :class="applyTo === 'all' ? 'border-brand-700 bg-brand-50/40 text-brand-700 dark:bg-brand-900/30 dark:text-brand-300' : 'border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300'">
                <input type="radio" name="apply_to" value="all" x-model="applyTo" class="text-brand-700 focus:ring-brand-600">
                <div>
                    <p class="font-bold">🌐 All Products</p>
                    <p class="text-[11px] font-normal text-gray-400">Apply this offer to every active product in the store</p>
                </div>
            </label>

            <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition text-xs font-semibold"
                   :class="applyTo === 'specific' ? 'border-brand-700 bg-brand-50/40 text-brand-700 dark:bg-brand-900/30 dark:text-brand-300' : 'border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300'">
                <input type="radio" name="apply_to" value="specific" x-model="applyTo" class="text-brand-700 focus:ring-brand-600">
                <div>
                    <p class="font-bold">🎯 Specific Products Only</p>
                    <p class="text-[11px] font-normal text-gray-400">Select the exact products to feature in this offer</p>
                </div>
            </label>
        </div>

        {{-- Specific Products Multi-Selector --}}
        <div x-show="applyTo === 'specific'" x-cloak class="space-y-3 pt-2">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">
                    Select Offer Products:
                </label>
                <div class="flex items-center gap-2">
                    <button type="button" @click="toggleAllVisible(true)" class="text-xs font-semibold text-brand-700 dark:text-brand-300 hover:underline">
                        Select Visible
                    </button>
                    <span class="text-gray-300">|</span>
                    <button type="button" @click="toggleAllVisible(false)" class="text-xs font-semibold text-gray-500 hover:text-red-500 hover:underline">
                        Clear All
                    </button>
                    <input type="text"
                           x-model="productSearch"
                           placeholder="Filter by name or SKU…"
                           class="px-3 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-xs focus:ring-2 focus:ring-brand-600 focus:outline-none">
                </div>
            </div>

            <div class="max-h-72 overflow-y-auto rounded-xl border border-gray-200 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-800 p-2 bg-gray-50/50 dark:bg-gray-800/20">
                @forelse($products as $p)
                <label class="flex items-center justify-between p-2.5 rounded-lg hover:bg-white dark:hover:bg-gray-800 cursor-pointer transition text-xs offer-product-row"
                       data-search="{{ strtolower($p->name . ' ' . $p->sku) }}"
                       x-show="!productSearch || $el.dataset.search.includes(productSearch.toLowerCase())">
                    <div class="flex items-center gap-3 min-w-0">
                        <input type="checkbox"
                               name="product_ids[]"
                               value="{{ $p->id }}"
                               @change="updateCount()"
                               {{ in_array($p->id, $selectedIds, true) ? 'checked' : '' }}
                               class="rounded text-brand-700 focus:ring-brand-600 offer-product-checkbox">
                        <img src="{{ $p->thumbnail_url }}" alt="{{ $p->name }}" class="w-9 h-9 rounded-lg object-cover border border-gray-200 dark:border-gray-700 shrink-0">
                        <div class="min-w-0">
                            <p class="font-semibold text-gray-900 dark:text-white truncate">{{ $p->name }}</p>
                            <p class="text-[11px] text-gray-400">SKU: {{ $p->sku }}</p>
                        </div>
                    </div>
                    <div class="text-right shrink-0 ml-3">
                        <span class="font-bold text-gray-700 dark:text-gray-300">{{ $currency }}{{ number_format($p->price) }}</span>
                        @if($p->sale_price !== null && $p->sale_price < $p->price)
                            <span class="block text-[10px] text-emerald-600">Sale: {{ $currency }}{{ number_format($p->sale_price) }}</span>
                        @endif
                    </div>
                </label>
                @empty
                <p class="text-xs text-gray-400 p-4 text-center">No active products available.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Schedule & Visibility Card --}}
<div class="bg-white dark:bg-gray-900 rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-gray-800 shadow-sm space-y-5">
    <h3 class="text-base font-semibold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-3">Schedule &amp; Display</h3>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">Starts At (Optional)</label>
            <input type="datetime-local"
                   name="starts_at"
                   value="{{ old('starts_at', isset($offer) && $offer->starts_at ? $offer->starts_at->format('Y-m-d\TH:i') : '') }}"
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">Ends At (Optional)</label>
            <input type="datetime-local"
                   name="ends_at"
                   value="{{ old('ends_at', isset($offer) && $offer->ends_at ? $offer->ends_at->format('Y-m-d\TH:i') : '') }}"
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-600 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">Display Priority Order</label>
            <input type="number"
                   name="sort_order"
                   min="0"
                   value="{{ old('sort_order', $offer->sort_order ?? 0) }}"
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-600 focus:outline-none">
        </div>
    </div>

    <div class="pt-2">
        <label class="inline-flex items-center gap-2.5 cursor-pointer">
            <input type="checkbox" name="is_active" value="1"
                   {{ old('is_active', isset($offer) ? ($offer->is_active ? '1' : '0') : '1') == '1' ? 'checked' : '' }}
                   class="rounded text-brand-700 focus:ring-brand-600">
            <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Active (Show on storefront Offers page)</span>
        </label>
    </div>
</div>

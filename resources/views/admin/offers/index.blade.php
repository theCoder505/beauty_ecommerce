@extends('admin.layouts.app')
@section('title', 'Offers & Special Offers')

@php
    $currency = app(\App\Services\SettingService::class)->get('currency_symbol', '৳');
@endphp

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Offers &amp; Special Offers</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                Create discounts and special offers for specific or all products shown on the storefront Offers page.
            </p>
        </div>
        <div class="flex items-center gap-2.5 self-start sm:self-auto">
            <a href="{{ route('offers.index') }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                <span>View Offers Page</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
            <a href="{{ route('admin.offers.create') }}"
               class="inline-flex items-center gap-2 bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Create Offer</span>
            </a>
        </div>
    </div>

    {{-- Filter & Search Bar --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl p-4 border border-gray-200 dark:border-gray-800 shadow-sm">
        <form method="GET" action="{{ route('admin.offers.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search by offer title, badge, or description…"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-brand-600">
            </div>

            <div>
                <select name="offer_type" class="w-full px-3 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-brand-600">
                    <option value="">All Offer Types</option>
                    <option value="discount" {{ request('offer_type') === 'discount' ? 'selected' : '' }}>Discount Offer</option>
                    <option value="special" {{ request('offer_type') === 'special' ? 'selected' : '' }}>Special Offer</option>
                </select>
            </div>

            <div class="flex gap-2">
                <select name="status" class="flex-1 px-3 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-brand-600">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                </select>

                <button type="submit" class="px-4 py-2.5 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl text-sm font-semibold transition">
                    Filter
                </button>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto p-4">
            <table id="offers-datatable" class="w-full text-left text-sm text-gray-600 dark:text-gray-400">
                <thead class="bg-gray-50/75 dark:bg-gray-800/50 text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
                    <tr>
                        <th class="px-6 py-4">Offer &amp; Badge</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Discount</th>
                        <th class="px-6 py-4">Applies To</th>
                        <th class="px-6 py-4">Schedule</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($offers as $offer)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition">
                        {{-- Title & Badge --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-bold text-gray-900 dark:text-white">{{ $offer->title }}</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $offer->offer_type === 'special' ? 'bg-pink-100 text-pink-700 dark:bg-pink-900/40 dark:text-pink-300' : 'bg-brand-50 text-brand-700 dark:bg-brand-900/30 dark:text-brand-300' }}">
                                    {{ $offer->display_badge }}
                                </span>
                            </div>
                            @if($offer->description)
                            <p class="text-xs text-gray-400 mt-1 max-w-xs truncate">{{ $offer->description }}</p>
                            @endif
                        </td>

                        {{-- Offer Type --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($offer->offer_type === 'special')
                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-pink-700 dark:text-pink-300 bg-pink-50 dark:bg-pink-950/40 px-2.5 py-1 rounded-full">
                                <span>✦ Special Offer</span>
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-700 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-950/40 px-2.5 py-1 rounded-full">
                                <span>🏷️ Discount Offer</span>
                            </span>
                            @endif
                        </td>

                        {{-- Discount --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($offer->discount_type === 'percentage')
                                <span class="font-bold text-gray-900 dark:text-white">{{ rtrim(rtrim($offer->discount_value, '0'), '.') }}% OFF</span>
                            @elseif($offer->discount_type === 'fixed')
                                <span class="font-bold text-gray-900 dark:text-white">{{ $currency }}{{ number_format($offer->discount_value) }} OFF</span>
                            @else
                                <span class="text-xs text-gray-400 italic">Badge / Special Deal</span>
                            @endif
                        </td>

                        {{-- Applies to --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($offer->apply_to === 'all')
                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-2.5 py-1 rounded-full">
                                <span>🌐 All Products</span>
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/40 px-2.5 py-1 rounded-full">
                                <span>🎯 {{ $offer->products_count }} {{ Str::plural('Product', $offer->products_count) }}</span>
                            </span>
                            @endif
                        </td>

                        {{-- Schedule --}}
                        <td class="px-6 py-4 whitespace-nowrap text-xs">
                            @if($offer->isExpired())
                                <span class="text-red-500 font-semibold">Ended ({{ $offer->ends_at->format('M d, Y') }})</span>
                            @elseif($offer->isUpcoming())
                                <span class="text-amber-600 dark:text-amber-400 font-semibold">Starts {{ $offer->starts_at->format('M d, Y') }}</span>
                            @elseif($offer->ends_at)
                                <span class="text-gray-600 dark:text-gray-300">Until {{ $offer->ends_at->format('M d, Y') }}</span>
                            @else
                                <span class="text-gray-400">Always active</span>
                            @endif
                        </td>

                        {{-- Status & Toggle --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <form action="{{ route('admin.offers.toggle', $offer) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold transition {{ $offer->is_active ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400 hover:bg-emerald-200' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400 hover:bg-gray-200' }}" title="Click to toggle status">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $offer->is_active ? 'bg-emerald-600' : 'bg-gray-400' }}"></span>
                                    <span>{{ $offer->is_active ? 'Active' : 'Inactive' }}</span>
                                </button>
                            </form>
                        </td>

                        {{-- Actions --}}
                        <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-semibold">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('admin.offers.edit', $offer) }}" class="text-gray-600 dark:text-gray-300 hover:text-brand-700 dark:hover:text-brand-400 transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.offers.destroy', $offer) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete the offer {{ addslashes($offer->title) }}?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 dark:hover:text-red-400 transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#offers-datatable tbody tr td[colspan]').closest('tr').remove();
        $('#offers-datatable').DataTable({
            pageLength: 10,
            responsive: true,
            order: [],
            columnDefs: [
                { orderable: false, targets: [6] }
            ],
            language: {
                emptyTable: "No offers found. Create an offer or special deal to highlight products on the Offers page.",
                zeroRecords: "No matching offers found.",
                search: "_INPUT_",
                searchPlaceholder: "Search offers...",
                paginate: { previous: "‹ Prev", next: "Next ›" }
            }
        });
    });
</script>
@endpush

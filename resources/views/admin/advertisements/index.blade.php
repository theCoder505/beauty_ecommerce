@extends('admin.layouts.app')

@section('title', 'Homepage Advertisements')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Homepage Advertisements</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Manage the 3 full-width image advertisement banners across the storefront homepage.
            </p>
        </div>
        <div>
            <a href="{{ route('home') }}" target="_blank"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                <span>View Storefront</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-sm flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span>✓</span>
            <span>{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-sm space-y-1">
        <p class="font-semibold">Please correct the following errors:</p>
        <ul class="list-disc list-inside text-xs">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.advertisements.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        @php
            $adSlots = [
                1 => [
                    'title' => 'Advertisement 1',
                    'subtitle' => 'Before "Best Sellers"',
                    'location' => 'Positioned right between "Shop by Category" and "Best Sellers" (scroll target for Header Offers link).',
                    'image_key' => 'home_ad_1_image',
                    'url_key' => 'home_ad_1_url',
                    'text_key' => 'home_ad_1_text',
                    'active_key' => 'home_ad_1_active',
                    'remove_key' => 'remove_home_ad_1_image',
                ],
                2 => [
                    'title' => 'Advertisement 2',
                    'subtitle' => 'After "Best Sellers"',
                    'location' => 'Positioned right between "Best Sellers" and "Explore Our Collection".',
                    'image_key' => 'home_ad_2_image',
                    'url_key' => 'home_ad_2_url',
                    'text_key' => 'home_ad_2_text',
                    'active_key' => 'home_ad_2_active',
                    'remove_key' => 'remove_home_ad_2_image',
                ],
                3 => [
                    'title' => 'Advertisement 3',
                    'subtitle' => 'After "Explore Our Collection"',
                    'location' => 'Positioned right after "Explore Our Collection" (before "Beauty Insights & Tips").',
                    'image_key' => 'home_ad_3_image',
                    'url_key' => 'home_ad_3_url',
                    'text_key' => 'home_ad_3_text',
                    'active_key' => 'home_ad_3_active',
                    'remove_key' => 'remove_home_ad_3_image',
                ],
            ];
        @endphp

        @foreach($adSlots as $idx => $slot)
        @php
            $hasCustomImage = !empty($settings[$slot['image_key']]);
            $currentUrl = $settings[$slot['url_key']] ?? '';
            $currentText = array_key_exists($slot['text_key'], $settings) ? $settings[$slot['text_key']] : 'Our Special Deals';
            $isActive = ($settings[$slot['active_key']] ?? '1') === '1';
        @endphp
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 sm:p-8 space-y-5 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 dark:border-gray-800 pb-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-pink-50 dark:bg-pink-950/40 text-pink-700 dark:text-pink-300 text-xs font-bold uppercase tracking-wider mb-1">
                        {{ $slot['subtitle'] }}
                    </div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">{{ $slot['title'] }}</h2>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $slot['location'] }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="{{ $slot['active_key'] }}" value="1" class="sr-only peer" {{ $isActive ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-pink-600"></div>
                        <span class="ml-2.5 text-xs font-semibold text-gray-700 dark:text-gray-300">Active</span>
                    </label>
                </div>
            </div>

            {{-- Image Preview & Upload --}}
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                        Banner Image
                    </label>

                    {{-- Live Preview / Current Image --}}
                    <div class="relative w-full rounded-2xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50 p-2 sm:p-3 overflow-hidden">
                        @if($hasCustomImage)
                            <div class="relative rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700">
                                <img src="{{ asset('storage/' . $settings[$slot['image_key']]) }}"
                                    alt="{{ $slot['title'] }}"
                                    id="preview-img-{{ $idx }}"
                                    class="w-full h-44 sm:h-52 object-cover rounded-xl block">
                                <div class="absolute inset-0 bg-black/50 flex items-center justify-center pointer-events-none">
                                    <div id="preview-bar-{{ $idx }}" class="w-full bg-[#e1276f]/75 border-y border-pink-200/35 py-3 px-4 text-center {{ trim((string) old($slot['text_key'], $currentText)) === '' ? 'hidden' : '' }}">
                                        <span id="preview-text-{{ $idx }}" class="block text-base sm:text-xl font-extrabold tracking-wide text-white drop-shadow">
                                            {{ old($slot['text_key'], $currentText) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-2.5 flex items-center justify-between text-xs text-gray-500">
                                <span class="font-medium text-emerald-600 dark:text-emerald-400 flex items-center gap-1">
                                    <span>●</span> Custom image active (<code>storage/{{ $settings[$slot['image_key']] }}</code>)
                                </span>
                                <label class="inline-flex items-center gap-1.5 text-rose-600 dark:text-rose-400 hover:text-rose-700 font-medium cursor-pointer">
                                    <input type="checkbox" name="{{ $slot['remove_key'] }}" value="1" class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                                    <span>Remove custom image</span>
                                </label>
                            </div>
                        @else
                            <div class="relative rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 bg-pink-50/50 dark:bg-pink-950/20">
                                <img src="{{ asset('images/landing/promo-banner-full.jpg') }}"
                                    alt="Default Banner"
                                    id="preview-img-{{ $idx }}"
                                    class="w-full h-44 sm:h-52 object-cover rounded-xl block opacity-90">
                                <div class="absolute inset-0 bg-black/50 flex items-center justify-center pointer-events-none">
                                    <div id="preview-bar-{{ $idx }}" class="w-full bg-[#e1276f]/75 border-y border-pink-200/35 py-3 px-4 text-center {{ trim((string) old($slot['text_key'], $currentText)) === '' ? 'hidden' : '' }}">
                                        <span id="preview-text-{{ $idx }}" class="block text-base sm:text-xl font-extrabold tracking-wide text-white drop-shadow">
                                            {{ old($slot['text_key'], $currentText) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <p class="mt-2 text-xs text-gray-400">
                                ℹ️ Currently displaying default promo banner. Upload a custom banner below to replace it.
                            </p>
                        @endif
                    </div>
                </div>

                {{-- File Input --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">
                        Upload New Banner Image
                    </label>
                    <input type="file"
                        name="{{ $slot['image_key'] }}"
                        id="input-img-{{ $idx }}"
                        accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml,image/webp,image/avif"
                        onchange="const f = this.files[0]; if(f){ document.getElementById('preview-img-{{ $idx }}').src = URL.createObjectURL(f); }"
                        class="block w-full text-xs text-gray-600 dark:text-gray-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-pink-50 dark:file:bg-pink-950/60 file:text-pink-700 dark:file:text-pink-300 hover:file:bg-pink-100 cursor-pointer border border-gray-200 dark:border-gray-700 rounded-xl bg-white dark:bg-gray-800">
                    <p class="text-[11px] text-gray-400 mt-1">
                        Supported: JPG, JPEG, PNG, WEBP, AVIF, SVG, GIF (Max 5MB). Displays as a full-width parallax banner capped at 100vh minus header height.
                    </p>
                </div>

                {{-- Overlay Bar Text Input --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                        Pink Bar Custom Text
                    </label>
                    <input type="text"
                        name="{{ $slot['text_key'] }}"
                        value="{{ old($slot['text_key'], $currentText) }}"
                        placeholder="e.g. Our Special Deals"
                        oninput="const val = this.value; document.getElementById('preview-text-{{ $idx }}').textContent = val; document.getElementById('preview-bar-{{ $idx }}').classList.toggle('hidden', val.trim() === '');"
                        class="w-full px-4 py-2.5 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-pink-500 focus:border-transparent transition">
                    <p class="text-[11px] text-gray-400 mt-1">
                        Text displayed inside the transparent pink bar over the shaded parallax image. Leave empty to hide the bar.
                    </p>
                </div>

                {{-- Target Link Input --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                        Target Link / Clickable URL
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                        </div>
                        <input type="text"
                            name="{{ $slot['url_key'] }}"
                            value="{{ old($slot['url_key'], $currentUrl) }}"
                            placeholder="e.g. /shop, /shop?category=skincare, or https://..."
                            class="w-full pl-10 pr-4 py-2.5 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-pink-500 focus:border-transparent transition">
                    </div>
                    <p class="text-[11px] text-gray-400 mt-1">
                        Where users will be redirected when clicking this advertisement.
                    </p>
                </div>
            </div>
        </div>
        @endforeach

        {{-- Submit Button --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <button type="submit"
                class="px-6 py-3 rounded-xl bg-pink-600 hover:bg-pink-700 active:scale-95 text-white text-xs font-bold shadow-md shadow-pink-600/20 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Save Advertisements</span>
            </button>
        </div>
    </form>
</div>
@endsection

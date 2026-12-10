@extends('users.layouts.app')

@section('content')
    {{-- ═══════════════════════════════════════════════════════════════════
         PAGE BANNER
         ═══════════════════════════════════════════════════════════════════ --}}
    <section class="relative overflow-hidden text-white -mt-16 sm:-mt-20 pt-16 sm:pt-20"
        style="background: linear-gradient(105deg, #fa7e8c 0%, #ee4680 25%, #e1276f 55%, #b3145c 80%, #7d0b48 100%);">
        <div class="absolute inset-0 pointer-events-none select-none overflow-hidden">
            <div class="absolute -top-24 -left-16 w-80 h-80 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute top-1/2 right-1/4 w-96 h-96 rounded-full bg-pink-300/15 blur-3xl"></div>
            <div class="absolute -bottom-20 left-1/3 w-72 h-72 rounded-full bg-rose-400/20 blur-2xl"></div>
            <svg class="absolute -right-10 top-0 w-80 lg:w-120 h-full text-pink-300/15 pointer-events-none"
                viewBox="0 0 500 500" fill="currentColor" aria-hidden="true">
                <path d="M450,150 Q480,250 350,320 Q200,400 320,150 Q380,50 450,150 Z" />
                <path d="M380,50 Q450,180 300,240 Q180,300 240,80 Q290,10 380,50 Z" opacity="0.6" />
                <path d="M480,260 Q520,380 360,420 Q220,450 340,280 Q400,200 480,260 Z" opacity="0.4" />
            </svg>
            <span class="absolute top-10 left-1/4 w-1.5 h-1.5 rounded-full bg-white/70 animate-ping"></span>
            <span class="absolute bottom-16 left-1/2 w-1.5 h-1.5 rounded-full bg-white/80"></span>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-14 sm:pt-12 sm:pb-16 text-center">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="flex items-center justify-center gap-1.5 text-xs sm:text-sm text-pink-100/80 mb-5">
                <a href="{{ route('home') }}" class="hover:text-white transition font-medium">Home</a>
                <span aria-hidden="true">&rsaquo;</span>
                <span class="text-white font-semibold" aria-current="page">Categories</span>
            </nav>

            <div
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-white text-xs sm:text-sm font-semibold tracking-wide shadow-sm mb-4">
                <span aria-hidden="true">✦</span>
                <span>Find Your Perfect Routine</span>
            </div>

            <h1 class="font-serif text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight">
                All Categories
            </h1>
            <p class="text-pink-50/90 text-sm sm:text-base max-w-2xl mx-auto mt-3 leading-relaxed">
                Explore every collection in one place — from skincare essentials to wellness must-haves,
                curated for healthy skin, hair &amp; body.
            </p>

            {{-- Stats --}}
            <div class="flex flex-wrap items-center justify-center gap-3 mt-7">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/15 backdrop-blur-md border border-white/25 px-4 py-2 text-xs sm:text-sm font-semibold">
                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>{{ $totalCategories }} {{ Str::plural('Category', $totalCategories) }}</span>
                </div>
                <div class="inline-flex items-center gap-2 rounded-full bg-white/15 backdrop-blur-md border border-white/25 px-4 py-2 text-xs sm:text-sm font-semibold">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span>{{ number_format($totalProducts) }} {{ Str::plural('Product', $totalProducts) }}</span>
                </div>
                <div class="inline-flex items-center gap-2 rounded-full bg-white/15 backdrop-blur-md border border-white/25 px-4 py-2 text-xs sm:text-sm font-semibold">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span>100% Original Products</span>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">

        {{-- ═══════════════════════════════════════════════════════════════
             TOOLBAR — SEARCH & SORT
             ═══════════════════════════════════════════════════════════════ --}}
        <form method="GET" action="{{ route('categories.index') }}"
            class="bg-white rounded-2xl sm:rounded-3xl border border-pink-100 shadow-sm shadow-pink-900/5 p-4 sm:p-5 mb-8">
            <div class="flex flex-col md:flex-row md:items-center gap-3 sm:gap-4">
                {{-- Search --}}
                <div class="relative flex-1">
                    <label for="category-search" class="sr-only">Search categories</label>
                    <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="search" id="category-search" name="search" value="{{ $search }}"
                        placeholder="Search categories… e.g. Skin Care"
                        class="w-full rounded-full border border-pink-100 bg-[#fff8fa] pl-11 pr-10 py-3 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#e1276f]/40 focus:border-[#e1276f] transition">
                    @if ($search !== '')
                        <a href="{{ route('categories.index', ['sort' => $sort]) }}" aria-label="Clear search"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-500 transition text-sm font-bold leading-none">&times;</a>
                    @endif
                </div>

                {{-- Sort --}}
                <div class="flex items-center gap-3 shrink-0">
                    <label for="category-sort" class="text-xs sm:text-sm font-semibold text-gray-500 whitespace-nowrap">Sort by</label>
                    <select id="category-sort" name="sort" onchange="this.form.submit()"
                        class="rounded-full border border-pink-100 bg-white px-4 py-3 text-xs sm:text-sm font-semibold text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#e1276f]/40 focus:border-[#e1276f] cursor-pointer transition">
                        <option value="featured" {{ $sort === 'featured' ? 'selected' : '' }}>Featured</option>
                        <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>Name: A to Z</option>
                        <option value="name_desc" {{ $sort === 'name_desc' ? 'selected' : '' }}>Name: Z to A</option>
                        <option value="products_desc" {{ $sort === 'products_desc' ? 'selected' : '' }}>Most Products</option>
                        <option value="products_asc" {{ $sort === 'products_asc' ? 'selected' : '' }}>Fewest Products</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 mt-4 pt-4 border-t border-pink-50">
                <p class="text-xs sm:text-sm text-gray-500">
                    Showing <strong class="text-gray-900">{{ $categories->count() }}</strong> of
                    <strong class="text-gray-900">{{ $totalCategories }}</strong>
                    {{ Str::plural('category', $totalCategories) }}
                    @if ($search !== '')
                        for <span class="inline-flex items-center gap-1 bg-pink-100 text-[#e1276f] text-xs font-bold px-2.5 py-0.5 rounded-full">&ldquo;{{ $search }}&rdquo;</span>
                    @endif
                </p>
                @if ($search !== '' || $sort !== 'featured')
                    <a href="{{ route('categories.index') }}"
                        class="text-xs font-semibold text-[#e1276f] hover:text-[#c2185b] inline-flex items-center gap-1.5 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Reset filters
                    </a>
                @endif
            </div>
        </form>

        {{-- ═══════════════════════════════════════════════════════════════
             CATEGORIES GRID
             ═══════════════════════════════════════════════════════════════ --}}
        @if ($categories->isEmpty())
            <div class="bg-white rounded-3xl border border-pink-100 shadow-sm py-20 px-6 text-center">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-3xl bg-pink-50 text-[#e1276f] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <h2 class="font-serif text-xl sm:text-2xl font-bold text-gray-900">
                    @if ($search !== '')
                        No categories found for &ldquo;{{ $search }}&rdquo;
                    @else
                        No categories available yet
                    @endif
                </h2>
                <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto leading-relaxed">
                    @if ($search !== '')
                        Try a different search term, or browse the full collection instead.
                    @else
                        Please check back soon — new collections are being added. In the meantime, explore all our products.
                    @endif
                </p>
                <div class="flex flex-wrap items-center justify-center gap-3 mt-7">
                    @if ($search !== '')
                        <a href="{{ route('categories.index') }}"
                            class="inline-flex items-center gap-2 bg-white hover:bg-pink-50 text-[#e1276f] border border-pink-200 font-bold px-6 py-3 rounded-full text-sm transition active:scale-95">
                            <span>Clear Search</span>
                        </a>
                    @endif
                    <a href="{{ route('shop.index') }}"
                        class="inline-flex items-center gap-2 bg-[#ff1475] hover:bg-[#e00062] active:scale-95 text-white font-bold px-7 py-3 rounded-full text-sm shadow-md shadow-pink-900/10 transition">
                        <span>Browse All Products</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
                @foreach ($categories as $index => $category)
                    @php
                        $productCount = $category->products_count ?? 0;
                        $initials = collect(preg_split('/\s+/', trim($category->name)))
                            ->filter()
                            ->map(fn ($word) => strtoupper(substr($word, 0, 1)))
                            ->take(2)
                            ->implode('');
                        $gradients = [
                            'linear-gradient(135deg, #fa7e8c 0%, #e1276f 100%)',
                            'linear-gradient(135deg, #f9a8c9 0%, #db2777 100%)',
                            'linear-gradient(135deg, #fbc2d4 0%, #e75480 100%)',
                            'linear-gradient(135deg, #fda4af 0%, #be185d 100%)',
                        ];
                        $gradient = $gradients[$index % count($gradients)];
                    @endphp

                    <a href="{{ route('shop.category', $category->slug) }}"
                        class="group bg-white border border-pink-100 rounded-3xl overflow-hidden shadow-sm shadow-pink-900/5 hover:shadow-xl hover:shadow-pink-500/15 hover:-translate-y-1.5 hover:border-pink-200 transition-all duration-300 flex flex-col focus:outline-none focus-visible:ring-2 focus-visible:ring-[#e1276f]/50">
                        {{-- Image --}}
                        <div class="relative w-full aspect-4/3 overflow-hidden bg-[#fff5f7] shrink-0">
                            @if (!empty($category->image))
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center group-hover:scale-105 transition-transform duration-500" style="background: {{ $gradient }};">
                                    <span class="font-serif text-5xl sm:text-6xl font-bold text-white/90 select-none" aria-hidden="true">{{ $initials }}</span>
                                </div>
                            @endif

                            {{-- Soft bottom fade + hover sheen --}}
                            <div class="absolute inset-x-0 bottom-0 h-16 bg-linear-to-t from-black/15 to-transparent pointer-events-none"></div>

                            {{-- Product count badge --}}
                            <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 bg-white/95 backdrop-blur-sm text-[#e1276f] text-[11px] sm:text-xs font-bold px-2.5 py-1 rounded-full shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                {{ $productCount }} {{ Str::plural('Product', $productCount) }}
                            </span>
                        </div>

                        {{-- Body --}}
                        <div class="p-5 flex flex-col flex-1">
                            <h2 class="font-bold text-base sm:text-lg text-gray-900 group-hover:text-[#e1276f] transition-colors leading-snug line-clamp-1">
                                {{ $category->name }}
                            </h2>

                            <p class="text-xs sm:text-sm text-gray-500 leading-relaxed mt-1.5 line-clamp-2 flex-1">
                                @if (!empty($category->description))
                                    {{ $category->description }}
                                @else
                                    Discover curated {{ Str::lower($category->name) }} essentials handpicked for you.
                                @endif
                            </p>

                            <div class="flex items-center justify-between mt-4 pt-4 border-t border-pink-50">
                                <span class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#e1276f]">
                                    <span>Shop Now</span>
                                    <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
                                </span>
                                <span class="w-9 h-9 rounded-full bg-pink-50 text-[#e1276f] border border-pink-100 flex items-center justify-center shrink-0 transition-all duration-300 group-hover:bg-[#ff1475] group-hover:text-white group-hover:border-[#ff1475] group-hover:rotate-45" aria-hidden="true">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 17L17 7M17 7H8M17 7v9"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        {{-- ═══════════════════════════════════════════════════════════════
             BOTTOM CTA
             ═══════════════════════════════════════════════════════════════ --}}
        <section class="relative overflow-hidden rounded-3xl mt-12 sm:mt-16 text-white"
            style="background: linear-gradient(105deg, #fa7e8c 0%, #ee4680 30%, #e1276f 60%, #7d0b48 100%);">
            <div class="absolute inset-0 pointer-events-none select-none overflow-hidden" aria-hidden="true">
                <div class="absolute -top-20 -right-10 w-64 h-64 rounded-full bg-white/10 blur-3xl"></div>
                <div class="absolute -bottom-24 left-1/4 w-72 h-72 rounded-full bg-pink-300/15 blur-3xl"></div>
            </div>
            <div class="relative px-6 py-10 sm:px-10 sm:py-12 text-center">
                <h2 class="font-serif text-2xl sm:text-3xl font-extrabold tracking-tight">Can&rsquo;t decide where to start?</h2>
                <p class="text-pink-50/90 text-sm sm:text-base max-w-xl mx-auto mt-2 leading-relaxed">
                    Explore our full collection of best sellers and new arrivals, or grab a deal from this week&rsquo;s offers.
                </p>
                <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 mt-7">
                    <a href="{{ route('shop.index') }}"
                        class="inline-flex items-center gap-2 bg-white hover:bg-pink-50 active:scale-95 text-gray-900 font-bold px-7 py-3.5 rounded-full shadow-md hover:-translate-y-0.5 transition-all text-sm">
                        <span>Shop All Products</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ route('offers.index') }}"
                        class="inline-flex items-center gap-2 bg-[#ff1475] hover:bg-[#e00062] active:scale-95 text-white font-bold px-7 py-3.5 rounded-full shadow-lg shadow-pink-950/20 hover:-translate-y-0.5 transition-all text-sm">
                        <span>View Offers</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </section>
    </div>
@endsection

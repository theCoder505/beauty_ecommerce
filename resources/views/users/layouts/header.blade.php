@php
    $settings = app(\App\Services\SettingService::class)->all();
    $cartCount = app(\App\Services\CartService::class)->count();
    $wlCount = auth()->check() ? app(\App\Services\WishlistService::class)->count() : 0;
    $siteName = $settings['site_name'] ?? config('app.name');

    $isHome = request()->routeIs('home');
    $isShop = request()->routeIs('shop.*') || request()->routeIs('products.*');
    $isBlog = request()->routeIs('blog.*');
    $isContact = request()->routeIs('contact*');
    $isDashboardRoute = request()->routeIs('user.*', 'notifications.*', 'wishlist.*');
@endphp

<div
    x-data="{
        mobileOpen: false,
        mobileSearchOpen: false,
        mobileMoreOpen: false,
        scrolled: false,
        activeSection: 'home',
        updateActiveSection() {
            @if ($isHome)
                const scrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
                this.scrolled = scrollY > 20;

                const headerHeight = window.innerWidth >= 640 ? 80 : 64;
                const triggerY = headerHeight + Math.round((window.innerHeight - headerHeight) * 0.25);

                const offersEl = document.getElementById('offers');
                if (offersEl) {
                    const rect = offersEl.getBoundingClientRect();
                    if (rect.top <= triggerY && rect.bottom > triggerY) {
                        this.activeSection = 'offers';
                        return;
                    }
                }

                const catEl = document.getElementById('categories');
                if (catEl) {
                    const rect = catEl.getBoundingClientRect();
                    if (rect.top <= triggerY && rect.bottom > triggerY) {
                        this.activeSection = 'categories';
                        return;
                    }
                }

                this.activeSection = 'home';
            @endif
        },
        init() {
            @if ($isHome)
                const onScroll = () => this.updateActiveSection();
                window.addEventListener('scroll', onScroll, { passive: true });
                window.addEventListener('resize', onScroll, { passive: true });
                window.addEventListener('hashchange', onScroll);
                window.addEventListener('load', onScroll, { passive: true });

                const initialScrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
                if (initialScrollY === 0 && window.location.hash === '#categories') {
                    this.activeSection = 'categories';
                } else if (initialScrollY === 0 && window.location.hash === '#offers') {
                    this.activeSection = 'offers';
                } else {
                    this.updateActiveSection();
                }
            @endif
        }
    }">
<header
    class="{{ $isHome ? 'bg-transparent text-white' : 'bg-linear-to-r from-[#fa7e8c] via-[#e1276f] to-[#7d0b48] shadow-md text-white' }} sticky top-0 z-40 transition-colors duration-300"
    @if ($isHome)
        :class="(scrolled || mobileOpen || mobileSearchOpen)
            ? 'bg-linear-to-r from-[#fa7e8c] via-[#e1276f] to-[#7d0b48] shadow-md'
            : 'bg-transparent shadow-none'"
    @endif>
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 flex items-center h-16 sm:h-20 gap-2 sm:gap-4 lg:gap-6 justify-between">

        {{-- Dynamic Site Logo from Settings --}}
        <a href="{{ route('home') }}" class="flex items-center shrink-0 group min-w-0" title="{{ $siteName }}">
            @if (!empty($settings['site_logo']))
                <img src="{{ asset('storage/' . $settings['site_logo']) }}"
                    alt="{{ $siteName }}"
                    class="max-h-9 sm:max-h-12 w-auto max-w-32.5 sm:max-w-50 object-contain transition-transform group-hover:scale-105 brightness-0 invert-100">
            @elseif (!empty($settings['site_icon']))
                <div class="flex items-center gap-2 min-w-0">
                    <img src="{{ asset('storage/' . $settings['site_icon']) }}"
                        alt="{{ $siteName }}"
                        class="h-7 sm:h-9 w-auto object-contain shrink-0">
                    <span class="font-bold text-base sm:text-2xl tracking-tight text-white truncate">{{ $siteName }}</span>
                </div>
            @else
                <span class="font-bold text-base sm:text-2xl tracking-tight text-white truncate">{{ $siteName }}</span>
            @endif
        </a>

        {{-- Nav (desktop) --}}
        <nav class="hidden md:flex items-center gap-5 lg:gap-7 text-xs sm:text-sm font-medium">
            <a href="{{ route('home') }}"
                @if ($isHome)
                    @click="activeSection = 'home'"
                    :class="{ 'text-white font-semibold': activeSection === 'home', 'text-white/90 hover:text-white': activeSection !== 'home' }"
                @endif
                class="relative py-1 transition {{ $isHome ? 'text-white font-semibold' : 'text-white/90 hover:text-white' }}">
                <span>Home</span>
                @if ($isHome)
                    <span x-show="activeSection === 'home'"
                        class="absolute -bottom-1.5 left-0 w-full h-0.5 bg-white rounded-full transition-all duration-200"></span>
                @endif
            </a>
            <a href="{{ $isHome ? '#categories' : route('home') . '#categories' }}"
                @if ($isHome)
                    @click="activeSection = 'categories'"
                    :class="{ 'text-white font-semibold': activeSection === 'categories', 'text-white/90 hover:text-white': activeSection !== 'categories' }"
                @endif
                class="relative py-1 transition text-white/90 hover:text-white">
                <span>Categories</span>
                @if ($isHome)
                    <span x-show="activeSection === 'categories'" x-cloak
                        class="absolute -bottom-1.5 left-0 w-full h-0.5 bg-white rounded-full transition-all duration-200"></span>
                @endif
            </a>
            <a href="{{ route('shop.index') }}"
                class="relative py-1 transition {{ $isShop ? 'text-white font-semibold' : 'text-white/90 hover:text-white' }}">
                <span>Shop</span>
                @if ($isShop)
                    <span
                        class="absolute -bottom-1.5 left-0 w-full h-0.5 bg-white rounded-full"></span>
                @endif
            </a>
            <a href="{{ $isHome ? '#offers' : route('home') . '#offers' }}"
                @if ($isHome)
                    @click="activeSection = 'offers'"
                    :class="{ 'text-white font-semibold': activeSection === 'offers', 'text-white/90 hover:text-white': activeSection !== 'offers' }"
                @endif
                class="relative py-1 transition text-white/90 hover:text-white">
                <span>Offers</span>
                @if ($isHome)
                    <span x-show="activeSection === 'offers'" x-cloak
                        class="absolute -bottom-1.5 left-0 w-full h-0.5 bg-white rounded-full transition-all duration-200"></span>
                @endif
            </a>
            <a href="{{ route('contact') }}"
                class="relative py-1 transition {{ $isContact ? 'text-white font-semibold' : 'text-white/90 hover:text-white' }}">
                <span>Contact</span>
                @if ($isContact)
                    <span
                        class="absolute -bottom-1.5 left-0 w-full h-0.5 bg-white rounded-full"></span>
                @endif
            </a>
            <a href="{{ route('blog.index') }}"
                class="relative py-1 transition {{ $isBlog ? 'text-white font-semibold' : 'text-white/90 hover:text-white' }}">
                <span>Blog</span>
                @if ($isBlog)
                    <span
                        class="absolute -bottom-1.5 left-0 w-full h-0.5 bg-white rounded-full"></span>
                @endif
            </a>
        </nav>

        {{-- Right Controls: Pill Search (sm+), Mobile Search Toggle (<sm), Notifications, User Icon, Cart Icon --}}
        <div class="flex items-center gap-1.5 sm:gap-3.5 shrink-0">
            {{-- Desktop/Tablet Pill Search Bar --}}
            <div class="hidden sm:block relative sm:w-48 lg:w-60">
                <form action="{{ route('shop.index') }}" method="GET" class="relative">
                    <input type="text" name="search" placeholder="Search for products..."
                        value="{{ request('search') }}"
                        class="w-full bg-white text-gray-800 placeholder-gray-400 rounded-full pl-4 pr-9 py-1.5 sm:py-2 text-xs shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-300 transition">
                    <button type="submit"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#e1276f] transition"
                        aria-label="Search">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </form>
            </div>

            {{-- Mobile Search Toggle Button --}}
            <button type="button" @click="mobileSearchOpen = !mobileSearchOpen; mobileOpen = false"
                class="sm:hidden p-1.5 rounded-full text-white hover:bg-white/15 transition"
                aria-label="Toggle search">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>

            {{-- User Notifications (when authenticated) --}}
            @auth
                @php
                    $headerUserUnread = auth()->user()?->unreadNotifications()->count() ?? 0;
                    $isNotificationPage =
                        request()->routeIs('notifications.*') || request()->routeIs('user.notifications');
                @endphp
                <div class="relative" x-data="{
                    open: false,
                    unreadCount: {{ $headerUserUnread }},
                    notifications: [],
                    loading: false,
                    async fetchNotifications() {
                        this.loading = true;
                        try {
                            const res = await fetch('{{ route('notifications.feed') }}', {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            });
                            if (res.ok) {
                                const data = await res.json();
                                this.unreadCount = (typeof data.unread_count !== 'undefined') ? data.unread_count : {{ $headerUserUnread }};
                                this.notifications = data.notifications || [];
                            }
                        } catch (e) {
                            console.error('Failed to load user notifications', e);
                        } finally {
                            this.loading = false;
                        }
                    },
                    async markAllRead() {
                        try {
                            const res = await fetch('{{ route('notifications.mark-all-read') }}', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            });
                            if (res.ok) {
                                this.unreadCount = 0;
                                this.notifications.forEach(n => n.read = true);
                                window.dispatchEvent(new CustomEvent('notifications-marked-all-read'));
                            }
                        } catch (e) {
                            console.error(e);
                        }
                    },
                    async clickNotification(notif) {
                        if (!notif.read) {
                            fetch('{{ url('notifications') }}/' + notif.id + '/read', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            });
                            notif.read = true;
                            if (this.unreadCount > 0) this.unreadCount--;
                            window.dispatchEvent(new CustomEvent('notification-marked-read', { detail: { id: notif.id } }));
                        }
                        if (notif.url) {
                            window.location.href = notif.url;
                        }
                    }
                }" x-init="fetchNotifications()">
                    <button @click="open = !open" type="button"
                        class="relative p-1.5 sm:p-2 rounded-full transition {{ $isNotificationPage ? 'text-white bg-white/25 ring-1 ring-white/50' : 'text-white hover:bg-white/15' }}"
                        :class="open ? 'ring-1 ring-white/50 bg-white/15' : ''" aria-label="Notifications">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span x-show="unreadCount > 0" x-text="unreadCount > 99 ? '99+' : unreadCount"
                            class="absolute -top-1 -right-1 bg-[#ff1475] border border-white/40 text-white text-[10px] font-bold px-1.5 py-0.2 rounded-full min-w-4 text-center leading-tight {{ $headerUserUnread > 0 ? '' : 'hidden' }}">{{ $headerUserUnread > 99 ? '99+' : ($headerUserUnread > 0 ? $headerUserUnread : '') }}</span>
                    </button>

                    {{-- Dropdown Panel --}}
                    <div x-show="open" @click.away="open = false" x-cloak x-transition
                        class="fixed sm:absolute left-3 right-3 sm:left-auto sm:right-0 top-16 sm:top-auto mt-1 sm:mt-2 sm:w-96 bg-white border border-pink-100 rounded-2xl shadow-2xl z-50 overflow-hidden text-gray-900">
                        <div class="px-4 py-3 border-b border-pink-100 flex items-center justify-between bg-[#fff8fa]">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-sm text-gray-900">Notifications</span>
                                <span x-show="unreadCount > 0" x-text="unreadCount + ' new'"
                                    class="text-[10px] font-semibold bg-pink-100 text-[#c2185b] px-2 py-0.5 rounded-full"></span>
                            </div>
                            <button x-show="unreadCount > 0" @click="markAllRead()" type="button"
                                class="text-xs text-[#e1276f] hover:text-[#c2185b] font-medium transition">
                                Mark all read
                            </button>
                        </div>

                        <div class="max-h-80 overflow-y-auto divide-y divide-pink-50">
                            <template x-if="notifications.length === 0">
                                <div class="py-8 text-center text-gray-400 text-xs">
                                    No notifications yet
                                </div>
                            </template>
                            <template x-for="notif in notifications" :key="notif.id">
                                <div @click="clickNotification(notif)"
                                    class="p-3.5 hover:bg-[#fff8fa] cursor-pointer transition flex items-start gap-3"
                                    :class="!notif.read ? 'bg-pink-50/50' : ''">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 text-xs"
                                        :class="!notif.read ? 'bg-[#e1276f] text-white' : 'bg-pink-50 text-gray-500'">
                                        <template x-if="notif.type.includes('order')">
                                            <span>📦</span>
                                        </template>
                                        <template x-if="notif.type.includes('like')">
                                            <span>❤️</span>
                                        </template>
                                        <template x-if="notif.type.includes('reply') || notif.type.includes('comment')">
                                            <span>💬</span>
                                        </template>
                                        <template
                                            x-if="!['order', 'like', 'reply', 'comment'].some(t => notif.type.includes(t))">
                                            <span>🔔</span>
                                        </template>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-1">
                                            <p class="text-xs font-semibold text-gray-900 truncate" x-text="notif.title">
                                            </p>
                                            <span class="text-[10px] text-gray-400 whitespace-nowrap"
                                                x-text="notif.created_at"></span>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-0.5 line-clamp-2" x-text="notif.message"></p>
                                    </div>
                                    <span x-show="!notif.read"
                                        class="w-2 h-2 rounded-full bg-[#ff1475] shrink-0 mt-1.5"></span>
                                </div>
                            </template>
                        </div>

                        <div class="p-2.5 border-t border-pink-100 text-center bg-[#fff8fa]">
                            <a href="{{ route('notifications.index') }}"
                                class="text-xs font-semibold text-[#e1276f] hover:text-[#c2185b] block transition">
                                View All Notifications →
                            </a>
                        </div>
                    </div>
                </div>
            @endauth

            {{-- User Profile Icon --}}
            @auth
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="p-1 sm:p-1.5 rounded-full transition text-white hover:text-pink-100"
                        title="My Account">
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}"
                            class="w-7 h-7 sm:w-8 sm:h-8 rounded-full object-cover border border-white/60 shadow-sm">
                    </button>
                    <div x-show="open" @click.away="open = false" x-cloak x-transition
                        class="absolute right-0 mt-2 w-48 bg-white border border-pink-100 rounded-2xl shadow-xl py-1 z-50 text-gray-800">
                        <div class="px-4 py-2 border-b border-pink-50 text-xs font-semibold text-gray-500">
                            {{ auth()->user()->name }}
                        </div>
                        <a href="{{ route('user.dashboard') }}"
                            class="block px-4 py-2 text-sm hover:bg-pink-50 hover:text-[#e1276f] transition">
                            Dashboard
                        </a>
                        <a href="{{ route('user.orders') }}"
                            class="block px-4 py-2 text-sm hover:bg-pink-50 hover:text-[#e1276f] transition">
                            Orders
                        </a>
                        <a href="{{ route('wishlist.index') }}"
                            class="block px-4 py-2 text-sm hover:bg-pink-50 hover:text-[#e1276f] transition">
                            Wishlist
                        </a>
                        <a href="{{ route('user.notifications') }}"
                            class="block px-4 py-2 text-sm hover:bg-pink-50 hover:text-[#e1276f] transition">
                            Notifications
                        </a>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"
                    class="p-1 sm:p-1.5 rounded-full transition text-white hover:bg-white/15"
                    title="Sign In / Register">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </a>
            @endauth

            {{-- Cart Icon With Badge --}}
            <a href="{{ route('cart.index') }}"
                class="relative p-1 sm:p-1.5 rounded-full transition text-white hover:bg-white/15"
                title="Cart">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span id="header-cart-count"
                    class="absolute -top-1 -right-1 bg-[#ff1475] border border-white/40 text-white text-[10px] font-extrabold min-w-4 h-4 px-1 rounded-full flex items-center justify-center shadow-md">
                    {{ $cartCount }}
                </span>
            </a>

            {{-- Mobile hamburger button (shown on dashboard routes where dashboard bottom menu takes bottom-0) --}}
            @if ($isDashboardRoute)
                <button @click="mobileOpen = !mobileOpen; mobileSearchOpen = false"
                    class="md:hidden p-1.5 rounded-full transition text-white hover:bg-white/15"
                    aria-label="Toggle navigation">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            @endif
        </div>
    </div>

    {{-- Mobile Slide-Down Search Bar (<640px) --}}
    <div x-show="mobileSearchOpen" x-cloak x-transition
        class="sm:hidden bg-white/95 backdrop-blur-md border-t border-pink-100 px-4 py-3 shadow-lg">
        <form action="{{ route('shop.index') }}" method="GET" class="relative">
            <input type="text" name="search" placeholder="Search beauty products..."
                value="{{ request('search') }}"
                class="w-full bg-pink-50/70 border border-pink-200 text-gray-800 placeholder-gray-400 rounded-full pl-4 pr-10 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#e1276f]">
            <button type="submit"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-[#e1276f]"
                aria-label="Search submit">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
        </form>
    </div>

    @if ($isDashboardRoute)
        {{-- Mobile nav dropdown for dashboard routes --}}
        <div x-show="mobileOpen" x-cloak x-transition
            class="md:hidden bg-white text-gray-900 border-t border-pink-100 px-5 py-4 space-y-1.5 shadow-lg">
            <a href="{{ route('home') }}" @click="mobileOpen = false"
                class="block py-2 px-3 rounded-xl text-gray-700 hover:bg-pink-50 hover:text-[#e1276f]">Home</a>
            <a href="{{ route('home') . '#categories' }}" @click="mobileOpen = false"
                class="block py-2 px-3 rounded-xl text-gray-700 hover:bg-pink-50 hover:text-[#e1276f]">Categories</a>
            <a href="{{ route('shop.index') }}" @click="mobileOpen = false"
                class="block py-2 px-3 rounded-xl text-gray-700 hover:bg-pink-50 hover:text-[#e1276f]">Shop</a>
            <a href="{{ route('home') . '#offers' }}" @click="mobileOpen = false"
                class="block py-2 px-3 rounded-xl text-gray-700 hover:bg-pink-50 hover:text-[#e1276f]">Offers</a>
            <a href="{{ route('contact') }}" @click="mobileOpen = false"
                class="block py-2 px-3 rounded-xl text-gray-700 hover:bg-pink-50 hover:text-[#e1276f]">Contact</a>
            <a href="{{ route('blog.index') }}" @click="mobileOpen = false"
                class="block py-2 px-3 rounded-xl text-gray-700 hover:bg-pink-50 hover:text-[#e1276f]">Blog</a>
        </div>
    @endif
</header>

    {{-- Storefront Mobile App Bottom Navigation Menu (fixed bottom-0 outside sticky header on mobile) --}}
    @if (!$isDashboardRoute)
        {{-- Backdrop & Upward Sheet for "More" Tab --}}
        <div x-show="mobileMoreOpen" x-cloak @click="mobileMoreOpen = false"
            x-transition.opacity
            class="fixed inset-0 bg-black/40 backdrop-blur-[1px] z-40 md:hidden"></div>

        <div x-show="mobileMoreOpen" x-cloak
            x-transition:enter="transition ease-out duration-200 transform"
            x-transition:enter-start="translate-y-full opacity-0"
            x-transition:enter-end="translate-y-0 opacity-100"
            x-transition:leave="transition ease-in duration-150 transform"
            x-transition:leave-start="translate-y-0 opacity-100"
            x-transition:leave-end="translate-y-full opacity-0"
            class="fixed bottom-16 inset-x-0 z-50 md:hidden bg-white rounded-t-3xl border-t border-pink-100 shadow-2xl p-5 space-y-2 text-gray-800">
            <div class="w-10 h-1 bg-pink-200 rounded-full mx-auto mb-3"></div>
            <div class="grid grid-cols-2 gap-2.5 text-xs font-semibold">
                <a href="{{ route('blog.index') }}" @click="mobileMoreOpen = false"
                    class="flex items-center gap-2.5 p-3 rounded-2xl {{ $isBlog ? 'bg-pink-50 text-[#e1276f] border border-pink-200' : 'bg-[#fff8fa] text-gray-700 hover:text-[#e1276f] border border-pink-100' }}">
                    <span>📰</span><span>Beauty Blog</span>
                </a>
                <a href="{{ route('contact') }}" @click="mobileMoreOpen = false"
                    class="flex items-center gap-2.5 p-3 rounded-2xl {{ $isContact ? 'bg-pink-50 text-[#e1276f] border border-pink-200' : 'bg-[#fff8fa] text-gray-700 hover:text-[#e1276f] border border-pink-100' }}">
                    <span>💬</span><span>Contact</span>
                </a>
                <a href="{{ route('cart.index') }}" @click="mobileMoreOpen = false"
                    class="flex items-center gap-2.5 p-3 rounded-2xl {{ request()->routeIs('cart.*') ? 'bg-pink-50 text-[#e1276f] border border-pink-200' : 'bg-[#fff8fa] text-gray-700 hover:text-[#e1276f] border border-pink-100' }}">
                    <span>🛍️</span><span>My Cart ({{ $cartCount }})</span>
                </a>
                @auth
                    <a href="{{ route('user.dashboard') }}" @click="mobileMoreOpen = false"
                        class="flex items-center gap-2.5 p-3 rounded-2xl bg-[#ff1475] text-white shadow-sm">
                        <span>✨</span><span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" @click="mobileMoreOpen = false"
                        class="flex items-center gap-2.5 p-3 rounded-2xl bg-[#ff1475] text-white shadow-sm">
                        <span>🔐</span><span>Sign In</span>
                    </a>
                @endauth
            </div>
        </div>

        <nav aria-label="Mobile navigation bar"
            class="fixed bottom-0 left-0 right-0 inset-x-0 z-50 md:hidden bg-white/95 backdrop-blur-md border-t border-pink-100 shadow-[0_-6px_24px_rgba(225,39,111,0.12)] pb-[env(safe-area-inset-bottom)] print:hidden">
            <div class="grid grid-cols-5 h-16 items-center text-[10px] font-semibold">
                <a href="{{ route('home') }}"
                    @if ($isHome)
                        @click="activeSection = 'home'; mobileMoreOpen = false"
                        :class="{ 'text-[#e1276f]': activeSection === 'home', 'text-gray-500': activeSection !== 'home' }"
                    @else
                        @click="mobileMoreOpen = false"
                    @endif
                    class="flex flex-col items-center justify-center gap-1 py-1 transition {{ $isHome ? 'text-[#e1276f]' : 'text-gray-500' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Home</span>
                </a>

                <a href="{{ $isHome ? '#categories' : route('home') . '#categories' }}"
                    @if ($isHome)
                        @click="activeSection = 'categories'; mobileMoreOpen = false"
                        :class="{ 'text-[#e1276f]': activeSection === 'categories', 'text-gray-500': activeSection !== 'categories' }"
                    @else
                        @click="mobileMoreOpen = false"
                    @endif
                    class="flex flex-col items-center justify-center gap-1 py-1 text-gray-500 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>Categories</span>
                </a>

                <a href="{{ route('shop.index') }}" @click="mobileMoreOpen = false"
                    class="flex flex-col items-center justify-center gap-1 py-1 transition {{ $isShop ? 'text-[#e1276f]' : 'text-gray-500' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span>Shop</span>
                </a>

                <a href="{{ $isHome ? '#offers' : route('home') . '#offers' }}"
                    @if ($isHome)
                        @click="activeSection = 'offers'; mobileMoreOpen = false"
                        :class="{ 'text-[#e1276f]': activeSection === 'offers', 'text-gray-500': activeSection !== 'offers' }"
                    @else
                        @click="mobileMoreOpen = false"
                    @endif
                    class="flex flex-col items-center justify-center gap-1 py-1 text-gray-500 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span>Offers</span>
                </a>

                <button type="button" @click="mobileMoreOpen = !mobileMoreOpen"
                    :class="mobileMoreOpen || {{ ($isBlog || $isContact) ? 'true' : 'false' }} ? 'text-[#e1276f]' : 'text-gray-500'"
                    class="flex flex-col items-center justify-center gap-1 py-1 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span>More</span>
                </button>
            </div>
        </nav>
    @endif
</div>

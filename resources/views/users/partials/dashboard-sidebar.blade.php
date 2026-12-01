{{-- Shared sidebar (desktop) + mobile-app bottom navigation menu (mobile/tablet) for user dashboard --}}
@php
    $dashSettings = app(\App\Services\SettingService::class)->all();
    $dashSiteName = $dashSettings['site_name'] ?? config('app.name');
    $dashUnread = auth()->user()?->unreadNotifications()->count() ?? 0;

    $links = [
        ['route' => 'user.dashboard',       'label' => 'Dashboard',       'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['route' => 'user.orders',          'label' => 'My Orders',       'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
        ['route' => 'user.wishlist',        'label' => 'Wishlist',        'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
        ['route' => 'user.notifications',   'label' => 'Notifications',   'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9', 'badge' => $dashUnread],
        ['route' => 'user.profile',         'label' => 'Profile',         'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
        ['route' => 'user.change-password', 'label' => 'Change Password', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
        ['route' => 'user.change-email',    'label' => 'Change Email',    'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
    ];

    $isDashboardActive = request()->routeIs('user.dashboard');
    $isOrdersActive = request()->routeIs('user.orders*');
    $isWishlistActive = request()->routeIs('user.wishlist*') || request()->routeIs('wishlist.*');
    $isNotifActive = request()->routeIs('user.notifications*') || request()->routeIs('notifications.*');
    $isAccountActive = request()->routeIs('user.profile*', 'user.change-password*', 'user.change-email*');
@endphp

{{-- Desktop Left Sidebar --}}
<aside class="hidden lg:block lg:w-56 shrink-0">
    <div class="bg-white dark:bg-gray-800 rounded-3xl p-5 border border-pink-100 dark:border-gray-700 shadow-sm sticky top-24">
        <div class="flex items-center gap-3 mb-5 pb-5 border-b border-pink-100 dark:border-gray-700">
            <img src="{{ auth()->user()->avatar_url }}" class="w-10 h-10 rounded-full object-cover ring-2 ring-pink-100">
            <div class="min-w-0">
                <p class="font-semibold text-sm text-gray-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>
        <nav class="space-y-1 text-sm font-medium">
            @foreach($links as $link)
            @php
                $isActive = request()->routeIs($link['route'].'*')
                    || ($link['route'] === 'user.notifications' && request()->routeIs('notifications.*'))
                    || ($link['route'] === 'user.wishlist' && request()->routeIs('wishlist.*'));
            @endphp
            <a href="{{ route($link['route']) }}"
                class="flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ $isActive ? 'bg-[#ff1475] text-white shadow-sm shadow-pink-900/15' : 'text-gray-600 dark:text-gray-400 hover:bg-pink-50 dark:hover:bg-gray-700 hover:text-[#e1276f] dark:hover:text-white' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $link['icon'] }}"/></svg>{{ $link['label'] }}
                </span>
                @if(!empty($link['badge']) && $link['badge'] > 0)
                    <span x-data="{ badgeCount: {{ $link['badge'] }} }"
                          @notifications-marked-all-read.window="badgeCount = 0"
                          x-show="badgeCount > 0"
                          x-text="badgeCount"
                          class="sidebar-unread-badge px-2 py-0.5 text-[10px] font-bold rounded-full {{ $isActive ? 'bg-white text-[#e1276f]' : 'bg-pink-100 text-[#c2185b] dark:bg-pink-900/50 dark:text-pink-300' }}">
                        {{ $link['badge'] }}
                    </span>
                @endif
            </a>
            @endforeach
        </nav>
    </div>
</aside>

{{-- Mobile App Bottom Navigation Menu (lg:hidden) --}}
<div class="lg:hidden" x-data="{ accountSheetOpen: false }">
    {{-- Backdrop --}}
    <div x-show="accountSheetOpen" x-cloak @click="accountSheetOpen = false" x-transition.opacity
        class="fixed inset-0 bg-black/40 backdrop-blur-[1px] z-40"></div>

    {{-- Upward Account Drawer Sheet --}}
    <div x-show="accountSheetOpen" x-cloak
        x-transition:enter="transition ease-out duration-200 transform"
        x-transition:enter-start="translate-y-full opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition ease-in duration-150 transform"
        x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="translate-y-full opacity-0"
        class="fixed bottom-16 inset-x-0 z-50 bg-white dark:bg-gray-900 rounded-t-3xl border-t border-pink-100 dark:border-gray-800 shadow-2xl p-5 space-y-3">
        <div class="w-10 h-1 bg-pink-200 rounded-full mx-auto mb-1"></div>
        <div class="flex items-center gap-3 pb-3 border-b border-pink-100 dark:border-gray-800">
            <img src="{{ auth()->user()->avatar_url }}" class="w-10 h-10 rounded-full object-cover ring-2 ring-pink-200">
            <div class="min-w-0 flex-1">
                <p class="font-bold text-sm text-gray-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-2.5 text-xs font-semibold">
            <a href="{{ route('user.profile') }}" @click="accountSheetOpen = false"
                class="flex items-center gap-2 p-3 rounded-2xl {{ request()->routeIs('user.profile*') ? 'bg-[#ff1475] text-white' : 'bg-[#fff8fa] dark:bg-gray-800 text-gray-700 dark:text-gray-200 border border-pink-100 dark:border-gray-700' }}">
                <span>👤</span><span>Profile & Addresses</span>
            </a>
            <a href="{{ route('user.change-password') }}" @click="accountSheetOpen = false"
                class="flex items-center gap-2 p-3 rounded-2xl {{ request()->routeIs('user.change-password*') ? 'bg-[#ff1475] text-white' : 'bg-[#fff8fa] dark:bg-gray-800 text-gray-700 dark:text-gray-200 border border-pink-100 dark:border-gray-700' }}">
                <span>🔒</span><span>Change Password</span>
            </a>
            <a href="{{ route('user.change-email') }}" @click="accountSheetOpen = false"
                class="flex items-center gap-2 p-3 rounded-2xl {{ request()->routeIs('user.change-email*') ? 'bg-[#ff1475] text-white' : 'bg-[#fff8fa] dark:bg-gray-800 text-gray-700 dark:text-gray-200 border border-pink-100 dark:border-gray-700' }}">
                <span>✉️</span><span>Change Email</span>
            </a>
            <a href="{{ route('shop.index') }}" @click="accountSheetOpen = false"
                class="flex items-center gap-2 p-3 rounded-2xl bg-[#fff8fa] dark:bg-gray-800 text-gray-700 dark:text-gray-200 border border-pink-100 dark:border-gray-700">
                <span>🛍️</span><span>Browse Shop</span>
            </a>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="pt-1">@csrf
            <button type="submit"
                class="w-full py-2.5 rounded-2xl bg-red-50 hover:bg-red-100 text-red-600 font-bold text-xs transition border border-red-100">
                Sign Out
            </button>
        </form>
    </div>

    {{-- Fixed Bottom App Menu Bar --}}
    <nav aria-label="User dashboard mobile menu"
        class="fixed bottom-0 left-0 right-0 inset-x-0 z-50 bg-white/95 dark:bg-gray-900/95 backdrop-blur-md border-t border-pink-100 dark:border-gray-800 shadow-[0_-6px_24px_rgba(225,39,111,0.12)] pb-[env(safe-area-inset-bottom)] print:hidden">
        <div class="grid grid-cols-5 h-16 items-center text-[10px] font-semibold">
            <a href="{{ route('user.dashboard') }}"
                class="flex flex-col items-center justify-center gap-1 py-1 transition {{ $isDashboardActive ? 'text-[#e1276f]' : 'text-gray-500 dark:text-gray-400' }}">
                <span class="p-1 rounded-xl {{ $isDashboardActive ? 'bg-pink-50' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </span>
                <span>Overview</span>
            </a>

            <a href="{{ route('user.orders') }}"
                class="flex flex-col items-center justify-center gap-1 py-1 transition {{ $isOrdersActive ? 'text-[#e1276f]' : 'text-gray-500 dark:text-gray-400' }}">
                <span class="p-1 rounded-xl {{ $isOrdersActive ? 'bg-pink-50' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </span>
                <span>Orders</span>
            </a>

            <a href="{{ route('user.wishlist') }}"
                class="flex flex-col items-center justify-center gap-1 py-1 transition {{ $isWishlistActive ? 'text-[#e1276f]' : 'text-gray-500 dark:text-gray-400' }}">
                <span class="p-1 rounded-xl {{ $isWishlistActive ? 'bg-pink-50' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </span>
                <span>Wishlist</span>
            </a>

            <a href="{{ route('user.notifications') }}"
                class="relative flex flex-col items-center justify-center gap-1 py-1 transition {{ $isNotifActive ? 'text-[#e1276f]' : 'text-gray-500 dark:text-gray-400' }}">
                <span class="relative p-1 rounded-xl {{ $isNotifActive ? 'bg-pink-50' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    @if($dashUnread > 0)
                        <span x-data="{ badgeCount: {{ $dashUnread }} }"
                              @notifications-marked-all-read.window="badgeCount = 0"
                              x-show="badgeCount > 0"
                              x-text="badgeCount > 9 ? '9+' : badgeCount"
                              class="absolute -top-0.5 -right-1 bg-[#ff1475] text-white text-[9px] font-bold min-w-4 h-4 px-1 rounded-full flex items-center justify-center shadow-xs">
                            {{ $dashUnread > 9 ? '9+' : $dashUnread }}
                        </span>
                    @endif
                </span>
                <span>Alerts</span>
            </a>

            <button type="button" @click="accountSheetOpen = !accountSheetOpen"
                :class="accountSheetOpen || {{ $isAccountActive ? 'true' : 'false' }} ? 'text-[#e1276f]' : 'text-gray-500 dark:text-gray-400'"
                class="flex flex-col items-center justify-center gap-1 py-1 transition cursor-pointer">
                <span class="p-1 rounded-xl {{ $isAccountActive ? 'bg-pink-50' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </span>
                <span>Account</span>
            </button>
        </div>
    </nav>
</div>

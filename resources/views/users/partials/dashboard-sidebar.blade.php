{{-- Shared sidebar partial for user dashboard --}}
<aside class="lg:w-56 shrink-0">
    <div class="bg-white dark:bg-gray-800 rounded-3xl p-5 border border-pink-100 dark:border-gray-700 shadow-sm sticky top-20">
        @php
            $dashSettings = app(\App\Services\SettingService::class)->all();
            $dashSiteName = $dashSettings['site_name'] ?? config('app.name');
        @endphp
        <div class="flex items-center gap-3 mb-5 pb-5 border-b border-pink-100 dark:border-gray-700">
            <img src="{{ auth()->user()->avatar_url }}" class="w-10 h-10 rounded-full object-cover ring-2 ring-pink-100">
            <div class="min-w-0"><p class="font-semibold text-sm text-gray-900 dark:text-white truncate">{{ auth()->user()->name }}</p><p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p></div>
        </div>
        <nav class="space-y-1 text-sm font-medium">
            @php $links = [
                ['route' => 'user.dashboard',       'label' => 'Dashboard',      'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['route' => 'user.orders',          'label' => 'My Orders',      'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                ['route' => 'user.wishlist',        'label' => 'Wishlist',       'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                ['route' => 'user.notifications',   'label' => 'Notifications',  'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9', 'badge' => auth()->user()?->unreadNotifications()->count()],
                ['route' => 'user.profile',         'label' => 'Profile',        'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                ['route' => 'user.change-password',  'label' => 'Change Password','icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                ['route' => 'user.change-email',     'label' => 'Change Email',   'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
            ]; @endphp
            @foreach($links as $link)
            <a href="{{ route($link['route']) }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ request()->routeIs($link['route'].'*') ? 'bg-[#ff1475] text-white shadow-sm shadow-pink-900/15' : 'text-gray-600 dark:text-gray-400 hover:bg-pink-50 dark:hover:bg-gray-700 hover:text-[#e1276f] dark:hover:text-white' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $link['icon'] }}"/></svg>{{ $link['label'] }}
                </span>
                @if(!empty($link['badge']) && $link['badge'] > 0)
                    <span x-data="{ badgeCount: {{ $link['badge'] }} }"
                          @notifications-marked-all-read.window="badgeCount = 0"
                          x-show="badgeCount > 0"
                          x-text="badgeCount"
                          class="sidebar-unread-badge px-2 py-0.5 text-[10px] font-bold rounded-full {{ request()->routeIs($link['route'].'*') ? 'bg-white text-[#e1276f]' : 'bg-pink-100 text-[#c2185b] dark:bg-pink-900/50 dark:text-pink-300' }}">
                        {{ $link['badge'] }}
                    </span>
                @endif
            </a>
            @endforeach
        </nav>
    </div>
</aside>


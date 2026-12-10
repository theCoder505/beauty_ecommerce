<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="app-timezone" content="{{ config('app.timezone') }}">
    <script>
        window.APP_TIMEZONE = @json(config('app.timezone'));
    </script>

    {{-- Dynamic SEO --}}
    <title>{{ $metaTitle ?? (isset($seoTitle) ? $seoTitle . ' – ' : '') . app(\App\Services\SettingService::class)->get('site_name', config('app.name')) }}</title>
    <meta name="description" content="{{ $metaDescription ?? app(\App\Services\SettingService::class)->get('default_meta_description', '') }}">
    <meta name="keywords"    content="{{ $metaKeywords    ?? app(\App\Services\SettingService::class)->get('default_meta_keywords', '') }}">

    {{-- Open Graph --}}
    <meta property="og:title"       content="{{ $metaTitle ?? config('app.name') }}">
    <meta property="og:description" content="{{ $metaDescription ?? '' }}">
    <meta property="og:type"        content="{{ $ogType ?? 'website' }}">
    <meta property="og:url"         content="{{ url()->current() }}">
    @if(isset($ogImage))
    <meta property="og:image" content="{{ $ogImage }}">
    @endif

    {{-- Twitter Card --}}
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="{{ $metaTitle ?? config('app.name') }}">
    <meta name="twitter:description" content="{{ $metaDescription ?? '' }}">

    {{-- Canonical --}}
    <link rel="canonical" href="{{ url()->current() }}">

    @php $siteIcon = app(\App\Services\SettingService::class)->get('site_icon'); @endphp
    @if($siteIcon)
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/'.$siteIcon) }}">
    <link rel="apple-touch-icon" href="{{ asset('storage/'.$siteIcon) }}">
    @endif

    {{-- Light theme enforcement per design request (no dark theme) --}}
    <script>
        try {
            localStorage.removeItem('theme');
            localStorage.setItem('theme', 'light');
        } catch (e) {}
        document.documentElement.classList.remove('dark');
    </script>
    <style>
        :root { color-scheme: light !important; }
    </style>

    {{-- JSON-LD --}}
    @stack('jsonld')

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
@php
    $isDashboardLayout = request()->routeIs('user.*', 'notifications.*', 'wishlist.*');
@endphp
<body class="font-sans bg-[#fcf9fa] text-gray-900 antialiased overflow-x-clip" x-data>

    {{-- Preloader: storefront only (admin panel uses its own layout). Edit users/layouts/preloader.blade.php to change it. --}}
    {{-- @include('users.layouts.preloader') --}}

    @include('users.layouts.header')

    <main>
        @yield('content')
    </main>

    @include('users.layouts.footer')

    {{-- Floating WhatsApp & Scroll-to-Top Stack (Bottom Right) --}}
    @php
        $floatingWhatsappUrl = app(\App\Services\SettingService::class)->getWhatsAppUrl('Hello! I would like to ask a question.');
    @endphp
    <div x-data="{
        visible: false,
        whatsappVisible: false,
        checkScroll() {
            const scrollY = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
            this.visible = scrollY > 300;
            const hero = document.getElementById('hero-section');
            if (hero) {
                const rect = hero.getBoundingClientRect();
                this.whatsappVisible = scrollY > 120 && (rect.bottom <= window.innerHeight * 0.85 || scrollY > hero.offsetHeight * 0.45);
            } else {
                this.whatsappVisible = scrollY > 120;
            }
        },
        scrollToTop() {
            const startY = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
            if (startY <= 0) return;

            // Duration dynamically tuned between 450ms and 750ms based on distance
            const duration = Math.min(750, Math.max(450, Math.round(Math.sqrt(startY) * 15)));
            const startTime = ('now' in window.performance) ? performance.now() : Date.now();

            // Smooth cubic ease-out curve for gentle, luxurious deceleration
            const easeOutCubic = t => (--t) * t * t + 1;

            let userCancelled = false;
            const cancelOnUserInteraction = () => {
                userCancelled = true;
                cleanup();
            };

            const cleanup = () => {
                window.removeEventListener('wheel', cancelOnUserInteraction);
                window.removeEventListener('touchmove', cancelOnUserInteraction);
            };

            window.addEventListener('wheel', cancelOnUserInteraction, { passive: true, once: true });
            window.addEventListener('touchmove', cancelOnUserInteraction, { passive: true, once: true });

            const step = (now) => {
                if (userCancelled) return;

                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const easedProgress = easeOutCubic(progress);

                const targetY = Math.round(startY * (1 - easedProgress));
                window.scrollTo(0, targetY);

                if (progress < 1 && targetY > 0) {
                    window.requestAnimationFrame(step);
                } else {
                    window.scrollTo(0, 0);
                    cleanup();
                }
            };

            window.requestAnimationFrame(step);
        }
    }"
    x-init="checkScroll()"
    @scroll.window.passive="checkScroll()"
    @resize.window.passive="checkScroll()"
    class="fixed {{ $isDashboardLayout ? 'bottom-20 lg:bottom-6' : 'bottom-20 md:bottom-6' }} right-4 sm:right-6 z-40 print:hidden flex flex-col items-end gap-3"
    id="scroll-to-top-container">
        @if($floatingWhatsappUrl)
        <a
            href="{{ $floatingWhatsappUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            x-show="whatsappVisible"
            x-cloak
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-y-4 scale-90"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 scale-90"
            id="floating-whatsapp-btn"
            aria-label="Chat on WhatsApp"
            title="Chat with us on WhatsApp"
            class="group relative w-12 h-12 rounded-full bg-[#25D366] hover:bg-[#1ebe5d] text-white shadow-lg shadow-emerald-900/30 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 flex items-center justify-center focus:outline-none focus:ring-4 focus:ring-emerald-400/50">
            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
        </a>
        @endif
        <button
            x-show="visible"
            x-cloak
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-y-4 scale-90"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 scale-90"
            @click="scrollToTop()"
            type="button"
            id="scroll-to-top-btn"
            aria-label="Scroll to top"
            title="Scroll to top"
            class="group w-11 h-11 rounded-full bg-linear-to-r from-[#ff1475] to-[#e1276f] hover:from-[#e00062] hover:to-[#c2185b] text-white shadow-lg shadow-pink-900/30 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 flex items-center justify-center ring-2 ring-white/0 focus:outline-none focus:ring-4 focus:ring-pink-400/50 cursor-pointer">
            <svg class="w-5 h-5 transition-transform duration-200 group-hover:-translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
            </svg>
        </button>
    </div>

    {{-- SweetAlert2 Session Notifications --}}
    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.toast) toast(@json(session('success')), 'success');
        });
    </script>
    @endif
    @if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.toast) toast(@json(session('error')), 'error');
        });
    </script>
    @endif
    @if(session('status'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.toast) toast(@json(session('status')), 'info');
        });
    </script>
    @endif

    @stack('scripts')
</body>
</html>


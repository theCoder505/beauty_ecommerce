@php
    $imageKey = "home_ad_{$slot}_image";
    $urlKey = "home_ad_{$slot}_url";
    $textKey = "home_ad_{$slot}_text";
    $activeKey = "home_ad_{$slot}_active";

    $adImage = !empty($settings[$imageKey])
        ? asset('storage/' . $settings[$imageKey])
        : asset('images/landing/promo-banner-full.jpg');
    $adUrl = $settings[$urlKey] ?? ($defaultUrl ?? route('shop.index'));
    $adText = array_key_exists($textKey, $settings)
        ? $settings[$textKey]
        : ($defaultText ?? 'Our Special Deals');
    $adActive = ($settings[$activeKey] ?? '1') === '1';
    $hasUrl = !empty($adUrl);
@endphp

@if ($adActive && $adImage)
<section @if(!empty($sectionId)) id="{{ $sectionId }}" @endif
    class="w-full my-6 sm:my-10 overflow-hidden {{ !empty($sectionId) ? 'scroll-mt-16 sm:scroll-mt-20' : '' }}">
    <{{ $hasUrl ? 'a' : 'div' }}
        @if ($hasUrl) href="{{ $adUrl }}" title="{{ $adText ?: 'Advertisement' }}" @endif
        class="relative w-full h-[calc(100vh-4rem)] sm:h-[calc(100vh-5rem)] max-h-[calc(100vh-4rem)] sm:max-h-[calc(100vh-5rem)] flex items-center justify-center ad-parallax-bg bg-cover bg-center bg-no-repeat {{ $hasUrl ? 'group focus:outline-none cursor-pointer' : '' }}"
        style="background-image: url('{{ $adImage }}');">

        {{-- Dark shade overlay --}}
        <div class="absolute inset-0 bg-black/50 {{ $hasUrl ? 'group-hover:bg-black/40 transition-colors duration-300' : '' }} pointer-events-none"></div>

        {{-- Pinkish transparent thick bar with custom text --}}
        @if ($adText !== null && trim((string) $adText) !== '')
            <div class="relative z-10 w-full bg-[#e1276f]/70 {{ $hasUrl ? 'group-hover:bg-[#e1276f]/85 transition-all duration-300' : '' }} backdrop-blur-xs border-y border-pink-200/35 py-6 sm:py-9 px-4 sm:px-8 text-center shadow-2xl">
                <span class="block text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-wide text-white drop-shadow-md">
                    {{ $adText }}
                </span>
            </div>
        @endif
    </{{ $hasUrl ? 'a' : 'div' }}>
</section>
@endif

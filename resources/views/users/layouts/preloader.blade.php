{{--
    Preloader (storefront only)
    Included once from users/layouts/app.blade.php — the admin panel uses
    admin/layouts/app.blade.php, so it never gets this loader.
    To restyle / replace it later, edit this file only.
--}}
<style>
    #app-preloader {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        background-color: #fcf9fa;
        opacity: 1;
        visibility: visible;
        transition: opacity .45s ease, visibility .45s ease;
    }
    #app-preloader.app-preloader--done {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }
    .app-preloader__spinner {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        border: 4px solid #f6dbe8;
        border-top-color: #e1276f;
        animation: app-preloader-spin .8s linear infinite;
    }
    @keyframes app-preloader-spin {
        to { transform: rotate(360deg); }
    }
    .app-preloader__label {
        font-family: "Playfair Display", Georgia, "Times New Roman", serif;
        font-size: 1.125rem;
        font-weight: 600;
        letter-spacing: .02em;
        color: #7d0b48;
    }
    @media (prefers-reduced-motion: reduce) {
        .app-preloader__spinner { animation: none; }
    }
</style>

<div id="app-preloader" role="status" aria-label="Loading">
    <div class="app-preloader__spinner" aria-hidden="true"></div>
    <span class="app-preloader__label">{{ app(\App\Services\SettingService::class)->get('site_name', config('app.name')) }}</span>
</div>

{{-- Without JS the loader could never hide, so never show it --}}
<noscript>
    <style>#app-preloader { display: none !important; }</style>
</noscript>

<script>
    (function () {
        var preloader = document.getElementById('app-preloader');
        if (!preloader) return;

        var startedAt = Date.now();
        var hidden = false;

        document.documentElement.style.overflow = 'hidden';

        function hide() {
            if (hidden) return;
            hidden = true;

            // Keep it up briefly so fast pages don't just flash the loader.
            var wait = Math.max(0, 400 - (Date.now() - startedAt));

            setTimeout(function () {
                preloader.classList.add('app-preloader--done');
                preloader.setAttribute('aria-hidden', 'true');
                document.documentElement.style.overflow = '';
                setTimeout(function () { preloader.remove(); }, 500);
            }, wait);
        }

        if (document.readyState === 'complete') {
            hide();
        } else {
            window.addEventListener('load', hide);
        }

        // Safety net: never trap the page behind the loader.
        setTimeout(hide, 3000);

        // Restored from back/forward cache.
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) hide();
        });
    })();
</script>

@php
    $locale  = app()->getLocale();
    $isRtl   = in_array($locale, config('app.rtl_locales', []));
    $locales = config('app.supported_locales');
    $nav = [
        ['route' => 'trms.home',          'label' => __('trms.nav.home'),      'icon' => 'home'],
        ['route' => 'trms.register',      'label' => __('trms.nav.register'),  'icon' => 'plus'],
        ['route' => 'trms.find',          'label' => __('trms.nav.find'),      'icon' => 'search'],
        ['route' => 'trms.proposed-titles',  'label' => __('trms.nav.proposed_titles'),  'icon' => 'list'],
        ['route' => 'trms.status',        'label' => __('trms.nav.status'),    'icon' => 'clock'],
    ];
    $analysisNav = [
        ['route' => 'trms.province',      'label' => __('trms.nav.province')],
        ['route' => 'trms.academic',      'label' => __('trms.nav.academic')],
        ['route' => 'trms.institutional', 'label' => __('trms.nav.institutional')],
        ['route' => 'trms.thematic',      'label' => __('trms.nav.thematic')],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('trms.brand')) — {{ __('trms.brand_short') }}</title>
    <meta name="description" content="@yield('meta_description', __('trms.brand_sub'))">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { corePlugins: { preflight: false } };</script>

    <link rel="stylesheet" href="{{ asset('css/trms.css') }}">

    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body class="trms-body">
<a href="#main-content" class="trms-skip-link">{{ __('trms.skip_to_content') }}</a>

{{-- Header --}}
<header class="trms-header" x-data="{ open: false, langOpen: false, anaOpen: false, anaTimer: null }">

    {{-- Thin utility bar --}}
    <div class="trms-topbar">
        <div class="trms-container trms-topbar__inner">
            <div class="trms-topbar__left">
                <a href="{{ route('home') }}" class="trms-topbar__back" aria-label="{{ __('trms.topbar.back_home') }}">
                    <svg class="trms-icon trms-icon--xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M19 12H5M12 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>{{ __('trms.topbar.back_home') }}</span>
                </a>
                <span class="trms-topbar__sep" aria-hidden="true">|</span>
                <span class="trms-topbar__dot" aria-hidden="true"></span>
                <span>{{ __('trms.topbar.conference') }}</span>
                <span class="trms-topbar__sep" aria-hidden="true">|</span>
                <a href="https://kdru.edu.af" target="_blank" rel="noopener" class="trms-topbar__link">
                    {{ __('trms.topbar.university') }}
                </a>
            </div>

            <div class="trms-topbar__right">
                {{-- Language switcher --}}
                <div class="trms-lang" @keydown.escape="langOpen = false">
                    <button type="button" class="trms-lang__btn" @click="langOpen = !langOpen"
                            :aria-expanded="langOpen" aria-haspopup="true">
                        <svg class="trms-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18a15 15 0 0 1 0-18"/>
                        </svg>
                        <span>{{ $locales[$locale]['native'] ?? $locale }}</span>
                        <svg class="trms-icon trms-icon--xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>
                    <ul class="trms-lang__menu" x-show="langOpen" x-transition x-cloak role="menu">
                        @foreach ($locales as $code => $meta)
                            <li role="none">
                                <a role="menuitem" href="{{ route('language.switch', $code) }}"
                                   class="trms-lang__item {{ $code === $locale ? 'is-active' : '' }}"
                                   hreflang="{{ $code }}" lang="{{ $code }}">
                                    <span>{{ $meta['native'] }}</span>
                                    <small>{{ $meta['name'] }}</small>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <a href="{{ route('trms.status') }}" class="trms-topbar__link trms-topbar__link--accent">
                    {{ __('trms.topbar.track') }}
                </a>
            </div>
        </div>
    </div>

    {{-- Main bar --}}
    <div class="trms-mainbar">
        <div class="trms-container trms-mainbar__inner">

            <a href="{{ route('trms.home') }}" class="trms-brand" aria-label="{{ __('trms.brand') }}">
                <span class="trms-brand__mark" aria-hidden="true">
                    <svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path d="M20 4 34 11v12c0 8-6 12-14 13C12 35 6 31 6 23V11L20 4Z"/>
                        <path d="M13 20h14M13 26h9" stroke-linecap="round"/>
                        <circle cx="20" cy="14" r="2.2"/>
                    </svg>
                </span>
                <span class="trms-brand__text">
                    <strong>TRMS</strong>
                    <small>{{ __('trms.brand') }}</small>
                </span>
            </a>

            {{-- Desktop nav --}}
            <nav class="trms-nav" aria-label="{{ __('trms.nav.primary') }}">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="trms-nav__link {{ request()->routeIs($item['route']) ? 'is-active' : '' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <div class="trms-nav__group"
                    @mouseenter="clearTimeout(anaTimer); anaOpen = true"
                    @mouseleave="clearTimeout(anaTimer); anaTimer = setTimeout(() => anaOpen = false, 150)">
                    <button type="button" class="trms-nav__link trms-nav__link--toggle"
                            @click="clearTimeout(anaTimer); anaOpen = !anaOpen"
                            :aria-expanded="anaOpen" aria-haspopup="true">
                        {{ __('trms.nav.analytics') }}
                        <svg class="trms-icon trms-icon--xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="trms-dropdown" x-show="anaOpen" x-transition x-cloak>
                        @foreach ($analysisNav as $item)
                            <a href="{{ route($item['route']) }}"
                               class="trms-dropdown__item {{ request()->routeIs($item['route']) ? 'is-active' : '' }}">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </nav>

            <div class="trms-mainbar__actions">
                <a href="{{ route('trms.register') }}" class="trms-btn trms-btn--primary trms-btn--sm">
                    {{ __('trms.nav.register_cta') }}
                </a>
                <button type="button" class="trms-burger" @click="open = !open" :aria-expanded="open"
                        aria-controls="mobile-nav" aria-label="{{ __('trms.nav.menu') }}">
                    <span x-show="!open" aria-hidden="true">
                        <svg class="trms-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/></svg>
                    </span>
                    <span x-show="open" x-cloak aria-hidden="true">
                        <svg class="trms-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18" stroke-linecap="round"/></svg>
                    </span>
                </button>
            </div>
        </div>

        {{-- Mobile nav --}}
        <nav id="mobile-nav" class="trms-mobilenav" x-show="open" x-collapse x-cloak
             aria-label="{{ __('trms.nav.primary') }}">
            <div class="trms-container">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="trms-mobilenav__link {{ request()->routeIs($item['route']) ? 'is-active' : '' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <p class="trms-mobilenav__heading">{{ __('trms.nav.analytics') }}</p>
                @foreach ($analysisNav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="trms-mobilenav__link trms-mobilenav__link--sub {{ request()->routeIs($item['route']) ? 'is-active' : '' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <div class="trms-mobilenav__langs">
                    @foreach ($locales as $code => $meta)
                        <a href="{{ route('language.switch', $code) }}" hreflang="{{ $code }}"
                           class="trms-chip {{ $code === $locale ? 'is-active' : '' }}">{{ $meta['native'] }}</a>
                    @endforeach
                </div>
            </div>
        </nav>
    </div>
</header>

{{-- Main --}}
<main id="main-content" class="trms-main">
    @if (session('status'))
        <div class="trms-container">
            <div class="trms-alert trms-alert--info" role="status">{{ session('status') }}</div>
        </div>
    @endif
    @yield('content')
</main>

{{-- Footer --}}
<footer class="trms-footer">
    <div class="trms-container trms-footer__grid">
        <div>
            <div class="trms-footer__brand">
                <strong>TRMS</strong>
                <span>{{ __('trms.brand') }}</span>
            </div>
            <p class="trms-footer__text">{{ __('trms.brand_sub') }}</p>
        </div>
        <div>
            <h3 class="trms-footer__heading">{{ __('trms.footer.modules') }}</h3>
            <ul class="trms-footer__list">
                @foreach (array_merge($nav, $analysisNav) as $item)
                    <li><a href="{{ route($item['route']) }}">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h3 class="trms-footer__heading">{{ __('trms.footer.contact') }}</h3>
            <ul class="trms-footer__list">
                <li><a href="https://kdru.edu.af" target="_blank" rel="noopener">kdru.edu.af</a></li>
                <li><a href="mailto:research@kdru.edu.af">research@kdru.edu.af</a></li>
                <li><span>{{ __('trms.footer.address') }}</span></li>
            </ul>
        </div>
    </div>
    <div class="trms-container trms-footer__bottom">
        <span>&copy; {{ date('Y') }} {{ __('trms.footer.rights') }}</span>
        <span>{{ __('trms.footer.version') }} 1.0.0</span>
    </div>
</footer>

{{-- Chart.js init helper --}}
<script>
window.trmsChart = (function () {
    const palette = ['#0b5d4b','#c19a2b','#2a7d68','#d4b155','#4a9a86','#a8841f','#1a6d5b','#e0c778','#3b8a76','#b89940','#5aad99','#8f7217','#0d4d3e','#d9b865','#6ab0a0','#f0d68a','#2d7060','#b89447','#85c2b5','#9e7c29'];

    return function init(id, type, data, options) {
        const el = document.getElementById(id);
        if (!el || typeof Chart === 'undefined') return null;

        const isRtl = document.documentElement.dir === 'rtl';

        if (data.datasets) {
            data.datasets.forEach(function (ds, i) {
                if (!ds.backgroundColor) {
                    ds.backgroundColor = (type === 'doughnut' || type === 'pie' || type === 'polarArea')
                        ? palette
                        : palette[i % palette.length];
                }
                if (!ds.borderColor) {
                    ds.borderColor = (type === 'doughnut' || type === 'pie') ? '#fff' : 'transparent';
                }
                if (ds.borderWidth === undefined) {
                    ds.borderWidth = (type === 'doughnut' || type === 'pie') ? 2 : 1;
                }
                if (ds.borderRadius === undefined && type === 'bar') {
                    ds.borderRadius = 6;
                }
            });
        }

        Chart.defaults.font.family = "'Vazirmatn', 'Inter', system-ui, sans-serif";
        Chart.defaults.font.size   = 12;
        Chart.defaults.color       = '#5b6b67';
        Chart.defaults.borderColor = '#dbe3e0';

        const defaults = {
            responsive: true,
            maintainAspectRatio: false,
            rtl: isRtl,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 14, usePointStyle: true, boxWidth: 8, font: { size: 11 } }
                },
                tooltip: {
                    backgroundColor: '#0f1c19', padding: 10, cornerRadius: 8,
                    titleFont: { size: 12, weight: '600' }, bodyFont: { size: 12 }
                }
            }
        };

        if (type === 'bar') {
            const horizontal = options && options.indexAxis === 'y';
            defaults.scales = horizontal
                ? { x: { beginAtZero: true, ticks: { precision: 0 } } }
                : { y: { beginAtZero: true, ticks: { precision: 0 } } };
        } else if (type === 'radar') {
            defaults.scales = {
                r: {
                    beginAtZero: true,
                    angleLines: { color: '#e7f2ee' },
                    grid: { color: '#dbe3e0' },
                    pointLabels: { font: { size: 11, weight: '600' } }
                }
            };
        }

        return new Chart(el, {
            type: type,
            data: data,
            options: Object.assign({}, defaults, options || {})
        });
    };
})();
</script>
{{-- AJAX pagination helper --}}
<script>
window.trmsSection = function () {
    return {
        loading: false,
        _busy: false,

                init() {
            // ── Pagination clicks
            this.$el.addEventListener('click', (e) => {
                const link = e.target.closest('.trms-pagination a');
                if (!link) return;
                e.preventDefault();
                this.navigate(link.href);
            });

            // ── Filter dropdowns
            this.$el.addEventListener('change', async (e) => {
                const sel = e.target.closest('[data-ajax-filter]');
                if (!sel) return;

                const url = new URL(window.location.href);
                if (sel.value) {
                    url.searchParams.set(sel.name, sel.value);
                } else {
                    url.searchParams.delete(sel.name);
                }
                url.searchParams.set('page', '1');

                const ok = await this.fetchInto(url.toString());
                if (ok) history.pushState({}, '', url.toString());
            });

            // ── Back / forward
            window.addEventListener('popstate', () => this.loadCurrent());
        },

        async navigate(linkUrl) {
            const current = new URL(window.location.href);
            const target  = new URL(linkUrl, window.location.href);
            const merged  = new URLSearchParams(current.search);

            target.searchParams.forEach((value, key) => merged.set(key, value));

            // Drop empty params so URLs stay clean
            for (const [k, v] of [...merged.entries()]) {
                if (v === '') merged.delete(k);
            }

            const finalUrl = new URL(current.href);
            finalUrl.search = merged.toString();

            const ok = await this.fetchInto(finalUrl.toString());

            if (ok) {
                history.pushState({}, '', finalUrl.toString());
            } else {
                // Fallback: full-page navigation on network failure
                window.location.href = linkUrl;
            }
        },

        async loadCurrent() {
            await this.fetchInto(window.location.href);
        },

        async fetchInto(url) {
            if (this._busy) return false;
            this._busy = true;
            this.loading = true;

            const sectionId = this.$el.dataset.ajaxSection;

            try {
                const res = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html',
                    },
                    credentials: 'same-origin',
                });

                if (!res.ok) throw new Error('HTTP ' + res.status);

                const html = await res.text();
                const doc  = new DOMParser().parseFromString(html, 'text/html');
                const newSection = doc.querySelector('[data-ajax-section="' + sectionId + '"]');

                if (!newSection) throw new Error('Section [' + sectionId + '] not found in response');

                this.$el.innerHTML = newSection.innerHTML;
                return true;
            } catch (err) {
                console.error('[trmsSection]', err);
                return false;
            } finally {
                this._busy = false;
                this.loading = false;
            }
        },
    };
};
</script>

@stack('scripts')
</body>
</html>
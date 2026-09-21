<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tech Spot') — Premium Technology</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/techspot.jpg') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if(settings('primary_color') !== 'gold')
        <style>
            :root,
            [data-theme="light"],
            [data-theme="dark"] {
            @foreach(config('settings.primary_colors.' . settings('primary_color') . '.colors', []) as $property => $value)
                {{ $property }}: {{ $value }};
            @endforeach
            }
        </style>
    @endif

    @stack('styles')
</head>
<body class="bg-dark text-charcoal font-sans antialiased" data-theme="{{ auth()->user()?->theme_preference ?? settings('site_theme') }}" x-data="{ mobileMenuOpen: false, searchOpen: false }">

    <script>
        (function () {
            var isAuth = {{ auth()->check() ? 'true' : 'false' }};
            var STORAGE_KEY = 'techspot-theme';
            var themes = ['light', 'dark', 'system'];
            var storage = null;
            try {
                storage = window.localStorage;
            } catch (e) {
                storage = null;
            }

            function resolve(theme) {
                if (theme === 'system') {
                    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                return theme;
            }

            function apply(theme) {
                document.body.setAttribute('data-theme', resolve(theme));
            }

            var stored = storage ? storage.getItem(STORAGE_KEY) : null;
            var initial;
            if (!isAuth && stored) {
                initial = stored;
            } else {
                initial = document.body.getAttribute('data-theme') || 'light';
            }
            apply(initial);

            window.TsTheme = {
                current: initial,
                set: function (theme) {
                    this.current = theme;
                    if (!isAuth && storage) {
                        storage.setItem(STORAGE_KEY, theme);
                    }
                    apply(theme);
                },
                cycle: function () {
                    var idx = themes.indexOf(this.current);
                    var next = themes[(idx + 1) % themes.length];
                    this.set(next);
                }
            };

            var mq = window.matchMedia('(prefers-color-scheme: dark)');
            mq.addEventListener('change', function () {
                if (window.TsTheme.current === 'system') {
                    apply('system');
                }
            });
        })();
    </script>

    {{-- Toast Notifications --}}
    <div x-data class="fixed top-6 right-6 z-[100] flex flex-col gap-3 pointer-events-none" id="toast-container">
        @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => { show = false; }, 3500)"
             x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-full"
             class="pointer-events-auto flex items-center gap-3 px-5 py-3.5 bg-dark-100 rounded-card shadow-elevated border border-border/50 min-w-[300px] animate-slide-right">
            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-emerald-50 flex items-center justify-center">
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            </div>
            <p class="text-sm font-medium text-charcoal flex-1">{{ session('success') }}</p>
            <button @click="show = false" class="flex-shrink-0 text-charcoal-300 hover:text-charcoal transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        @endif
        @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => { show = false; }, 4000)"
             x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-full"
             class="pointer-events-auto flex items-center gap-3 px-5 py-3.5 bg-dark-100 rounded-card shadow-elevated border border-border/50 min-w-[300px] animate-slide-right">
            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-red-50 flex items-center justify-center">
                <svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
            </div>
            <p class="text-sm font-medium text-charcoal flex-1">{{ session('error') }}</p>
            <button @click="show = false" class="flex-shrink-0 text-charcoal-300 hover:text-charcoal transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        @endif
    </div>

    {{-- Search Overlay --}}
    @include('customer.partials.search-overlay')

    {{-- Header --}}
    @include('customer.partials.header')

    {{-- Mobile Menu Drawer --}}
    @include('customer.partials.mobile-menu')

    {{-- Main Content --}}
    <main class="min-h-[70vh]">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('customer.partials.footer')

    {{-- Mobile Bottom Nav --}}
    @include('customer.partials.bottom-nav')

    @stack('scripts')
</body>
</html>

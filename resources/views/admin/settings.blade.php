@extends('admin.layouts.app')

@section('title', 'Settings')

@php
    $sections = [
        'general'    => 'General',
        'appearance' => 'Appearance',
        'orders'     => 'Orders & Checkout',
        'shipping'   => 'Shipping',
        'customer'   => 'Customer',
        'system'     => 'System',
    ];

    $sectionDescriptions = [
        'general'    => 'Store information',
        'appearance' => 'Theme and colors',
        'orders'     => 'Cart and order behavior',
        'shipping'   => 'NCM courier settings',
        'customer'   => 'Registration, reviews and wishlist',
        'system'     => 'Maintenance and security',
    ];

    $sectionIcons = [
        'general'    => '<path d="M3 21h18M3 10v11M21 10v11M5 10l7-7 7 7M9 21v-6h6v6" />',
        'appearance' => '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />',
        'orders'     => '<circle cx="9" cy="20" r="1.5" /><circle cx="17" cy="20" r="1.5" /><path d="M3 3h2l2.5 12.3a1.5 1.5 0 0 0 1.5 1.2h8.1a1.5 1.5 0 0 0 1.5-1.2L20.5 7H5.5" />',
        'shipping'   => '<path d="M1 3h15v13H1zM16 8h4l3 3v5h-7z" /><circle cx="5.5" cy="18.5" r="1.5" /><circle cx="18.5" cy="18.5" r="1.5" />',
        'customer'   => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />',
        'system'     => '<circle cx="12" cy="12" r="3" /><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83" />',
    ];

    $sectionToTab = [
        'general'       => 'general',
        'appearance'    => 'appearance',
        'orders'        => 'orders',
        'cart'          => 'orders',
        'products'      => 'orders',
        'ncm'           => 'shipping',
        'registration'  => 'customer',
        'reviews'       => 'customer',
        'wishlist'      => 'customer',
        'maintenance'   => 'system',
    ];

    $errorToSection = [
        'store_name' => 'general',
        'store_address' => 'general',
        'store_phone' => 'general',
        'store_email' => 'general',
        'site_theme' => 'appearance',
        'primary_color' => 'appearance',
        'order_cancellation' => 'orders',
        'cart_enabled' => 'orders',
        'show_out_of_stock' => 'orders',
        'ncm_enabled' => 'shipping',
        'ncm_from_branch' => 'shipping',
        'ncm_to_branch' => 'shipping',
        'ncm_delivery_type' => 'shipping',
        'ncm_default_weight' => 'shipping',
        'ncm_webhook_secret' => 'shipping',
        'shop_location' => 'shipping',
        'customer_registration' => 'customer',
        'reviews_enabled' => 'customer',
        'review_approval' => 'customer',
        'wishlist_enabled' => 'customer',
        'maintenance_mode' => 'system',
        'password' => 'system',
        'current_password' => 'system',
    ];

    $errorSection = collect($errors->keys())->map(fn ($key) => $errorToSection[$key] ?? null)->first();
    $requestedTab = $sectionToTab[request('tab')] ?? request('tab');

    if ($errorSection) {
        $active = $errorSection;
    } elseif (isset($sections[$requestedTab])) {
        $active = $requestedTab;
    } else {
        $active = 'general';
    }

    $navActive = 'bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-400';
    $navInactive = 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5';

    $themeOptions = [
        'light'  => ['desc' => 'Clean and bright', 'icon' => '<circle cx="12" cy="12" r="4" /><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />'],
        'dark'   => ['desc' => 'Dark interface', 'icon' => '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />'],
        'system' => ['desc' => 'Follow device settings', 'icon' => '<rect x="2" y="3" width="20" height="14" rx="2" /><path d="M8 21h8M12 17v4" />'],
    ];

    $statCards = [
        ['label' => 'Customers', 'value' => $counts['customers'], 'sub' => $counts['blocked_customers'] . ' blocked', 'icon' => '<path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm-7 8a7 7 0 0 1 14 0v1H5v-1z" />', 'tone' => 'text-brand-500 bg-brand-50 dark:bg-brand-500/15'],
        ['label' => 'Pending Orders', 'value' => $counts['pending_orders'], 'sub' => 'Awaiting confirmation', 'icon' => '<path d="M4 10.75V13.2L5.65 14.5C5.9 14.7 6.05 15.05 6.05 15.35V17C6.05 17.55 6.5 18 7.05 18H16.95C17.5 18 17.95 17.55 17.95 17V15.35C17.95 15.05 18.1 14.7 18.35 14.5L20 13.2V10.75C20 9.5 18.95 8.5 17.7 8.5H17.5L16.5 4.5H7.5L6.5 8.5H6.3C5.05 8.5 4 9.5 4 10.75ZM12 15.5C10.35 15.5 9 14.15 9 12.5C9 10.85 10.35 9.5 12 9.5C13.65 9.5 15 10.85 15 12.5C15 14.15 13.65 15.5 12 15.5Z" />', 'tone' => 'text-warning-500 bg-warning-50 dark:bg-warning-500/15'],
        ['label' => 'Out of Stock', 'value' => $counts['out_of_stock_products'], 'sub' => 'Products', 'icon' => '<path d="M11 3.5 4 6.5v11l7 3 7-3v-11l-7-3zM5.5 8.3l5.5 2.36v8.7l-5.5-2.36V8.3zm6.5 11.06v-8.7l5.5-2.36v8.7L12 19.36zM12 8.06 6.5 5.7 12 3.4l5.5 2.3L12 8.06z" />', 'tone' => 'text-error-500 bg-error-50 dark:bg-error-500/15'],
        ['label' => 'Reviews Awaiting Approval', 'value' => $counts['pending_reviews'], 'sub' => 'Pending reviews', 'icon' => '<path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292z" />', 'tone' => 'text-success-500 bg-success-50 dark:bg-success-500/15'],
    ];
@endphp

@section('content')
    <style>
        [x-cloak] { display: none !important; }

        /*
            Scoped styles for this page only. The admin panel loads a
            prebuilt static stylesheet (public/admin-assets/css/style.css)
            that is missing a few utilities used below (responsive grids,
            :checked sibling selectors, ring, several margins/gaps), so the
            missing pieces are defined here instead of globally.
        */
        #settings-page .ss-shell { display: grid; gap: 1.5rem; align-items: start; }
        #settings-page .ss-panels { min-width: 0; }
        #settings-page .ss-aside { align-self: start; }
        #settings-page .ss-mt-4 { margin-top: 1rem; }

        #settings-page .ss-opt { position: relative; cursor: pointer; display: block; }
        #settings-page .ss-opt .ss-opt-card, #settings-page .ss-opt .ss-chip-body, #settings-page .ss-opt .ss-row-item {
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease, color 0.15s ease;
        }
        #settings-page .ss-opt:hover .ss-opt-card, #settings-page .ss-opt:hover .ss-chip-body, #settings-page .ss-opt:hover .ss-row-item {
            border-color: var(--color-gray-400);
        }
        #settings-page .ss-opt input:focus-visible ~ .ss-opt-card,
        #settings-page .ss-opt input:focus-visible ~ .ss-chip-body,
        #settings-page .ss-opt input:focus-visible ~ .ss-row-item {
            outline: 2px solid var(--color-brand-500);
            outline-offset: 2px;
        }
        #settings-page .ss-opt input:checked ~ .ss-opt-card,
        #settings-page .ss-opt input:checked ~ .ss-chip-body,
        #settings-page .ss-opt input:checked ~ .ss-row-item {
            border-color: var(--color-brand-500);
            background-color: var(--color-brand-50);
            box-shadow: 0 0 0 1px var(--color-brand-500);
        }
        #settings-page .ss-opt input:checked ~ .ss-row-item { color: var(--color-brand-600); }

        /* Theme cards */
        #settings-page .ss-grid-3 { display: grid; grid-template-columns: repeat(1, minmax(0, 1fr)); gap: 0.75rem; }
        @media (min-width: 768px) {
            #settings-page .ss-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        #settings-page .ss-check { position: absolute; top: 0.5rem; right: 0.5rem; border-radius: 9999px; opacity: 0; }
        #settings-page .ss-check svg { height: 0.75rem; width: 0.75rem; }
        #settings-page .ss-opt input:checked ~ .ss-check { opacity: 1; }

        /* Color chips */
        #settings-page .ss-color-grid { display: flex; flex-wrap: wrap; gap: 0.75rem; }
        #settings-page .ss-chip-swatch { border: 1px solid rgba(16, 24, 40, 0.12); }
        #settings-page .ss-chip-check { position: absolute; left: 0.25rem; top: 0.25rem; border-radius: 9999px; background-color: rgba(255, 255, 255, 0.45); opacity: 0; }
        #settings-page .ss-chip-check svg { height: 1rem; width: 1rem; }
        #settings-page .ss-opt input:checked ~ .ss-chip-check { opacity: 1; }

        @media (min-width: 1024px) {
            #settings-page .ss-shell { grid-template-columns: 280px minmax(0, 1fr); }
            #settings-page .ss-aside { position: sticky; top: 1rem; }
        }

        /* Settings switch (the static stylesheet lacks the toggle's after:* knob utilities) */
        #settings-page .ss-toggle::after {
            content: "";
            position: absolute;
            left: 2px;
            top: 2px;
            height: 20px;
            width: 20px;
            border-radius: 9999px;
            border: 1px solid var(--color-gray-300);
            background-color: #fff;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            transition: transform 0.15s ease;
        }
        #settings-page .ss-toggle[data-on="1"]::after { transform: translateX(20px); border-color: #fff; }
        #settings-page .ss-toggle[data-on="0"]::after { transform: translateX(0); }
    </style>

    <div
        id="settings-page"
        class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6"
        x-data='{
            "active": "{{ $active }}",
            "labels": @json($sections)
        }'
    >
        <div class="space-y-6">

            {{-- Page header --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Admin Control Center</h1>
                        <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Store settings &amp; configuration</p>
                        @if (settings('maintenance_mode') === '1')
                            <span class="inline-flex items-center gap-2 rounded-full border border-error-200 bg-error-50 px-3 py-1 text-xs font-semibold text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-500">
                                <span class="h-1.5 w-1.5 rounded-full bg-error-500"></span>
                                Store Offline — Maintenance
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 rounded-full border border-success-200 bg-success-50 px-3 py-1 text-xs font-semibold text-success-700 dark:border-success-500/30 dark:bg-success-500/15 dark:text-success-500">
                                <span class="h-1.5 w-1.5 rounded-full bg-success-500"></span>
                                Store Online
                            </span>
                        @endif
                    </div>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Manage your store preferences, checkout behavior, customer options, shipping, and system configuration.
                    </p>
                </div>
            </div>

            {{-- Success / error feedback --}}
            @if (session('status'))
                <div x-data="{ show: true }" x-show="show" x-cloak
                    class="flex items-start gap-3 rounded-xl border border-success-300 bg-success-50 px-4 py-3 text-sm font-medium text-success-700 dark:border-success-500 dark:bg-success-500/15 dark:text-success-500">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5" /></svg>
                    <p class="flex-1">{{ session('status') }}</p>
                    <button type="button" @click="show = false" aria-label="Dismiss" class="shrink-0 rounded-md p-1 opacity-70 transition hover:opacity-100">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18" /></svg>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div x-data="{ show: true }" x-show="show" x-cloak
                    class="flex items-start gap-3 rounded-xl border border-error-300 bg-error-50 px-4 py-3 text-sm font-medium text-error-700 dark:border-error-500 dark:bg-error-500/15 dark:text-error-500">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" /></svg>
                    <p class="flex-1">{{ session('error') }}</p>
                    <button type="button" @click="show = false" aria-label="Dismiss" class="shrink-0 rounded-md p-1 opacity-70 transition hover:opacity-100">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18" /></svg>
                    </button>
                </div>
            @endif

            {{-- Mobile navigation --}}
            <div class="lg:hidden">
                <div class="-mx-1 flex gap-2 overflow-x-auto px-1 pb-1 no-scrollbar">
                    @foreach ($sections as $key => $label)
                        <button
                            type="button"
                            @click="active = '{{ $key }}'; settingsTab('{{ $key }}')"
                            :class="active === '{{ $key }}' ? '{{ $navActive }}' : '{{ $navInactive }}'"
                            class="flex shrink-0 items-center gap-2 rounded-xl border border-gray-200 px-3 py-2 text-sm font-medium transition-colors dark:border-gray-700"
                        >
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">{!! $sectionIcons[$key] !!}</svg>
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="ss-shell grid grid-cols-1 gap-6">

                {{-- Desktop settings navigation --}}
                <aside class="ss-aside lg:col-span-1">
                    <div class="rounded-2xl border border-gray-200 bg-white p-3 lg:sticky lg:top-4 dark:border-gray-800 dark:bg-white/[0.03]">
                        <p class="mb-2 px-3 pt-2 text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">Settings</p>
                        <nav class="flex flex-col gap-0.5">
                            @foreach ($sections as $key => $label)
                                <button
                                    type="button"
                                    @click="active = '{{ $key }}'; settingsTab('{{ $key }}')"
                                    :class="active === '{{ $key }}' ? '{{ $navActive }}' : '{{ $navInactive }}'"
                                    class="flex items-start gap-3 rounded-xl px-3 py-2.5 text-left transition-colors"
                                >
                                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">{!! $sectionIcons[$key] !!}</svg>
                                    <span class="min-w-0">
                                        <span class="block text-sm font-semibold">{{ $label }}</span>
                                        <span class="block truncate text-xs text-gray-400 dark:text-gray-500">{{ $sectionDescriptions[$key] }}</span>
                                    </span>
                                </button>
                            @endforeach
                        </nav>
                    </div>
                </aside>

                {{-- Settings panels --}}
                <div class="ss-panels space-y-6 lg:col-span-3">

                    {{-- GENERAL --}}
                    <div x-cloak :class="active === 'general' ? '' : 'hidden'">
                        <div class="grid grid-cols-2 gap-3 xl:grid-cols-4">
                            @foreach ($statCards as $stat)
                                <div class="flex items-center gap-3 rounded-xl border border-gray-100 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-900">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $stat['tone'] }}">
                                        <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="{{ $stat['icon'] }}" /></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xl font-bold text-gray-800 dark:text-white/90">{{ $stat['value'] }}</p>
                                        <p class="truncate text-xs font-medium text-gray-500 dark:text-gray-400">{{ $stat['label'] }}</p>
                                        <p class="truncate text-[11px] text-gray-400 dark:text-gray-500">{{ $stat['sub'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Store Information</h3>
                            <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Basic information displayed across your storefront and invoices.</p>

                            <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-5">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="section" value="general" />

                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                    <div>
                                        <label for="store_name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Store Name</label>
                                        <input type="text" name="store_name" id="store_name" value="{{ old('store_name', settings('store_name')) }}" maxlength="191" required placeholder="Tech Spot"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                                        @error('store_name')
                                            <p class="mt-1.5 text-xs text-error-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="store_email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Store Email</label>
                                        <input type="email" name="store_email" id="store_email" value="{{ old('store_email', settings('store_email')) }}" maxlength="191" placeholder="store@example.com"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                                        @error('store_email')
                                            <p class="mt-1.5 text-xs text-error-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="store_phone" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Store Phone</label>
                                        <input type="text" name="store_phone" id="store_phone" value="{{ old('store_phone', settings('store_phone')) }}" maxlength="50" placeholder="9800000000"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                                        @error('store_phone')
                                            <p class="mt-1.5 text-xs text-error-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="store_address" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Store Address</label>
                                        <input type="text" name="store_address" id="store_address" value="{{ old('store_address', settings('store_address')) }}" maxlength="500" placeholder="Kathmandu, Nepal"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                                        @error('store_address')
                                            <p class="mt-1.5 text-xs text-error-500">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mt-6 flex justify-end">
                                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" /><path d="M17 21v-8H7v8M7 3v5h8" /></svg>
                                        Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- APPEARANCE --}}
                    <div x-cloak :class="active === 'appearance' ? '' : 'hidden'">
                        <form method="POST" action="{{ route('admin.settings.update') }}" class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="section" value="appearance" />

                            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Appearance</h3>
                            <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Choose the default theme and accent color for the customer storefront.</p>

                            <div class="mt-6">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Theme</p>
                                    <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Choose the default appearance for visitors. Customers can override this with their own preference.</p>
                                </div>

                                <div class="ss-grid-3 ss-mt-4">
                                    @foreach ($themes as $value => $label)
                                        @php $themeMeta = $themeOptions[$value] ?? ['desc' => $label, 'icon' => '', ]; @endphp
                                        <label class="ss-opt">
                                            <input type="radio" name="site_theme" value="{{ $value }}" class="sr-only" {{ settings('site_theme') === $value ? 'checked' : '' }} />
                                            <span class="ss-opt-card flex h-full flex-col items-center gap-1.5 rounded-xl border border-gray-200 bg-white px-4 py-5 text-center">
                                                <svg class="h-7 w-7 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">{!! $themeMeta['icon'] !!}</svg>
                                                <span class="mt-1 text-sm font-semibold text-gray-800">{{ $label }}</span>
                                                <span class="text-xs text-gray-500">{{ $themeMeta['desc'] }}</span>
                                            </span>
                                            <span class="ss-check flex h-5 w-5 items-center justify-center bg-brand-500 text-white">
                                                <svg fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('site_theme')
                                    <p class="mt-1.5 text-xs text-error-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mt-7 border-t border-gray-100 pt-5 dark:border-gray-800">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Primary Color</p>
                                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Used across buttons, links and highlights on the storefront.</p>

                                <div class="ss-color-grid ss-mt-4">
                                    @foreach ($primaryColors as $value => $palette)
                                        <label class="ss-opt">
                                            <input type="radio" name="primary_color" value="{{ $value }}" class="sr-only" {{ settings('primary_color') === $value ? 'checked' : '' }} />
                                            <span class="ss-chip-body flex items-center gap-2 rounded-lg border border-gray-200 bg-white p-1 pr-3 text-sm font-medium text-gray-700">
                                                <span class="ss-chip-swatch flex h-6 w-6 items-center justify-center rounded-full" style="background-color: {{ $palette['swatch'] }}"></span>
                                                {{ $palette['label'] }}
                                            </span>
                                            <span class="ss-chip-check flex h-6 w-6 items-center justify-center text-white">
                                                <svg fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('primary_color')
                                    <p class="mt-1.5 text-xs text-error-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mt-6 flex justify-end">
                                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">Save Changes</button>
                            </div>
                        </form>
                    </div>

                    {{-- ORDERS & CHECKOUT --}}
                    <div x-cloak :class="active === 'orders' ? '' : 'hidden'">
                        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Orders &amp; Checkout</h3>
                            <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Control how customers place, pay for and track orders.</p>

                            <div class="mt-6">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Order Management</p>
                                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Control how orders are handled after they are placed.</p>

                                <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-3">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="section" value="orders" />

                                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                                        @include('admin.partials.settings-toggle', [
                                            'name' => 'order_cancellation',
                                            'label' => 'Allow order cancellation',
                                            'help' => 'Customers can cancel their orders while they are still pending or confirmed.',
                                            'enabled' => settings('order_cancellation') === '1',
                                            'errorKey' => 'order_cancellation',
                                            'noteOff' => 'When off, the Cancel option is hidden from customers and cancellation requests are rejected.',
                                        ])
                                    </div>

                                    <div class="mt-2 flex justify-end">
                                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">Save Changes</button>
                                    </div>
                                </form>
                            </div>

                            <div class="mt-4 border-t border-gray-100 pt-6 dark:border-gray-800">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Cart &amp; Checkout</p>
                                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Control whether customers can shop using the cart.</p>

                                <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-3">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="section" value="cart" />

                                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                                        @include('admin.partials.settings-toggle', [
                                            'name' => 'cart_enabled',
                                            'label' => 'Enable cart and checkout',
                                            'help' => 'When disabled, customers cannot add products to the cart or complete checkout.',
                                            'enabled' => settings('cart_enabled') === '1',
                                            'errorKey' => 'cart_enabled',
                                            'noteOff' => 'When off, the cart icon, Add to Cart buttons, cart page and checkout are hidden, and all cart/checkout requests are rejected.',
                                        ])
                                    </div>

                                    <div class="mt-2 flex justify-end">
                                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">Save Changes</button>
                                    </div>
                                </form>
                            </div>

                            <div class="mt-4 border-t border-gray-100 pt-6 dark:border-gray-800">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Product Visibility</p>
                                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Choose how sold-out products appear across the storefront.</p>

                                <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-3">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="section" value="products" />

                                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                                        @include('admin.partials.settings-toggle', [
                                            'name' => 'show_out_of_stock',
                                            'label' => 'Show out-of-stock products',
                                            'help' => 'When disabled, sold-out products are hidden from the shop, categories, search, and homepage.',
                                            'enabled' => settings('show_out_of_stock') === '1',
                                            'errorKey' => 'show_out_of_stock',
                                            'noteOff' => 'When off, sold-out products are hidden everywhere on the storefront, and the product page of a sold-out item returns 404.',
                                        ])
                                    </div>

                                    <div class="mt-2 flex justify-end">
                                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- SHIPPING / NCM COURIER --}}
                    <div x-cloak :class="active === 'shipping' ? '' : 'hidden'">
                        <form method="POST" action="{{ route('admin.settings.update') }}" class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="section" value="ncm" />

                            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Shipping</h3>
                            <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">NCM Courier (Nepal Can Move) configuration. Shipments are created automatically after checkout and payment when enabled.</p>

                            <div class="mt-6 divide-y divide-gray-100 border-y border-gray-100 dark:divide-gray-800 dark:border-gray-800">
                                @include('admin.partials.settings-toggle', [
                                    'name' => 'ncm_enabled',
                                    'label' => 'Enable NCM shipments',
                                    'help' => 'Automatically create a courier shipment for every new order.',
                                    'enabled' => settings('ncm_enabled') === '1',
                                    'errorKey' => 'ncm_enabled',
                                    'noteOff' => 'When off, no NCM API calls are made and no courier shipments are created. Checkout keeps working with the store\'s free delivery instead.',
                                ])
                            </div>

                            @if (empty($ncmBranches))
                                <p class="mt-4 rounded-lg bg-warning-50 px-3 py-2 text-xs text-warning-700 dark:bg-warning-500/15 dark:text-warning-500">NCM branches could not be loaded from the API. Check that NCM_API_TOKEN and NCM_BASE_URL are configured.</p>
                            @endif

                            <div class="mt-6">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Courier Configuration</p>
                                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Branch details used to calculate delivery charges and create shipments.</p>

                                <div class="mt-4 grid grid-cols-1 gap-5 md:grid-cols-2">
                                    <div class="md:col-span-2">
                                        <label for="shop_location" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Shop Location</label>
                                        <input type="text" name="shop_location" id="shop_location" value="{{ old('shop_location', $ncm['shop_location']) }}" maxlength="191" placeholder="Ram Mandir, Butwal, Rupandehi, Nepal"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                                        @error('shop_location')
                                            <p class="mt-1.5 text-xs text-error-500">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Physical address of your store. Delivery charges are calculated from the pickup branch below.</p>
                                    </div>

                                    <div>
                                        <label for="ncm_from_branch" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Pickup (From) Branch</label>
                                        <select name="ncm_from_branch" id="ncm_from_branch"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                                            <option value="">Select a branch</option>
                                            @foreach ($ncmBranches as $branch)
                                                <option value="{{ $branch['name'] }}" {{ $ncm['from_branch'] === $branch['name'] ? 'selected' : '' }}>{{ $branch['name'] }}@if ($branch['district']) ({{ $branch['district'] }})@endif</option>
                                            @endforeach
                                        </select>
                                        @error('ncm_from_branch')
                                            <p class="mt-1.5 text-xs text-error-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="ncm_to_branch" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Destination (To) Branch</label>
                                        <select name="ncm_to_branch" id="ncm_to_branch"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                                            <option value="">Select a branch</option>
                                            @foreach ($ncmBranches as $branch)
                                                <option value="{{ $branch['name'] }}" {{ $ncm['to_branch'] === $branch['name'] ? 'selected' : '' }}>{{ $branch['name'] }}@if ($branch['district']) ({{ $branch['district'] }})@endif</option>
                                            @endforeach
                                        </select>
                                        @error('ncm_to_branch')
                                            <p class="mt-1.5 text-xs text-error-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="md:col-span-2">
                                        <p class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Delivery Type</p>
                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                            @foreach ($ncmDeliveryTypes as $value => $label)
                                                <label class="ss-opt">
                                                    <input type="radio" name="ncm_delivery_type" value="{{ $value }}" class="sr-only" {{ $ncm['delivery_type'] === $value ? 'checked' : '' }} />
                                                    <span class="ss-row-item flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm font-medium text-gray-700">
                                                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M1 3h15v13H1zM16 8h4l3 3v5h-7z" /><circle cx="5.5" cy="18.5" r="1.5" /><circle cx="18.5" cy="18.5" r="1.5" /></svg>
                                                        {{ $label }}
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                        @error('ncm_delivery_type')
                                            <p class="mt-1.5 text-xs text-error-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="ncm_default_weight" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Default Weight (kg)</label>
                                        <input type="text" name="ncm_default_weight" id="ncm_default_weight" value="{{ $ncm['default_weight'] }}" maxlength="10" placeholder="1"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                                        @error('ncm_default_weight')
                                            <p class="mt-1.5 text-xs text-error-500">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 rounded-xl border border-gray-200 bg-gray-50 p-5 dark:border-gray-800 dark:bg-gray-900">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Webhook</p>
                                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Register this URL with NCM to receive automatic shipment status updates.</p>

                                <div class="mt-4 grid grid-cols-1 gap-5 md:grid-cols-2">
                                    <div class="md:col-span-2">
                                        <label for="ncm_webhook_secret" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Webhook Secret</label>
                                        <input type="text" name="ncm_webhook_secret" id="ncm_webhook_secret" value="{{ $ncm['webhook_secret'] }}" maxlength="191" placeholder="A private key appended to the webhook URL"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                                        @error('ncm_webhook_secret')
                                            <p class="mt-1.5 text-xs text-error-500">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">NCM validates webhook requests with a secret passed as a query parameter. Leave empty to accept all requests.</p>
                                    </div>

                                    <div class="md:col-span-2">
                                        <label for="ncm_webhook_url" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Webhook URL <span class="font-normal text-gray-400">(read-only)</span></label>
                                        <div class="flex gap-2">
                                            <input type="text" id="ncm_webhook_url" readonly value="{{ $ncm['webhook_url'] }}"
                                                class="w-full flex-1 cursor-not-allowed rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5 font-mono text-xs text-gray-500 dark:border-gray-700 dark:bg-black dark:text-gray-400" />
                                            <button type="button" onclick="copyWebhookUrl(this)" data-url="{{ $ncm['webhook_url'] }}"
                                                class="inline-flex shrink-0 items-center gap-2 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="9" y="9" width="12" height="12" rx="2" /><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" /></svg>
                                                Copy
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5 flex flex-wrap gap-3 border-t border-gray-200 pt-5 dark:border-gray-800">
                                    <form method="POST" action="{{ route('admin.settings.ncm.register-webhook') }}">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" /></svg>
                                            Register Webhook
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.settings.ncm.test-webhook') }}">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" /><circle cx="12" cy="12" r="3" /></svg>
                                            Send Test Webhook
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end">
                                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">Save Changes</button>
                            </div>
                        </form>
                    </div>

                    {{-- CUSTOMER --}}
                    <div x-cloak :class="active === 'customer' ? '' : 'hidden'">
                        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Customer</h3>
                            <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Registration, reviews and wishlist preferences for your customers.</p>

                            <div class="mt-6">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Customer Registration</p>
                                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Control who can create an account on your storefront.</p>

                                <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-3">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="section" value="registration" />

                                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                                        @include('admin.partials.settings-toggle', [
                                            'name' => 'customer_registration',
                                            'label' => 'Allow customer registration',
                                            'help' => 'Allow visitors to create new customer accounts.',
                                            'enabled' => settings('customer_registration') === '1',
                                            'errorKey' => 'customer_registration',
                                        ])
                                    </div>

                                    <div class="mt-2 flex justify-end">
                                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">Save Changes</button>
                                    </div>
                                </form>
                            </div>

                            <div class="mt-4 border-t border-gray-100 pt-6 dark:border-gray-800">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Reviews &amp; Ratings</p>
                                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Let customers share feedback on the products they buy.</p>

                                <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-3">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="section" value="reviews" />

                                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                                        @include('admin.partials.settings-toggle', [
                                            'name' => 'reviews_enabled',
                                            'label' => 'Enable reviews & ratings',
                                            'help' => 'Allow customers to submit reviews and star ratings.',
                                            'enabled' => settings('reviews_enabled') === '1',
                                            'errorKey' => 'reviews_enabled',
                                        ])
                                    </div>

                                    <div class="divide-y divide-gray-100 pl-9 dark:divide-gray-800">
                                        @include('admin.partials.settings-toggle', [
                                            'name' => 'review_approval',
                                            'label' => 'Require admin approval before publishing',
                                            'help' => 'New reviews stay hidden until an admin approves them.',
                                            'enabled' => settings('review_approval') === '1',
                                            'errorKey' => 'review_approval',
                                        ])
                                    </div>

                                    <div class="mt-2 flex justify-end">
                                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">Save Changes</button>
                                    </div>
                                </form>
                            </div>

                            <div class="mt-4 border-t border-gray-100 pt-6 dark:border-gray-800">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Wishlist</p>
                                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Control the wishlist feature on the storefront.</p>

                                <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-3">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="section" value="wishlist" />

                                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                                        @include('admin.partials.settings-toggle', [
                                            'name' => 'wishlist_enabled',
                                            'label' => 'Enable wishlist',
                                            'help' => 'Hides the wishlist from the storefront when turned off.',
                                            'enabled' => settings('wishlist_enabled') === '1',
                                            'errorKey' => 'wishlist_enabled',
                                        ])
                                    </div>

                                    <div class="mt-2 flex justify-end">
                                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- SYSTEM --}}
                    <div x-cloak :class="active === 'system' ? '' : 'hidden'">
                        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Maintenance Mode</h3>
                                    <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Customers will see the maintenance page while administrators can still access the admin area.</p>
                                </div>
                                @if (settings('maintenance_mode') === '1')
                                    <span class="inline-flex shrink-0 items-center gap-2 rounded-full border border-error-200 bg-error-50 px-3 py-1 text-xs font-semibold text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-500">
                                        <span class="h-1.5 w-1.5 rounded-full bg-error-500"></span> Offline
                                    </span>
                                @else
                                    <span class="inline-flex shrink-0 items-center gap-2 rounded-full border border-success-200 bg-success-50 px-3 py-1 text-xs font-semibold text-success-700 dark:border-success-500/30 dark:bg-success-500/15 dark:text-success-500">
                                        <span class="h-1.5 w-1.5 rounded-full bg-success-500"></span> Online
                                    </span>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-4">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="section" value="maintenance" />

                                <div class="divide-y divide-gray-100 dark:divide-gray-800">
                                    @include('admin.partials.settings-toggle', [
                                        'name' => 'maintenance_mode',
                                        'label' => 'Put the store in maintenance',
                                        'help' => 'Temporarily take your storefront offline for maintenance.',
                                        'enabled' => settings('maintenance_mode') === '1',
                                        'errorKey' => 'maintenance_mode',
                                    ])
                                </div>

                                <div class="mt-2 flex justify-end">
                                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">Save Changes</button>
                                </div>
                            </form>
                        </div>

                        <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Security</h3>
                            <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Protect your admin account and active sessions.</p>

                            <div class="mt-6">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Change Password</p>
                                <form method="POST" action="{{ route('admin.profile.password') }}" class="mt-3">
                                    @csrf
                                    @method('PATCH')
                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                        <div>
                                            <label for="current_password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Current Password</label>
                                            <input type="password" name="current_password" id="current_password"
                                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                                            @error('current_password')
                                                <p class="mt-1.5 text-xs text-error-500">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">New Password</label>
                                            <input type="password" name="password" id="password"
                                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                                            @error('password')
                                                <p class="mt-1.5 text-xs text-error-500">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Confirm New Password</label>
                                            <input type="password" name="password_confirmation" id="password_confirmation"
                                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                                        </div>
                                    </div>
                                    <div class="mt-4 flex justify-end">
                                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">Update Password</button>
                                    </div>
                                </form>
                            </div>

                            <div class="mt-6 border-t border-gray-100 pt-6 dark:border-gray-800">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Sign Out of All Other Devices</p>
                                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Keep this session and log every other admin session out. You must enter your password.</p>

                                <form method="POST" action="{{ route('admin.settings.logout-others') }}" class="mt-3">
                                    @csrf
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                        <input type="password" name="password" placeholder="Your password"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none sm:max-w-xs dark:border-gray-700 dark:bg-black dark:text-white" />
                                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" /></svg>
                                            Log Out Other Devices
                                        </button>
                                    </div>
                                    @error('password')
                                        <p class="mt-2 text-xs text-error-500">{{ $message }}</p>
                                    @enderror
                                </form>
                            </div>
                        </div>

                        <div class="mt-6 rounded-2xl border border-error-200 bg-white p-5 dark:border-error-500/25 dark:bg-white/[0.03] md:p-6">
                            <div class="flex items-center gap-2.5">
                                <svg class="h-5 w-5 text-error-600 dark:text-error-500" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" /></svg>
                                <h3 class="text-base font-semibold text-error-700 dark:text-error-500">Danger Zone</h3>
                            </div>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">These actions are destructive and should be used carefully. They only affect settings, never your business data.</p>

                            <div class="mt-4 divide-y divide-gray-100 dark:divide-gray-800">
                                <div class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="pr-6">
                                        <p class="text-sm font-medium text-gray-800 dark:text-white/90">Clear application cache</p>
                                        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Clears cached views, config, routes and the application cache.</p>
                                    </div>
                                    <form method="POST" action="{{ route('admin.settings.clear-cache') }}" onsubmit="return confirm('Clear all application caches?')">
                                        @csrf
                                        <button type="submit" class="inline-flex shrink-0 items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">Clear Cache</button>
                                    </form>
                                </div>

                                <div class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="pr-6">
                                        <p class="text-sm font-medium text-error-700 dark:text-error-500">Reset all settings</p>
                                        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Restores every control-center setting to its default. Customers, orders, products and reviews are untouched.</p>
                                    </div>
                                    <form method="POST" action="{{ route('admin.settings.reset') }}" onsubmit="return confirm('This resets ALL settings to their defaults. Customers, orders, products and other business data are NOT affected. Continue?')">
                                        @csrf
                                        <button type="submit" class="inline-flex shrink-0 items-center gap-2 rounded-lg bg-error-500 px-4 py-2 text-sm font-medium text-white hover:bg-error-600">Reset Settings</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.settingsTab = function (key) {
            const url = new URL(window.location.href);
            url.searchParams.set('tab', key);
            history.replaceState(null, '', url.toString());
        };

        window.copyWebhookUrl = function (button) {
            const value = button.dataset.url || '';
            if (!navigator.clipboard || !value) {
                return;
            }
            navigator.clipboard.writeText(value).then(() => {
                const original = button.textContent;
                button.textContent = 'Copied';
                setTimeout(() => { button.textContent = original; }, 1600);
            });
        };
    </script>
@endpush
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Tech Spot') }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/techspot.jpg') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-dark font-sans antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">

        {{-- Desktop Decorative Panel --}}
        <div class="hidden lg:flex lg:w-5/12 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-dark via-dark-200 to-dark"></div>
            <div class="absolute top-0 left-0 w-full h-full opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23000000&quot; fill-opacity=&quot;1&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            <div class="relative z-10 flex flex-col items-center justify-center w-full px-12">
                <div class="mb-8">
                    <div class="w-20 h-20 rounded-2xl bg-charcoal flex items-center justify-center shadow-lg">
                        <svg class="w-10 h-10 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25zm.75-12h9v9h-9v-9z" />
                        </svg>
                    </div>
                </div>
                <h1 class="font-heading text-4xl font-bold text-charcoal tracking-tight">TECH SPOT</h1>
                <div class="w-16 h-0.5 bg-gold mx-auto mt-4 mb-6 rounded-full"></div>
                <p class="text-charcoal-light text-lg font-light text-center leading-relaxed max-w-xs">Premium Technology for Modern Living</p>
                <div class="mt-16 grid grid-cols-3 gap-6 text-center">
                    <div>
                        <div class="text-2xl font-heading font-bold text-gold">500+</div>
                        <div class="text-xs text-charcoal-light mt-1 uppercase tracking-wider">Products</div>
                    </div>
                    <div>
                        <div class="text-2xl font-heading font-bold text-gold">50K+</div>
                        <div class="text-xs text-charcoal-light mt-1 uppercase tracking-wider">Customers</div>
                    </div>
                    <div>
                        <div class="text-2xl font-heading font-bold text-gold">4.9</div>
                        <div class="text-xs text-charcoal-light mt-1 uppercase tracking-wider">Rating</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Content Area --}}
        <div class="w-full lg:w-7/12 flex items-center justify-center px-6 py-12 lg:py-0 min-h-screen">
            <div class="w-full max-w-md">

                {{-- Mobile Logo --}}
                <div class="lg:hidden text-center mb-8">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-xl bg-charcoal mb-3 shadow-md">
                        <svg class="w-7 h-7 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25zm.75-12h9v9h-9v-9z" />
                        </svg>
                    </div>
                    <h1 class="font-heading text-2xl font-bold text-charcoal tracking-tight">TECH SPOT</h1>
                    <p class="text-charcoal-light text-sm mt-1">Premium Technology for Modern Living</p>
                </div>

                {{-- Card Container --}}
                <div class="card bg-dark-100 rounded-2xl shadow-sm border border-border p-8 sm:p-10">
                    {{ $slot }}
                </div>

                {{-- Footer --}}
                <p class="text-center text-xs text-charcoal-light mt-8">
                    &copy; {{ date('Y') }} Tech Spot. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</body>
</html>

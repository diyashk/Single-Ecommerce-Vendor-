<footer class="bg-[#141416] text-white mt-20">
    {{-- Newsletter --}}
    <div class="border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
                <div>
                    <h3 class="font-heading text-xl font-semibold">Stay in the loop</h3>
                    <p class="text-sm text-white/50 mt-1">Get the latest on new arrivals, exclusive offers, and more.</p>
                </div>
                <div class="flex w-full lg:w-auto">
                    <input type="email" placeholder="Enter your email" class="flex-1 lg:w-80 px-4 py-3 bg-white/5 border border-white/10 rounded-l-btn text-sm text-white placeholder-white/30 outline-none focus:border-gold transition-colors">
                    <button class="btn-primary rounded-l-none rounded-r-btn px-6">Subscribe</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Footer --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 lg:gap-12">
            {{-- Brand --}}
            <div class="col-span-2 md:col-span-1">
                <a href="{{ route('home') }}" class="font-heading text-xl font-bold tracking-[0.08em]">TECH SPOT</a>
                <p class="mt-4 text-sm text-white/40 leading-relaxed max-w-xs">Premium technology for modern living. Curated gadgets for the way you live, work, create, and play.</p>
                <div class="flex items-center gap-3 mt-6">
                    <a href="#" class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-white/40 hover:bg-gold hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-white/40 hover:bg-gold hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 01.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12.017 24 18.635 24 24.017 18.633 24.017 12.013 24.017 5.393 18.635.026 12.017.026V0z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-full bg-white/5 flex items-center justify-center text-white/40 hover:bg-gold hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Shop --}}
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-white/70 mb-4">Shop</h4>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('shop', ['category' => 'smartphones']) }}" class="text-sm text-white/40 hover:text-gold transition-colors">Smartphones</a></li>
                    <li><a href="{{ route('shop', ['category' => 'laptops']) }}" class="text-sm text-white/40 hover:text-gold transition-colors">Laptops</a></li>
                    <li><a href="{{ route('shop', ['category' => 'audio']) }}" class="text-sm text-white/40 hover:text-gold transition-colors">Audio</a></li>
                    <li><a href="{{ route('shop', ['category' => 'gaming']) }}" class="text-sm text-white/40 hover:text-gold transition-colors">Gaming</a></li>
                    <li><a href="{{ route('shop', ['category' => 'accessories']) }}" class="text-sm text-white/40 hover:text-gold transition-colors">Accessories</a></li>
                </ul>
            </div>

            {{-- Customer Service --}}
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-white/70 mb-4">Support</h4>
                <ul class="space-y-2.5">
                    <li><a href="#" class="text-sm text-white/40 hover:text-gold transition-colors">Contact Us</a></li>
                    <li><a href="#" class="text-sm text-white/40 hover:text-gold transition-colors">Shipping Info</a></li>
                    <li><a href="#" class="text-sm text-white/40 hover:text-gold transition-colors">Returns & Exchanges</a></li>
                    <li><a href="#" class="text-sm text-white/40 hover:text-gold transition-colors">FAQs</a></li>
                    <li><a href="#" class="text-sm text-white/40 hover:text-gold transition-colors">Warranty</a></li>
                </ul>
            </div>

            {{-- Account --}}
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-white/70 mb-4">Account</h4>
                <ul class="space-y-2.5">
                    @auth
                    <li><a href="{{ route('customer.dashboard') }}" class="text-sm text-white/40 hover:text-gold transition-colors">My Account</a></li>
                    <li><a href="{{ route('customer.orders') }}" class="text-sm text-white/40 hover:text-gold transition-colors">Orders</a></li>
                    <li><a href="{{ route('customer.wishlist') }}" class="text-sm text-white/40 hover:text-gold transition-colors">Wishlist</a></li>
                    @else
                    <li><a href="{{ route('login') }}" class="text-sm text-white/40 hover:text-gold transition-colors">Sign In</a></li>
                    <li><a href="{{ route('register') }}" class="text-sm text-white/40 hover:text-gold transition-colors">Create Account</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </div>

    {{-- Bottom Bar --}}
    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs text-white/30">&copy; {{ date('Y') }} Tech Spot. All rights reserved.</p>
            <div class="flex items-center gap-4 text-xs text-white/30">
                <a href="#" class="hover:text-white/60 transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-white/60 transition-colors">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

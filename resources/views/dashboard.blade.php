<x-app-layout>
    <!-- 1. CLEAN FULL-BREATH HERO (With Floating Heart Animation on Right) -->
    <section class="max-w-7xl mx-auto px-6 sm:px-10 pt-16 pb-20 relative">
        <div class="grid lg:grid-cols-12 gap-10 items-center">

            <!-- Left Content -->
            <div class="lg:col-span-7 space-y-7 relative z-10">
                <div class="inline-flex items-center gap-2.5 text-xs font-semibold uppercase tracking-[0.2em] text-rose-300">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                    Emergency Response System
                </div>

                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold tracking-tight text-white leading-[1.05]">
                    Every second<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-rose-400 via-red-400 to-amber-200">
                        carries a pulse.
                    </span>
                </h1>

                <p class="text-slate-400 text-lg sm:text-xl leading-relaxed max-w-xl">
                    Connect with verified blood donors inside a 10 km radius and track critical emergency medicines — built for calm clarity under pressure.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('blood-requests.create') }}"
                       class="px-7 py-3.5 rounded-full bg-rose-600 hover:bg-rose-500 text-white font-semibold text-sm shadow-lg shadow-rose-900/50 transition transform hover:-translate-y-0.5">
                        Post Blood Request &rarr;
                    </a>
                    <a href="{{ route('medicine-stocks.create') }}"
                       class="px-7 py-3.5 rounded-full bg-white/5 hover:bg-white/10 text-slate-200 border border-white/15 font-semibold text-sm transition">
                        Add Medicine Stock
                    </a>
                </div>

                <!-- Minimal Inline Stats Strip -->
                <div class="pt-8 border-t border-white/10 grid grid-cols-3 gap-6 max-w-xl">
                    <div>
                        <div class="text-3xl font-bold text-white">{{ \App\Models\BloodRequest::where('status', 'open')->count() }}</div>
                        <div class="text-xs text-slate-400 mt-1 uppercase tracking-wider">Open Requests</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-white">{{ \App\Models\User::where('is_available', true)->count() }}</div>
                        <div class="text-xs text-slate-400 mt-1 uppercase tracking-wider">Ready Donors</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-amber-200">{{ \App\Models\MedicineStock::where('is_expiring_soon', true)->count() }}</div>
                        <div class="text-xs text-slate-400 mt-1 uppercase tracking-wider">Expiring Soon</div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Floating Heart + Moving Red Gradient Blobs -->
            <div class="lg:col-span-5 relative flex items-center justify-center min-h-[340px]">
                <!-- Animated Red Gradient Blobs behind Heart -->
                <div class="blob-1 absolute w-64 h-64 rounded-full bg-gradient-to-tr from-red-600/50 to-rose-500/35 blur-3xl pointer-events-none"></div>
                <div class="blob-2 absolute w-56 h-56 rounded-full bg-gradient-to-bl from-rose-700/45 to-amber-500/20 blur-3xl pointer-events-none -bottom-4 right-4"></div>

                <!-- Expanding Pulse Rings -->
                <div class="pulse-ring absolute w-52 h-52 rounded-full border border-rose-500/40"></div>
                <div class="pulse-ring absolute w-52 h-52 rounded-full border border-rose-400/30" style="animation-delay: 1.3s;"></div>

                <!-- Floating Heart Core -->
                <div class="animate-heart-float relative z-10 flex items-center justify-center">
                    <div class="w-44 h-44 rounded-full bg-gradient-to-br from-rose-600/30 to-red-950/60 border border-rose-400/40 backdrop-blur-xl flex items-center justify-center shadow-[0_0_65px_rgba(244,63,94,0.45)] animate-heartbeat">
                        <svg class="w-24 h-24 text-rose-400" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subtle Live ECG Heartbeat SVG Line -->
        <div class="mt-14 w-full overflow-hidden opacity-80">
            <svg viewBox="0 0 1000 100" class="w-full h-20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path class="ecg-path"
                      d="M0 50 H180 L205 50 L225 18 L245 84 L265 35 L280 50 H520 L545 50 L565 15 L585 88 L605 32 L620 50 H860 L885 50 L905 22 L925 80 L945 50 H1000"
                      stroke="url(#ecgGrad)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                <defs>
                    <linearGradient id="ecgGrad" x1="0" y1="0" x2="1000" y2="0" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#f43f5e" stop-opacity="0.1"/>
                        <stop offset="0.5" stop-color="#fb7185"/>
                        <stop offset="1" stop-color="#fde68a" stop-opacity="0.2"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
    </section>

    <!-- 2. SCROLLABLE BIG SHOWCASE CARDS -->
    <section class="max-w-7xl mx-auto px-6 sm:px-10 space-y-12 pb-20">

        <!-- BIG CARD 1: Blood Relay Module -->
        <div class="reveal-card rounded-[2rem] bg-gradient-to-br from-[#191015] to-[#110c10] border border-white/10 p-10 sm:p-14 grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-5">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-rose-400">01 / Blood Relay</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-white leading-tight">
                    Emergency requests matched in seconds.
                </h2>
                <p class="text-slate-400 text-base leading-relaxed max-w-lg">
                    View every active emergency ticket, check 90-day safe donation eligibility, and accept relays with an instant <span class="text-rose-300 font-semibold">RLY-XXXXXX</span> confirmation code.
                </p>
                <a href="{{ route('blood-requests.index') }}"
                   class="inline-flex items-center gap-2 text-rose-300 hover:text-white font-semibold text-sm pt-2 transition">
                    Open Blood Requests &rarr;
                </a>
            </div>
            <div class="lg:col-span-5 flex items-center justify-center">
                <div class="w-48 h-48 rounded-full bg-rose-600/15 border border-rose-500/30 flex items-center justify-center relative">
                    <div class="w-32 h-32 rounded-full bg-rose-600/25 border border-rose-400/40 flex items-center justify-center">
                        <span class="text-4xl font-extrabold text-rose-300 tracking-tight">O+</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- BIG CARD 2: Live 10 km Geo-Radar -->
        <div class="reveal-card rounded-[2rem] bg-gradient-to-br from-[#12111b] to-[#0d0c13] border border-white/10 p-10 sm:p-14 grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5 flex items-center justify-center order-2 lg:order-1">
                <div class="relative w-56 h-56 rounded-full border border-rose-500/35 bg-[#190c12] overflow-hidden flex items-center justify-center">
                    <div class="absolute w-36 h-36 rounded-full border border-rose-500/20"></div>
                    <div class="absolute w-20 h-20 rounded-full border border-rose-500/20"></div>
                    <div class="absolute inset-0 radar-sweep rounded-full"></div>
                    <div class="w-3.5 h-3.5 rounded-full bg-amber-200 shadow-[0_0_15px_#fde68a] z-10"></div>
                    <span class="absolute top-12 left-14 w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                    <span class="absolute bottom-14 right-14 w-2.5 h-2.5 rounded-full bg-rose-400 animate-ping" style="animation-delay:0.8s;"></span>
                </div>
            </div>
            <div class="lg:col-span-7 space-y-5 order-1 lg:order-2">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-amber-300">02 / Geo-Radius Scan</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-white leading-tight">
                    Smart 10 km Haversine radar matching.
                </h2>
                <p class="text-slate-400 text-base leading-relaxed max-w-lg">
                    Instead of forwarding messages across groups, the platform automatically surfaces eligible donors closest to the hospital coordinates.
                </p>
                <a href="{{ route('blood-requests.create') }}"
                   class="inline-flex items-center gap-2 text-amber-200 hover:text-white font-semibold text-sm pt-2 transition">
                    Create Geo-Matched Request &rarr;
                </a>
            </div>
        </div>

        <!-- BIG CARD 3: Emergency Medicine Inventory -->
        <div class="reveal-card rounded-[2rem] bg-gradient-to-br from-[#161312] to-[#0f0c0b] border border-white/10 p-10 sm:p-14 grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-5">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-400">03 / Medicine Inventory</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-white leading-tight">
                    Live expiry countdown &amp; direct pharmacy contact.
                </h2>
                <p class="text-slate-400 text-base leading-relaxed max-w-lg">
                    Track critical medicines like antivenom and insulin with exact days remaining, pharmacy location, and click-to-call contact numbers.
                </p>
                <a href="{{ route('medicine-stocks.index') }}"
                   class="inline-flex items-center gap-2 text-emerald-300 hover:text-white font-semibold text-sm pt-2 transition">
                    Explore Medicine Stocks &rarr;
                </a>
            </div>
            <div class="lg:col-span-5 flex items-center justify-center">
                <div class="w-full max-w-xs rounded-2xl bg-white/[0.04] border border-white/10 p-6 space-y-3">
                    <div class="flex justify-between text-xs text-slate-400 uppercase tracking-wider">
                        <span>Total Tracked</span>
                        <span class="text-emerald-300 font-bold">Live</span>
                    </div>
                    <div class="text-5xl font-bold text-white">{{ \App\Models\MedicineStock::count() }}</div>
                    <div class="text-xs text-amber-200 pt-1">
                        {{ \App\Models\MedicineStock::where('is_expiring_soon', true)->count() }} items expiring within 7 days
                    </div>
                </div>
            </div>
        </div>

    </section>
</x-app-layout>
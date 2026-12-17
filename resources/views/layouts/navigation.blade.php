<nav class="bg-[#0b090c]/85 backdrop-blur-md border-b border-white/10 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 sm:px-10">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center space-x-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 text-white font-bold text-lg tracking-tight">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-pulse"></span>
                    <span>Blood<span class="text-rose-500">Relay</span></span>
                </a>

                <div class="hidden md:flex items-center space-x-2">
                    <a href="{{ route('dashboard') }}"
                       class="px-3.5 py-1.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-rose-500/15 text-rose-300 border border-rose-500/30' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('blood-requests.index') }}"
                       class="px-3.5 py-1.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('blood-requests.*') ? 'bg-rose-500/15 text-rose-300 border border-rose-500/30' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                        Blood Requests
                    </a>
                    <a href="{{ route('medicine-stocks.index') }}"
                       class="px-3.5 py-1.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('medicine-stocks.*') ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                        Medicine Stocks
                    </a>
                </div>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('profile.edit') }}" class="hidden sm:inline-block text-sm text-slate-300 hover:text-white transition">
                    {{ Auth::user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-white/10 hover:bg-rose-600 text-slate-200 hover:text-white border border-white/10 transition">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
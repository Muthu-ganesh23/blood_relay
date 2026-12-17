<x-app-layout>
    <div class="max-w-7xl mx-auto px-6 sm:px-10 py-10 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-3xl font-bold text-white tracking-tight">Medicine Stocks</h2>
                <p class="text-sm text-slate-400 mt-1">Track emergency medicines, expiry countdown, location &amp; contact numbers.</p>
            </div>
            <button type="button" onclick="document.getElementById('addMedicineForm').classList.toggle('hidden')"
                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm shadow-lg shadow-emerald-900/40 transition">
                + Add Medicine
            </button>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-200 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Toggleable Add Medicine Form -->
        <div id="addMedicineForm" class="{{ $errors->any() ? '' : 'hidden' }} royal-glass rounded-3xl p-7 shadow-2xl">
            <h3 class="text-lg font-bold text-white mb-5">Add Medicine Stock</h3>
            <form method="POST" action="{{ route('medicine-stocks.store') }}" class="space-y-4">
                @csrf
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="glow-group">
                        <input type="text" name="medicine_name" required placeholder=" " class="glow-input">
                        <label class="glow-label">Medicine Name (e.g., Antivenom)</label>
                    </div>
                    <div class="glow-group">
                        <input type="text" name="category" placeholder=" " class="glow-input">
                        <label class="glow-label">Category (e.g., Insulin, Antibiotics)</label>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div class="glow-group">
                        <input type="number" name="quantity" min="1" required placeholder=" " class="glow-input">
                        <label class="glow-label">Quantity</label>
                    </div>
                    <div class="glow-group">
                        <input type="date" name="expiry_date" required placeholder=" " class="glow-input">
                        <label class="glow-label">Expiry Date</label>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div class="glow-group">
                        <input type="text" name="location" required placeholder=" " class="glow-input">
                        <label class="glow-label">Pharmacy / Hospital Location</label>
                    </div>
                    <div class="glow-group">
                        <input type="text" name="contact_phone" required placeholder=" " class="glow-input">
                        <label class="glow-label">Contact Phone Number</label>
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                            class="px-7 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm shadow-lg shadow-emerald-900/40 transition">
                        Save Medicine Stock
                    </button>
                </div>
            </form>
        </div>

        <!-- Medicine Stocks Table -->
        <div class="royal-glass rounded-2xl shadow-2xl overflow-x-auto">
            <table class="min-w-full divide-y divide-white/10 text-sm">
                <thead class="bg-white/5">
                    <tr>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Medicine</th>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Qty</th>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Expiry &amp; Days Left</th>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Pharmacy / Hospital</th>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Location</th>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Contact</th>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse($stocks as $stock)
                        @php
                            $daysLeft = (int) now()->startOfDay()->diffInDays($stock->expiry_date->startOfDay(), false);
                        @endphp
                        <tr class="hover:bg-white/5 transition">
                            <td class="px-5 py-4">
                                <div class="font-bold text-white">{{ $stock->medicine_name }}</div>
                                <div class="text-xs text-slate-400">{{ $stock->category ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-4 font-semibold text-white">{{ $stock->quantity }}</td>
                            <td class="px-5 py-4">
                                <div class="text-slate-200">{{ $stock->expiry_date->format('d M Y') }}</div>
                                @if($daysLeft < 0)
                                    <span class="text-xs font-bold text-red-400">Expired {{ abs($daysLeft) }}d ago</span>
                                @elseif($daysLeft === 0)
                                    <span class="text-xs font-bold text-red-400">Expires Today!</span>
                                @elseif($daysLeft <= 7)
                                    <span class="text-xs font-bold text-amber-300">{{ $daysLeft }} day{{ $daysLeft > 1 ? 's' : '' }} left</span>
                                @else
                                    <span class="text-xs font-semibold text-emerald-300">{{ $daysLeft }} days left</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-200 font-medium">{{ $stock->pharmacy->name }}</td>
                            <td class="px-5 py-4 text-slate-300">{{ $stock->location ?? '-' }}</td>
                            <td class="px-5 py-4">
                                @if($stock->contact_phone)
                                    <a href="tel:{{ $stock->contact_phone }}"
                                       class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 hover:bg-emerald-500/30 transition">
                                        {{ $stock->contact_phone }}
                                    </a>
                                @else
                                    <span class="text-slate-500">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @if($daysLeft < 0)
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-red-600/30 text-red-300 border border-red-500/40">Expired</span>
                                @elseif($stock->is_expiring_soon || $daysLeft <= 7)
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-amber-500/20 text-amber-300 border border-amber-400/30">Expiring Soon</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">Available</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                No medicine stock added yet. Click <strong class="text-white">+ Add Medicine</strong> above to add one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
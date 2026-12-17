<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-red-950 text-white py-10 px-4">
        <div class="max-w-5xl mx-auto space-y-6">
            <a href="{{ route('blood-requests.index') }}" class="inline-block text-sm text-red-400 hover:underline">&larr; Back to Blood Requests</a>

            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-500/20 border border-emerald-400/40 text-emerald-200 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white/5 backdrop-blur border border-white/10 p-6 rounded-2xl shadow-2xl">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div>
                        <span class="px-3 py-1 text-xs font-extrabold rounded-lg bg-red-500/20 text-red-300 border border-red-400/30">
                            {{ $bloodRequest->blood_group }} &bull; {{ $bloodRequest->units_needed }} Units
                        </span>
                        <h3 class="text-2xl font-extrabold mt-3">{{ $bloodRequest->hospital_name }}</h3>
                        <p class="text-slate-300 text-sm mt-1">
                            Patient: <strong class="text-white">{{ $bloodRequest->patient_name }}</strong> &bull;
                            Contact: <strong class="text-white">{{ $bloodRequest->contact_phone }}</strong>
                        </p>
                        @if($bloodRequest->notes)
                            <p class="text-sm text-slate-400 mt-2">{{ $bloodRequest->notes }}</p>
                        @endif
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-red-600/30 text-red-200 border border-red-500/40">
                        {{ $bloodRequest->urgency }}
                    </span>
                </div>

                <form method="POST" action="{{ route('blood-requests.respond', $bloodRequest->id) }}" class="mt-6 border-t border-white/10 pt-5">
                    @csrf
                    <label class="block text-sm font-medium text-slate-200 mb-2">Accept Relay & Send Message</label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="text" name="message" placeholder="I am available and on the way..."
                               class="flex-1 rounded-xl bg-slate-900/80 border border-slate-600 text-white px-4 py-2.5 text-sm focus:border-emerald-400 focus:outline-none">
                        <button type="submit"
                                class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-5 py-2.5 rounded-xl shadow-lg transition">
                            Accept Emergency Relay
                        </button>
                    </div>
                </form>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white/5 backdrop-blur border border-white/10 p-5 rounded-2xl">
                    <h4 class="font-bold text-white mb-4">Accepted Responses ({{ $bloodRequest->responses->count() }})</h4>
                    @forelse($bloodRequest->responses as $res)
                        <div class="border-b border-white/10 py-3 last:border-0 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-white">{{ $res->donor->name }}</span>
                                <span class="px-2 py-0.5 text-xs font-mono bg-sky-500/20 text-sky-300 border border-sky-400/30 rounded">
                                    {{ $res->relay_code }}
                                </span>
                            </div>
                            <p class="text-slate-400 text-xs mt-1">{{ $res->message ?? 'Accepted the emergency request' }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">No donor responses yet.</p>
                    @endforelse
                </div>

                <div class="bg-white/5 backdrop-blur border border-white/10 p-5 rounded-2xl">
                    <h4 class="font-bold text-white mb-4">Eligible Nearby Donors ({{ $eligibleDonors->count() }})</h4>
                    @forelse($eligibleDonors as $donor)
                        <div class="border-b border-white/10 py-3 last:border-0 text-sm flex items-center justify-between">
                            <div>
                                <div class="font-semibold text-white">{{ $donor->name }} ({{ $donor->blood_group }})</div>
                                <div class="text-xs text-slate-400">{{ $donor->phone ?? $donor->email }}</div>
                            </div>
                            @if(isset($donor->distance))
                                <span class="text-xs font-semibold text-emerald-300 bg-emerald-500/15 px-2 py-1 rounded">
                                    {{ number_format($donor->distance, 1) }} km
                                </span>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">No matching eligible donors found within 10 km.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
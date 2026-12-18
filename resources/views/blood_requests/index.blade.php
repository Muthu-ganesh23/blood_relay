<x-app-layout>
    <div class="max-w-7xl mx-auto px-6 sm:px-10 py-10 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-3xl font-bold text-white tracking-tight">Blood Requests</h2>
                <p class="text-sm text-slate-400 mt-1">Post an emergency request or view and accept active blood requests nearby.</p>
            </div>
            <button type="button" onclick="document.getElementById('postRequestForm').classList.toggle('hidden')"
                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-rose-600 hover:bg-rose-500 text-white font-semibold text-sm shadow-lg shadow-rose-900/40 transition">
                + Post Request
            </button>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-200 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Toggleable Post Request Form -->
        <div id="postRequestForm" class="{{ $errors->any() ? '' : 'hidden' }} royal-glass rounded-3xl p-7 shadow-2xl">
            <h3 class="text-lg font-bold text-white mb-5">Post Emergency Blood Request</h3>
            <form method="POST" action="{{ route('blood-requests.store') }}" class="space-y-4">
                @csrf
                <div class="grid md:grid-cols-3 gap-4">
                    <div class="glow-group">
                        <input type="text" name="patient_name" required placeholder=" " class="glow-input">
                        <label class="glow-label">Patient Name</label>
                    </div>
                    <div class="glow-group">
                        <select name="blood_group" required class="glow-input">
                            <option value="O+" class="bg-[#120d11]">O+</option>
                            <option value="O-" class="bg-[#120d11]">O-</option>
                            <option value="A+" class="bg-[#120d11]">A+</option>
                            <option value="A-" class="bg-[#120d11]">A-</option>
                            <option value="B+" class="bg-[#120d11]">B+</option>
                            <option value="B-" class="bg-[#120d11]">B-</option>
                            <option value="AB+" class="bg-[#120d11]">AB+</option>
                            <option value="AB-" class="bg-[#120d11]">AB-</option>
                        </select>
                        <label class="glow-label">Blood Group</label>
                    </div>
                    <div class="glow-group">
                        <input type="number" name="units_needed" min="1" value="1" required placeholder=" " class="glow-input">
                        <label class="glow-label">Units Needed</label>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-4">
                    <div class="glow-group">
                        <input type="text" name="hospital_name" required placeholder=" " class="glow-input">
                        <label class="glow-label">Hospital Name</label>
                    </div>
                    <div class="glow-group">
                        <input type="text" name="contact_phone" required placeholder=" " class="glow-input">
                        <label class="glow-label">Contact Phone</label>
                    </div>
                    <div class="glow-group">
                        <select name="urgency" required class="glow-input">
                            <option value="normal" class="bg-[#120d11]">Normal</option>
                            <option value="urgent" selected class="bg-[#120d11]">Urgent</option>
                            <option value="critical" class="bg-[#120d11]">Critical</option>
                        </select>
                        <label class="glow-label">Urgency</label>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-4">
                    <div class="glow-group">
                        <input type="text" name="latitude" placeholder=" " class="glow-input">
                        <label class="glow-label">Latitude (Optional)</label>
                    </div>
                    <div class="glow-group">
                        <input type="text" name="longitude" placeholder=" " class="glow-input">
                        <label class="glow-label">Longitude (Optional)</label>
                    </div>
                    <div class="glow-group">
                        <input type="text" name="notes" placeholder=" " class="glow-input">
                        <label class="glow-label">Notes (Optional)</label>
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                            class="px-7 py-2.5 rounded-full bg-rose-600 hover:bg-rose-500 text-white font-semibold text-sm shadow-lg shadow-rose-900/40 transition">
                        Submit Emergency Request
                    </button>
                </div>
            </form>
        </div>

        <!-- All Blood Requests Table -->
        <div class="royal-glass rounded-2xl shadow-2xl overflow-x-auto">
            <table class="min-w-full divide-y divide-white/10 text-sm">
                <thead class="bg-white/5">
                    <tr>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Patient</th>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Group</th>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Units</th>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Hospital</th>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Contact</th>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Urgency</th>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Status</th>
                        <th class="px-5 py-4 text-left font-semibold text-slate-300 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse($requests ?? $bloodRequests ?? [] as $req)
                        <tr class="hover:bg-white/5 transition">
                            <td class="px-5 py-4 font-semibold text-white">{{ $req->patient_name }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                    {{ $req->blood_group }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-slate-200">{{ $req->units_needed }}</td>
                            <td class="px-5 py-4 text-slate-300">{{ $req->hospital_name }}</td>
                            <td class="px-5 py-4">
                                <a href="tel:{{ $req->contact_phone }}" class="text-emerald-300 hover:underline font-medium">
                                    {{ $req->contact_phone }}
                                </a>
                            </td>
                            <td class="px-5 py-4 uppercase text-xs font-bold {{ $req->urgency === 'critical' ? 'text-rose-400' : ($req->urgency === 'urgent' ? 'text-amber-300' : 'text-slate-300') }}">
                                {{ $req->urgency }}
                            </td>
                            <td class="px-5 py-4 capitalize text-xs font-semibold text-slate-200">{{ $req->status }}</td>
                            <td class="px-5 py-4">
                                @if($req->status === 'open')
                                    <form method="POST" action="{{ route('blood-requests.accept', $req->id) }}">
                                        @csrf
                                        <button type="submit"
                                                class="px-4 py-1.5 rounded-full text-xs font-bold bg-emerald-600 hover:bg-emerald-500 text-white shadow-md transition">
                                            Accept Request
                                        </button>
                                    </form>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-emerald-300">
                                        {{ $req->relay_code ?? 'Accepted' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-slate-400">
                                No blood requests yet. Click <strong class="text-white">+ Post Request</strong> above to add one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <div class="max-w-2xl mx-auto px-4 py-10">
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-3xl font-black">Post Emergency Blood Request</h2>
            <a href="{{ route('blood-requests.index') }}" class="text-sm text-red-400 hover:underline">&larr; Back</a>
        </div>

        <div class="royal-glass p-7 rounded-3xl shadow-2xl">
            <form method="POST" action="{{ route('blood-requests.store') }}" class="space-y-4">
                @csrf
                <div class="glow-group">
                    <input type="text" name="patient_name" required placeholder=" " class="glow-input">
                    <label class="glow-label">Patient Name</label>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="glow-group">
                        <select name="blood_group" required class="glow-input">
                            <option value="O+" class="bg-slate-900">O+</option>
                            <option value="O-" class="bg-slate-900">O-</option>
                            <option value="A+" class="bg-slate-900">A+</option>
                            <option value="A-" class="bg-slate-900">A-</option>
                            <option value="B+" class="bg-slate-900">B+</option>
                            <option value="B-" class="bg-slate-900">B-</option>
                            <option value="AB+" class="bg-slate-900">AB+</option>
                            <option value="AB-" class="bg-slate-900">AB-</option>
                        </select>
                        <label class="glow-label">Blood Group</label>
                    </div>
                    <div class="glow-group">
                        <input type="number" name="units_needed" min="1" value="1" required placeholder=" " class="glow-input">
                        <label class="glow-label">Units Needed</label>
                    </div>
                </div>

                <div class="glow-group">
                    <input type="text" name="hospital_name" required placeholder=" " class="glow-input">
                    <label class="glow-label">Hospital Name</label>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="glow-group">
                        <input type="text" name="contact_phone" required placeholder=" " class="glow-input">
                        <label class="glow-label">Contact Phone</label>
                    </div>
                    <div class="glow-group">
                        <select name="urgency" required class="glow-input">
                            <option value="normal" class="bg-slate-900">Normal</option>
                            <option value="urgent" selected class="bg-slate-900">Urgent</option>
                            <option value="critical" class="bg-slate-900">Critical</option>
                        </select>
                        <label class="glow-label">Urgency</label>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="glow-group">
                        <input type="text" name="latitude" placeholder=" " class="glow-input">
                        <label class="glow-label">Latitude (Optional)</label>
                    </div>
                    <div class="glow-group">
                        <input type="text" name="longitude" placeholder=" " class="glow-input">
                        <label class="glow-label">Longitude (Optional)</label>
                    </div>
                </div>

                <div class="glow-group">
                    <textarea name="notes" rows="3" placeholder=" " class="glow-input"></textarea>
                    <label class="glow-label">Additional Notes</label>
                </div>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-red-600/35 transition transform hover:-translate-y-0.5">
                    Submit Emergency Request
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
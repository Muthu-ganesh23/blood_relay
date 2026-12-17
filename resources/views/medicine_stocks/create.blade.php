<x-app-layout>
    <div class="max-w-xl mx-auto px-4 py-10">
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-3xl font-black">Add Medicine Stock</h2>
            <a href="{{ route('medicine-stocks.index') }}" class="text-sm text-red-400 hover:underline">&larr; Back</a>
        </div>

        <div class="royal-glass p-7 rounded-3xl shadow-2xl">
            <form method="POST" action="{{ route('medicine-stocks.store') }}" class="space-y-4">
                @csrf
                <div class="glow-group">
                    <input type="text" name="medicine_name" required placeholder=" " class="glow-input">
                    <label class="glow-label">Medicine Name (e.g., Antivenom)</label>
                </div>

                <div class="glow-group">
                    <input type="text" name="category" placeholder=" " class="glow-input">
                    <label class="glow-label">Category (e.g., Insulin, Antibiotics)</label>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="glow-group">
                        <input type="number" name="quantity" min="1" required placeholder=" " class="glow-input">
                        <label class="glow-label">Quantity</label>
                    </div>
                    <div class="glow-group">
                        <input type="date" name="expiry_date" required placeholder=" " class="glow-input">
                        <label class="glow-label">Expiry Date</label>
                    </div>
                </div>

                <div class="glow-group">
                    <input type="text" name="location" required placeholder=" " class="glow-input">
                    <label class="glow-label">Pharmacy / Hospital Location (Area, City)</label>
                </div>

                <div class="glow-group">
                    <input type="text" name="contact_phone" required placeholder=" " class="glow-input">
                    <label class="glow-label">Contact Phone Number</label>
                </div>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-red-600/35 transition transform hover:-translate-y-0.5">
                    Save Medicine Stock
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
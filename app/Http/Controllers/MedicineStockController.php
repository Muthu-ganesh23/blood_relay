<?php

namespace App\Http\Controllers;

use App\Models\MedicineStock;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicineStockController extends Controller
{
    public function index()
    {
        $stocks = MedicineStock::with('pharmacy')->orderBy('expiry_date', 'asc')->get();
        return view('medicine_stocks.index', compact('stocks'));
    }

    public function create()
    {
        return view('medicine_stocks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'medicine_name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'quantity' => 'required|integer|min:1',
            'expiry_date' => 'required|date',
            'location' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
        ]);

        $expiry = Carbon::parse($validated['expiry_date']);

        $validated['pharmacy_id'] = Auth::id();
        $validated['is_expiring_soon'] = $expiry->lessThanOrEqualTo(now()->addDays(7));

        MedicineStock::create($validated);

        return redirect()->route('medicine-stocks.index')
            ->with('success', 'Medicine stock added successfully!');
    }
}
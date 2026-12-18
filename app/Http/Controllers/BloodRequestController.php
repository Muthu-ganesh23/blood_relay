<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class BloodRequestController extends Controller
{
    /**
     * Display all blood requests (and unified post form on same page).
     */
    public function index(Request $request)
    {
        $query = BloodRequest::latest();

        if ($request->filled('blood_group')) {
            $query->where('blood_group', $request->blood_group);
        }

        if ($request->filled('urgency')) {
            $query->where('urgency', $request->urgency);
        }

        if ($request->filled('hospital')) {
            $query->where('hospital_name', 'like', '%' . $request->hospital . '%');
        }

        $requests = $query->get();

        return view('blood_requests.index', compact('requests'));
    }

    /**
     * Redirect create route to unified index page.
     */
    public function create()
    {
        return redirect()->route('blood-requests.index');
    }

    /**
     * Store a newly created emergency blood request.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_name'  => 'required|string|max:255',
            'blood_group'   => 'required|string|max:10',
            'units_needed'  => 'required|integer|min:1',
            'hospital_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'urgency'       => 'required|in:normal,urgent,critical',
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
            'notes'         => 'nullable|string|max:1000',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status']  = 'open';

        BloodRequest::create($validated);

        return redirect()
            ->route('blood-requests.index')
            ->with('success', 'Emergency blood request posted successfully!');
    }

    /**
     * Accept an open blood request and generate a relay confirmation code.
     */
    public function accept(BloodRequest $bloodRequest)
    {
        if ($bloodRequest->status !== 'open') {
            return back()->with('success', 'This request is already ' . $bloodRequest->status . '.');
        }

        $relayCode = 'RLY-' . strtoupper(Str::random(6));

        $bloodRequest->status = 'accepted';

        if (Schema::hasColumn('blood_requests', 'donor_id')) {
            $bloodRequest->donor_id = auth()->id();
        }

        if (Schema::hasColumn('blood_requests', 'relay_code')) {
            $bloodRequest->relay_code = $relayCode;
        }

        $bloodRequest->save();

        return back()->with('success', "Request accepted! Relay Confirmation Code: {$relayCode}");
    }
}
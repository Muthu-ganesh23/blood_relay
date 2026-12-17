<?php

namespace App\Http\Controllers;

use App\Events\EmergencyRequestCreated;
use App\Models\BloodRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BloodRequestController extends Controller
{
    public function index()
    {
        $requests = BloodRequest::with('responses.donor')->latest()->get();
        return view('blood_requests.index', compact('requests'));
    }

    public function create()
    {
        return view('blood_requests.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_name' => 'required|string|max:255',
            'blood_group' => 'required|string|max:5',
            'units_needed' => 'required|integer|min:1',
            'hospital_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'urgency' => 'required|in:normal,urgent,critical',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'open';

        $bloodRequest = BloodRequest::create($validated);

        EmergencyRequestCreated::dispatch($bloodRequest);

        return redirect()->route('blood-requests.index')
            ->with('success', 'Emergency blood request posted successfully!');
    }

    public function show(BloodRequest $bloodRequest)
    {
        $bloodRequest->load('responses.donor');

        // 90-day cooldown + matching blood group
        $query = User::where('blood_group', $bloodRequest->blood_group)
            ->where('is_available', true)
            ->where(function ($q) {
                $q->whereNull('last_donated_at')
                  ->orWhereDate('last_donated_at', '<=', now()->subDays(90));
            });

        $eligibleDonors = $query->get();

        // Haversine 10 km geo-radius calculation if coordinates exist
        if ($bloodRequest->latitude && $bloodRequest->longitude) {
            $lat = $bloodRequest->latitude;
            $lng = $bloodRequest->longitude;

            $eligibleDonors = $eligibleDonors->map(function ($donor) use ($lat, $lng) {
                if ($donor->latitude && $donor->longitude) {
                    $earthRadius = 6371; // km
                    $dLat = deg2rad($donor->latitude - $lat);
                    $dLng = deg2rad($donor->longitude - $lng);
                    $a = sin($dLat / 2) * sin($dLat / 2) +
                         cos(deg2rad($lat)) * cos(deg2rad($donor->latitude)) *
                         sin($dLng / 2) * sin($dLng / 2);
                    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
                    $donor->distance = $earthRadius * $c;
                } else {
                    $donor->distance = null;
                }
                return $donor;
            })->filter(function ($donor) {
                return is_null($donor->distance) || $donor->distance <= 10;
            })->sortBy('distance')->values();
        }

        return view('blood_requests.show', compact('bloodRequest', 'eligibleDonors'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\RelayResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RelayResponseController extends Controller
{
    public function store(Request $request, BloodRequest $bloodRequest)
    {
        $request->validate([
            'message' => 'nullable|string|max:500',
        ]);

        $relayCode = 'RLY-' . strtoupper(Str::random(6));

        RelayResponse::create([
            'blood_request_id' => $bloodRequest->id,
            'donor_id' => Auth::id(),
            'relay_code' => $relayCode,
            'message' => $request->message,
            'status' => 'accepted',
        ]);

        $bloodRequest->update(['status' => 'matched']);

        return redirect()->route('blood-requests.show', $bloodRequest->id)
            ->with('success', "Relay accepted! Your confirmation code is {$relayCode}");
    }
}
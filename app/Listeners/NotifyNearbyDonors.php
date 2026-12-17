<?php

namespace App\Listeners;

use App\Events\EmergencyRequestCreated;
use Illuminate\Support\Facades\Log;

class NotifyNearbyDonors
{
    public function handle(EmergencyRequestCreated $event): void
    {
        $request = $event->bloodRequest;

        Log::info("EMERGENCY ALERT: {$request->blood_group} blood ({$request->units_needed} units) needed for {$request->patient_name} at {$request->hospital_name}. Contact: {$request->contact_phone}");
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodRequest extends Model
{
   protected $fillable = [
    'user_id',
    'patient_name',
    'blood_group',
    'units_needed',
    'hospital_name',
    'contact_phone',
    'urgency',
    'latitude',
    'longitude',
    'notes',
    'status',
    'donor_id',
    'relay_code',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function responses()
    {
        return $this->hasMany(RelayResponse::class);
    }
}
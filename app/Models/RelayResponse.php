<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelayResponse extends Model
{
    protected $fillable = [
        'blood_request_id',
        'donor_id',
        'status',
        'relay_code',
        'message',
    ];

    public function bloodRequest()
    {
        return $this->belongsTo(BloodRequest::class);
    }

    public function donor()
    {
        return $this->belongsTo(User::class, 'donor_id');
    }
}
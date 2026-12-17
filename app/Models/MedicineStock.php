<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineStock extends Model
{
  protected $fillable = [
    'pharmacy_id',
    'location',
    'contact_phone',
    'medicine_name',
    'category',
    'quantity',
    'expiry_date',
    'is_expiring_soon',
];

    protected $casts = [
        'expiry_date' => 'date',
        'is_expiring_soon' => 'boolean',
    ];

    public function pharmacy()
    {
        return $this->belongsTo(User::class, 'pharmacy_id');
    }
}
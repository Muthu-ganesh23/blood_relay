<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'blood_group',
        'phone',
        'latitude',
        'longitude',
        'last_donated_at',
        'is_available',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_donated_at' => 'date',
            'is_available' => 'boolean',
        ];
    }

    public function bloodRequests()
    {
        return $this->hasMany(BloodRequest::class);
    }

    public function medicineStocks()
    {
        return $this->hasMany(MedicineStock::class, 'pharmacy_id');
    }

    public function relayResponses()
    {
        return $this->hasMany(RelayResponse::class, 'donor_id');
    }
}
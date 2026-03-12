<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorLocation extends Model
{
    protected $fillable = [
        'doctor_id', 
        'location_name', 
        'google_place_id', 
        'latitude', 
        'longitude', 
        'weekly_schedule', // This holds the dictionary of times
        'is_emergency'     // Set to true for your night-time/critical logic
    ];

    protected $casts = [
        'weekly_schedule' => 'array', 
        'is_emergency'    => 'boolean',
        'latitude'        => 'float',
        'longitude'       => 'float',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
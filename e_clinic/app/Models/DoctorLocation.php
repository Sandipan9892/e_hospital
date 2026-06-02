<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorLocation extends Model
{
    protected $fillable = [
        'doctor_id', 
        'current_status', 
        'locations_data', // Ensure this is here
        // ... other fields
    ];

    protected $casts = [
        // This is the line that fixes your error
        'locations_data' => 'array', 
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
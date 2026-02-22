<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute; 
use Carbon\Carbon;

class Patient extends Authenticatable
{
    use HasFactory, HasUuids, Notifiable;

    protected $fillable = [
        'first_name', 'last_name', 'gender', 'aadhar', 'dob', 'email', 
        'phone', 'password', 'blood_group', 'height', 
        'weight', 'bp', 'heart_rate', 'sugar_level', 
        'allergies', 'chronic_diseases', 'family_history'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'first_name'       => 'encrypted',
        'last_name'        => 'encrypted',
        'gender'           => 'encrypted',
        'email'            => 'encrypted',
        'phone'            => 'encrypted',
        'blood_group'      => 'encrypted',
        'height'           => 'encrypted',
        'weight'           => 'encrypted',
        'bp'               => 'encrypted',
        'heart_rate'       => 'encrypted',
        'sugar_level'      => 'encrypted',
        'allergies'        => 'array',
        'chronic_diseases' => 'array',
        'family_history'   => 'array', 
        // Do not cast 'dob' to date here if you are using the Attribute method below
    ];

    /**
     * Interaction with the Date of Birth
     * This handles both saving (set) and displaying (get)
     */
    protected function dob(): Attribute
    {
        return Attribute::make(
            // When displaying: Convert YYYY-MM-DD to DD-MM-YYYY
            get: function ($value) {
                if (!$value) return null;
                try {
                    return Carbon::parse($value)->format('d-m-Y');
                } catch (\Exception $e) {
                    return $value; // Return raw if parsing fails
                }
            },
            // When saving: Ensure it always goes in as YYYY-MM-DD (strips the 00:00:00)
            set: fn ($value) => $value ? Carbon::parse($value)->format('Y-m-d') : null,
        );
    }
}
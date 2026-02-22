<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Doctor extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'gender',
        'date_of_birth',
        'phone',
        'specialty',
        'career_start_date',
        'license_number',
        'address',
        'current_status',
        'map_url',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'first_name'        => 'encrypted',
        'last_name'         => 'encrypted',
        'gender'            => 'encrypted',
        'date_of_birth'     => 'encrypted',
        'phone'             => 'encrypted',
        'specialty'         => 'encrypted',
        'license_number'    => 'encrypted',
        'address'           => 'encrypted',
        'current_status'    => 'encrypted',
        'map_url'           => 'encrypted',
        'career_start_date' => 'date',
    ];

    public function getYearsExperienceAttribute()
    {
        if (!$this->career_start_date) {
            return 0;
        }

        return Carbon::parse($this->career_start_date)->diffInYears(now());
    }

    public function getAgeAttribute()
    {
        if (!$this->date_of_birth) return 'N/A';
        return Carbon::parse($this->date_of_birth)->age;
    }
}

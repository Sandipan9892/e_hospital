<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PatientReport extends Model
{
    use HasUuids;

    protected $fillable = [
        'patient_id', 'doctor_id', 'doctor_name', 
        'report_title', 'findings', 'lab_facility'
    ];

    protected $casts = [
        'doctor_name'  => 'encrypted',
        'report_title' => 'encrypted',
        'findings'     => 'encrypted',
        'lab_facility' => 'encrypted',
    ];

    public function patient() {
        return $this->belongsTo(Patient::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'patient_id', 
        'symptoms_yes', 
        'symptoms_no', 
        'ai_prediction', 
        'status'
    ];

    // This ensures Laravel handles the JSON conversion automatically
    protected $casts = [
        'symptoms_yes' => 'array',
        'symptoms_no' => 'array',
    ];
}

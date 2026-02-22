<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Prescription extends Model
{
    use HasUuids;

    protected $fillable = [
        'patient_id', 'doctor_id', 'doctor_name', 
        'diagnosis', 'medicines', 'additional_advice'
    ];

    protected $casts = [
        'doctor_name'       => 'encrypted',
        'diagnosis'         => 'encrypted',
        'additional_advice' => 'encrypted',
        'medicines'         => 'array', // Crucial for multi-row medicine data
    ];

    // Inside App\Models\Prescription.php

    public function getCategorizedDiagnosis()
    {
        $diagnosis = $this->diagnosis;
    
        // Matches "chronic", "CHRONIC", "Chronic" + optional spaces + ":"
        if (preg_match('/^chronic\s*:/i', $diagnosis)) {
            $value = preg_replace('/^chronic\s*:/i', '', $diagnosis);
            return ['type' => 'chronic', 'value' => trim($value)];
        }
    
        // Matches "allergy", "ALLERGY", "Allergy" + optional spaces + ":"
        if (preg_match('/^allergy\s*:/i', $diagnosis)) {
            $value = preg_replace('/^allergy\s*:/i', '', $diagnosis);
            return ['type' => 'allergy', 'value' => trim($value)];
        }
    
        return ['type' => 'normal', 'value' => $diagnosis];
    }
}
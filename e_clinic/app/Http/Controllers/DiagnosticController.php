<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\Consultation; 
use Illuminate\Support\Facades\Log;

class DiagnosticController extends Controller
{
    public function processSymptomScan(Request $request) 
    {
        try {
            $symptoms = $request->input('symptoms', []);
            $answeredNo = $request->input('answered_no', []);

            // 1. Get Prediction from Python
            $predictResponse = Http::timeout(10)->post('http://python_service:8000/predict', [
                'symptoms' => $symptoms,
                'patient_data' => [
                    'is_logged_in' => Auth::check(),
                    'medications' => [], // Add your relationship logic here if needed
                    'family_history' => []
                ]
            ]);

            // 2. Get Next Question (The "Akinator" logic)
            $questionResponse = Http::timeout(10)->post('http://python_service:8000/next-question', [
                'symptoms' => $symptoms,
                'answered_no' => $answeredNo
            ]);

            if ($predictResponse->failed() || $questionResponse->failed()) {
                return response()->json(['error' => 'Neural Engine Offline'], 503);
            }

            $report = $predictResponse->json();
            $nextQ = $questionResponse->json()['next_question'] ?? null;

            // 3. Optional: Save to Database if diagnosis is final (no more questions)
            if (!$nextQ && Auth::check()) {
                try {
                    Consultation::create([
                        'patient_id' => Auth::id(),
                        'symptoms_yes' => $symptoms,
                        'symptoms_no' => $answeredNo,
                        'ai_prediction' => $report['disease'],
                        'status' => 'pending'
                    ]);
                } catch (\Exception $e) {
                    Log::error("Consultation Save Failed: " . $e->getMessage());
                }
            }

            // 4. Return combined data to trigger JS logic
            return response()->json([
                'next_question' => $nextQ,
                'specialist' => $report['specialist'] ?? 'General Physician',
                'risk'       => $report['risk'] ?? '🟢 LOW',
                'disease'    => $report['disease'] ?? 'Analysis Complete'
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
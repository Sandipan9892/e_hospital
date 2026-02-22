<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Patient;
use Carbon\Carbon;

class PatientAuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'aadhar' => 'required',
            'password' => 'required',
        ]);

        // Explicitly use the 'patient' guard
        if (Auth::guard('patient')->attempt(['aadhar' => $credentials['aadhar'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect()->route('patient.vault');
        }

        return back()->with('error', 'Neural Uplink Failed: Invalid Aadhar or Cipher');
    }

    public function showVault()
    {
        // 1. Get the currently logged-in patient using the 'patient' guard
        $patient = \Illuminate\Support\Facades\Auth::guard('patient')->user();
    
        // 2. If no patient is logged in, redirect them back to login
        if (!$patient) {
            return redirect()->route('patient.login');
        }
    
        // 3. Fetch prescriptions linked to this specific patient
        $prescriptions = \App\Models\Prescription::where('patient_id', $patient->id)
                            ->latest()
                            ->get();
    
        // 4. Pass BOTH variables to the view
        return view('patientvault', compact('patient', 'prescriptions'));
    }

    public function resetPassword(Request $request)
    {
        // Ensure the date is in Y-m-d format for the search
        $searchDate = Carbon::parse($request->resetDOB)->format('Y-m-d');

        $patient = Patient::where('aadhar', trim($request->resetAadhar))
                          ->where('dob', 'LIKE', $searchDate . '%')
                          ->first();

        if ($patient) {
            $patient->password = \Hash::make($request->newPass);
            $patient->save();
            return response()->json(['success' => true]);
        }

        return response()->json([
            'success' => false,
            'message' => "No match found for Aadhar and DOB provided."
        ], 422);
    }

    public function logout(Request $request)
    {
        Auth::guard('patient')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('patient.login');
    }
}
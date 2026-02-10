<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Patient; // Assuming you have a Patient model
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use Twilio\Rest\Client;

class DoctorAuthController extends Controller
{
    /**
     * Step 1: Credentials Check & OTP Trigger
     */
    public function login(Request $request)
    {
        try {
            $email = $request->input('email');
            $password = $request->input('password');

            if (!$email || !$password) {
                return response()->json(['success' => false, 'message' => 'Credentials missing.']);
            }

            $doctor = Doctor::where('email', $email)->first();

            if (!$doctor || !Hash::check($password, $doctor->password)) {
                return response()->json(['success' => false, 'message' => 'Invalid medical credentials.']);
            }

            // --- DECRYPTION & PHONE FORMATTING ---
            $recipientNumber = $doctor->phone;
            if (!$recipientNumber) {
                return response()->json(['success' => false, 'message' => 'No phone number linked to this license.']);
            }

            try {
                if (str_starts_with($recipientNumber, 'eyJ')) {
                    $recipientNumber = Crypt::decryptString($recipientNumber);
                }
            } catch (\Exception $decryptEx) {
                return response()->json(['success' => false, 'message' => 'Secure data decryption failed.']);
            }

            // Normalize for international format (assuming India +91 default)
            $recipientNumber = str_replace([' ', '-'], '', $recipientNumber);
            if (!str_starts_with($recipientNumber, '+')) {
                $recipientNumber = (strlen($recipientNumber) === 12 && str_starts_with($recipientNumber, '91')) 
                    ? '+' . $recipientNumber 
                    : '+91' . $recipientNumber;
            }

            $otp = rand(100000, 999999);

            try {
                $client = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));
                $client->messages->create(
                    $recipientNumber, 
                    [
                        'from' => env('TWILIO_NUMBER'),
                        'body' => "MedAI Doctor Portal: Your access code is $otp. Do not share this code."
                    ]
                );

                session([
                    'pending_doctor_id' => $doctor->id, 
                    'doctor_otp' => $otp,
                    'doctor_otp_sent_at' => now() 
                ]);

                Log::info("Doctor OTP sent to $recipientNumber: $otp"); 
                return response()->json(['success' => true]);

            } catch (\Exception $twilioEx) {
                Log::error("Twilio Error (Doctor): " . $twilioEx->getMessage());
                return response()->json(['success' => false, 'message' => 'SMS Gateway Error.']);
            }

        } catch (\Exception $e) {
            Log::error("General Doctor Login Error: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Internal Server Error.']);
        }
    }

    /**
     * Step 2: Verify OTP
     */
    public function verifyOtp(Request $request)
    {
        $inputOtp = $request->input('otp');
        $sessionOtp = session('doctor_otp');

        if ($inputOtp && $sessionOtp && $inputOtp == $sessionOtp) {
            session(['doctor_logged_in' => session('pending_doctor_id')]);
            session()->forget(['doctor_otp', 'pending_doctor_id', 'doctor_otp_sent_at']);
            
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid Security Code.']);
    }

    public function showDashboard()
    {
        if (!session()->has('doctor_logged_in')) {
            return redirect('/doctorlogin');
        }

        $doctor = Doctor::find(session('doctor_logged_in'));

        // This looks for resources/views/doctor/dashboard.blade.php
        return view('doctor.doctordashboard', [
            'doctorName' => $doctor->first_name ?? 'Doctor'
        ]);
    }

    /**
     * Patient Data Access (Add and Modify Only)
     */
    public function showPatients()
    {
        if (!session()->has('doctor_logged_in')) {
            return redirect('/doctorlogin');
        }

        $doctor = Doctor::find(session('doctor_logged_in'));
        $patients = Patient::all(); 

        return view('doctor.patients', [
            'doctorName' => $doctor->first_name ?? 'Doctor',
            'patients' => $patients
        ]);
    }

    /**
     * ADD Patient Data
     */
    public function addPatient(Request $request)
    {
        if (!session()->has('doctor_logged_in')) return abort(403);

        $validated = $request->validate([
            'name' => 'required|string',
            'diagnosis' => 'required|string',
            'treatment_plan' => 'required|string'
        ]);

        Patient::create($validated);
        return redirect()->back()->with('success', 'Patient record created.');
    }

    /**
     * MODIFY Patient Data (No Delete method included for safety)
     */
    public function updatePatient(Request $request, $id)
    {
        if (!session()->has('doctor_logged_in')) return abort(403);

        $patient = Patient::findOrFail($id);
        
        $validated = $request->validate([
            'diagnosis' => 'string',
            'treatment_plan' => 'string'
        ]);

        $patient->update($validated);
        return redirect()->back()->with('success', 'Patient record updated successfully.');
    }

    public function logout()
    {
        session()->forget(['doctor_logged_in', 'doctor_otp', 'pending_doctor_id']);
        return redirect('/doctorlogin');
    }
}
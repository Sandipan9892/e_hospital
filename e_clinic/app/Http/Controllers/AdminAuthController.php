<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use Twilio\Rest\Client;

class AdminAuthController extends Controller
{
    public function login(Request $request)
    {
        try {
            $email = $request->input('email');
            $password = $request->input('password');

            if (!$email || !$password) {
                return response()->json(['success' => false, 'message' => 'Credentials missing.']);
            }

            $admin = Admin::where('email', $email)->first();

            if (!$admin || !Hash::check($password, $admin->password)) {
                return response()->json(['success' => false, 'message' => 'Invalid credentials.']);
            }

            // --- DECRYPTION & FORMATTING ---
            $recipientNumber = $admin->phone;
            if (!$recipientNumber) {
                return response()->json(['success' => false, 'message' => 'No phone number linked.']);
            }

            try {
                if (str_starts_with($recipientNumber, 'eyJ')) {
                    $recipientNumber = Crypt::decryptString($recipientNumber);
                }
            } catch (\Exception $decryptEx) {
                return response()->json(['success' => false, 'message' => 'Data decryption failed.']);
            }

            $recipientNumber = str_replace([' ', '-'], '', $recipientNumber);
            if (!str_starts_with($recipientNumber, '+')) {
                if (strlen($recipientNumber) === 12 && str_starts_with($recipientNumber, '91')) {
                    $recipientNumber = '+' . $recipientNumber;
                } else {
                    $recipientNumber = '+91' . $recipientNumber;
                }
            }

            // --- GENERATE FRESH OTP ---
            // This works for both first-time login and "Resend" clicks
            $otp = rand(100000, 999999);

            try {
                $client = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));

                $client->messages->create(
                    $recipientNumber, 
                    [
                        'from' => env('TWILIO_NUMBER'),
                        'body' => "MedAI Security: Your login code is $otp. It is valid for this session."
                    ]
                );

                // Update session with the NEW otp (overwrites the old one)
                session([
                    'pending_admin_id' => $admin->id, 
                    'admin_otp' => $otp,
                    'otp_sent_at' => now() 
                ]);

                Log::info("OTP (Initial/Resend) sent to $recipientNumber: $otp"); 
                
                return response()->json(['success' => true]);

            } catch (\Exception $twilioEx) {
                Log::error("Twilio Error: " . $twilioEx->getMessage());
                Log::info("Presentation Backup OTP: $otp");
                return response()->json(['success' => false, 'message' => 'SMS Gateway Error.']);
            }

        } catch (\Exception $e) {
            Log::error("General Login Error: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Internal Server Error.']);
        }
    }

    public function verifyOtp(Request $request)
    {
        $inputOtp = $request->input('otp');
        $sessionOtp = session('admin_otp');

        // Check if OTP exists and matches
        if ($inputOtp && $sessionOtp && $inputOtp == $sessionOtp) {
            session(['admin_logged_in' => session('pending_admin_id')]);
            
            // Clear sensitive data from session after success
            session()->forget(['admin_otp', 'pending_admin_id', 'otp_sent_at']);
            
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid OTP.']);
    }
}
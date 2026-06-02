<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DoctorLocation;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\Http;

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
    /**
     * MODIFIED: Doctor Command Center (Dashboard)
     */
    public function showDashboard() {
        $doctor = Doctor::find(session('doctor_logged_in'));
        // Load notes ordered by latest first
        $notes = \App\Models\DoctorNote::where('doctor_id', $doctor->id)->latest()->get();

        return view('doctor.doctordashboard', [
            'doctorName' => $doctor->first_name ?? $doctor->name ?? 'Doctor', 
            'doctorSpecialty' => $doctor->specialty,
            'notes' => $notes
        ]);
    }

    public function saveNotes(Request $request)
    {
        try {
            // Explicitly grab the JSON data
            $title = $request->json('title');
            $content = $request->json('content');

            if (!$content) {
                return response()->json(['success' => false, 'message' => 'Content missing'], 400);
            }

            // Create the note - Attribute Encryption in Model handles the encryption automatically
            $note = \App\Models\DoctorNote::create([
                'doctor_id' => session('doctor_logged_in'),
                'title'     => $title ?? 'Untitled Memo',
                'content'   => $content,
            ]);

            return response()->json([
                'success' => true,
                'note' => [
                    'title'      => $note->title, 
                    'content'    => $note->content, 
                    'created_at' => $note->created_at->format('M d, Y h:i A')
                ]
            ]);
        } catch (\Exception $e) {
            // This will show the actual error in your Docker logs
            \Illuminate\Support\Facades\Log::error("Note Save Error: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Neural Vault Error: ' . $e->getMessage()], 500);
        }
    }

    public function deleteNote($id)
    {
        $note = \App\Models\DoctorNote::where('id', $id)
            ->where('doctor_id', session('doctor_logged_in'))
            ->first();

        if ($note) {
            $note->delete();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Note not found.'], 404);
    }

    /**
     * 1. UPDATE DOCTOR LOCATION (Google Maps Sync)
     */
    public function updateLocation(Request $request)
    {
        // Ensure we are getting the JSON payload correctly
        $mapUrl = $request->json('map_url');

        if (!$mapUrl) {
            return response()->json(['success' => false, 'message' => 'Payload missing'], 400);
        }

        $doctorId = session('doctor_logged_in');
        $doctor = \App\Models\Doctor::find($doctorId);

        if ($doctor) {
            // Assign the plain URL; Laravel's 'encrypted' cast in the Model 
            // will automatically turn this into gibberish for the Postgres DB.
            $doctor->map_url = $mapUrl;
            $doctor->save(); 

            return response()->json([
                'success' => true, 
                'message' => 'Neural coordinates encrypted and synced.'
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }

    /**
     * Step 6: NEW PATIENT ONBOARDING (JSON for Fetch)
     */
    public function storePatient(Request $request)
    {
        try {
            $data = $request->json()->all();

            // 1. Prepare the Date of Birth
            $rawDob = $data['dob'] ?? null;
            $formattedDob = null;

            if ($rawDob) {
                try {
                    // If input is 13/11/2002, this converts it to 2002-11-13
                    $formattedDob = \Carbon\Carbon::createFromFormat('d/m/Y', $rawDob)->format('Y-m-d');
                } catch (\Exception $e) {
                    // If it's already in Y-m-d (from a date picker), just use it
                    $formattedDob = \Carbon\Carbon::parse($rawDob)->format('Y-m-d');
                }
            }

            // 2. Map JSON data to the Model
            $patient = \App\Models\Patient::create([
                'first_name'       => $data['first_name'],
                'last_name'        => $data['last_name'] ?? '',
                'gender'           => $data['gender'] ?? null,

                'dob'              => $formattedDob, // <--- FIXED HERE

                'aadhar'           => $data['aadhar'] ?? null,
                'email'            => $data['email'],
                'phone'            => $data['phone'] ?? null,
                'password'         => Hash::make($data['password']),
                'blood_group'      => $data['blood_group'] ?? null,
                'height'           => $data['height'] ?? null,
                'weight'           => $data['weight'] ?? null,
                'bp'               => $data['bp'] ?? null,
                'heart_rate'       => $data['heart_rate'] ?? null,
                'sugar_level'      => $data['sugar_level'] ?? null,
                'allergies'        => $data['allergies'] ?? [], 
                'chronic_diseases' => $data['chronic_diseases'] ?? [],
                'family_history'   => $data['family_history'] ?? [],
            ]);

            return response()->json([
                'success'    => true,
                'patient_id' => $patient->id,
                'message'    => 'Patient Neural Identity Archived.'
            ]);

        } catch (\Exception $e) {
            Log::error("Patient Onboarding Error: " . $e->getMessage());
            return response()->json([
                'success' => false, 
                'message' => 'Vault logic failure: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 3. FIND PATIENT DETAILS (Decryption Gateway)
     */
    public function accessPatient(Request $request)
    {
        // 1. Fetch the patient by Aadhar
        $patient = Patient::where('aadhar', $request->input('patient_id'))->first();

        // 2. Fetch the currently logged-in Doctor's profile for the Sidebar Card
        $doctor = Doctor::find(session('doctor_logged_in'));

        // 3. Verify Identity via Password
        if ($patient && \Hash::check($request->input('password'), $patient->password)) {

            // Fetch all prescriptions with Doctor relationship (Eager Loading)
            $allPrescriptions = \App\Models\Prescription::with('doctor')
                                ->where('patient_id', $patient->id)
                                ->get();

            // 4. Sort: Chronic/Allergy first, then by date
            // Note: The HTML also handles splitting "Yours" vs "Others" 
            // using the session('doctor_logged_in') ID.
            $prescriptions = $allPrescriptions->sort(function ($a, $b) {
                $aCat = $a->getCategorizedDiagnosis()['type'] ?? 'normal';
                $bCat = $b->getCategorizedDiagnosis()['type'] ?? 'normal';

                $priorityMap = ['chronic' => 1, 'allergy' => 2, 'normal' => 3];

                if ($priorityMap[$aCat] === $priorityMap[$bCat]) {
                    return $b->created_at <=> $a->created_at; // Newer first
                }
                return $priorityMap[$aCat] <=> $priorityMap[$bCat];
            });

            // 5. Pass $patient, $prescriptions, AND $doctor to the template
            return view('doctor.patient_vault_access', compact('patient', 'prescriptions', 'doctor'));
        }

        // 6. Redirect back with an error if verification fails
        return back()->with('error', 'Identity Verification Failed. Access Denied.');
    }

    /**
     * 4. PRESCRIPTION SEGMENT (Commit to Database)
     */
    public function storePrescription(Request $request)
    {
        // Note: In your MCA project, this data will also be used 
        // to check against "Medication Side Effects" in future visits.
        $validated = $request->validate([
            'patient_id' => 'required',
            'disease_name' => 'required|string',
            'medicine_name' => 'required|string',
            'dose' => 'required',
            'duration' => 'required',
            'time' => 'required',
            'food_relation' => 'required' // Before/After food
        ]);

        Prescription::create($validated);
        
        return response()->json(['success' => true, 'message' => 'Prescription committed to Neural Vault.']);
    }

    /**
     * 5. PREDICTION FEEDBACK (ML Correction)
     */
    public function submitFeedback(Request $request)
    {
        $ai_prediction = $request->input('ai_disease');
        $doctor_correction = $request->input('actual_disease');

        // Logic: Log this to your doctor_feedback.csv or database
        // for your Python Random Forest model to re-train on.
        Log::channel('ml_feedback')->info("AI: $ai_prediction | DOC: $doctor_correction");

        return response()->json(['success' => true, 'message' => 'ML Engine optimized.']);
    }

    /**
     * CLINICAL REPORT ARCHIVING: Resolves Aadhar input to Patient UUID
     */
    public function archiveReport(Request $request)
    {
        try {
            $data = $request->json()->all();
            $aadharInput = $data['patient_id']; // Doctor enters Aadhar in the ID box

            // 1. Resolve Aadhar to find the real Patient record
            $patient = \App\Models\Patient::where('aadhar', $aadharInput)->first();

            if (!$patient) {
                return response()->json(['success' => false, 'message' => 'Identity not found in Neural Vault.'], 404);
            }

            $doctor = \App\Models\Doctor::find(session('doctor_logged_in'));

            // 2. Insert into DB using the actual Patient UUID
            $report = \App\Models\PatientReport::create([
                'patient_id'   => $patient->id, // This is the 36-char UUID the DB requires
                'doctor_id'    => $doctor->id,
                'doctor_name'  => $doctor->first_name . ' ' . ($doctor->last_name ?? ''),
                'report_title' => $data['report_title'],
                'findings'     => $data['findings'],
                'lab_facility' => $data['lab_facility']
            ]);

            return response()->json([
                'success' => true, 
                'message' => 'Clinical report archived for ' . $patient->first_name
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Archive Error: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Uplink Error: Protocol Failure'], 500);
        }
    }

    /**
     * COMMIT NEURAL PRESCRIPTION
     * Maps Aadhar to UUID and stores structured JSON medicine data
     */
    public function commitPrescription(Request $request)
    {
        try {
            // 1. Extract JSON payload
            $data = $request->json()->all();
            $aadharInput = $data['patient_id']; // This is the Aadhar ID from the UI

            // 2. Resolve Aadhar to find the actual Patient UUID
            $patient = \App\Models\Patient::where('aadhar', $aadharInput)->first();

            if (!$patient) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Patient Identity not found in vault.'
                ], 404);
            }

            // 3. Get currently logged-in Doctor
            $doctor = \App\Models\Doctor::find(session('doctor_logged_in'));

            // 4. Create the Prescription Record
            // Laravel handles the JSON conversion automatically due to the 'array' cast in the Model
            $prescription = \App\Models\Prescription::create([
                'patient_id'        => $patient->id, // Real UUID
                'doctor_id'         => $doctor->id,
                'doctor_name'       => $doctor->first_name . ' ' . ($doctor->last_name ?? ''),
                'diagnosis'         => $data['diagnosis'],
                'medicines'         => $data['medicines'], // Stores the array of name, dose, timing, etc.
                'additional_advice' => $data['advice'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Prescription committed for ' . $patient->first_name,
                'prescription_id' => $prescription->id
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Prescription Error: " . $e->getMessage());
            return response()->json([
                'success' => false, 
                'message' => 'Vault commit failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
    * DOCTOR PROFILE & LOCATION MANAGEMENT
    */
    // 1. Show the Page
    public function showProfile() {
        $doctorId = session('doctor_logged_in');
        // We use find() instead of findOrFail() for a second to see if the ID is the problem
        $doctor = \App\Models\Doctor::with('locations')->find($doctorId);

        if (!$doctor) {
            session()->forget('doctor_id');
        
            // Redirect to login with a "Flash Message"
            return redirect()->route('doctor.login')->with('error', 'Authentication failed: Doctor record not found.');
        }

        return view('doctor.doctorprofile', [
            'doctor' => $doctor,
            'locations' => $doctor->locations
        ]);
    }

    // 2. Add New Location (with Google Maps Sync)
    // This function is called when the doctor submits the "Add Location" form on the profile page. It takes the form data, formats it into a structured JSON object, and saves it as a new entry in the DoctorLocation table. The Google Place ID is included in this data package for later geocoding.
    public function syncLocationCoords($id)
    {
        $location = \App\Models\DoctorLocation::findOrFail($id);
        $details = $location->locations_data;
    
        // Flip the status flag to activate the entry
        $details['gps_activated'] = true;
        $details['rating'] = 'OSM Verified';
    
        $location->update([
            'locations_data' => $details
        ]);
    
        return response()->json([
            'success'   => true,
            'latitude'  => $details['latitude'],
            'longitude' => $details['longitude']
        ]);
    }

    // This function is called when the doctor submits the "Add Location" form on the profile page. It takes the form data, formats it into a structured JSON object, and saves it as a new entry in the DoctorLocation table. The Google Place ID is included in this data package for later geocoding.
    public function addLocation(Request $request)
    {
        // 1. Validate the incoming data
        $request->validate([
            'location_name' => 'required|string|max:255',
            'google_place_id' => 'nullable|string',
            'schedules' => 'required|array',
        ]);
    
        // 2. Identify the Doctor (No need to find the Doctor Model object)
        $doctorId = auth()->id() ?? session('doctor_logged_in'); 
    
        if (!$doctorId) {
            return back()->withErrors(['error' => 'Identity sync failed. Please re-login.']);
        }
    
        // 3. Format the schedules into the nested dictionary
        $weeklySchedule = [];
        foreach ($request->schedules as $block) {
            $day = $block['day'];
            $shifts = array_values(array_filter($block['shifts']));
            if (!empty($shifts)) {
                $weeklySchedule[$day] = $shifts;
            }
        }
    
        // 4. Build the single "Location Package"
        $newLocationData = [
            'location_name'   => $request->location_name,
            'google_place_id' => $request->google_place_id,
            'is_emergency'    => $request->boolean('emergency_service'),
            'latitude'        => $request->input('captured_lat') ? (float)$request->input('captured_lat') : null,
            'longitude'       => $request->input('captured_lng') ? (float)$request->input('captured_lng') : null,
            'weekly_schedule' => $weeklySchedule,
            'busy'            => false,
            'gps_activated'   => false
        ];
    
        try {
            // 5. Create a NEW row in the DoctorLocation table
            // This keeps the Doctor model completely clean
            \App\Models\DoctorLocation::create([
                'doctor_id'      => $doctorId,
                'current_status' => 'available', // Default status for this specific location
                'locations_data' => $newLocationData
            ]);
        
            return back()->with('success', 'Neural map updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function deleteLocation($id)
    {
        $location = DoctorLocation::findOrFail($id);
        $location->delete();
        return back();
    }

    public function updateStatus()
    {
        // 1. Retrieve the doctor using the correct session key
        $doctorId = session('doctor_logged_in');
        $doctor = \App\Models\Doctor::find($doctorId);
    
        if (!$doctor) {
            return response()->json(['error' => 'Doctor not found'], 404);
        }
    
        // 2. Toggle the status
        $doctor->current_status = ($doctor->current_status === 'available') ? 'busy' : 'available';
        $doctor->save();
    
        // 3. Return the new status so the JS knows what to do
        return response()->json([
            'status' => $doctor->current_status
        ]);
    }

    /**
     * Logout Functionality
     */
    public function logout()
    {
        session()->forget(['doctor_logged_in', 'doctor_otp', 'pending_doctor_id']);
        return redirect('/doctor/login');
    }
}
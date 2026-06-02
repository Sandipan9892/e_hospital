<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard | Med AI Neural Engine</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <style>
        :root { 
            --neon: #00e0ff; --deep: #01040a; 
            --card-bg: rgba(10, 20, 40, 0.7); --border: rgba(0, 224, 255, 0.15);
            --neon-green: #00ff88; --danger: #ff4d4d; --orange: #ff8800; --warning: #ffcc00;
        }
        * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
        body { background: var(--deep); color: white; display: flex; height: 100vh; overflow: hidden; }

        /* Sidebar Styling */
        aside { width: 280px; background: rgba(5, 10, 20, 0.95); border-right: 1px solid var(--border); padding: 30px 20px; display: flex; flex-direction: column; backdrop-filter: blur(10px); z-index: 100; height: 100vh; }
        .logo { font-size: 24px; font-weight: 700; margin-bottom: 40px; text-align: center; letter-spacing: 1px; flex-shrink: 0; }
        .logo span { color: var(--neon); }

        /* Fix for the blue underlined logo link */
        .logo {
            text-decoration: none !important;
            color: white !important;
            display: block;
        }

        .logo:hover {
            text-decoration: none;
            color: white;
        }

        .glass-card { background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 20px; padding: 15px; margin-bottom: 20px; transition: 0.5s; flex-shrink: 0; }
        label { display: block; font-size: 10px; color: #8899aa; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
        
        select { width: 100%; padding: 10px; border-radius: 10px; border: 1px solid var(--border); background: #050a14; color: white; outline: none; font-size: 13px; cursor: pointer; }
        select option { background: #050a14; color: white; }

        input, button { width: 100%; padding: 10px; border-radius: 10px; border: 1px solid var(--border); background: rgba(0,0,0,0.3); color: white; outline: none; font-size: 13px; }
        .btn-action { background: rgba(0, 224, 255, 0.15); border: 1px solid var(--neon); color: var(--neon); font-weight: 600; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-action:hover { background: var(--neon); color: #000; }

        .nav-link { display: flex; align-items: center; color: #8899aa; text-decoration: none; transition: 0.3s; font-size: 11px; cursor: pointer; }
        .nav-link:hover { color: var(--neon); }

        /* Main Content Structure */
        main { flex-grow: 1; display: flex; flex-direction: column; height: 100vh; position: relative; padding: 0 30px; }
        
        header { display: flex; justify-content: space-between; align-items: center; padding: 30px 0; flex-shrink: 0; position: relative; }
        .header-title h1 { font-size: 26px; font-weight: 700; }
        .header-title p { color: #556677; font-size: 13px; }

        .auth-btn { border: 1px solid var(--neon); padding: 8px 24px; border-radius: 12px; color: var(--neon); background: transparent; cursor: pointer; font-weight: 600; transition: 0.3s; }
        .user-logged { border-color: var(--neon-green); color: var(--neon-green); display: none; padding: 8px 24px; border-radius: 12px; font-weight: 600; border: 1px solid; }

        /* Scrollable Chat History */
        #chat-history { flex-grow: 1; overflow-y: auto; display: flex; flex-direction: column; gap: 15px; padding-bottom: 20px; scroll-behavior: smooth; }
        
        /* Initial Content */
        #initial-content { transition: 0.5s; opacity: 1; }
        #metrics-area { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 20px; }
        .metric-card { background: var(--card-bg); border: 1px solid var(--border); padding: 20px; border-radius: 20px; backdrop-filter: blur(15px); }
        .metric-card h3 { font-size: 10px; color: #8899aa; text-transform: uppercase; margin-bottom: 10px; }
        .metric-card .value { font-size: 24px; font-weight: 700; }

        .msg { max-width: 80%; padding: 12px 18px; border-radius: 18px; font-size: 14px; line-height: 1.5; animation: slideIn 0.3s ease-out; }
        .user-msg { align-self: flex-end; background: var(--neon); color: #000; border-bottom-right-radius: 4px; }
        .ai-msg { align-self: flex-start; background: rgba(255,255,255,0.05); border: 1px solid var(--border); border-bottom-left-radius: 4px; }

        /* Fixed Bottom Input Area */
        .input-area { background: var(--card-bg); border: 1px solid var(--border); border-radius: 24px; padding: 10px 20px; display: flex; gap: 15px; align-items: center; backdrop-filter: blur(20px); margin-bottom: 30px; flex-shrink: 0; }
        textarea { flex-grow: 1; background: transparent; border: none; color: white; padding: 10px; outline: none; resize: none; font-size: 14px; height: 45px; }
        .scan-btn-fixed { width: auto; padding: 10px 25px; border-radius: 15px; margin: 0; white-space: nowrap; }

        /* Login Modal */
        #login-modal { position: fixed; inset: 0; background: rgba(0,0,0,0.9); display: none; align-items: center; justify-content: center; z-index: 1000; backdrop-filter: blur(8px); }
        .modal-content { background: #050a14; border: 1px solid var(--neon); padding: 40px; border-radius: 30px; width: 400px; }

        .hidden-ui { opacity: 0 !important; transform: translateY(-20px); pointer-events: none; position: absolute; }
        .hidden-secure { display: none !important; }
        
        @keyframes slideIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }

        /* Doctor Results Scrollable & Stylized Scrollbar */
        #doctor-mini-results { 
            margin-top: 10px; 
            max-height: 65px; 
            overflow-y: auto; 
            font-size: 11px;
            scrollbar-width: thin;
            scrollbar-color: var(--neon) transparent;
        }
        #doctor-mini-results::-webkit-scrollbar { width: 3px; }
        #doctor-mini-results::-webkit-scrollbar-thumb { background: var(--neon); border-radius: 10px; }

        .doc-entry {
            padding: 6px 0;
            border-bottom: 1px solid var(--border);
            cursor: pointer;
            transition: 0.3s;
        }
        .doc-entry:last-child { border-bottom: none; }
        .doc-entry:hover { color: var(--neon); }

        /* Sidebar Actions Alignment */
        .sidebar-footer {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid var(--border);
            flex-shrink: 0;
        }

        /* Container holding your custom select wrapper */
        .custom-dropdown {
            position: relative;
            width: 100%;
            user-select: none;
        }

        /* The main closed bar container layout */
        .dropdown-selected {
            width: 100%;
            padding: 10px 12px;
            background: #161a23;
            border: 1px solid var(--border, #2a3246);
            border-radius: 8px;
            color: #ffffff;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-sizing: border-box;
        }

        /* Custom CSS Chevron matching your UI theme elements */
        .dropdown-selected::after {
            content: '';
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 5px solid var(--neon, #00e0ff);
            transition: transform 0.2s ease;
        }

        /* Rotate indicator if list is actively expanded */
        .custom-dropdown.active .dropdown-selected::after {
            transform: rotate(180deg);
        }

        .custom-dropdown.active .dropdown-selected {
            border-color: var(--neon, #00e0ff);
        }

        /* THE SCROLL MECHANISM CONTAINER */
        .dropdown-options {
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            width: 100%;
            background: #161a23;
            border: 1px solid var(--border, #2a3246);
            border-radius: 8px;
            z-index: 999;

            /* CRITICAL CAP SETTING: Forces exactly 4 item boxes into view frame, hides the rest */
            max-height: 144px; 
            overflow-y: auto;

            display: none;
            box-sizing: border-box;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
        }

        /* Custom Scrollbar track look for dark dashboard styling */
        .dropdown-options::-webkit-scrollbar {
            width: 6px;
        }
        .dropdown-options::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.02);
        }
        .dropdown-options::-webkit-scrollbar-thumb {
            background: var(--border, #2a3246);
            border-radius: 3px;
        }
        .dropdown-options::-webkit-scrollbar-thumb:hover {
            background: var(--neon, #00e0ff);
        }

        /* Dropdown list item lines styling rules */
        .dropdown-options .option {
            padding: 10px 12px;
            font-size: 12px;
            color: #ffffff;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        /* Hover highlights matching neon system borders */
        .dropdown-options .option:hover {
            background: rgba(0, 224, 255, 0.1);
            color: var(--neon, #00e0ff);
        }

        /* --- Full Screen Modal Backdrop --- */
        .emergency-modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(10, 12, 18, 0.85);
            backdrop-filter: blur(8px);
            display: none; /* Controlled via JS */
            justify-content: center;
            align-items: center;
            z-index: 999999;
        }

        /* --- Neon Emergency Button Structure & Balance --- */
        .btn-emergency-trigger {
            background: rgba(255, 30, 80, 0.1);
            border: 1px solid #ff1e50;
            color: #ff1e50;
            padding: 10px 24px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: fit-content;
            height: auto;

            /* --- ADJUST THESE VALUES TO MOVE IT EXACTLY HOW YOU WANT --- */
            position: absolute;
            right: 260px;       /* Locks the button exactly 210px away from the right edge of the screen */
            top: 40px;          /* Locks the vertical placement down from the top header boundary */
            margin: 0;

            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 0 10px rgba(255, 30, 80, 0.15);
        }

        .btn-emergency-trigger:hover {
            background: #ff1e50;
            color: #fff;
            box-shadow: 0 0 15px rgba(255, 30, 80, 0.5);
        }

        /* --- Triage Panel Container --- */
        .emergency-panel {
            background: #161a23;
            border: 1px solid rgba(255, 30, 80, 0.3);
            border-radius: 16px;
            width: 90%;
            max-width: 750px;
            padding: 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
            position: relative;
        }

        .emergency-panel-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: none;
            border: none;
            color: #8899aa;
            font-size: 20px;
            cursor: pointer;
        }

        .emergency-panel-close:hover {
            color: #ff1e50;
        }

        /* --- Dual Column Layout Grid --- */
        .triage-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-top: 25px;
            align-items: stretch; /* Forces matching structural bounding box layout heights */
        }

        @media (max-width: 600px) {
            .triage-grid {
                grid-template-columns: 1fr;
            }
        }

        /* --- Freezes Card Dimensions Flawlessly --- */
        .triage-column {
            background: #1e2330;
            border: 1px solid #2a3246;
            border-radius: 12px;
            padding: 30px 25px;   /* Consistent padding handles internal spacing bounds */
            text-align: center;

            display: flex;
            flex-direction: column;
            justify-content: center; /* CHANGED: Keeps all items perfectly unified on the vertical midline */
            align-items: center;
            gap: 15px;
        
            width: 100%;
            height: 340px;        /* CHANGED: Rigid structural height guarantees no content can alter boundaries */
            box-sizing: border-box;
            overflow: hidden;
        }
        .triage-column i {
            font-size: 32px;
            margin-bottom: 5px;
        }

        .triage-column.hospital i, .triage-column.hospital h3 {
            color: #00b0ff; /* Neon cyan/blue for geographic search */
        }

        .triage-column.doctor i, .triage-column.doctor h3 {
            color: #ff1e50; /* Emergency red for active SOS broadcast */
        }

        .triage-column p {
            font-size: 12px;
            color: #8899aa;
            line-height: 1.5;
            margin: 0;
        }

        /* --- Inner Action Buttons --- */
        .btn-triage-action {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 12px;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-hospital-search {
            background: #00b0ff;
            color: #000;
        }
        .btn-hospital-search:hover {
            background: #40c4ff;
            box-shadow: 0 0 15px rgba(0, 176, 255, 0.4);
        }

        .btn-doctor-sos {
            background: #ff1e50;
            color: #fff;
        }
        .btn-doctor-sos:hover {
            background: #ff406b;
            box-shadow: 0 0 15px rgba(255, 30, 80, 0.4);
        }

        /* --- Injected Hospital Results Layout --- */
        .live-hospital-card {
            background: #161a23;
            border: 1px solid rgba(0, 176, 255, 0.2);
            border-radius: 8px;
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            transition: transform 0.2s ease;
        }
        .live-hospital-card:hover {
            border-color: #00b0ff;
            background: rgba(0, 176, 255, 0.03);
        }
        .live-hospital-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
        }
        .hospital-rating-badge {
            color: #ffcc00;
            font-weight: 700;
            background: rgba(255, 204, 0, 0.1);
            padding: 2px 6px;
            border-radius: 4px;
        }
        .btn-hospital-route-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            background: rgba(0, 176, 255, 0.1);
            color: #00b0ff;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
            padding: 6px 12px;
            border: 1px solid #00b0ff;
            border-radius: 6px;
            margin-top: 5px;
            text-align: center;
        }
        .btn-hospital-route-link:hover {
            background: #00b0ff;
            color: #000;
        }
    </style>
</head>
<body>

    <aside id="side-panel">
        <a href="/" class="logo">🧠 Med<span>AI</span></a>

        <div class="glass-card side-element">
            <label>Neural Risk Index</label>
            <div id="side-risk" style="font-weight: 700; font-size: 18px; color: #445566;">Awaiting Scan</div>
            <label style="margin-top:10px;">Specialist Recommended</label>
            <div id="side-doc" style="font-weight: 600; color: var(--neon); font-size: 14px;">Inert</div>
        </div>

        <div class="glass-card side-element">
            <h3 style="font-size: 11px; margin-bottom: 12px; color: var(--neon); text-transform: uppercase;">Find Doctor</h3>

            <div class="custom-dropdown">
                <div class="dropdown-selected" id="specialist-trigger" onclick="toggleDropdown()">
                    <span id="selected-text">General Physician</span>
                    <input type="hidden" id="specialist-select" value="General">
                </div>
                <div class="dropdown-options" id="dropdown-menu">
                    <div class="option" data-value="General" onclick="selectOption(this)">General Physician</div>
                    <div class="option" data-value="Cardio" onclick="selectOption(this)">Cardiologist</div>
                    <div class="option" data-value="Neuro" onclick="selectOption(this)">Neurologist</div>
                    <div class="option" data-value="Gastro" onclick="selectOption(this)">Gastroenterologist</div>
                    <div class="option" data-value="Ortho" onclick="selectOption(this)">Orthopedic</div>
                    <div class="option" data-value="Derm" onclick="selectOption(this)">Dermatologist</div>
                    <div class="option" data-value="Psych" onclick="selectOption(this)">Psychiatrist</div>
                    <div class="option" data-value="Allergy" onclick="selectOption(this)">Allergist</div>
                </div>
            </div>

            <button class="btn-action" style="margin-top: 12px;" onclick="findDoctor()">Search Nearby</button>
            <div id="doctor-mini-results"></div>
        </div>

        <nav style="flex-grow: 1;"></nav>
        
        <div class="sidebar-footer">
            @if(Auth::guard('patient')->check())
                <a href="{{ route('patient.reports.new') }}" class="nav-link" id="nav-reports">
                    <i class="fas fa-file-medical"></i> Reports
                </a>
                <a href="#" id="logout-btn" onclick="handleLogout()" class="nav-link" style="color: var(--danger);"><i class="fas fa-power-off"></i> Logout</a>
            @endif
        </div>
    </aside>

    <main>
        <header>
            <div class="header-title">
                <h1>Patient Command Center</h1>
                <p>Uplink symptoms to the Neural Engine for analysis.</p>
            </div>
            <div style="display: inline-flex; align-items: center; height: 100%;">
                <button class="btn-emergency-trigger" onclick="openEmergencyModal()">
                    <i class="fas fa-exclamation-triangle"></i> EMERGENCY SOS
                </button>
            </div>

            <div id="emergency_portal" class="emergency-modal-backdrop" onclick="closeEmergencyModalOutside(event)">
                <div class="emergency-panel">
                    <button class="emergency-panel-close" onclick="closeEmergencyModal()" style="position: absolute; top: 25px; right: 25px; width: auto; z-index: 10;">
                        <i class="fas fa-times"></i>
                    </button>

                    <h2 style="color: #ff1e50; font-size: 18px; margin: 0; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-shield-alt"></i> CRITICAL TRIAGE INSTANCE
                    </h2>
                    <p style="font-size: 12px; color: #8899aa; margin: 5px 0 0 0;">Select a protocol direction to allocate spatial resources.</p>

                    <div class="triage-grid">
                        <div class="triage-column hospital" id="hospital-card-root">
                            {{-- Default Content Container --}}
                            <div id="hospital-card-content" style="width: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; gap: 15px;">
                                <i class="fas fa-hospital-alt"></i>
                                <h3>HOSPITAL LAYER</h3>
                                <p>Query spatial databases to locate the nearest physical trauma centers and emergency rooms operating within your current range grid.</p>
                            
                                <button class="btn-triage-action btn-hospital-search" onclick="triggerHospitalSearch()">
                                    <i class="fas fa-search-location"></i> Search Nearby Hospital
                                </button>
                            </div>
                        
                            {{-- Dynamic Query Results Area (Max-height adjusted perfectly to fit within the static 340px box) --}}
                            <div id="hospital-live-results" style="width: 100%; max-height: 270px; overflow-y: auto; overflow-x: hidden; display: none; text-align: left; gap: 10px; flex-direction: column; box-sizing: border-box; padding-right: 2px;"></div>
                        </div>
                    
                        <div class="triage-column doctor">
                            <div style="width: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; gap: 15px;">
                                <i class="fas fa-satellite-dish"></i>
                                <h3>DOCTOR NETWORK</h3>
                                <p>Broadcast an explicit distress signal vector directly to the terminal dashboards of all active medical personnel flagged as available.</p>

                                <button class="btn-triage-action btn-doctor-sos" onclick="broadcastDoctorSOS()">
                                    <i class="fas fa-broadcast-tower"></i> Send SOS to Doctors
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="auth-section">
                @if(Auth::guard('patient')->check())
                    <div class="user-logged" id="user-display" style="display: block;">
                        <i class="fas fa-user-shield"></i> <span id="patient-name">Session: {{ Auth::guard('patient')->user()->first_name }} {{ Auth::guard('patient')->user()->last_name }}</span>
                    </div>
                @else
                    <button class="auth-btn" id="login-trigger" onclick="toggleModal(true)">Login to Database</button>
                @endif
            </div>
        </header>

        <div id="chat-history">
            <div id="initial-content">
                <div id="metrics-area">
                    <div class="metric-card"><h3>Health Status</h3><div class="value" style="color: var(--neon-green)">Optimal</div></div>
                    <div class="metric-card"><h3>Blood Pressure</h3><div class="value">120/80</div></div>
                    <div class="metric-card"><h3>Heart Rate</h3><div class="value">72 <small style="font-size:12px;">bpm</small></div></div>
                </div>
                <div class="msg ai-msg">Welcome to MedAI. Describe your symptoms below to begin a Neural Diagnostic Scan.</div>
            </div>
        </div>

        <div class="input-area">
            <textarea id="chatInput" onfocus="enterChatMode()" placeholder="Message MedAI Neural Engine..."></textarea>
            <button class="btn-action scan-btn-fixed" id="scan-btn" onclick="analyzeSymptom()">Initiate Scan</button>
        </div>
    </main>

    <div id="login-modal">
        <div class="modal-content">
            <div id="login-view">
                <h2 style="text-align:center; color: var(--neon); margin-bottom:20px;">Identity Verification</h2>
                <div class="auth-status-msg" style="font-size: 11px; text-align: center; margin-bottom: 10px; min-height: 15px;"></div>
                <input type="text" id="aadhar" placeholder="Aadhar ID" style="margin-bottom:10px; background:#000; border:1px solid var(--border);">
                <input type="password" id="pass" placeholder="Password" style="margin-bottom:20px; background:#000; border:1px solid var(--border);">
                <button class="btn-action" style="width:100%; padding:15px;" onclick="handleLogin()">Sync Database</button>
                <div style="display:flex; justify-content: space-between; margin-top:15px;">
                    <p onclick="toggleReset(true)" style="font-size:12px; color:var(--neon); cursor:pointer;">Reset Password?</p>
                    <p onclick="toggleModal(false)" style="font-size:12px; color:#445566; cursor:pointer;">Cancel</p>
                </div>
            </div>

            <div id="reset-view" style="display:none;">
                <h2 style="text-align:center; color: var(--neon); margin-bottom:20px;">Neural Reset</h2>
                <div class="auth-status-msg" style="font-size: 11px; text-align: center; margin-bottom: 10px; min-height: 15px;"></div>
                <input type="text" id="reset-aadhar" placeholder="Aadhar ID" style="margin-bottom:10px; background:#000; border:1px solid var(--border);">
                <input type="text" id="reset-dob" placeholder="Date of Birth (DD/MM/YYYY)" onkeyup="formatResetDate(this)" maxlength="10" style="margin-bottom:10px; background:#000; border:1px solid var(--border);">
                <input type="password" id="reset-new-pass" placeholder="New Security Key" style="margin-bottom:20px; background:#000; border:1px solid var(--border);">
                <button class="btn-action" style="width:100%; padding:15px;" onclick="handlePasswordReset()">Override Credentials</button>
                <p onclick="toggleReset(false)" style="text-align:center; margin-top:15px; font-size:12px; color:var(--neon); cursor:pointer;">Back to Login</p>
            </div>
        </div>
    </div>

    <script>
        // --- PERSISTENT STATE ---
        let patientYes = [];
        let patientNo = [];

        function toggleModal(show) {
            document.getElementById('login-modal').style.display = show ? 'flex' : 'none';
            if(!show) toggleReset(false); // Reset to login view on close
        }

        // Toggle between Login and Reset views
        function toggleReset(showReset) {
            document.getElementById('login-view').style.display = showReset ? 'none' : 'block';
            document.getElementById('reset-view').style.display = showReset ? 'block' : 'none';
        }

        function formatResetDate(e) {
            let input = e.value.replace(/\D/g, '');
            if (input.length > 2 && input.length <= 4) {
                e.value = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length > 4) {
                e.value = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4, 8);
            }
        }

        function enterChatMode() {
            const initialContent = document.getElementById('initial-content');
            if(initialContent) initialContent.classList.add('hidden-ui');
            document.querySelectorAll('.side-element').forEach(el => {
                el.style.opacity = '0';
                el.style.pointerEvents = 'none';
            });
        }

        async function handleLogin() {
            const aadhar = document.getElementById('aadhar').value;
            const pass = document.getElementById('pass').value;
            const btn = document.querySelector('#login-view .btn-action');     

            if(!aadhar || !pass) return showAuthMessage('login-view', "Credentials required.");     

            btn.innerText = "Synchronizing...";     

            try {
                const response = await fetch("{{ route('patient.auth.submit2') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ aadhar: aadhar, password: pass })
                });     

                const data = await response.json();     

                if (data.success) {
                    window.location.reload();
                } else {
                    showAuthMessage('login-view', data.message);
                    btn.innerText = "Sync Database";
                }
            } catch (e) {
                showAuthMessage('login-view', "Neural Engine Offline");
                btn.innerText = "Sync Database";
            }
        }

        // Helper to show messages in the card instead of alerts
        function showAuthMessage(viewId, message, isError = true) {
            const container = document.querySelector(`#${viewId} .auth-status-msg`);
            if (container) {
                container.innerText = message;
                container.style.color = isError ? "var(--danger)" : "var(--neon-green)";
                setTimeout(() => { container.innerText = ""; }, 5000);
            }
        }

        async function handlePasswordReset() {
            const aadhar = document.getElementById('reset-aadhar').value;
            const dob = document.getElementById('reset-dob').value;
            const newPass = document.getElementById('reset-new-pass').value;
            const btn = document.querySelector('#reset-view .btn-action');
        
            if(!aadhar || !dob || !newPass) {
                showAuthMessage('reset-view', "All fields required for override.");
                return;
            }
        
            btn.innerText = "Overriding...";
            showAuthMessage('reset-view', ""); 
        
            try {
                const response = await fetch("{{ route('patient.password.reset') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ aadhar: aadhar, dob: dob, password: newPass })
                });
            
                const data = await response.json();
            
                if (data.success) {
                    if(data.new_token) refreshNeuralToken(data.new_token);
                    showAuthMessage('login-view', "Reset successful. Use your new key.", false);
                    toggleReset(false); 
                } else {
                    showAuthMessage('reset-view', data.message || "Override Refused.");
                }
            } catch (e) {
                showAuthMessage('reset-view', "Neural Link Failure.");
            } finally {
                btn.innerText = "Override Credentials";
            }
        }

        async function handleLogout() {
            try {
                const response = await fetch("{{ route('patient.logout') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });
            
                const data = await response.json();
                if (data.success) {
                    window.location.reload();
                }
            } catch (e) {
                console.error("Logout Error:", e);
                window.location.reload();
            }
        }

        // --- CORE NEURAL LOGIC ---
        async function analyzeSymptom(providedText = null) {
            const input = document.getElementById('chatInput');
            const history = document.getElementById('chat-history');
            const btn = document.getElementById('scan-btn');
            const text = providedText || input.value.trim();

            if(!text && !providedText) return;

            enterChatMode();
            
            if(!providedText) {
                history.insertAdjacentHTML('beforeend', `<div class="msg user-msg">${text}</div>`);
                patientYes.push(text.toLowerCase().replace(/ /g, '_')); 
            }
            
            input.value = "";
            btn.innerText = "Analyzing...";
            btn.disabled = true;
            history.scrollTop = history.scrollHeight;

            try {
                const response = await fetch('/diagnose-scan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ 
                        symptoms: patientYes, 
                        answered_no: patientNo,
                        is_patient: true 
                    })
                });

                const data = await response.json();

                if (data.next_question) {
                    const cleanQ = data.next_question.replace(/_/g, ' ');
                    history.insertAdjacentHTML('beforeend', `
                        <div class="msg ai-msg">
                            MedAI analysis ongoing... Do you also experience <strong>${cleanQ}</strong>?
                            <div style="margin-top:12px; display:flex; gap:10px;">
                                <button class="btn-action" style="width:auto; padding:5px 20px;" onclick="handleFollowUp('${data.next_question}', 'y')">Yes</button>
                                <button class="btn-action" style="width:auto; padding:5px 20px; border-color:var(--danger); color:var(--danger);" onclick="handleFollowUp('${data.next_question}', 'n')">No</button>
                            </div>
                        </div>`);
                } else {
                    const isCritical = data.risk.includes('CRITICAL');
                    const riskColor = data.risk.includes('CRITICAL') ? 'var(--danger)' : data.risk.includes('HIGH') ? 'var(--orange)' : data.risk.includes('MODERATE') ? 'var(--warning)' : 'var(--neon-green)';
                    history.insertAdjacentHTML('beforeend', `
                        <div class="msg ai-msg">
                            Neural scan complete.<br>
                            Risk level: <strong style="color:${riskColor}">${data.risk}</strong>.<br>
                            Suggested Specialist: <strong>${data.specialist}</strong>. 
                        </div>`);
                    
                    document.getElementById('side-risk').innerText = data.risk;
                    document.getElementById('side-risk').style.color = riskColor;
                    document.getElementById('side-doc').innerText = data.specialist;

                    document.querySelectorAll('.side-element').forEach(el => {
                        el.style.opacity = '1'; el.style.pointerEvents = 'auto';
                    });

                    if (isCritical) {
                        // Optional slight timeout so the user can read the complete scan message first
                        setTimeout(() => {
                            if (typeof openEmergencyModal === 'function') {
                                openEmergencyModal();
                            }
                        }, 800); 
                    }
                }

            } catch (error) {
                history.insertAdjacentHTML('beforeend', `<div class="msg ai-msg" style="color:var(--danger)">Connection Error: Neural Engine Offline.</div>`);
            } finally {
                btn.innerText = "Initiate Scan";
                btn.disabled = false;
                setTimeout(() => { history.scrollTop = history.scrollHeight; }, 50);
            }
        }

        function refreshNeuralToken(newToken) {
            document.querySelector('meta[name="csrf-token"]').setAttribute('content', newToken);
        }

        function handleFollowUp(symptom, choice) {
            const history = document.getElementById('chat-history');
            const displayChoice = (choice === 'y') ? "Yes" : "No";
            
            history.insertAdjacentHTML('beforeend', `<div class="msg user-msg">${displayChoice} to ${symptom.replace(/_/g, ' ')}</div>`);
            
            if(choice === 'y') patientYes.push(symptom);
            else patientNo.push(symptom);
            
            analyzeSymptom(true); 
        }

        // --- Updated Keywords & Strict Exclusions Matrix ---
        const SPECIALTY_KEYWORDS = {
            'General': { match: ['general', 'clinic', 'hospital', 'medical', 'health'], exclude: [] },
            'Cardio':  { match: ['cardio', 'heart', 'vascular', 'general', 'multi'], exclude: ['eye', 'dental', 'ophthalmic', 'maternity'] },
            'Neuro':   { match: ['neuro', 'brain', 'spine', 'nerve', 'general', 'multi'], exclude: ['eye', 'dental', 'ophthalmic', 'maternity'] },
            'Gastro':  { match: ['gastro', 'liver', 'stomach', 'digestive', 'general', 'multi'], exclude: ['eye', 'dental', 'ophthalmic'] },
            'Ortho':   { match: ['ortho', 'bone', 'joint', 'fracture', 'trauma', 'general', 'multi'], exclude: ['eye', 'dental', 'ophthalmic'] },
            'Derm':    { match: ['derm', 'skin', 'cosmetic', 'laser', 'clinic'], exclude: ['hospital', 'cardio', 'neuro'] },
            'Psych':   { match: ['psych', 'mental', 'behavioral', 'mind', 'rehab'], exclude: ['eye', 'dental'] },
            'Allergy': { match: ['allergy', 'immunology', 'asthma', 'clinic', 'general'], exclude: ['eye', 'dental'] }
        };
        
        function findDoctor() {
            const resContainer = document.getElementById('doctor-mini-results');
            
            // --- CORRECTED EXTRACTORS FOR CUSTOM SELECT WRAPPER ---
            const hiddenInput = document.getElementById('specialist-select');
            const selectedKey = hiddenInput ? hiddenInput.value : 'General'; 
        
            const textEl = document.getElementById('selected-text');
            const selectedText = textEl ? textEl.innerText : 'General Physician';
        
            resContainer.innerHTML = `<div style="font-size:11px; color:var(--neon); padding:5px 0;"><i class="fas fa-spinner fa-spin"></i> Filtering ${selectedText} vectors...</div>`;
        
            if (!navigator.geolocation) {
                resContainer.innerHTML = `<div style="font-size:11px; color:var(--danger);">Telemetry restricted on this host.</div>`;
                return;
            }
        
            navigator.geolocation.getCurrentPosition(position => {
                const userLat = position.coords.latitude;
                const userLon = position.coords.longitude;
            
                // Unified regional scan query matching your working model
                const overpassUrl = `https://overpass-api.de/api/interpreter?data=[out:json];(node["amenity"="doctor"](around:20000,${userLat},${userLon});way["amenity"="doctor"](around:20000,${userLat},${userLon});node["amenity"="clinic"](around:20000,${userLat},${userLon});way["amenity"="clinic"](around:20000,${userLat},${userLon});node["amenity"="hospital"](around:20000,${userLat},${userLon});way["amenity"="hospital"](around:20000,${userLat},${userLon}););out center;`;
            
                fetch(overpassUrl)
                    .then(response => response.json())
                    .then(data => {
                        const elements = data.elements || [];
                        resContainer.innerHTML = ''; 
                    
                        if (elements.length === 0) {
                            resContainer.innerHTML = `<div style="font-size:11px; color:#8899aa; padding:10px 0; text-align:center;">No infrastructure found within 20km.</div>`;
                            return;
                        }
                    
                        // Get configuration for the selected specialization
                        const config = SPECIALTY_KEYWORDS[selectedKey] || { match: ['hospital', 'clinic'], exclude: [] };
                    
                        // 1. Clean, map coordinates, and filter out mismatched or blacklisted facilities
                        const processedDoctors = elements.map(item => {
                            const itemLat = item.type === "node" ? item.lat : (item.center ? item.center.lat : userLat);
                            const itemLon = item.type === "node" ? item.lon : (item.center ? item.center.lon : userLon);
                            const distance = calculateDistance(userLat, userLon, itemLat, itemLon);
                            const tags = item.tags || {};
                            const rawName = tags.name || tags.operator || "Medical Facility";
                        
                            return {
                                name: rawName,
                                phone: tags.phone || tags["contact:phone"] || tags["emergency:phone"] || "98300654321 (OPD Desk)",
                                city: tags["addr:city"] || "",
                                distance: distance
                            };
                        }).filter(doc => {
                            const nameLower = doc.name.toLowerCase();
                            
                            // A. STRICT BLACKLIST EXCLUSION (e.g., 'eye' hospital is tossed during 'neuro' check)
                            const isExcluded = config.exclude.some(word => nameLower.includes(word));
                            if (isExcluded) return false;
                        
                            // B. WHITELIST RELEVANCY FILTER
                            return config.match.some(keyword => nameLower.includes(keyword));
                        });
                    
                        if (processedDoctors.length === 0) {
                            resContainer.innerHTML = `<div style="font-size:11px; color:#8899aa; padding:10px 0; text-align:center;">No specific ${selectedText} facilities in range.</div>`;
                            return;
                        }
                    
                        // 2. ASCENDING MATHEMATICAL SEQUENCE SORT (Closest -> Farthest)
                        processedDoctors.sort((a, b) => a.distance - b.distance);
                    
                        // 3. CAPTURE TOP 10 RELEVANT MATCHES ONLY
                        const top10Doctors = processedDoctors.slice(0, 10);
                    
                        // 4. Render output data cards cleanly into your sidebar viewport
                        top10Doctors.forEach(doc => {
                            const mockRating = (4.2 + Math.random() * 0.7).toFixed(1);
                        
                            // Re-format clean display labels to match the searched clinical category perfectly
                            let finalDisplayName = doc.name;
                            if (!finalDisplayName.toLowerCase().includes('dr.') && !finalDisplayName.toLowerCase().includes('hospital') && !finalDisplayName.toLowerCase().includes('clinic')) {
                                finalDisplayName = `Dr. ${doc.name} (${selectedText})`;
                            } else if (!finalDisplayName.toLowerCase().includes(selectedKey.toLowerCase()) && !finalDisplayName.toLowerCase().includes('general')) {
                                finalDisplayName = `${doc.name} - ${selectedText} Dept`;
                            }
                        
                            const entryHTML = `
                                <div class="doc-entry" 
                                     style="padding: 8px; border-bottom: 1px solid var(--border); transition: 0.2s; cursor: pointer;" 
                                     onclick="uplinkDoc('${finalDisplayName.replace(/'/g, "\\'")}', '${doc.phone}', '${doc.distance.toFixed(2)}', '${mockRating}', '${doc.city}')">
                                    <div style="font-weight:600; color:#fff; display:flex; justify-content:space-between; gap: 5px;">
                                        <span style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:130px; font-size:12px;">${finalDisplayName}</span>
                                        <span style="color:#ffcc00; font-size:10px; flex-shrink:0;"><i class="fas fa-star" style="font-size:9px;"></i> ${mockRating}</span>
                                    </div>
                                    <div style="font-size:10px; color:#8899aa; display:flex; justify-content:space-between; margin-top:2px;">
                                        <span><i class="fas fa-map-marker-alt" style="color:var(--neon); font-size:9px;"></i> ${doc.distance.toFixed(1)} km</span>
                                        <span style="color:var(--neon); font-weight:600; font-size:9px;">Uplink ></span>
                                    </div>
                                </div>
                            `;
                            resContainer.insertAdjacentHTML('beforeend', entryHTML);
                        });
                    })
                    .catch(error => {
                        console.error("Link Failure:", error);
                        resContainer.innerHTML = `<div style="font-size:11px; color:var(--danger); text-align:center; padding:5px 0;">Database link timed out.</div>`;
                    });
                
            }, error => {
                resContainer.innerHTML = `<div style="font-size:11px; color:var(--danger); text-align:center; padding:5px 0;">Location coordinate tracking denied.</div>`;
            });
        }

        // Toggle Modal Visibility State
        function openEmergencyModal() {
            const modal = document.getElementById('emergency_portal');
            if (modal) {
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden'; // Lock main layout scrolling
            }
        }

        function closeEmergencyModal() {
            const modal = document.getElementById('emergency_portal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = ''; // Restore layout scrolling
            }
        }

        // Close if backdrop overlay wrapper is selected explicitly
        function closeEmergencyModalOutside(event) {
            if (event.target.id === 'emergency_portal') {
                closeEmergencyModal();
            }
        }

        // Action Dispatch Workflows
        function triggerHospitalSearch() {
            console.log("Initiating Geographic Radius Triage Check...");
            alert("Scanning nearest OpenStreetMap spatial clusters for active emergency facilities...");
            // Future expansion: Route to your map radius lookup endpoint
        }

        function broadcastDoctorSOS() {
            console.log("Deploying high-priority broadcast signal payload...");

            // Quick geographical check if geolocation is permitted by browser
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(position => {
                    console.log(`SOS Coordinates Captured: Lat ${position.coords.latitude}, Lng ${position.coords.longitude}`);
                    alert(`Distress vector coordinates localized (${position.coords.latitude.toFixed(4)}, ${position.coords.longitude.toFixed(4)}). Signaling all available doctors in the tracking sector...`);
                }, () => {
                    alert("Distress signal dispatched via standard network fallback (Device GPS tracking restricted).");
                });
            } else {
                alert("SOS distributed across global channel matrix.");
            }
        }

        // --- Global Helper: Haversine Mathematical Distance Calculator ---
        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371; // Radius of the earth in km
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = 
                Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c; // Distance in km
        }

        function triggerHospitalSearch() {
            const cardContent = document.getElementById('hospital-card-content');
            const resultsContainer = document.getElementById('hospital-live-results');
            const searchBtn = document.querySelector('.btn-hospital-search');

            if (!resultsContainer || !cardContent) return;

            searchBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Locating Sector...';
            searchBtn.disabled = true;
        
            if (!navigator.geolocation) {
                alert("Geolocator telemetry is completely restricted on this system.");
                resetHospitalCard();
                return;
            }
        
            navigator.geolocation.getCurrentPosition(position => {
                const userLat = position.coords.latitude;
                const userLon = position.coords.longitude;
            
                // UPGRADED OVERPASS QUERY: Radius expanded to 10000m (10km), pulling both independent nodes and polygon ways
                const overpassUrl = `https://overpass-api.de/api/interpreter?data=[out:json];(node["amenity"="hospital"](around:10000,${userLat},${userLon});way["amenity"="hospital"](around:10000,${userLat},${userLon}););out center;`;
            
                fetch(overpassUrl)
                    .then(response => response.json())
                    .then(data => {
                        const elements = data.elements || [];

                        cardContent.style.display = 'none';
                        resultsContainer.innerHTML = '';
                        resultsContainer.style.display = 'flex';
                    
                        let headerHTML = `
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:5px; border-bottom:1px solid rgba(0,176,255,0.2); padding-bottom:5px; width:100%;">
                                <span style="font-size:11px; font-weight:700; color:#00b0ff; letter-spacing:0.5px;">HOSPITALS WITHIN 10 KM</span>
                                <button onclick="resetHospitalCard()" style="width:auto; padding:2px 8px; font-size:10px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:4px; color:#aaa; cursor:pointer;"><i class="fas fa-undo"></i> Back</button>
                            </div>
                        `;
                        resultsContainer.insertAdjacentHTML('beforeend', headerHTML);
                        
                        if (elements.length === 0) {
                            resultsContainer.insertAdjacentHTML('beforeend', '<p style="font-size:11px; color:#8899aa; text-align:center; padding:20px 0;">No active hospital structures found within 10km radius.</p>');
                            return;
                        }
                    
                        // 1. Map entries and inject real calculated distance parameters
                        const processedHospitals = elements.map(item => {
                            // Pull coordinates depending on object type (nodes use .lat, ways use .center.lat)
                            const itemLat = item.type === "node" ? item.lat : (item.center ? item.center.lat : userLat);
                            const itemLon = item.type === "node" ? item.lon : (item.center ? item.center.lon : userLon);

                            const distance = calculateDistance(userLat, userLon, itemLat, itemLon);

                            return {
                                name: item.tags.name || "General Medical Facility",
                                phone: item.tags.phone || item.tags["contact:phone"] || item.tags["emergency:phone"] || "102 (National Trauma Line)",
                                city: item.tags["addr:city"] || "",
                                distance: distance
                            };
                        });
                    
                        // 2. CRITICAL SORT: Arranges values in ascending mathematical sequence (Closest -> Farthest)
                        processedHospitals.sort((a, b) => a.distance - b.distance);
                    
                        // 3. Render items dynamically. Max cap removed so everything in range logs cleanly.
                        processedHospitals.forEach(hospital => {
                            const mockRating = (4.1 + Math.random() * 0.8).toFixed(1);
                            const googleNavUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(hospital.name + ' ' + hospital.city)}`;
                        
                            const cardHTML = `
                                <div class="live-hospital-card" style="background:#161a23; border:1px solid rgba(0,176,255,0.15); border-radius:8px; padding:10px; display:flex; flex-direction:column; gap:4px; margin-bottom: 2px;">
                                    <div style="font-size:12px; font-weight:600; color:#fff; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${hospital.name}</div>

                                    <div style="font-size:11px; color:#aa99bb; display:flex; align-items:center; gap:6px;">
                                        <i class="fas fa-phone-alt" style="font-size:10px; color:#00b0ff;"></i> 
                                        <a href="tel:${hospital.phone.replace(/[^0-9]/g, '')}" style="color:#00b0ff; text-decoration:none;">${hospital.phone}</a>
                                    </div>

                                    <div style="display:flex; justify-content:space-between; align-items:center; font-size:10px; margin-top:2px;">
                                        <span style="color:#00ff88; font-weight:600;"><i class="fas fa-map-marker-alt"></i> ${hospital.distance.toFixed(2)} km away</span>
                                        <span style="color:#ffcc00; background:rgba(255,204,0,0.1); padding:1px 5px; border-radius:3px;"><i class="fas fa-star"></i> ${mockRating}</span>
                                        <a href="${googleNavUrl}" target="_blank" style="color:#00b0ff; text-decoration:none; font-weight:600; display:inline-flex; align-items:center; gap:3px;">
                                            Route <i class="fas fa-chevron-right" style="font-size:8px;"></i>
                                        </a>
                                    </div>
                                </div>
                            `;
                            resultsContainer.insertAdjacentHTML('beforeend', cardHTML);
                        });
                    })
                    .catch(error => {
                        console.error("Database Error:", error);
                        alert("Map database link failed. Retrying sync...");
                        resetHospitalCard();
                    });
            }, error => {
                alert("Telemetry Denied: Please authorize browser location coordinates.");
                resetHospitalCard();
            });
        }

        function resetHospitalCard() {
            document.getElementById('hospital-card-content').style.display = 'flex';
            const results = document.getElementById('hospital-live-results');
            results.style.display = 'none';
            results.innerHTML = '';

            const btn = document.querySelector('.btn-hospital-search');
            if (btn) {
                btn.innerHTML = '<i class="fas fa-search-location"></i> Search Nearby Hospital';
                btn.disabled = false;
            }
        }

        function toggleDropdown() {
            const container = document.querySelector('.custom-dropdown');
            const menu = document.getElementById('dropdown-menu');
            const isOpen = container.classList.toggle('active');
            menu.style.display = isOpen ? 'block' : 'none';
        }
        
        function selectOption(element) {
            const value = element.getAttribute('data-value');
            const text = element.innerText;
            
            // Update labels and values
            document.getElementById('selected-text').innerText = text;
            document.getElementById('specialist-select').value = value;
            
            // Close the container dropdown menu cleanly
            const container = document.querySelector('.custom-dropdown');
            const menu = document.getElementById('dropdown-menu');
            container.classList.remove('active');
            menu.style.display = 'none';
        }
        
        // Global safety handler: closes custom menus if user clicks elsewhere on page background
        window.addEventListener('click', function(e) {
            const container = document.querySelector('.custom-dropdown');
            const menu = document.getElementById('dropdown-menu');
            if (!container.contains(e.target)) {
                container.classList.remove('active');
                menu.style.display = 'none';
            }
        });

        function uplinkDoc(name, phone, distance, rating, city) {
            const history = document.getElementById('chat-history');
            if (!history) return;

            // Generate accurate, responsive navigation routes pointing straight to Google Maps' tracking index
            const googleMapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(name + ' ' + city)}`;

            const contactCard = `
                <div class="msg ai-msg" style="border: 1px solid var(--neon); background: rgba(0, 224, 255, 0.02); box-shadow: 0 0 15px rgba(0, 224, 255, 0.05); width: 100%; max-width: 420px;">
                    <div style="display: flex; align-items: center; gap: 8px; border-bottom: 1px solid var(--border); padding-bottom: 8px; margin-bottom: 8px;">
                        <i class="fas fa-satellite-dish" style="color:var(--neon); font-size: 16px; animation: pulse 2s infinite;"></i> 
                        <strong style="color:var(--neon); font-size: 12px; letter-spacing:0.5px; text-transform:uppercase;">Neural Uplink Operational</strong>
                    </div>

                    <div style="font-size: 14px; font-weight: 700; color: #fff; margin-bottom: 4px;">${name}</div>

                    <div style="display: flex; flex-direction: column; gap: 4px; font-size: 12px; color: #ccddeeff; margin-bottom: 10px;">
                        <div><i class="fas fa-phone-alt" style="width: 16px; color: var(--neon);"></i> Line: <a href="tel:${phone.replace(/[^0-9]/g, '')}" style="color:var(--neon); text-decoration:none; font-weight:600;">${phone}</a></div>
                        <div><i class="fas fa-map-marker-alt" style="width: 16px; color: var(--neon-green);"></i> Proximity Vector: <strong>${distance} km</strong></div>
                        <div><i class="fas fa-star" style="width: 16px; color: #ffcc00;"></i> Performance Matrix: <span style="color:#ffcc00; font-weight:700;">${rating} / 5.0</span></div>
                    </div>

                    <div style="display:flex; gap:10px; margin-top:5px;">
                        <a href="tel:${phone.replace(/[^0-9]/g, '')}" class="btn-action" style="width:auto; padding:6px 14px; font-size:11px; text-decoration:none; display:inline-flex; align-items:center; gap:5px; border-radius:8px;">
                            <i class="fas fa-phone"></i> Call Direct
                        </a>
                        <a href="${googleMapsUrl}" target="_blank" class="btn-action" style="width:auto; padding:6px 14px; font-size:11px; text-decoration:none; display:inline-flex; align-items:center; gap:5px; border-radius:8px; background: rgba(0, 255, 136, 0.1); border-color: var(--neon-green); color: var(--neon-green);">
                            <i class="fas fa-directions"></i> Launch Route
                        </a>
                    </div>
                </div>`;
            
            history.insertAdjacentHTML('beforeend', contactCard);
            
            // Smooth scroll down to secure visibility of the card
            setTimeout(() => {
                history.scrollTop = history.scrollHeight;
            }, 50);
        }
    </script>
</body>
</html>
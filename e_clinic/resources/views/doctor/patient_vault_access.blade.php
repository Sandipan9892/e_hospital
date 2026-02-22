<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinical Neural Vault | MedAI</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <style>
        :root { 
            --neon: #00e0ff; --deep: #01040a; 
            --card-bg: rgba(10, 20, 40, 0.7); --border: rgba(0, 224, 255, 0.15);
            --danger: #ff4d4d; --orange: #ff8800; --warning: #ffcc00; --neon-green: #00ff88;
        }
        * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
        body { background: var(--deep); color: white; display: flex; height: 100vh; overflow: hidden; }

        /* Sidebar */
        aside { width: 320px; background: rgba(5, 10, 20, 0.95); border-right: 1px solid var(--border); padding: 30px 20px; display: flex; flex-direction: column; backdrop-filter: blur(10px); flex-shrink: 0; }
        .logo { font-size: 24px; font-weight: 700; margin-bottom: 30px; text-align: center; color: white; text-decoration: none; }
        .logo span { color: var(--neon); }

        .profile-card { background: rgba(0, 224, 255, 0.05); border: 1px solid var(--border); border-radius: 20px; padding: 15px; margin-bottom: 20px; }
        .profile-card h6 { font-size: 10px; text-transform: uppercase; color: var(--neon); letter-spacing: 1px; margin-bottom: 10px; opacity: 0.7; }
        .user-name { font-size: 16px; font-weight: 600; margin-bottom: 5px; }
        .profile-meta { font-size: 11px; color: #8899aa; display: flex; flex-wrap: wrap; gap: 10px; }
        .patient-context { border-color: var(--neon-green); background: rgba(0, 255, 136, 0.03); }

        /* FIXED MAIN LAYOUT */
        main { flex-grow: 1; padding: 40px; height: 100vh; display: flex; flex-direction: column; overflow: hidden; }
        
        .vault-container { 
            background: var(--card-bg); 
            border: 1px solid var(--border); 
            border-radius: 24px; 
            backdrop-filter: blur(20px); 
            display: flex; 
            flex-direction: column; 
            height: 100%; /* Take full height of main */
            overflow: hidden; /* Prevent container itself from scrolling */
        }
        
        /* Fixed Top Sections */
        .vault-fixed-header {
            padding: 30px 30px 0 30px;
            flex-shrink: 0;
        }

        .vault-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; gap: 20px; border-bottom: 1px solid var(--border); padding-bottom: 20px; }
        .search-bar { flex-grow: 1; position: relative; max-width: 450px; }
        .search-bar i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--neon); }
        .search-bar input { width: 100%; padding: 12px 12px 12px 45px; border-radius: 15px; border: 1px solid var(--border); background: rgba(0,0,0,0.4); color: white; outline: none; transition: 0.3s; }
        .search-bar input:focus { border-color: var(--neon); box-shadow: 0 0 10px rgba(0, 224, 255, 0.2); }

        .tabs { display: flex; gap: 5px; border-bottom: 1px solid var(--border); margin-bottom: 0; flex-shrink: 0; }
        .tab-link { padding: 12px 20px; cursor: pointer; color: #8899aa; border-bottom: 3px solid transparent; transition: 0.3s; font-weight: 600; font-size: 13px; }
        .tab-link.active { color: var(--neon); border-color: var(--neon); background: rgba(0, 224, 255, 0.05); }

        /* SCROLLABLE REGION */
        .tab-content-wrapper {
            flex-grow: 1;
            overflow-y: auto; /* Enable scroll here only */
            padding: 25px 30px 30px 30px;
        }

        /* Custom Scrollbar for the Content Wrapper */
        .tab-content-wrapper::-webkit-scrollbar { width: 6px; }
        .tab-content-wrapper::-webkit-scrollbar-track { background: rgba(0,0,0,0.1); }
        .tab-content-wrapper::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
        .tab-content-wrapper::-webkit-scrollbar-thumb:hover { background: var(--neon); }

        .tab-content { display: none; animation: fadeIn 0.4s ease; }
        .tab-content.active { display: block; }

        /* Standard Components */
        .section-title { font-size: 11px; text-transform: uppercase; color: var(--neon); letter-spacing: 2px; margin: 25px 0 15px; font-weight: 700; border-left: 3px solid var(--neon); padding-left: 10px; }
        .section-title.priority { color: var(--neon-green); border-color: var(--neon-green); }
        .record-card { background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 18px; padding: 18px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; }
        .record-card.my-record { border-right: 4px solid var(--neon-green); background: rgba(0, 255, 136, 0.05); }
        .vitals-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 15px; }
        .vital-box { text-align: center; background: rgba(0, 224, 255, 0.03); border: 1px solid var(--border); border-radius: 18px; padding: 15px; }
        .vital-box i { font-size: 20px; color: var(--neon); margin-bottom: 8px; }
        .vital-box .val { font-size: 22px; font-weight: 700; display: block; }
        .vital-box .unit { font-size: 10px; color: #556677; }
        .placeholder-text { text-align: center; color: #556677; margin: 50px 0; font-style: italic; font-size: 14px; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body>

    <aside>
        <div class="logo">🧠 Med<span>AI</span></div>
        <div class="profile-card">
            <h6><i class="fas fa-user-md"></i> Clinical Authority</h6>
            <div class="user-name">Dr. {{ $doctor->first_name ?? $doctor->name ?? 'Medical Officer' }}</div>
            <div class="profile-meta">
                <span><i class="fas fa-birthday-cake"></i> {{ $doctor->age ?? '---' }} yrs</span>
                <span><i class="fas fa-briefcase"></i> {{ $doctor->years_experience ?? '0' }}+ yrs Exp.</span>
            </div>
        </div>
        <div class="profile-card patient-context">
            <h6><i class="fas fa-id-card"></i> Subject Identity</h6>
            <div class="user-name">Patient: {{ $patient->first_name }} {{ $patient->last_name }}</div>
            <div style="font-size: 11px; color: #8899aa;">Aadhar: {{ $patient->aadhar }}</div>
            <a href="{{ route('doctor.dashboard') }}" style="color:var(--danger); font-size:11px; display:block; margin-top:15px; text-decoration:none; font-weight: 600;">
                <i class="fas fa-sign-out-alt"></i> Terminate Session
            </a>
        </div>
    </aside>

    <main>
        <div class="vault-container">
            <div class="vault-fixed-header">
                <div class="vault-header">
                    <h2><i class="fas fa-unlock-alt" style="color:var(--neon);"></i> Neural Vault</h2>
                    <div class="search-bar">
                        <i class="fas fa-search"></i>
                        <input type="text" id="vaultSearch" onkeyup="filterRecords()" placeholder="Search diagnosis, medicine, or dates...">
                    </div>
                </div>

                <div class="tabs">
                    <div class="tab-link active" onclick="openTab(event, 'bio')">Bio-Identity</div>
                    <div class="tab-link" onclick="openTab(event, 'history')">Disease History</div>
                    <div class="tab-link" onclick="openTab(event, 'rx')">Prescriptions</div>
                    <div class="tab-link" onclick="openTab(event, 'lab')">Lab Reports</div>
                </div>
            </div>

            <div class="tab-content-wrapper">
                <div id="bio" class="tab-content active">
                    <div class="section-title">Verified Biological Vitals</div>
                    <div class="vitals-row">
                        <div class="vital-box"><i class="fas fa-arrows-alt-v"></i><span class="val">{{ $patient->height ?? '--' }}</span><span class="unit">Height (cm)</span></div>
                        <div class="vital-box"><i class="fas fa-weight"></i><span class="val">{{ $patient->weight ?? '--' }}</span><span class="unit">Weight (kg)</span></div>
                        <div class="vital-box"><i class="fas fa-heart-beat"></i><span class="val">{{ $patient->bp ?? '--' }}</span><span class="unit">BP (mmHg)</span></div>
                        <div class="vital-box"><i class="fas fa-heartbeat"></i><span class="val">{{ $patient->heart_rate ?? '--' }}</span><span class="unit">Heart Rate</span></div>
                        <div class="vital-box"><i class="fas fa-tint" style="color:var(--danger);"></i><span class="val" style="color:var(--danger);">{{ $patient->blood_group ?? 'N/A' }}</span><span class="unit">Blood Group</span></div>
                        <div class="vital-box"><i class="fas fa-fire-alt"></i><span class="val">{{ $patient->sugar_level ?? '--' }}</span><span class="unit">Sugar (mg/dL)</span></div>
                    </div>
                    <div class="section-title">Background Archives</div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                        <div class="vital-box" style="text-align: left;"><span class="unit" style="color:var(--neon);">Allergies:</span><p style="font-size:13px; margin-top:5px; color: #ccddee;">{{ !empty($patient->allergies) ? implode(', ', $patient->allergies) : 'None Recorded' }}</p></div>
                        <div class="vital-box" style="text-align: left;"><span class="unit" style="color:var(--danger);">Chronic History:</span><p style="font-size:13px; margin-top:5px; color: #ccddee;">{{ !empty($patient->chronic_diseases) ? implode(', ', $patient->chronic_diseases) : 'None Recorded' }}</p></div>
                        <div class="vital-box" style="text-align: left;"><span class="unit" style="color:var(--orange);">Family History:</span><p style="font-size:13px; margin-top:5px; color: #ccddee;">{{ !empty($patient->family_history) ? implode(' | ', $patient->family_history) : 'None Recorded' }}</p></div>
                    </div>
                </div>

                <div id="history" class="tab-content">
                    @php $hasH = false; @endphp
                    <div class="section-title">Chronic Historical Records</div>
                    @foreach($patient->chronic_diseases ?? [] as $chronic)
                        @php $hasH = true; @endphp
                        <div class="record-card" style="border-left: 4px solid var(--danger);">
                            <div><h4 style="color: var(--danger);">{{ $chronic }}</h4><p style="font-size: 11px; color: #8899aa;">Profile Data</p></div>
                            <i class="fas fa-biohazard" style="color: var(--danger);"></i>
                        </div>
                    @endforeach
                    @forelse($prescriptions as $presc)
                        @php $hasH = true; $diag = $presc->getCategorizedDiagnosis(); @endphp
                        <div class="record-card">
                            <div>
                                <h4 style="color: {{ $diag['type'] == 'chronic' ? 'var(--danger)' : ($diag['type'] == 'allergy' ? 'var(--orange)' : 'white') }}">{{ $diag['value'] }}</h4>
                                <p style="font-size: 11px; color: #8899aa;">{{ $presc->created_at->format('d M Y') }} | Dr. {{ $presc->doctor_name }}</p>
                            </div>
                            <i class="fas fa-file-medical-alt" style="color: var(--neon);"></i>
                        </div>
                    @empty
                        @if(!$hasH) <div class="placeholder-text">No diagnostic history found.</div> @endif
                    @endforelse
                </div>

                <div id="rx" class="tab-content">
                    @php 
                        $myRx = $prescriptions->where('doctor_id', session('doctor_logged_in'));
                        $otherRx = $prescriptions->where('doctor_id', '!=', session('doctor_logged_in'));
                    @endphp
                    @if($myRx->isNotEmpty())
                        <div class="section-title priority">Prescribed by You</div>
                        @foreach($myRx as $presc)
                            <div class="record-card my-record">
                                <div><h4 style="color: var(--neon-green);">{{ $presc->diagnosis }}</h4><div style="margin-top:5px; font-size:12px; color:var(--neon);">@foreach($presc->medicines as $med) • {{ $med['medicine_name'] ?? $med['name'] }} ({{ $med['dose'] }}) @endforeach</div></div>
                                <i class="fas fa-user-check" style="color: var(--neon-green);"></i>
                            </div>
                        @endforeach
                    @endif
                    @if($otherRx->isNotEmpty())
                        <div class="section-title">Other Medical Protocols</div>
                        @foreach($otherRx as $presc)
                            <div class="record-card">
                                <div><h4>{{ $presc->diagnosis }}</h4><p style="font-size:11px; color: #8899aa;">Dr. {{ $presc->doctor_name }} | {{ $presc->created_at->format('d M Y') }}</p></div>
                                <i class="fas fa-prescription-bottle" style="color: #556677;"></i>
                            </div>
                        @endforeach
                    @endif
                    @if($prescriptions->isEmpty()) <div class="placeholder-text">No Rx logs found.</div> @endif
                </div>

                <div id="lab" class="tab-content">
                    @php 
                        $allR = collect($patient->reports ?? []);
                        $myR = $allR->where('doctor_id', session('doctor_logged_in'));
                        $otherR = $allR->where('doctor_id', '!=', session('doctor_logged_in'));
                    @endphp
                    @if($myR->isNotEmpty())
                        <div class="section-title priority">Reports Issued by You</div>
                        @foreach($myR as $report)
                            <div class="record-card my-record">
                                <div><h4 style="color: var(--neon-green);">{{ $report->report_title }}</h4><p style="font-size: 11px;">{{ $report->lab_facility }} • {{ $report->created_at->format('d M Y') }}</p></div>
                                <i class="fas fa-microscope" style="color: var(--neon-green);"></i>
                            </div>
                        @endforeach
                    @endif
                    @if($otherR->isNotEmpty())
                        <div class="section-title">Other Clinical Reports</div>
                        @foreach($otherR as $report)
                            <div class="record-card">
                                <div><h4>{{ $report->report_title }}</h4><p style="font-size: 11px; color: #8899aa;">Dr. {{ $report->doctor_name }} | {{ $report->lab_facility }}</p></div>
                                <i class="fas fa-file-alt" style="color: #556677;"></i>
                            </div>
                        @endforeach
                    @endif
                    @if($allR->isEmpty()) <div class="placeholder-text">Lab results pending synchronization.</div> @endif
                </div>
            </div> </div>
    </main>

    <script>
        function openTab(evt, tabName) {
            let i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) { tabcontent[i].style.display = "none"; tabcontent[i].classList.remove("active"); }
            tablinks = document.getElementsByClassName("tab-link");
            for (i = 0; i < tablinks.length; i++) { tablinks[i].classList.remove("active"); }
            document.getElementById(tabName).style.display = "block";
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
            document.getElementById('vaultSearch').value = "";
            filterRecords();
        }

        function filterRecords() {
            let input = document.getElementById('vaultSearch').value.toUpperCase();
            // Important: We search within the scrollable wrapper
            let activeTab = document.querySelector('.tab-content.active');
            let elements = activeTab.querySelectorAll('.record-card, .vital-box');
            elements.forEach(el => {
                let text = el.innerText.toUpperCase();
                el.style.display = text.indexOf(input) > -1 ? "" : "none";
            });
        }
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Vault Access | MedAI Neural Engine</title>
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

        /* Sidebar: Doctor Context */
        aside { width: 300px; background: rgba(5, 10, 20, 0.95); border-right: 1px solid var(--border); padding: 30px 20px; display: flex; flex-direction: column; backdrop-filter: blur(10px); }
        .logo { font-size: 24px; font-weight: 700; margin-bottom: 40px; text-align: center; letter-spacing: 1px; color: white; text-decoration: none; }
        .logo span { color: var(--neon); }

        .auth-box { background: rgba(0, 224, 255, 0.05); border: 1px solid var(--border); border-radius: 20px; padding: 20px; margin-bottom: 20px; text-align: center; }
        .user-name { font-size: 16px; font-weight: 600; margin: 10px 0 5px; }
        .back-link { color: var(--neon); font-size: 12px; text-decoration: none; cursor: pointer; display: block; margin-top: 15px; font-weight: 600; }

        /* Main Content */
        main { flex-grow: 1; padding: 40px; overflow-y: auto; }
        .vault-container { background: var(--card-bg); border: 1px solid var(--border); border-radius: 24px; padding: 30px; backdrop-filter: blur(20px); min-height: 80vh; }

        .vault-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .search-bar { position: relative; width: 350px; }
        .search-bar i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #556677; }
        .search-bar input { width: 100%; padding: 12px 12px 12px 45px; border-radius: 15px; border: 1px solid var(--border); background: rgba(0,0,0,0.4); color: white; outline: none; }

        /* Tabs */
        .tabs { display: flex; gap: 5px; border-bottom: 1px solid var(--border); margin-bottom: 25px; }
        .tab-link { padding: 12px 24px; cursor: pointer; color: #8899aa; border-bottom: 3px solid transparent; transition: 0.3s; font-weight: 600; font-size: 14px; }
        .tab-link.active { color: var(--neon); border-color: var(--neon); background: rgba(0, 224, 255, 0.05); }

        .tab-content { display: none; animation: fadeIn 0.4s ease; }
        .tab-content.active { display: block; }

        /* Medical UI Components */
        .section-title { font-size: 11px; text-transform: uppercase; color: var(--neon); letter-spacing: 2px; margin-bottom: 15px; font-weight: 700; border-left: 3px solid var(--neon); padding-left: 10px; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px; }
        .data-point { background: rgba(255,255,255,0.03); border: 1px solid var(--border); padding: 15px; border-radius: 15px; }
        .data-label { font-size: 10px; color: #8899aa; text-transform: uppercase; margin-bottom: 5px; }
        .data-value { font-size: 16px; font-weight: 600; }

        .vitals-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 15px; margin-bottom: 30px; }
        .vital-box { text-align: center; background: rgba(0, 224, 255, 0.03); border: 1px solid var(--border); border-radius: 18px; padding: 15px; }
        .vital-box i { font-size: 18px; color: var(--neon); margin-bottom: 8px; }
        .vital-box .val { font-size: 20px; font-weight: 700; display: block; }
        .vital-box .unit { font-size: 10px; color: #556677; }

        .history-card { background: rgba(255,255,255,0.02); border: 1px solid var(--border); padding: 15px; border-radius: 15px; margin-bottom: 12px; }
        .history-card h5 { font-size: 13px; color: var(--neon); margin-bottom: 5px; display: flex; align-items: center; gap: 8px; }

        .record-card { background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 18px; padding: 18px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; }
        
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body>

    <aside>
        <div class="logo">🧠 Med<span>AI</span></div>
        <div class="auth-box">
            <div style="font-size: 10px; color: var(--neon-green); text-transform: uppercase; margin-bottom: 5px;">
                <i class="fas fa-user-md"></i> Clinician Access
            </div>
            <div class="user-name">Dr. {{ session('doctor_name') ?? 'Medical Officer' }}</div>
            <a href="{{ route('doctor.dashboard') }}" class="back-link"><i class="fas fa-arrow-left"></i> Exit Vault</a>
        </div>
        
        <div class="auth-box" style="margin-top: auto; border-color: var(--danger);">
            <div style="font-size: 10px; color: var(--danger); text-transform: uppercase;">Security Protocol</div>
            <div style="font-size: 11px; margin-top: 5px; color: #8899aa;">Session is encrypted and logged. Accessing Patient #{{ $patient->aadhar }}</div>
        </div>
    </aside>

    <main>
        <div class="vault-container">
            <div class="vault-header">
                <h2><i class="fas fa-unlock-alt" style="color: var(--neon);"></i> Clinical Neural Vault</h2>
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="doctorSearch" onkeyup="filterVault()" placeholder="Filter clinical data...">
                </div>
            </div>

            <div class="tabs">
                <div class="tab-link active" onclick="openTab(event, 'summary')">Overview</div>
                <div class="tab-link" onclick="openTab(event, 'full-history')">Full History</div>
                <div class="tab-link" onclick="openTab(event, 'prescriptions')">Past Rx</div>
            </div>

            <div id="summary" class="tab-content active">
                <div class="section-title">Patient Bio-Identity</div>
                <div class="info-grid">
                    <div class="data-point"><div class="data-label">Subject</div><div class="data-value">{{ $patient->first_name }} {{ $patient->last_name }}</div></div>
                    <div class="data-point"><div class="data-label">DOB</div><div class="data-value">{{ $patient->dob }}</div></div>
                    <div class="data-point"><div class="data-label">Blood</div><div class="data-value" style="color: var(--danger);">{{ $patient->blood_group ?? 'N/A' }}</div></div>
                </div>

                <div class="section-title">Current Biological Vitals</div>
                <div class="vitals-row">
                    <div class="vital-box"><i class="fas fa-arrows-alt-v"></i><span class="val">{{ $patient->height ?? '--' }}</span><span class="unit">Height (cm)</span></div>
                    <div class="vital-box"><i class="fas fa-weight"></i><span class="val">{{ $patient->weight ?? '--' }}</span><span class="unit">Weight (kg)</span></div>
                    <div class="vital-box"><i class="fas fa-heart-beat"></i><span class="val">{{ $patient->bp ?? '--' }}</span><span class="unit">BP</span></div>
                    <div class="vital-box"><i class="fas fa-tint"></i><span class="val">{{ $patient->sugar_level ?? '--' }}</span><span class="unit">Sugar</span></div>
                </div>

                <div class="section-title">Critical Background</div>
                <div class="history-card">
                    <h5><i class="fas fa-shield-virus"></i> Static Allergies</h5>
                    <p style="font-size: 13px; color: #8899aa;">{{ !empty($patient->allergies) ? implode(', ', $patient->allergies) : 'No allergy history.' }}</p>
                </div>
                <div class="history-card">
                    <h5><i class="fas fa-procedures"></i> Pre-existing Chronic Conditions</h5>
                    <p style="font-size: 13px; color: #8899aa;">{{ !empty($patient->chronic_diseases) ? implode(', ', $patient->chronic_diseases) : 'None archived.' }}</p>
                </div>
            </div>

            <div id="full-history" class="tab-content">
                <div class="section-title">Merged Diagnostic Timeline</div>
                
                @if(!empty($patient->chronic_diseases))
                    @foreach($patient->chronic_diseases as $chronic)
                        <div class="record-card" style="border-left: 3px solid var(--danger);">
                            <div><h4 style="color: var(--danger);">{{ $chronic }} <span style="font-size:10px; color:#556677;">#PRE-EXISTING</span></h4></div>
                            <i class="fas fa-history" style="color: var(--danger);"></i>
                        </div>
                    @endforeach
                @endif

                @forelse($prescriptions as $presc)
                    @php $diagData = $presc->getCategorizedDiagnosis(); @endphp
                    <div class="record-card">
                        <div>
                            <h4 style="color: {{ $diagData['type'] == 'chronic' ? 'var(--danger)' : ($diagData['type'] == 'allergy' ? 'var(--orange)' : 'white') }}">
                                {{ $diagData['value'] }} <span style="font-size:10px; color:#556677;">#VISIT-LOG</span>
                            </h4>
                            <p style="font-size: 12px; color: #8899aa;">{{ $presc->created_at->format('d M Y') }} • Signed by {{ $presc->doctor_name }}</p>
                        </div>
                        <i class="fas {{ $diagData['type'] == 'chronic' ? 'fa-exclamation-triangle' : 'fa-check-circle' }}" 
                           style="color: {{ $diagData['type'] == 'chronic' ? 'var(--danger)' : 'var(--neon-green)' }};"></i>
                    </div>
                @empty
                    @if(empty($patient->chronic_diseases))
                        <p style="text-align: center; color: #556677; margin-top: 20px;">No diagnostic history found.</p>
                    @endif
                @endforelse
            </div>

            <div id="prescriptions" class="tab-content">
                @forelse($prescriptions as $presc)
                    <div class="record-card">
                        <div>
                            <h4>Rx Protocol: {{ $presc->diagnosis }}</h4>
                            <div style="margin-top: 5px; font-size: 12px; color: var(--neon);">
                                @foreach($presc->medicines as $med)
                                    <span>{{ $med['medicine_name'] ?? $med['name'] }}</span>{{ !$loop->last ? ' | ' : '' }}
                                @endforeach
                            </div>
                        </div>
                        <i class="fas fa-file-prescription" style="color: var(--neon);"></i>
                    </div>
                @empty
                    <p style="text-align: center; color: #556677; margin-top: 20px;">No historical RX logs found.</p>
                @endforelse
            </div>
        </div>
    </main>

    <script>
        function openTab(evt, tabName) {
            let tabcontent = document.getElementsByClassName("tab-content");
            for (let i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
                tabcontent[i].classList.remove("active");
            }
            let tablinks = document.getElementsByClassName("tab-link");
            for (let i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove("active");
            }
            document.getElementById(tabName).style.display = "block";
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        }

        function filterVault() {
            let input = document.getElementById('doctorSearch').value.toUpperCase();
            let activeTab = document.querySelector('.tab-content.active');
            let elements = activeTab.querySelectorAll('.record-card, .data-point, .history-card');
            elements.forEach(el => {
                let text = el.innerText.toUpperCase();
                el.style.display = text.indexOf(input) > -1 ? "" : "none";
            });
        }
    </script>
</body>
</html>
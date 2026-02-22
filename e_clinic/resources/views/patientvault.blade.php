<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Vault | MedAI Neural Engine</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <style>
        :root { 
            --neon: #00e0ff; --deep: #01040a; 
            --card-bg: rgba(10, 20, 40, 0.7); --border: rgba(0, 224, 255, 0.15);
            --danger: #ff4d4d; --orange: #ff8800; --warning: #ffcc00; --neon-green: #00ff88;
        }

        * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
        
        /* Locking body to prevent overall page scroll */
        body { background: var(--deep); color: white; display: flex; height: 100vh; overflow: hidden; }

        /* Sidebar & Auth Status */
        aside { width: 300px; background: rgba(5, 10, 20, 0.95); border-right: 1px solid var(--border); padding: 30px 20px; display: flex; flex-direction: column; backdrop-filter: blur(10px); flex-shrink: 0; }
        .logo { font-size: 24px; font-weight: 700; margin-bottom: 40px; text-align: center; letter-spacing: 1px; text-decoration: none; color: white; display: block; }
        .logo span { color: var(--neon); }

        .user-profile-box { background: rgba(0, 224, 255, 0.05); border: 1px solid var(--border); border-radius: 20px; padding: 20px; margin-bottom: 20px; text-align: center; }
        .status-dot { width: 10px; height: 10px; background: var(--neon-green); border-radius: 50%; display: inline-block; margin-right: 8px; box-shadow: 0 0 10px var(--neon-green); }
        .user-name { font-size: 16px; font-weight: 600; margin: 10px 0 5px; }
        .logout-link { color: var(--danger); font-size: 12px; text-decoration: none; cursor: pointer; transition: 0.3s; display: block; margin-top: 10px; }
        .logout-link:hover { text-shadow: 0 0 10px var(--danger); }

        .quote-container { margin-top: 10px; padding: 20px; background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border); border-radius: 20px; min-height: 120px; display: flex; flex-direction: column; justify-content: center; }
        .quote-label { font-size: 10px; color: var(--neon); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; font-weight: 600; }
        #health-quote { font-size: 12px; color: #8899aa; font-style: italic; line-height: 1.5; transition: opacity 0.5s ease-in-out; }

        /* Main Layout Adjustments */
        main { flex-grow: 1; padding: 40px; display: flex; flex-direction: column; height: 100vh; overflow: hidden; }
        
        .vault-container { 
            background: var(--card-bg); 
            border: 1px solid var(--border); 
            border-radius: 24px; 
            backdrop-filter: blur(20px); 
            height: 100%; 
            display: flex; 
            flex-direction: column; 
            overflow: hidden; 
        }

        /* Fixed Top Sections */
        .vault-fixed-header { padding: 30px 30px 0 30px; flex-shrink: 0; }

        .vault-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; gap: 20px; }
        .search-bar { flex-grow: 1; position: relative; max-width: 400px; }
        .search-bar i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #556677; }
        .search-bar input { width: 100%; padding: 12px 12px 12px 45px; border-radius: 15px; border: 1px solid var(--border); background: rgba(0,0,0,0.4); color: white; outline: none; }

        .tabs { display: flex; gap: 5px; border-bottom: 1px solid var(--border); margin-bottom: 0px; }
        .tab-link { padding: 12px 24px; cursor: pointer; color: #8899aa; border-bottom: 3px solid transparent; transition: 0.3s; font-weight: 600; font-size: 14px; }
        .tab-link.active { color: var(--neon); border-color: var(--neon); background: rgba(0, 224, 255, 0.05); }

        /* SCROLLABLE REGION */
        .tab-content-area {
            flex-grow: 1;
            overflow-y: auto;
            padding: 30px;
        }

        /* Custom Scrollbar for Medicine Vault Style */
        .tab-content-area::-webkit-scrollbar { width: 6px; }
        .tab-content-area::-webkit-scrollbar-track { background: transparent; }
        .tab-content-area::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
        .tab-content-area::-webkit-scrollbar-thumb:hover { background: var(--neon); }

        .tab-content { display: none; animation: fadeIn 0.4s ease; }
        .tab-content.active { display: block; }

        /* Content Components */
        .record-section { margin-bottom: 30px; }
        .section-title { font-size: 12px; text-transform: uppercase; color: var(--neon); letter-spacing: 2px; margin-bottom: 15px; font-weight: 700; border-left: 3px solid var(--neon); padding-left: 10px; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
        .data-point { background: rgba(255,255,255,0.03); border: 1px solid var(--border); padding: 15px; border-radius: 15px; }
        .data-label { font-size: 10px; color: #8899aa; text-transform: uppercase; margin-bottom: 5px; }
        .data-value { font-size: 18px; font-weight: 600; color: white; }
        .vitals-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-top: 10px; }
        .vital-box { text-align: center; background: rgba(0, 224, 255, 0.03); border: 1px solid var(--border); border-radius: 18px; padding: 15px; }
        .vital-box i { font-size: 20px; color: var(--neon); margin-bottom: 8px; }
        .vital-box .val { font-size: 22px; font-weight: 700; display: block; }
        .vital-box .unit { font-size: 11px; color: #556677; }
        .history-card { background: rgba(255,255,255,0.02); border: 1px solid var(--border); padding: 15px; border-radius: 15px; margin-bottom: 10px; }
        .history-card h5 { font-size: 13px; color: var(--neon); margin-bottom: 5px; display: flex; align-items: center; gap: 8px; }
        .record-card { background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 18px; padding: 18px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; }
        .btn-action { background: rgba(0, 224, 255, 0.1); border: 1px solid var(--neon); color: var(--neon); padding: 8px 16px; border-radius: 10px; font-size: 12px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: 0.3s; }
        .btn-action:hover { background: var(--neon); color: #000; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body>

    <aside>
        <a href="#" class="logo">🧠 Med<span>AI</span></a>
        
        <div class="user-profile-box">
            <div style="display: flex; align-items: center; justify-content: center;">
                <span class="status-dot"></span>
                <span style="font-size: 11px; color: var(--neon-green); text-transform: uppercase;">Secure Uplink Active</span>
            </div>
            <div class="user-name">{{ $patient->first_name }} {{ $patient->last_name }}</div>
            <span style="font-size: 10px; color: #8899aa;">Aadhar: {{ $patient->aadhar }}</span>
            
            <a class="logout-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Terminate Session
            </a>
            
            <form id="logout-form" action="{{ route('patient.logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>

        <div class="quote-container">
            <div class="quote-label">Neural Health Insights</div>
            <div id="health-quote">Initializing medical wisdom...</div>
        </div>
    </aside>

    <main>
        <div class="vault-container">
            <div class="vault-fixed-header">
                <div class="vault-header">
                    <h2><i class="fas fa-database"></i> Neural Vault</h2>
                    <div class="search-bar">
                        <i class="fas fa-search"></i>
                        <input type="text" id="vaultSearch" onkeyup="filterRecords()" placeholder="Search vault data...">
                    </div>
                </div>

                <div class="tabs">
                    <div class="tab-link active" onclick="openTab(event, 'patient-records')">Patient Records</div>
                    <div class="tab-link" onclick="openTab(event, 'disease-history')">Disease History</div>
                    <div class="tab-link" onclick="openTab(event, 'prescriptions')">Prescriptions</div>
                    <div class="tab-link" onclick="openTab(event, 'lab-reports')">Lab Reports</div>
                </div>
            </div>

            <div class="tab-content-area">
                <div id="patient-records" class="tab-content active">
                    <div class="record-section">
                        <div class="section-title">Personal Identity</div>
                        <div class="info-grid">
                            <div class="data-point">
                                <div class="data-label">Full Name</div>
                                <div class="data-value">{{ $patient->first_name }} {{ $patient->last_name }}</div>
                            </div>
                            <div class="data-point">
                                <div class="data-label">Gender</div>
                                <div class="data-value">{{ $patient->gender ?? 'Not Specified' }}</div>
                            </div>
                            <div class="data-point">
                                <div class="data-label">Blood Group</div>
                                <div class="data-value" style="color: var(--danger);">{{ $patient->blood_group ?? 'N/A' }}</div>
                            </div>
                            <div class="data-point">
                                <div class="data-label">Date of Birth</div>
                                <div class="data-value">{{ $patient->dob }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="record-section">
                        <div class="section-title">Biological Vitals</div>
                        <div class="vitals-row">
                            <div class="vital-box">
                                <i class="fas fa-arrows-alt-v"></i>
                                <span class="val">{{ $patient->height ?? '---' }}</span><span class="unit">Height (cm)</span>
                            </div>
                            <div class="vital-box">
                                <i class="fas fa-weight"></i>
                                <span class="val">{{ $patient->weight ?? '---' }}</span><span class="unit">Weight (kg)</span>
                            </div>
                            <div class="vital-box">
                                <i class="fas fa-heart-beat"></i>
                                <span class="val">{{ $patient->bp ?? '---' }}</span><span class="unit">BP (mmHg)</span>
                            </div>
                            <div class="vital-box">
                                <i class="fas fa-heartbeat"></i> 
                                <span class="val">{{ $patient->heart_rate ?? '---' }}</span><span class="unit">Heart Rate (bpm)</span>
                            </div>
                            <div class="vital-box">
                                <i class="fas fa-tint"></i>
                                <span class="val">{{ $patient->sugar_level ?? '---' }}</span><span class="unit">Sugar Level (mg/dL)</span>
                            </div>
                        </div>
                    </div>

                    <div class="record-section">
                        <div class="section-title">Medical Background With No Prescription Records</div>
                        <div class="history-card">
                            <h5><i class="fas fa-shield-virus"></i> Known Allergies</h5>
                            <p style="font-size: 13px; color: #8899aa;">
                                {{ !empty($patient->allergies) ? implode(', ', $patient->allergies) : 'No chronic allergies recorded.' }}
                            </p>
                        </div>
                        <div class="history-card">
                            <h5><i class="fas fa-procedures"></i> Chronic Diseases</h5>
                            <p style="font-size: 13px; color: #8899aa;">
                                {{ !empty($patient->chronic_diseases) ? implode(', ', $patient->chronic_diseases) : 'Clear of chronic diagnostics.' }}
                            </p>
                        </div>
                        <div class="history-card">
                            <h5><i class="fas fa-users"></i> Family History</h5>
                            <p style="font-size: 13px; color: #8899aa;">
                                {{ !empty($patient->family_history) ? implode(' | ', $patient->family_history) : 'No hereditary risk patterns found.' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div id="disease-history" class="tab-content">
                    @forelse($prescriptions as $presc)
                        @php $diagData = $presc->getCategorizedDiagnosis(); @endphp
                        <div class="record-card">
                            <div>
                                <h4 style="color: {{ $diagData['type'] == 'chronic' ? 'var(--danger)' : ($diagData['type'] == 'allergy' ? 'var(--orange)' : 'white') }}">
                                    {{ $diagData['value'] }} 
                                    <span style="font-size:10px; color:#556677;">#ARCHIVED</span>
                                </h4>
                                <p>Diagnosed: {{ $presc->created_at->format('M d, Y') }} • Specialist: {{ $presc->doctor_name }}</p>
                            </div>
                            <i class="fas {{ $diagData['type'] == 'chronic' ? 'fa-exclamation-triangle' : 'fa-check-circle' }}" 
                               style="color: {{ $diagData['type'] == 'chronic' ? 'var(--danger)' : 'var(--neon-green)' }};"></i>
                        </div>
                    @empty
                        <p style="text-align: center; color: #556677; margin-top: 20px;">No diagnostic history found in the neural engine.</p>
                    @endforelse
                </div>

                <div id="prescriptions" class="tab-content">
                    @forelse($prescriptions as $presc)
                        <div class="record-card">
                            <div>
                                <h4>Rx Protocol: {{ $presc->created_at->format('M Y') }}</h4>
                                <p>{{ $presc->doctor_name }} • Digital Signature Verified</p>
                                <div style="margin-top: 8px; font-size: 12px; color: var(--neon);">
                                    @foreach($presc->medicines as $med)
                                        <span>{{ $med['medicine_name'] ?? $med['name'] }} ({{ $med['dose'] }})</span>{{ !$loop->last ? ' | ' : '' }}
                                    @endforeach
                                </div>
                            </div>
                            <button class="btn-action" onclick="downloadFile('RX_{{ $presc->id }}.pdf')">
                                <i class="fas fa-download"></i> Download RX
                            </button>
                        </div>
                    @empty
                        <p style="text-align: center; color: #556677; margin-top: 20px;">No active prescriptions found in the neural vault.</p>
                    @endforelse
                </div>

                <div id="lab-reports" class="tab-content">
                    <p style="text-align: center; color: #556677; margin-top: 20px;">Lab uplink pending synchronization...</p>
                </div>
            </div>
        </div>
    </main>

    <script>
        const quotes = [
            "\"Health is a state of complete physical, mental and social well-being.\" - WHO",
            "\"The greatest of follies is to sacrifice health for any other kind of happiness.\" - Schopenhauer",
            "\"He who has health has hope; and he who has hope, has everything.\"",
            "\"Let food be thy medicine and medicine be thy food.\" - Hippocrates",
            "\"To keep the body in good health is a duty... otherwise we shall not be able to keep our mind strong and clear.\""
        ];

        let quoteIndex = 0;
        const quoteEl = document.getElementById('health-quote');

        function updateQuote() {
            quoteEl.style.opacity = 0;
            setTimeout(() => {
                quoteEl.textContent = quotes[quoteIndex];
                quoteEl.style.opacity = 1;
                quoteIndex = (quoteIndex + 1) % quotes.length;
            }, 500);
        }

        setInterval(updateQuote, 6000);
        updateQuote();

        function openTab(evt, tabName) {
            let i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
                tabcontent[i].classList.remove("active");
            }
            tablinks = document.getElementsByClassName("tab-link");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove("active");
            }
            document.getElementById(tabName).style.display = "block";
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
            
            // Reset scroll position when switching tabs
            document.querySelector('.tab-content-area').scrollTop = 0;
        }

        function filterRecords() {
            let input = document.getElementById('vaultSearch').value.toUpperCase();
            let activeTab = document.querySelector('.tab-content.active');
            let textElements = activeTab.querySelectorAll('.record-card, .data-point, .history-card, .vital-box');

            textElements.forEach(el => {
                let text = el.innerText.toUpperCase();
                el.style.display = text.indexOf(input) > -1 ? "" : "none";
            });
        }

        function downloadFile(name) {
            alert("⬇️ Securely decrypting and downloading: " + name);
        }
    </script>
</body>
</html>
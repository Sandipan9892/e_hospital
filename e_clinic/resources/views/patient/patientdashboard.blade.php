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
        aside { width: 280px; background: rgba(5, 10, 20, 0.95); border-right: 1px solid var(--border); padding: 30px 20px; display: flex; flex-direction: column; backdrop-filter: blur(10px); z-index: 100; }
        .logo { font-size: 24px; font-weight: 700; margin-bottom: 40px; text-align: center; letter-spacing: 1px; }
        .logo span { color: var(--neon); }

        .glass-card { background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 20px; padding: 15px; margin-bottom: 20px; transition: 0.5s; }
        label { display: block; font-size: 10px; color: #8899aa; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
        
        /* Fixed Select Dropdown Visibility */
        select { width: 100%; padding: 10px; border-radius: 10px; border: 1px solid var(--border); background: #050a14; color: white; outline: none; font-size: 13px; cursor: pointer; }
        select option { background: #050a14; color: white; }

        input, button { width: 100%; padding: 10px; border-radius: 10px; border: 1px solid var(--border); background: rgba(0,0,0,0.3); color: white; outline: none; font-size: 13px; }
        .btn-action { background: rgba(0, 224, 255, 0.15); border: 1px solid var(--neon); color: var(--neon); font-weight: 600; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-action:hover { background: var(--neon); color: #000; }

        .nav-link { display: flex; align-items: center; padding: 12px 15px; color: #8899aa; text-decoration: none; border-radius: 12px; transition: 0.3s; margin-bottom: 5px; font-size: 13px; cursor: pointer; }
        .nav-link:hover { background: rgba(0, 224, 255, 0.08); color: var(--neon); }

        /* Main Content Structure */
        main { flex-grow: 1; display: flex; flex-direction: column; height: 100vh; position: relative; padding: 0 30px; }
        
        header { display: flex; justify-content: space-between; align-items: center; padding: 30px 0; flex-shrink: 0; }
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
    </style>
</head>
<body>

    <aside id="side-panel">
        <div class="logo">🧠 Med<span>AI</span></div>

        <div class="glass-card side-element">
            <label>Neural Risk Index</label>
            <div id="side-risk" style="font-weight: 700; font-size: 18px; color: #445566;">Awaiting Scan</div>
            <label style="margin-top:10px;">Specialist Recommended</label>
            <div id="side-doc" style="font-weight: 600; color: var(--neon); font-size: 14px;">Inert</div>
        </div>

        <div class="glass-card side-element">
            <h3 style="font-size: 11px; margin-bottom: 12px; color: var(--neon); text-transform: uppercase;">Find Doctor</h3>
            <select id="specialist-select">
                <option value="General">General Physician</option>
                <option value="Cardio">Cardiologist</option>
                <option value="Neuro">Neurologist</option>
                <option value="Gastro">Gastroenterologist</option>
                <option value="Ortho">Orthopedic</option>
                <option value="Derm">Dermatologist</option>
                <option value="Psych">Psychiatrist</option>
                <option value="Allergy">Allergist</option>
            </select>
            <button class="btn-action" onclick="findDoctor()">Search Nearby</button>
            <div id="doctor-mini-results" style="margin-top: 10px; max-height: 80px; overflow-y: auto;"></div>
        </div>

        <nav style="flex-grow: 1;">
            <a onclick="showReports()" class="nav-link hidden-secure" id="nav-reports"><i class="fas fa-file-medical"></i> View My Reports</a>
        </nav>
        <a href="#" id="logout-btn" onclick="location.reload()" class="nav-link" style="color: var(--danger); display:none;"><i class="fas fa-power-off"></i> Logout</a>
    </aside>

    <main>
        <header>
            <div class="header-title">
                <h1>Patient Command Center</h1>
                <p>Uplink symptoms to the Neural Engine for analysis.</p>
            </div>
            <div id="auth-section">
                <button class="auth-btn" id="login-trigger" onclick="toggleModal(true)">Login to Database</button>
                <div class="user-logged" id="user-display">
                    <i class="fas fa-user-shield"></i> <span id="patient-name">Patient Sync Active</span>
                </div>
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
            <h2 style="text-align:center; color: var(--neon); margin-bottom:20px;">Identity Verification</h2>
            <input type="text" id="aadhar" placeholder="Aadhar ID" style="margin-bottom:10px; background:#000; border:1px solid var(--border);">
            <input type="password" id="pass" placeholder="Password" style="margin-bottom:20px; background:#000; border:1px solid var(--border);">
            <button class="btn-action" style="width:100%; padding:15px;" onclick="handleLogin()">Sync Database</button>
            <p onclick="toggleModal(false)" style="text-align:center; margin-top:15px; font-size:12px; color:#445566; cursor:pointer;">Cancel</p>
        </div>
    </div>

    <script>
        // --- PERSISTENT STATE ---
        let patientYes = [];
        let patientNo = [];

        function toggleModal(show) {
            document.getElementById('login-modal').style.display = show ? 'flex' : 'none';
        }

        function enterChatMode() {
            document.getElementById('initial-content').classList.add('hidden-ui');
            document.querySelectorAll('.side-element').forEach(el => {
                el.style.opacity = '0';
                el.style.pointerEvents = 'none';
            });
        }

        function handleLogin() {
            const aadhar = document.getElementById('aadhar').value;
            if(aadhar.length > 5) {
                toggleModal(false);
                document.getElementById('login-trigger').style.display = 'none';
                document.getElementById('user-display').style.display = 'block';
                document.getElementById('patient-name').innerText = "Sandipan Belel"; 
                document.getElementById('logout-btn').style.display = 'flex';
                document.querySelectorAll('.hidden-secure').forEach(el => el.classList.remove('hidden-secure'));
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
            
            // Appending user message smoothly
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

                // Scenario A: Follow-up Question (Akinator Mode)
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
                } 
                // Scenario B: Final Diagnostic Report
                else {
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
                }

            } catch (error) {
                history.insertAdjacentHTML('beforeend', `<div class="msg ai-msg" style="color:var(--danger)">Connection Error: Neural Engine Offline.</div>`);
            } finally {
                btn.innerText = "Initiate Scan";
                btn.disabled = false;
                setTimeout(() => { history.scrollTop = history.scrollHeight; }, 50);
            }
        }

        // --- INTERACTIVE HANDLER ---
        function handleFollowUp(symptom, choice) {
            const history = document.getElementById('chat-history');
            const displayChoice = (choice === 'y') ? "Yes" : "No";
            
            // Log visually without destructive innerHTML refresh
            history.insertAdjacentHTML('beforeend', `<div class="msg user-msg">${displayChoice} to ${symptom.replace(/_/g, ' ')}</div>`);
            
            // Log logically
            if(choice === 'y') patientYes.push(symptom);
            else patientNo.push(symptom);
            
            // Re-trigger analysis
            analyzeSymptom(true); 
        }

        function findDoctor() {
            const res = document.getElementById('doctor-mini-results');
            res.innerHTML = "Mapping nearby specialists...";
            setTimeout(() => {
                res.innerHTML = "<div>Dr. A. Belel - 1.2km</div><div>Apollo Med Center - 3.5km</div>";
            }, 1500);
        }
    </script>
</body>
</html>
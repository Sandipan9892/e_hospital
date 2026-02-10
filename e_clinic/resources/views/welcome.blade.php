{{-- Testing --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard | Med AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <style>
        :root { 
            --neon: #00e0ff; 
            --deep: #01040a; 
            --card-bg: rgba(10, 20, 40, 0.7);
            --border: rgba(0, 224, 255, 0.15);
        }

        * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
        body { background: var(--deep); color: white; display: flex; height: 100vh; overflow: hidden; }

        aside { width: 260px; background: rgba(5, 10, 20, 0.9); border-right: 1px solid var(--border); padding: 35px 20px; display: flex; flex-direction: column; backdrop-filter: blur(10px); }
        .logo { font-size: 24px; font-weight: 700; margin-bottom: 50px; text-align: center; letter-spacing: 1px; }
        .logo span { color: var(--neon); }

        .nav-group { flex-grow: 1; }
        .nav-link { display: flex; align-items: center; padding: 14px 18px; color: #8899aa; text-decoration: none; border-radius: 14px; transition: 0.3s; margin-bottom: 8px; font-size: 14px; }
        .nav-link i { margin-right: 15px; width: 20px; font-size: 18px; }
        .nav-link:hover, .nav-link.active { background: rgba(0, 224, 255, 0.08); color: var(--neon); box-shadow: inset 0 0 10px rgba(0, 224, 255, 0.05); }

        main { flex-grow: 1; padding: 40px; overflow-y: auto; position: relative; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .header-title h1 { font-size: 28px; font-weight: 700; }
        .header-title p { color: #556677; font-size: 13px; margin-top: 4px; }

        .session-badge { background: rgba(0, 255, 136, 0.05); border: 1px solid rgba(0, 255, 136, 0.2); padding: 8px 16px; border-radius: 20px; display: flex; align-items: center; gap: 10px; font-size: 12px; }
        .pulse-dot { width: 8px; height: 8px; background: #00ff88; border-radius: 50%; box-shadow: 0 0 10px #00ff88; }

        .metrics-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .metric-card { background: var(--card-bg); border: 1px solid var(--border); padding: 25px; border-radius: 24px; backdrop-filter: blur(15px); transition: 0.3s; }
        .metric-card:hover { transform: translateY(-5px); border-color: var(--neon); }
        .metric-card h3 { font-size: 12px; color: #8899aa; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 15px; }
        .metric-card .value { font-size: 32px; font-weight: 700; color: white; }

        .section { background: var(--card-bg); border-radius: 28px; padding: 30px; border: 1px solid var(--border); margin-bottom: 30px; }
        label { display:block; margin-top:15px; font-size:13px; color:#8899aa; }
        input, textarea, select, button { width:100%; padding:10px; margin-top:6px; border-radius:10px; border:1px solid var(--border); background: rgba(0,0,0,0.3); color:white; }
        button { background: rgba(0,224,255,0.15); border:1px solid var(--neon); cursor:pointer; margin-top:20px; }
        button:hover { background: var(--neon); color:#000; }

        .doctor-list div { border-bottom:1px solid var(--border); padding:10px 0; }
    </style>
</head>
<body>

    <aside>
        <div class="logo">🧠 Med<span>AI</span></div>
        <div class="nav-group">
            <a href="#" class="nav-link active"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="#risk" class="nav-link"><i class="fas fa-wave-square"></i> Risk Analysis</a>
            <a href="#doctor" class="nav-link"><i class="fas fa-user-md"></i> Find Doctor</a>
            <a href="#" class="nav-link"><i class="fas fa-file-medical"></i> Reports</a>
            <a href="#" class="nav-link"><i class="fas fa-cog"></i> Settings</a>
        </div>
    </aside>

    <main>
        <header>
            <div class="header-title">
                <h1>Patient Command Center</h1>
                <p>Smart health monitoring and risk analysis.</p>
            </div>
            <div class="session-badge">
                <div class="pulse-dot"></div>
                <span>SESSION ACTIVE</span>
            </div>
        </header>

        <div class="metrics-grid">
            <div class="metric-card"><h3>Current Risk</h3><div class="value" id="riskStatus">Medium</div></div>
            <div class="metric-card"><h3>Blood Pressure</h3><div class="value">140/90</div></div>
            <div class="metric-card"><h3>Sugar Level</h3><div class="value">160</div></div>
        </div>

        <div class="section" id="risk">
            <h2>🧪 Risk Analysis (Chat Input)</h2>
            <p style="color:#8899aa;font-size:13px;margin-bottom:10px;">Write as you wish (in any language): For example - "I have dizziness, chest pain, high BP, and diabetes". Backend will structure it later.</p>
            <label>Describe your condition</label>
            <div style="display:flex; gap:10px; align-items:flex-start;">
                <textarea id="chatInput" rows="5" placeholder="Type anything about your symptoms, reports, history... (any language)"></textarea>
                <button title="Voice (Coming Soon)" style="width:52px; height:52px; display:flex; align-items:center; justify-content:center; border-radius:12px;">
                    <i class="fas fa-microphone"></i>
                </button>
            </div>
            <button onclick="analyzeFromChat()">Analyze</button>
            <p>Result: <span id="riskResult">-</span></p>
            <p>Suggested Doctor: <span id="doctorType">-</span></p>
        </div>

        <div class="section" id="doctor">
            <h2>📍 Find Doctor</h2>
            <label>Select Specialist</label>
            <select id="specialist"><option>General Physician</option><option>Cardiologist</option><option>Diabetologist</option></select>
            <button onclick="findDoctor()">Find Doctor</button>
            <div class="doctor-list" id="doctorList"></div>
        </div>
    </main>

<script>
function checkRisk(){const age=+ageEl.value||0;const bp=+bpEl.value||0;const sugar=+sugarEl.value||0;let risk='Low',doc='General Physician';if(bp>150||sugar>200||age>60){risk='High';doc='Specialist';}else if(bp>130||sugar>140){risk='Medium';}riskResult.innerText=risk;riskStatus.innerText=risk;doctorType.innerText=doc;}
function findDoctor(){const list=document.getElementById('doctorList');list.innerHTML='<div>Dr. Sharma - 2km</div><div>Dr. Khan - 4km</div>';}
const ageEl=document.getElementById('age');const bpEl=document.getElementById('bp');const sugarEl=document.getElementById('sugar');
</script>
</body>
</html>
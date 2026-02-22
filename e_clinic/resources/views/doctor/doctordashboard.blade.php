<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Portal | Med AI Neural Engine</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <style>
        :root { 
            --neon-blue: #00e0ff; --neon-green: #00ff88; --warning: #ffaa00;
            --deep-space: #01040a; --glass: rgba(10, 20, 40, 0.8); --border: rgba(0, 224, 255, 0.2);
            --danger: #ff4d4d;
        }
        * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
        html { scroll-behavior: smooth; }
        body { background: var(--deep-space); color: white; display: flex; height: 100vh; overflow: hidden; }

        aside { width: 280px; background: rgba(5, 10, 20, 0.95); border-right: 1px solid var(--border); padding: 30px 20px; display: flex; flex-direction: column; backdrop-filter: blur(10px); }
        .logo { font-size: 22px; font-weight: 700; margin-bottom: 40px; color: white; letter-spacing: 1px; }
        .logo span { color: var(--neon-blue); }

        .nav-item { padding: 15px; color: #8899aa; text-decoration: none; display: flex; align-items: center; gap: 15px; border-radius: 12px; transition: 0.3s; margin-bottom: 5px; cursor: pointer; }
        .nav-item:hover, .nav-item.active { background: rgba(0, 224, 255, 0.1); color: var(--neon-blue); }

        .btn-logout { margin-top: 15px; background: rgba(255, 77, 77, 0.05); border: 1px solid rgba(255, 77, 77, 0.2); color: var(--danger); padding: 12px; border-radius: 12px; cursor: pointer; font-weight: 600; font-size: 13px; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none; }
        .btn-logout:hover { background: var(--danger); color: white; box-shadow: 0 0 15px var(--danger); }

        main { flex-grow: 1; padding: 30px; overflow-y: auto; display: grid; grid-template-columns: 1fr 350px; gap: 25px; align-content: start; }
        .workspace-grid { display: flex; flex-direction: column; gap: 25px; }
        .glass-card { background: var(--glass); border: 1px solid var(--border); border-radius: 20px; padding: 25px; backdrop-filter: blur(10px); transition: all 0.4s ease; position: relative; }
        h2 { font-size: 16px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: var(--neon-blue); text-transform: uppercase; letter-spacing: 1px;}

        input, textarea, select { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--border); padding: 12px; border-radius: 10px; color: white; margin-bottom: 10px; outline: none; transition: 0.3s; font-size: 13px; }
        select option { background: var(--deep-space); color: white; }
        
        input:focus, textarea:focus { border-color: var(--neon-blue); background: rgba(0, 224, 255, 0.05); }
        input:disabled { opacity: 0.6; cursor: not-allowed; border-color: var(--neon-green); color: var(--neon-green); }
        .locked-card { border-color: var(--neon-green) !important; box-shadow: 0 0 20px rgba(0, 255, 136, 0.1); }

        .btn-action { background: linear-gradient(45deg, #00e0ff, #0077ff); border: none; padding: 12px 25px; border-radius: 10px; color: white; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .prescription-row { display: grid; grid-template-columns: 2fr 1fr 1fr 40px; gap: 10px; align-items: start; }
        .onboarding-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .prediction-panel { background: rgba(0, 255, 136, 0.05); border: 1px solid var(--neon-green); padding: 20px; border-radius: 15px; margin-top: 15px; }
        .confidence-bar { width: 100%; height: 6px; background: #222; border-radius: 3px; margin: 10px 0; }
        .confidence-fill { height: 100%; background: var(--neon-green); box-shadow: 0 0 10px var(--neon-green); }
        
        .notepad { height: 100px; resize: none; background: #050a14; border: 1px solid #1a2a3a; font-family: 'Courier New', monospace; margin-bottom: 5px;}
        .notes-feed { flex-grow: 1; overflow-y: auto; padding-right: 8px; margin-top: 15px; border-top: 1px solid var(--border); padding-top: 15px; }
        
        .note-item { 
            background: rgba(255,255,255,0.03); border-left: 3px solid var(--neon-blue); 
            padding: 12px; border-radius: 12px; margin-bottom: 12px; position: relative; transition: all 0.3s ease;
        }
        .note-item:hover { background: rgba(255,255,255,0.06); }
        .note-item h4 { font-size: 13px; color: var(--neon-blue); margin-bottom: 5px; padding-right: 25px;}
        .note-item p { font-size: 12px; color: #ccc; line-height: 1.4; }
        .note-item small { font-size: 10px; color: #667788; display: block; margin-top: 8px; }

        /* NEURAL CONFIRMATION OVERLAY */
        .delete-confirm-overlay {
            display: none; position: absolute; inset: 0; background: rgba(10, 20, 40, 0.98); 
            z-index: 10; border-radius: 12px; align-items: center; justify-content: center; gap: 12px;
            animation: fadeIn 0.2s ease; border: 1px solid var(--danger);
        }
        .delete-confirm-overlay span { font-size: 11px; font-weight: 700; color: var(--danger); letter-spacing: 1px; }

        .btn-delete-note { position: absolute; top: 10px; right: 10px; background: none; border: none; color: #445566; cursor: pointer; transition: 0.3s; }
        .btn-delete-note:hover { color: var(--danger); }
        
        .search-container { margin-top: 10px; position: relative; }
        .search-container i { position: absolute; left: 10px; top: 12px; color: #445566; font-size: 12px; }
        .search-container input { padding-left: 30px; margin-bottom: 0; background: rgba(0,0,0,0.2); }

        .profile-side { display: flex; flex-direction: column; gap: 25px; height: 100%; overflow: hidden; padding-bottom: 20px;}
        .toggle-icon { cursor: pointer; transition: 0.3s; }
        .history-item { display: flex; gap: 10px; margin-bottom: 10px; }
        .btn-remove { background: none; border: none; color: var(--danger); cursor: pointer; margin-top: 12px; }

        .neural-pulse-card { text-align: center; padding: 15px; background: linear-gradient(135deg, rgba(0, 224, 255, 0.05), rgba(0, 255, 136, 0.05)); border: 1px dashed var(--border); }
        .pulse-dot { width: 8px; height: 8px; background: var(--neon-green); border-radius: 50%; display: inline-block; animation: pulse 1.5s infinite; margin-bottom: 5px; }
        @keyframes pulse { 0% { opacity: 0.4; transform: scale(1); } 50% { opacity: 1; transform: scale(1.3); box-shadow: 0 0 10px var(--neon-green); } 100% { opacity: 0.4; transform: scale(1); } }
        
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }

        .full-width-section { grid-column: 1 / -1; margin-top: 10px; }
        .report-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 20px; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body>

    <aside>
        <div class="logo">🧠 MED<span>AI</span></div>
        <nav style="flex-grow: 1;">
            <a onclick="scrollToTop()" class="nav-item"><i class="fas fa-th-large"></i> Neural Workspace</a>
            <a href="#prescription-section" class="nav-item"><i class="fas fa-prescription"></i> Prescription</a>
            <a href="#new-patient-section" class="nav-item"><i class="fas fa-user-plus"></i> New Patient</a>
            <a href="#clinical-reports" class="nav-item"><i class="fas fa-file-medical"></i> Clinical Reports</a>
        </nav>
        <div style="margin-top: auto;">
            <div class="glass-card" style="padding: 15px; font-size: 11px; margin-bottom: 0; border-color: rgba(0, 255, 136, 0.1);">
                <p style="color: #8899aa;">Node: 0X-FF14</p>
                <p style="color: var(--neon-green);">Status: Synchronized</p>
            </div>
            <a href="{{ route('doctor.logout') }}" class="btn-logout"><i class="fas fa-power-off"></i> Terminate Session</a>
        </div>
    </aside>

    <main id="scroll-container">
        <div class="workspace-grid">
            <section class="glass-card">
                <h2><i class="fas fa-search"></i> Encrypted Access</h2>
                @if(session('error'))
                    <div style="color: var(--danger); font-size: 12px; margin-bottom: 10px;">
                        <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                    </div>
                @endif
                <form action="{{ route('doctor.access-patient') }}" method="POST">
                    @csrf
                    <div style="display: flex; gap: 15px;">
                        <input type="text" name="patient_id" placeholder="Patient Aadhar" required>
                        <input type="password" name="password" placeholder="Patient Key" required>
                        <button type="submit" class="btn-action" style="width: auto;">Decrypt</button>
                    </div>
                </form>
            </section>

            <section class="glass-card">
                <h2><i class="fas fa-brain"></i> AI Match</h2>
                <div class="prediction-panel">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="font-weight: 600; font-size: 18px;">GERD (Acid Reflux)</span>
                        <span style="color: var(--neon-green);">94.2%</span>
                    </div>
                    <div class="confidence-bar"><div class="confidence-fill" style="width: 94.2%;"></div></div>
                </div>
            </section>

            <section class="glass-card" id="prescription-section">
                <h2><i class="fas fa-prescription"></i> Neural Prescription</h2>
                <div style="display: flex; gap: 15px;">
                    <input type="text" id="pres-diagnosis" placeholder="Diagnosis Title" style="flex: 3; margin-bottom: 15px;">
                    <input type="text" id="pres-patient-id" placeholder="Patient ID" style="flex: 1; margin-bottom: 15px; text-align: center;">
                </div>
                <div id="medicine-container">
                    <div class="medicine-entry" style="margin-bottom:10px;">
                        <div class="prescription-row">
                            <input type="text" class="med-name" placeholder="Medicine Name">
                            <input type="text" class="med-dose" placeholder="Dose">
                            <input type="text" class="med-duration" placeholder="Duration">
                            <div></div> 
                        </div>
                        <div class="prescription-row">
                            <select class="med-food"><option>Before Food</option><option>After Food</option></select>
                            <input type="text" class="med-timing" placeholder="Timing">
                            <button class="btn-action" style="width: auto;" onclick="addMedicineRow()" type="button"><i class="fas fa-plus"></i></button>
                        </div>
                    </div>
                </div>
                <textarea id="pres-advice" placeholder="Additional Advice..." rows="3" style="margin-top: 15px;"></textarea>
                <button class="btn-action" id="btn-commit-pres" onclick="commitPrescription()" style="width: 100%;">Finalize & Commit</button>
            </section>

            <section class="glass-card" id="new-patient-section">
                <h2><i class="fas fa-user-plus"></i> New Onboarding</h2>
                <div class="onboarding-grid">
                    <input type="text" id="p-name" placeholder="Full Name">
                    <select id="p-gender">
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                    <input type="text" id="p-dob" placeholder="DOB (DD/MM/YYYY)" onkeyup="formatDateInput(this)" maxlength="10">
                    <input type="text" id="p-aadhar" placeholder="Aadhar (ID)">
                    <input type="email" id="p-email" placeholder="Email">
                    <input type="text" id="p-phone" placeholder="Phone">
                    <input type="password" id="p-pass" placeholder="Password">
                    <input type="text" id="p-blood" placeholder="Blood Group">
                    <input type="text" id="p-height" placeholder="Height (cm)">
                    <input type="text" id="p-weight" placeholder="Weight (kg)">
                    <input type="text" id="p-bp" placeholder="Blood Pressure">
                    <input type="text" id="p-heart" placeholder="Heart Rate">
                    <input type="text" id="p-sugar" placeholder="Sugar Level">
                </div>
                
                <div style="margin-top: 15px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 15px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label style="font-size: 11px; color: var(--neon-blue); margin-bottom: 8px; display: block;">ALLERGIES</label>
                            <div id="allergies-container">
                                <div class="history-item">
                                    <input type="text" placeholder="e.g. Penicillin..." style="margin-bottom: 0;">
                                    <button class="btn-action" style="width: auto;" onclick="addDynamicRow('allergies-container')" type="button"><i class="fas fa-plus"></i></button>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label style="font-size: 11px; color: var(--neon-blue); margin-bottom: 8px; display: block;">CHRONIC DISEASES</label>
                            <div id="chronic-container">
                                <div class="history-item">
                                    <input type="text" placeholder="e.g. Asthma..." style="margin-bottom: 0;">
                                    <button class="btn-action" style="width: auto;" onclick="addDynamicRow('chronic-container')" type="button"><i class="fas fa-plus"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div style="margin-top: 15px;">
                        <label style="font-size: 11px; color: var(--neon-blue); margin-bottom: 8px; display: block;">FAMILY HISTORY</label>
                        <div id="history-container">
                            <div class="history-item">
                                <input type="text" placeholder="Relation: Condition (e.g. Father: Diabetes)" style="margin-bottom: 0;">
                                <button class="btn-action" style="width: auto;" onclick="addDynamicRow('history-container')" type="button"><i class="fas fa-plus"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="btn-action" id="btn-onboard" onclick="generateMedicalID()" style="margin-top: 20px; width: 100%;">Generate Medical ID</button>
            </section>
        </div>

        <div class="profile-side">
            <section class="glass-card" id="location-card" style="flex-shrink: 0;">
                <div style="text-align: center; margin-bottom: 15px;"><i class="fas fa-user-md fa-2x" style="color: var(--neon-blue);"></i><h3 style="margin-top:10px; font-size: 16px;">Dr. {{ $doctorName }}</h3></div>
                <input type="text" id="map-url" value="{{ $doctorMapUrl }}" placeholder="Map URL">
                <div style="display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.03); padding: 10px; border-radius: 12px;"><span style="font-size: 11px;">Sync Status</span><i class="fas fa-toggle-off fa-lg toggle-icon" id="sync-toggle" onclick="toggleNeuralLock()"></i></div>
            </section>

            <section class="glass-card" style="display: flex; flex-direction: column; flex-grow: 1; overflow: hidden;">
                <div style="flex-shrink: 0;">
                    <h2><i class="fas fa-sticky-note"></i> Neural Notes</h2>
                    <input type="text" id="note-title" placeholder="Note Title...">
                    <textarea class="notepad" id="note-content" placeholder="Memos..."></textarea>
                    <button class="btn-action" onclick="saveDoctorNote()" style="width: 100%;">Save to Vault</button>
                    <div class="search-container">
                        <i class="fas fa-search"></i>
                        <input type="text" id="notes-search" onkeyup="filterNotes()" placeholder="Find notes...">
                    </div>
                </div>

                <div class="notes-feed" id="notes-feed">
                    @foreach($notes as $note)
                    <div class="note-item" id="note-{{ $note->id }}">
                        <div class="delete-confirm-overlay" id="confirm-{{ $note->id }}">
                            <span>PURGE RECORD?</span>
                            <button onclick="executeDelete('{{ $note->id }}')" style="background:var(--danger); border:none; color:white; padding:5px 12px; border-radius:6px; cursor:pointer; font-size:10px; font-weight:bold;">YES</button>
                            <button onclick="cancelDelete('{{ $note->id }}')" style="background:#334455; border:none; color:white; padding:5px 12px; border-radius:6px; cursor:pointer; font-size:10px; font-weight:bold;">NO</button>
                        </div>
                        <button class="btn-delete-note" onclick="showDeleteConfirm('{{ $note->id }}')"><i class="fas fa-trash-alt"></i></button>
                        <h4 class="note-title-text">{{ $note->title }}</h4>
                        <p>{{ $note->content }}</p>
                        <small class="note-date"><i class="far fa-clock"></i> {{ $note->created_at->format('M d, h:i A') }}</small>
                    </div>
                    @endforeach
                </div>
            </section>

            <section class="glass-card neural-pulse-card" style="flex-shrink: 0;">
                <div class="pulse-dot"></div>
                <p style="font-size: 10px; color: var(--neon-green); text-transform: uppercase; letter-spacing: 2px;">Neural Pulse Active</p>
                <p id="motivation-text" style="font-size: 11px; color: #8899aa; margin-top: 10px; font-style: italic;">"Precision in data leads to excellence in care."</p>
            </section>
        </div>

        <section class="glass-card full-width-section" id="clinical-reports">
            <h2><i class="fas fa-file-medical-alt"></i> Patient Clinical Reports & Metric Evolution</h2>
            <div class="report-grid">
                <div style="border-right: 1px solid var(--border); padding-right: 20px;">
                    <label style="font-size: 11px; color: var(--neon-blue);">VITALS UPDATE</label>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 15px;">
                        <input type="text" placeholder="BP" style="text-align: center;">
                        <input type="text" placeholder="Height" style="text-align: center;">
                        <input type="text" placeholder="Weight" style="text-align: center;">
                        <input type="text" placeholder="Sugar" style="text-align: center;">
                        <input type="text" placeholder="Pulse" style="text-align: center;">
                        <input type="text" placeholder="Aadhar ID" style="text-align: center;">
                    </div>
                    <button class="btn-action" style="width: 100%; margin-top: 10px; background: rgba(0, 224, 255, 0.1); border: 1px solid var(--neon-blue);">Push Vitals</button>
                </div>
                <div>
                    <label style="font-size: 11px; color: var(--neon-blue);">LAB RECORDS & IMAGING</label>
                    <div style="display: flex; gap: 15px; margin-top: 10px;">
                        <input type="text" id="rep-title" placeholder="Report Title" style="flex: 3; margin-bottom: 10px;">
                        <input type="text" id="rep-patient-id" placeholder="Patient ID" style="flex: 1; margin-bottom: 10px; text-align: center;">
                    </div>
                    <textarea id="rep-findings" placeholder="Detailed Clinical Findings & Observations..." rows="4"></textarea>
                    <div style="display: flex; gap: 15px;">
                        <input type="text" id="rep-facility" placeholder="Lab Facility Name">
                        <button class="btn-action" id="btn-archive" onclick="archiveReport()" style="white-space: nowrap;">Archive Report</button>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        function scrollToTop() {
            document.getElementById('scroll-container').scrollTo({ top: 0, behavior: 'smooth' });
        }

        function formatDateInput(e) {
            let input = e.value.replace(/\D/g, '');
            if (input.length > 2 && input.length <= 4) {
                e.value = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length > 4) {
                e.value = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4, 8);
            }
        }

        window.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('map-url');
            if (input && input.value.trim() !== "") {
                const toggle = document.getElementById('sync-toggle');
                toggle.classList.replace('fa-toggle-off', 'fa-toggle-on');
                toggle.style.color = "var(--neon-green)";
                input.disabled = true;
                document.getElementById('location-card').classList.add('locked-card');
            }
            
            const quotes = ['"Precision in data leads to care."', '"Technology empowers the human touch."', '"Data-driven insights, patient outcomes."'];
            setInterval(() => {
                const quoteEl = document.getElementById('motivation-text');
                if(quoteEl) {
                    quoteEl.style.opacity = 0;
                    setTimeout(() => {
                        quoteEl.innerText = quotes[Math.floor(Math.random() * quotes.length)];
                        quoteEl.style.opacity = 1;
                    }, 500);
                }
            }, 8000);
        });

        // --- GLOBAL FUNCTIONS FOR DYNAMIC ELEMENTS ---
        window.showDeleteConfirm = function(id) {
            const overlay = document.getElementById(`confirm-${id}`);
            if(overlay) overlay.style.display = 'flex';
        }

        window.cancelDelete = function(id) {
            const overlay = document.getElementById(`confirm-${id}`);
            if(overlay) overlay.style.display = 'none';
        }

        window.executeDelete = async function(id) {
            try {
                const response = await fetch(`/doctor/delete-note/${id}`, { 
                    method: "DELETE", 
                    headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}", "Accept": "application/json" } 
                });
                const result = await response.json();
                if (result.success) {
                    const el = document.getElementById(`note-${id}`);
                    if(el) {
                        el.style.opacity = '0';
                        el.style.transform = 'scale(0.95) translateX(15px)';
                        setTimeout(() => el.remove(), 300);
                    }
                }
            } catch (e) { console.error("Neural Purge Error:", e); }
        }

        // --- Note Management ---
        async function saveDoctorNote() {
            const titleInput = document.getElementById('note-title');
            const contentInput = document.getElementById('note-content');
            if (!contentInput.value.trim()) return;
                
            try {
                const response = await fetch("{{ route('doctor.save-notes') }}", {
                    method: "POST",
                    headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                    body: JSON.stringify({ title: titleInput.value, content: contentInput.value })
                });
                const data = await response.json();
                
                if (data.success) {
                    const nid = data.note.id;
                    
                    // Using 'this.parentElement' logic ensures the button ONLY affects its own note
                    const noteHtml = `
                        <div class="note-item" id="note-${nid}">
                            <div class="delete-confirm-overlay" style="display:none; position:absolute; inset:0; background:rgba(10,20,40,0.98); z-index:10; border-radius:12px; align-items:center; justify-content:center; flex-direction:column; gap:8px; border:1px solid var(--danger);">
                                <span style="font-size:10px; font-weight:700; color:var(--danger); text-align:center; padding:0 15px; text-transform:uppercase; letter-spacing:1px;">
                                    Neural Sync: Please refresh page to purge this new record
                                </span>
                                <div style="display:flex; gap:10px;">
                                    <button onclick="window.location.reload()" style="background:var(--neon-blue); border:none; color:black; padding:5px 12px; border-radius:6px; cursor:pointer; font-size:10px; font-weight:bold;">REFRESH</button>
                                    <button onclick="this.closest('.delete-confirm-overlay').style.display='none'" style="background:#334455; border:none; color:white; padding:5px 12px; border-radius:6px; cursor:pointer; font-size:10px; font-weight:bold;">CANCEL</button>
                                </div>
                            </div>
                            
                            <button class="btn-delete-note" onclick="this.previousElementSibling.style.display='flex'">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            
                            <h4 class="note-title-text">${data.note.title || 'Untitled Memo'}</h4>
                            <p>${data.note.content}</p>
                            <small class="note-date"><i class="far fa-clock"></i> Just now</small>
                        </div>`;
                    
                    document.getElementById('notes-feed').insertAdjacentHTML('afterbegin', noteHtml);
                    
                    // Reset inputs
                    titleInput.value = ""; 
                    contentInput.value = "";
                }
            } catch (e) { 
                console.error("Neural Save Error:", e);
            }
        }

        function filterNotes() {
            const query = document.getElementById('notes-search').value.toLowerCase();
            document.querySelectorAll('.note-item').forEach(note => {
                const text = note.innerText.toLowerCase();
                note.style.display = text.includes(query) ? "block" : "none";
            });
        }

        // --- Core Features ---
        async function generateMedicalID() {
            const btn = document.getElementById('btn-onboard');
            const originalText = btn.innerText;
            const fullName = document.getElementById('p-name').value;
            const getArrayFrom = (containerId) => Array.from(document.querySelectorAll(`#${containerId} input`)).map(i => i.value).filter(v => v !== "");

            const payload = {
                first_name: fullName.split(" ")[0], 
                last_name: fullName.split(" ").slice(1).join(" "),
                gender: document.getElementById('p-gender').value,
                dob: document.getElementById('p-dob').value,
                aadhar: document.getElementById('p-aadhar').value,
                email: document.getElementById('p-email').value,
                phone: document.getElementById('p-phone').value,
                password: document.getElementById('p-pass').value,
                blood_group: document.getElementById('p-blood').value,
                height: document.getElementById('p-height').value,
                weight: document.getElementById('p-weight').value,
                bp: document.getElementById('p-bp').value,
                heart_rate: document.getElementById('p-heart').value,
                sugar_level: document.getElementById('p-sugar').value,
                allergies: getArrayFrom('allergies-container'),
                chronic_diseases: getArrayFrom('chronic-container'),
                family_history: getArrayFrom('history-container')
            };

            if(!payload.first_name || !payload.email) return;
            btn.innerText = "Committing...";

            try {
                const response = await fetch("{{ route('doctor.store-patient') }}", {
                    method: "POST",
                    headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                    body: JSON.stringify(payload)
                });
                const data = await response.json();
                if (data.success) { 
                    btn.innerText = "Saved!";
                    btn.style.background = "var(--neon-green)";
                    setTimeout(() => location.reload(), 1200); 
                }
            } catch (e) { console.error(e); btn.innerText = originalText; }
        }

        async function archiveReport() {
            const btn = document.getElementById('btn-archive');
            const originalText = btn.innerText;
            const payload = {
                patient_id: document.getElementById('rep-patient-id').value,
                report_title: document.getElementById('rep-title').value,
                findings: document.getElementById('rep-findings').value,
                lab_facility: document.getElementById('rep-facility').value
            };
            if(!payload.patient_id || !payload.report_title) return;
            btn.innerText = "Archiving...";

            try {
                const response = await fetch("{{ route('doctor.archive-report') }}", {
                    method: "POST",
                    headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                    body: JSON.stringify(payload)
                });
                const data = await response.json();
                if (data.success) {
                    btn.innerText = "Archived!";
                    btn.style.background = "var(--neon-green)";
                    setTimeout(() => { btn.innerText = originalText; btn.style.background = ""; }, 2500);
                }
            } catch (e) { console.error(e); btn.innerText = originalText; }
        }

        async function toggleNeuralLock() {
            const toggle = document.getElementById('sync-toggle');
            const input = document.getElementById('map-url');
            if (toggle.classList.contains('fa-toggle-off')) {
                toggle.classList.replace('fa-toggle-off', 'fa-toggle-on');
                toggle.style.color = "var(--neon-green)";
                input.disabled = true;
                document.getElementById('location-card').classList.add('locked-card');
                await fetch("{{ route('doctor.update-location') }}", {
                    method: "POST",
                    headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                    body: JSON.stringify({ map_url: input.value })
                });
            } else {
                toggle.classList.replace('fa-toggle-on', 'fa-toggle-off');
                toggle.style.color = "#444";
                input.disabled = false;
                document.getElementById('location-card').classList.remove('locked-card');
            }
        }

        async function commitPrescription() {
            const btn = document.getElementById('btn-commit-pres');
            const originalText = btn.innerText;
            const medicines = [];
            document.querySelectorAll('.medicine-entry').forEach(entry => {
                const name = entry.querySelector('.med-name').value;
                if(name.trim() !== "") {
                    medicines.push({
                        name: name, dose: entry.querySelector('.med-dose').value,
                        duration: entry.querySelector('.med-duration').value,
                        food: entry.querySelector('.med-food').value,
                        timing: entry.querySelector('.med-timing').value
                    });
                }
            });

            const payload = {
                patient_id: document.getElementById('pres-patient-id').value,
                diagnosis: document.getElementById('pres-diagnosis').value,
                advice: document.getElementById('pres-advice').value,
                medicines: medicines
            };

            if(!payload.patient_id || medicines.length === 0) return;
            btn.innerText = "Committing...";

            try {
                const response = await fetch("{{ route('doctor.commit-prescription') }}", {
                    method: "POST",
                    headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                    body: JSON.stringify(payload)
                });
                const data = await response.json();
                if (data.success) {
                    btn.innerText = "Committed!";
                    btn.style.background = "var(--neon-green)";
                    setTimeout(() => { btn.innerText = originalText; btn.style.background = ""; }, 2500);
                }
            } catch (e) { console.error(e); btn.innerText = originalText; }
        }

        function addMedicineRow() {
            const container = document.getElementById('medicine-container');
            const newRow = document.createElement('div');
            newRow.className = 'medicine-entry';
            newRow.style = "margin-top:10px; border-top:1px solid rgba(255,255,255,0.05); padding-top:10px;";
            newRow.innerHTML = `
                <div class="prescription-row">
                    <input type="text" class="med-name" placeholder="Medicine Name">
                    <input type="text" class="med-dose" placeholder="Dose">
                    <input type="text" class="med-duration" placeholder="Duration">
                    <button class="btn-remove" style="margin-top:0;" onclick="this.parentElement.parentElement.remove()"><i class="fas fa-times"></i></button>
                </div>
                <div class="prescription-row">
                    <select class="med-food"><option>Before Food</option><option>After Food</option></select>
                    <input type="text" class="med-timing" placeholder="Timing">
                    <div></div>
                </div>`;
            container.appendChild(newRow);
        }

        function addDynamicRow(containerId) {
            const container = document.getElementById(containerId);
            const newItem = document.createElement('div');
            newItem.className = 'history-item';
            let placeholder = containerId.includes('allergies') ? 'e.g. Dust...' : containerId.includes('chronic') ? 'e.g. Thyroid...' : 'Relation: Condition...';
            newItem.innerHTML = `<input type="text" placeholder="${placeholder}" style="margin-bottom: 0;"><button class="btn-remove" style="margin-top:0;" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>`;
            container.appendChild(newItem);
        }
    </script>
</body>
</html>
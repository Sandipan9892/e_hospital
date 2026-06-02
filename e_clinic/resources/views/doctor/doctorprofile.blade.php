<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neural Identity | Med AI</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <style>
        :root { 
            --neon-blue: #00e0ff; --neon-green: #00ff88; 
            --deep-space: #01040a; --glass: rgba(10, 20, 40, 0.8); 
            --border: rgba(0, 224, 255, 0.2); --danger: #ff4d4d;
        }
        * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
        body { background: var(--deep-space); color: white; display: flex; height: 100vh; overflow: hidden; }

        /* Sidebar */
        aside { width: 280px; background: rgba(5, 10, 20, 0.95); border-right: 1px solid var(--border); padding: 30px 20px; display: flex; flex-direction: column; backdrop-filter: blur(10px); z-index: 10; align-items: center; }
        .logo { margin-bottom: 30px; text-align: center; font-size: 22px; font-weight: 700; }
        .nav-item { padding: 15px; color: #8899aa; text-decoration: none; display: flex; align-items: center; gap: 15px; border-radius: 12px; transition: 0.3s; margin-bottom: 5px; width: 100%; }
        .nav-item:hover { background: rgba(0, 224, 255, 0.1); color: var(--neon-blue); }

        /* Main Content */
        main { flex-grow: 1; padding: 20px 30px 20px 30px; overflow: hidden; display: flex; flex-direction: column; gap: 20px; }
        
        /* Header Section */
        .profile-header { display: flex; justify-content: space-between; align-items: center; background: var(--glass); padding: 20px 30px; border-radius: 20px; border: 1px solid var(--border); flex-shrink: 0; }
        .header-status-box { display: flex; align-items: center; gap: 15px; }
        .status-toggle-container { background: rgba(0,0,0,0.3); padding: 4px; border-radius: 50px; display: flex; border: 1px solid var(--border); position: relative; width: 140px; height: 40px; cursor: pointer; }
        .toggle-switch { position: absolute; top: 3px; left: 3px; width: 65px; height: 32px; background: var(--neon-green); border-radius: 50px; transition: 0.3s ease; box-shadow: 0 0 10px var(--neon-green); }
        .status-toggle-container.offline .toggle-switch { left: 70px; background: var(--danger); box-shadow: 0 0 10px var(--danger); }
        .toggle-label { flex: 1; text-align: center; line-height: 32px; font-size: 10px; font-weight: 700; z-index: 1; color: #000; pointer-events: none; transition: 0.3s; }
        .status-toggle-container.offline .label-on { color: #666; }
        .status-toggle-container:not(.offline) .label-off { color: #666; }

        /* Grid Layout — fills remaining space, no overflow */
        .grid-layout { display: grid; grid-template-columns: 350px 1fr; gap: 20px; flex: 1 1 0; min-height: 0; overflow: hidden; }
        .glass-card { background: var(--glass); border: 1px solid var(--border); border-radius: 20px; padding: 25px; backdrop-filter: blur(10px); position: relative; display: flex; flex-direction: column; }
        
        /* Left Column — two cards stacked, fills height */
        .left-col { display: flex; flex-direction: column; gap: 20px; min-height: 0; overflow: hidden; }

        /* Identity card: fixed height, no grow */
        .identity-card { flex-shrink: 0; }

        /* Vault card: grows to fill remaining space, internal scroll */
        .vault-card { flex: 1 1 0; min-height: 0; }
        .vault-scroll { flex-grow: 1; overflow-y: auto; padding-right: 8px; min-height: 0; }
        
        /* Right column fills full height */
        .right-col { min-height: 0; display: flex; flex-direction: column; }
        .registration-card { flex: 1 1 0; min-height: 0; }
        
        /* THE SCROLLABLE REGION inside registration card */
        .form-body { flex: 1 1 0; overflow-y: auto; padding-right: 10px; position: relative; margin-top: 10px; border-radius: 10px; min-height: 0; }

        /* Scrollbar styling */
        .vault-scroll::-webkit-scrollbar, .form-body::-webkit-scrollbar { width: 4px; }
        .vault-scroll::-webkit-scrollbar-thumb, .form-body::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }

        /* Neural Pulse Background */
        .neural-placeholder { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); opacity: 0.15; pointer-events: none; text-align: center; transition: 0.5s; z-index: 0; }
        .neural-pulse { font-size: 180px; color: var(--neon-blue); animation: brain-pulse 4s infinite ease-in-out; }
        @keyframes brain-pulse { 0%, 100% { transform: scale(1); opacity: 0.6; } 50% { transform: scale(1.1); opacity: 1; } }

        h2 { font-size: 13px; margin-bottom: 20px; color: var(--neon-blue); text-transform: uppercase; letter-spacing: 2px; display: flex; align-items: center; gap: 10px; }
        input, select { background: rgba(255,255,255,0.05); border: 1px solid var(--border); padding: 12px; border-radius: 10px; color: white; outline: none; font-size: 13px; width: 100%; margin-bottom: 10px; }
        select option { background: #000; color: white; }

        .info-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 12px; }
        .info-label { color: #8899aa; }
        .info-value { color: white; font-weight: 500; }

        .schedule-box { background: rgba(0, 224, 255, 0.05); border: 1px solid var(--border); padding: 15px; border-radius: 15px; margin-bottom: 15px; z-index: 1; position: relative; }
        .shift-row { display: grid; grid-template-columns: 50px 1fr 40px; gap: 10px; align-items: center; margin-top: 10px; }
        
        .btn-plus { background: var(--neon-blue); color: #000; border: none; width: 35px; height: 35px; border-radius: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .btn-plus-green { background: var(--neon-green); color: #000; border: none; width: 30px; height: 30px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; }

        /* Action bar sits flush inside card, never overflows */
        .form-action-bar { padding-top: 15px; border-top: 1px solid var(--border); display: flex; gap: 15px; align-items: center; flex-shrink: 0; }
        .btn-action { background: linear-gradient(90deg, #00e0ff, #0077ff); border: none; padding: 14px; border-radius: 15px; color: white; font-weight: 700; cursor: pointer; flex: 1; text-transform: uppercase; }

        /* Quote Card */
        #quote-display-card { background: rgba(0, 224, 255, 0.03); border: 1px solid var(--border); padding: 20px; border-radius: 15px; width: 100%; margin: 10px 0 30px 0; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 120px; }
        #quote-display { font-size: 11px; font-style: italic; color: #8899aa; text-align: center; transition: opacity 0.5s; line-height: 1.6; }
    </style>
</head>
<body onload="initForm()">

    <aside>
        <div class="logo">🧠 MED<span style="color: var(--neon-blue);">AI</span></div>
        <nav style="width: 100%;">
            <a href="{{ route('doctor.dashboard') }}" class="nav-item"><i class="fas fa-chevron-left"></i> Workspace</a>
        </nav>
        
        <div id="quote-display-card">
            <div id="quote-display">"Loading neural inspiration..."</div>
        </div>

        <div style="background: rgba(0, 224, 255, 0.05); border: 1px solid var(--border); padding: 15px; border-radius: 15px; text-align: center; width: 100%; margin-top: auto;">
            <p style="font-size: 10px; color: #8899aa; text-transform: uppercase; margin-bottom: 5px;">Schedule ID</p>
            <p style="font-size: 14px; font-weight: 700; color: var(--neon-blue); letter-spacing: 1px;">{{ $doctor->license_number}}</p>
        </div>
    </aside>

    <main>
        <header class="profile-header">
            <div>
                <h1 style="font-size: 22px;">Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}</h1>
                <p style="color: var(--neon-blue); font-size: 12px; letter-spacing: 1px; text-transform: uppercase;">{{ $doctor->specialty }}</p>
            </div>
            
            <div class="header-status-box">
                <span style="font-size: 10px; font-weight: 700; color: #8899aa; letter-spacing: 1px;">AVAILABILITY STATUS:</span>
                <div class="status-toggle-container {{ $doctor->current_status != 'available' ? 'offline' : '' }}" onclick="toggleStatus()">
                    <div class="toggle-switch"></div>
                    <div class="toggle-label label-on">ACTIVE</div>
                    <div class="toggle-label label-off">BUSY</div>
                </div>
            </div>
        </header>

        <div class="grid-layout">
            <div class="left-col">
                <section class="glass-card identity-card">
                    <h2><i class="fas fa-id-badge"></i> Identity Credentials</h2>
                    <div class="info-row"><span class="info-label">Email</span><span class="info-value">{{ $doctor->email }}</span></div>
                    <div class="info-row"><span class="info-label">DOB (Age)</span><span class="info-value">{{ $doctor->date_of_birth ?? 'N/A' }} ({{ $doctor->age }})</span></div>
                    <div class="info-row"><span class="info-label">Experience</span><span class="info-value">{{ $doctor->years_experience }} Years</span></div>
                    <div class="info-row"><span class="info-label">Phone</span><span class="info-value">{{ $doctor->phone }}</span></div>
                    <div style="margin-top: 15px; font-size: 11px; color: #8899aa; line-height: 1.5;">
                        <i class="fas fa-map-marker-alt" style="color: var(--neon-blue);"></i> {{ $doctor->address ?? 'Address not found' }}
                    </div>
                </section>

                <section class="glass-card vault-card">
                    <h2><i class="fas fa-clinic-medical"></i> Clinic Vault</h2>
                    <div class="vault-scroll">
                        @forelse($locations as $loc)
                            {{-- 1. Extract the dictionary from the row --}}
                            @php $details = $loc->locations_data; @endphp
                    
                            <div style="background:rgba(255,255,255,0.03); padding:15px; border-radius:12px; border-left:3px solid var(--neon-blue); margin-bottom:12px;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    {{-- 2. Access name from the dictionary --}}
                                    <strong style="font-size: 13px;">{{ $details['location_name'] ?? 'Unnamed Facility' }}</strong>

                                    <div style="display: flex; gap: 10px; align-items: center;">
                                        {{-- 3. ACTIVATE GPS BUTTON: Disappears if latitude exists inside JSON --}}
                                        @if(empty($details['gps_activated']) || $details['gps_activated'] === false)
                                            <button onclick="syncCoordinates('{{ $loc->id }}')" id="sync-btn-{{ $loc->id }}" style="background:none; border:none; color:var(--neon-blue); cursor:pointer;" title="Sync Neural GPS">
                                                <i class="fas fa-satellite-dish"></i>
                                            </button>
                                        @endif
                                        
                                        <form action="{{ route('doctor.delete-location', $loc->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" style="background:none; border:none; color:var(--danger); cursor:pointer;"><i class="fas fa-trash-alt"></i></button>
                                        </form>
                                    </div>
                                </div>
                            
                                <div style="font-size: 10px; color: var(--neon-green); margin-top: 8px;">
                                    {{-- 4. Loop through the schedule inside the dictionary --}}
                                    @foreach($details['weekly_schedule'] ?? [] as $day => $shifts)
                                        <div style="margin-bottom: 2px;">
                                            <span style="color: var(--neon-blue); text-transform: uppercase;">
                                                {{ substr($day, 0, 3) }}:
                                            </span>
                                            {{ is_array($shifts) ? implode(', ', $shifts) : $shifts }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <p style="color: #445566; font-size: 11px; text-align: center; margin-top: 50px;">Vault Empty</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <div class="right-col">
                <section class="glass-card registration-card">
                    <h2><i class="fas fa-plus-circle"></i> Register Facility & Schedule</h2>
                    <form action="{{ route('doctor.add-location') }}" method="POST" style="display: flex; flex-direction: column; flex: 1 1 0; min-height: 0;">
                        @csrf
                        {{-- OpenStreetMap predictive search field --}}
                        <div style="position: relative; width: 100%; margin-bottom: 15px;">
                            <input type="text" id="autocomplete_search" name="location_name" placeholder="Search clinic, hospital, or city..." required autocomplete="off" style="width: 100%; margin: 0;">

                            {{-- Dropdown now lives safely nested right underneath the input field --}}
                            <div id="search-results-dropdown" 
                                 style="position: absolute; 
                                        top: 100%; 
                                        left: 0; 
                                        width: 100%; 
                                        background: #1a1f2c; 
                                        border: 1px solid #3a4256; 
                                        border-radius: 8px; 
                                        display: none; 
                                        z-index: 99999; 
                                        max-height: 200px; 
                                        overflow-y: auto;
                                        box-shadow: 0 8px 24px rgba(0,0,0,0.5);">
                            </div>
                        </div>

                        {{-- This hidden input will now store a custom OSM ID instead of a Google Place ID --}}
                        <input type="hidden" id="google_place_id" name="google_place_id">
                        <input type="hidden" id="captured_lat" name="captured_lat">
                        <input type="hidden" id="captured_lng" name="captured_lng">
                        
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; padding-left: 5px; flex-shrink: 0;">
                            <input type="checkbox" name="emergency_service" id="emergency_check" style="width: 16px; height: 16px; margin: 0; cursor: pointer;">
                            <label for="emergency_check" style="font-size: 11px; color: #8899aa; cursor: pointer;">Enable Emergency Night Services</label>
                        </div>

                        <div class="form-body">
                            <div class="neural-placeholder" id="placeholder">
                                <i class="fas fa-brain neural-pulse"></i>
                                <p style="font-size: 12px; margin-top: 15px; color: var(--neon-blue); letter-spacing: 2px;">NEURAL MAP IDLE</p>
                            </div>
                            <div id="schedule-container"></div>
                        </div>

                        <div class="form-action-bar">
                            <button type="button" class="btn-plus" onclick="addScheduleBlock()">
                                <i class="fas fa-plus"></i>
                            </button>
                            <button type="submit" class="btn-action">Commit Location</button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <script>
        function toggleStatus() {
            const container = document.querySelector('.status-toggle-container');
                
            // 1. Send the request to your Laravel route
            fetch("{{ route('doctor.update-status') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                // 2. Only toggle the visual class if the database updated successfully
                if (data.status === 'busy') {
                    container.classList.add('offline');
                } else {
                    container.classList.remove('offline');
                }
                console.log("Neural Status updated to: " + data.status);
            })
            .catch(error => {
                console.error('Connection to Neural Link failed:', error);
                alert('Could not update status. Please check your connection.');
            });
        }

        const quotes = [
            "Precision in practice, empathy in heart.",
            "Healing is a matter of time and opportunity.",
            "Amuse the patient while nature cures.",
            "Only doctors can truly cure patients.",
            "Where medicine is loved, humanity follows."
        ];
        let currentQuote = 0;
        function rotateQuotes() {
            const display = document.getElementById('quote-display');
            if(!display) return;
            display.style.opacity = 0;
            setTimeout(() => {
                display.innerText = `"${quotes[currentQuote]}"`;
                display.style.opacity = 1;
                currentQuote = (currentQuote + 1) % quotes.length;
            }, 500);
        }
        setInterval(rotateQuotes, 5000);
        rotateQuotes();

        let scheduleCount = 0;
        const MAX_SCHEDULES = 7;
        const MAX_SHIFTS = 3;

        function initForm() {
            addScheduleBlock();
        }

        function addScheduleBlock() {
            if (scheduleCount >= MAX_SCHEDULES) return alert("7 day limit reached.");
            document.getElementById('placeholder').style.opacity = '0';
            const container = document.getElementById('schedule-container');
            const blockId = scheduleCount;
            const html = `
                <div class="schedule-box" id="schedule-${blockId}">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <span style="font-size: 11px; color: var(--neon-blue); font-weight: 700; width: 90px;">Schedule ${blockId + 1} :</span>
                        <select name="schedules[${blockId}][day]" required style="margin-bottom:0">
                            <option value="monday">Monday</option><option value="tuesday">Tuesday</option>
                            <option value="wednesday">Wednesday</option><option value="thursday">Thursday</option>
                            <option value="friday">Friday</option><option value="saturday">Saturday</option>
                            <option value="sunday">Sunday</option>
                        </select>
                        <button type="button" class="btn-plus-green" onclick="addShift(${blockId})"><i class="fas fa-plus"></i></button>
                        ${blockId > 0 ? `<button type="button" onclick="removeBlock(${blockId})" style="background:none; border:none; color:var(--danger); cursor:pointer;"><i class="fas fa-trash"></i></button>` : ''}
                    </div>
                    <div id="shifts-${blockId}">
                        <div class="shift-row">
                            <span style="font-size: 10px; color: #556677;">Shift 1:</span>
                            <input type="text" name="schedules[${blockId}][shifts][]" required placeholder="10.00-12.00" style="margin-bottom:0">
                        </div>
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
            scheduleCount++;
        }

        function syncCoordinates(locationId) {
            const btn = document.getElementById(`sync-btn-${locationId}`);
            if (!btn) return;
                
            // Show loading spinner
            const originalContent = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            btn.disabled = true;
                
            // Direct hit to your verified route layout
            fetch(`/doctor/location/${locationId}/sync`, {
                method: 'POST',
                headers: {
                    // Ensure you have a <meta name="csrf-token" content="{{ csrf_token() }}"> in your layout head
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove the button from the card DOM entirely
                    btn.remove();
                    console.log("GPS Lock Confirmed:", data.latitude, data.longitude);
                    // Flash-reload page to instantly show changes if needed
                    window.location.reload();
                } else {
                    alert('GPS Link Failed: ' + data.message);
                    btn.innerHTML = originalContent;
                    btn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Network Bridge Failure:', error);
                btn.innerHTML = originalContent;
                btn.disabled = false;
            });
        }

        function addShift(blockId) {
            const container = document.getElementById(`shifts-${blockId}`);
            const count = container.children.length;
            if (count >= MAX_SHIFTS) return alert("3 shifts per day limit.");
            container.insertAdjacentHTML('beforeend', `
                <div class="shift-row">
                    <span style="font-size: 10px; color: #556677;">Shift ${count + 1}:</span>
                    <input type="text" name="schedules[${blockId}][shifts][]" required placeholder="00.00-00.00" style="margin-bottom:0">
                    <button type="button" onclick="this.parentElement.remove()" style="background:none; border:none; color:var(--danger);"><i class="fas fa-times"></i></button>
                </div>`);
        }

        function removeBlock(id) {
            const el = document.getElementById(`schedule-${id}`);
            if(el) {
                el.remove();
                scheduleCount--;
                if(scheduleCount === 0) document.getElementById('placeholder').style.opacity = '0.15';
            }
        }
        
        document.addEventListener("DOMContentLoaded", function () {
            const input = document.getElementById('autocomplete_search');
            const placeIdInput = document.getElementById('google_place_id');
            const dropdown = document.getElementById('search-results-dropdown');

            let timeout = null;
            input.addEventListener('input', function () {
                clearTimeout(timeout);
                const query = input.value.trim();
            
                if (query.length < 3) {
                    dropdown.style.display = 'none';
                    return;
                }
            
                timeout = setTimeout(() => {
                    fetch(`https://photon.komoot.io/api/?q=${encodeURIComponent(query)}&limit=5`)
                        .then(response => response.json())
                        .then(data => {
                            dropdown.innerHTML = '';
                            if (!data.features || data.features.length === 0) {
                                dropdown.style.display = 'none';
                                return;
                            }
                        
                            data.features.forEach(feature => {
                                const props = feature.properties;
                                const name = props.name || '';
                                const city = props.city ? `, ${props.city}` : '';
                                const country = props.country ? `, ${props.country}` : '';
                                const fullLabel = `${name}${city}${country}`;
                                const osmId = `${props.osm_type}_${props.osm_id}`;
                            
                                const item = document.createElement('div');
                                item.style.padding = '12px 15px';
                                item.style.cursor = 'pointer';
                                item.style.color = '#fff';
                                item.style.fontSize = '12px';
                                item.style.borderBottom = '1px solid #2a3246';
                                item.innerText = fullLabel;
                            
                                item.onmouseenter = () => item.style.background = '#252f44';
                                item.onmouseleave = () => item.style.background = 'transparent';
                            
                                item.onclick = function () {
                                    input.value = name;
                                    placeIdInput.value = osmId; 
                                                                
                                    // Extract geometry directly from the Photon response data object
                                    if (feature.geometry && feature.geometry.coordinates) {
                                        // Photon returns coordinates as [longitude, latitude]
                                        document.getElementById('captured_lng').value = feature.geometry.coordinates[0];
                                        document.getElementById('captured_lat').value = feature.geometry.coordinates[1];
                                    }
                                
                                    dropdown.style.display = 'none';
                                    console.log("OSM Sync Acquired:", name, osmId);
                                };
                            
                                dropdown.appendChild(item);
                            });
                        
                            // Reveal cleanly—CSS handles coordinates automatically now
                            dropdown.style.display = 'block';
                        });
                }, 300);
            });
        
            document.addEventListener('click', function (e) {
                if (e.target !== input && e.target !== dropdown) {
                    dropdown.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
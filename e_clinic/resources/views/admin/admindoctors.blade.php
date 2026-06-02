@php use Illuminate\Support\Str; @endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Doctor Registry | Med AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <style>
        :root { 
            --neon: #00e0ff; 
            --deep: #01040a; 
            --card-bg: rgba(10, 20, 40, 0.7);
            --border: rgba(0, 224, 255, 0.15);
            --error: #ff4d4d;
            --success: #00ff88;
        }

        * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
        
        body { 
            background: var(--deep); 
            color: white; 
            display: flex; 
            height: 100vh; 
            overflow: hidden; 
            -webkit-font-smoothing: antialiased;
        }

        aside { 
            width: 260px; min-width: 260px; max-width: 260px;
            background: rgba(5, 10, 20, 0.9); 
            border-right: 1px solid var(--border); 
            padding: 35px 20px; 
            display: flex; flex-direction: column;
            backdrop-filter: blur(10px);
            flex-shrink: 0;
        }

        .logo { font-size: 24px; font-weight: 700; margin-bottom: 50px; text-align: center; letter-spacing: 1px; }
        .logo span { color: var(--neon); }

        .nav-group { flex-grow: 1; }
        .nav-link { 
            display: flex; align-items: center; padding: 14px 18px; 
            color: #8899aa; text-decoration: none; border-radius: 14px; 
            transition: 0.3s; margin-bottom: 8px; font-size: 14px;
        }
        .nav-link i { margin-right: 15px; width: 20px; font-size: 18px; }
        .nav-link:hover, .nav-link.active { 
            background: rgba(0, 224, 255, 0.08); 
            color: var(--neon); 
            box-shadow: inset 0 0 10px rgba(0, 224, 255, 0.05);
        }

        main { flex-grow: 1; padding: 40px; overflow-y: auto; position: relative; display: flex; flex-direction: column; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-shrink: 0; }
        .header-title h1 { font-size: 28px; font-weight: 700; }
        .header-title p { color: #556677; font-size: 13px; margin-top: 4px; }

        .session-badge { 
            background: rgba(0, 255, 136, 0.05); 
            border: 1px solid rgba(0, 255, 136, 0.2);
            padding: 8px 16px; border-radius: 20px; display: flex; align-items: center; gap: 10px; font-size: 12px;
        }
        .pulse-dot { width: 8px; height: 8px; background: var(--success); border-radius: 50%; box-shadow: 0 0 10px var(--success);}

        .controls { display: flex; gap: 15px; margin-bottom: 30px; flex-shrink: 0; }
        .search-bar { flex-grow: 1; background: rgba(255,255,255,0.03); border: 1px solid var(--border); padding: 12px 20px; border-radius: 15px; color: white; outline: none; }
        .filter-select { background: #0a1428; color: var(--neon); border: 1px solid var(--border); padding: 0 15px; border-radius: 15px; outline: none; cursor: pointer; font-size: 12px; }
        .btn-open-modal { background: var(--neon); color: #01040a; border: none; padding: 0 25px; border-radius: 15px; font-weight: 700; cursor: pointer; }

        .registry-container { background: var(--card-bg); border: 1px solid var(--border); border-radius: 28px; padding: 30px; backdrop-filter: blur(15px); flex-grow: 1; display: flex; flex-direction: column; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #445566; font-size: 11px; text-transform: uppercase; padding-bottom: 15px; letter-spacing: 1px; }
        td { padding: 18px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.03); font-size: 14px; color: #ccddee; }
        
        .doctor-name-link { color: white; text-decoration: none; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .doctor-name-link:hover { color: var(--neon); text-shadow: 0 0 10px var(--neon); }

        /* Dropdown Detail Styling */
        .detail-row { display: none; background: rgba(0, 224, 255, 0.03); }
        .detail-grid-inner { padding: 20px; border-left: 3px solid var(--neon); margin: 10px 0; display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .detail-box label { font-size: 10px; color: var(--neon); text-transform: uppercase; display: block; margin-bottom: 4px; }
        .detail-box span { font-size: 13px; color: white; }

        .specialty-tag { background: rgba(0, 224, 255, 0.1); color: var(--neon); padding: 4px 12px; border-radius: 8px; font-size: 11px; font-weight: 600; }

        .pagination-controls { display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: 20px; color: #556677; font-size: 12px; transition: 0.3s; }
        .pagination-btns { display: flex; gap: 10px; }
        .pg-btn { background: rgba(255,255,255,0.05); border: 1px solid var(--border); color: var(--neon); padding: 6px 15px; border-radius: 10px; cursor: pointer; font-weight: 600; transition: 0.3s; }
        .pg-btn:disabled { opacity: 0.2; cursor: not-allowed; }

        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.85); backdrop-filter: blur(12px); display: none; justify-content: center; align-items: center; z-index: 2000; padding: 20px; }
        .modal-card { 
            background: #050a14; border: 1px solid var(--border); padding: 40px; border-radius: 30px; 
            width: 95%; max-width: 750px; position: relative; 
            max-height: 85vh; overflow-y: auto; 
        }
        .modal-card::-webkit-scrollbar { width: 5px; }
        .modal-card::-webkit-scrollbar-thumb { background: var(--neon); border-radius: 10px; }

        .close-modal { position: absolute; top: 25px; right: 25px; font-size: 24px; cursor: pointer; color: #556677; }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .input-box label { font-size: 10px; color: var(--neon); text-transform: uppercase; margin-bottom: 8px; display: block; font-weight: 600; }
        .input-box input, .input-box select, .input-box textarea { 
            width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); 
            padding: 12px; border-radius: 12px; color: white; outline: none; font-size: 13px;
        }
        ::placeholder { color: rgba(255,255,255,0.2); }
        select option { background: #050a14; color: white; }

        .btn-submit { background: linear-gradient(45deg, #00e0ff, #0077ff); color: #01040a; border: none; padding: 15px; border-radius: 12px; font-weight: 700; cursor: pointer; width: 100%; margin-top: 25px; }
        .delete-card { max-width: 400px; text-align: center; }
        .warning-icon { font-size: 50px; color: var(--error); margin-bottom: 20px; }
        .alert { padding: 15px; border-radius: 12px; margin-bottom: 20px; font-size: 13px; display: flex; align-items: center; gap: 10px; }
        .alert-error { background: rgba(255, 77, 77, 0.1); border: 1px solid var(--error); color: var(--error); }
        .alert-success { background: rgba(0, 255, 136, 0.1); border: 1px solid var(--success); color: var(--success); }
        .btn-logout { background: rgba(255, 77, 77, 0.1); border: 1px solid rgba(255, 77, 77, 0.2); color: var(--error); padding: 12px; border-radius: 12px; cursor: pointer; font-weight: 600; font-size: 13px; margin-top: auto;}
    </style>
</head>
<body>

    <aside>
        <div class="logo">🧠 Med<span>AI</span></div>
        <div class="nav-group">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Route::currentRouteName() == 'admin.dashboard' ? 'active' : '' }}"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="{{ route('admin.overview') }}" class="nav-link {{ Route::currentRouteName() == 'admin.overview' ? 'active' : '' }}"><i class="fas fa-th-large"></i> Overview</a>
            <a href="{{ route('admin.doctors') }}" class="nav-link {{ Route::currentRouteName() == 'admin.doctors' ? 'active' : '' }}"><i class="fas fa-user-md"></i> Doctors</a>
            <a href="{{ route('admin.patient') }}" class="nav-link {{ Route::currentRouteName() == 'admin.patient' ? 'active' : '' }}"><i class="fas fa-hospital-user"></i> Patients</a>
            <a href="{{ route('admin.diagnostics') }}" class="nav-link {{ Route::currentRouteName() == 'admin.diagnostics' ? 'active' : '' }}"><i class="fas fa-wave-square"></i> Diagnostics</a>
        </div>
        <button class="btn-logout" onclick="window.location.href='/admin/logout'">Logout</button>
    </aside>

    <main>
        @if(session('success'))
            <div class="alert alert-success" id="successToast" style="position: absolute; top: 20px; right: 40px; z-index: 3000; width: 300px;">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <header>
            <div class="header-title">
                <h1>Medical Registry</h1>
                <p>Register and manage clinical Doctor credentials.</p>
            </div>
            <div class="session-badge">
                <div class="pulse-dot"></div>
                <span>SECURE SESSION: <strong style="color: var(--neon);">{{ $adminName }}</strong></span>
            </div>
        </header>

        <form action="{{ route('admin.doctors') }}" method="GET" class="controls">
            <select name="criteria" class="filter-select">
                <option value="specialty" {{ request('criteria') == 'specialty' ? 'selected' : '' }}>Specialty</option>
                <option value="license" {{ request('criteria') == 'license' ? 'selected' : '' }}>License No.</option>
            </select>
            <input type="text" name="search" class="search-bar" 
                   placeholder="🔍 Search specialty or license..." 
                   value="{{ request('search') }}">
            <button type="submit" class="pg-btn">SEARCH</button>
            <button type="button" class="btn-open-modal" onclick="openRegisterModal()">+ ADD NEW</button>
        </form>

        <div class="registry-container">
            <table id="doctorTable">
                <thead>
                    <tr>
                        <th>Doctor Name</th>
                        <th>Specialization</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($doctors as $doctor)
                    <tr class="main-row">
                        <td>
                            <a class="doctor-name-link" onclick="toggleDoctorDropdown('{{ $doctor->id }}')">
                                Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}
                            </a>
                        </td>
                        <td><span class="specialty-tag">{{ $doctor->specialty }}</span></td>
                        <td>{{ $doctor->phone }}</td>
                        <td><span style="color: var(--success); font-size: 12px;"><i class="fas fa-check-circle"></i> Active</span></td>
                        <td>
                            <button type="button" style="color:var(--error); background:none; border:none; cursor:pointer;" 
                                onclick="openDeleteModal('{{ $doctor->id }}', '{{ $doctor->first_name }} {{ $doctor->last_name }}')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                    <tr id="details-{{ $doctor->id }}" class="detail-row">
                        <td colspan="5">
                            <div class="detail-grid-inner">
                                <div class="detail-box"><label>Email ID</label><span>{{ $doctor->email }}</span></div>
                                <div class="detail-box"><label>License No.</label><span style="font-family:monospace; color:var(--neon);">{{ $doctor->license_number }}</span></div>
                                <div class="detail-box"><label>Gender & Exp</label><span>{{ $doctor->gender }} | {{ $doctor->years_experience }} {{ Str::plural('Year', $doctor->years_experience) }}</span></div>
                                <div class="detail-box"><label>Age</label><span>{{ $doctor->age }} {{ Str::plural('Year', $doctor->age) }}</span></div>
                                <div class="detail-box" style="grid-column: span 2;"><label>Professional Address</label><span>{{ $doctor->address ?? 'N/A' }}</span></div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center; color:#556677; padding: 40px;">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination-controls">
                <span>Showing {{ $doctors->firstItem() }} to {{ $doctors->lastItem() }} of {{ $doctors->total() }}</span>

                <div class="pagination-btns">
                    {{-- Previous Page Link --}}
                    @if ($doctors->onFirstPage())
                        <button class="pg-btn" disabled>Previous</button>
                    @else
                        <a href="{{ $doctors->previousPageUrl() }}" class="pg-btn" style="text-decoration: none;">Previous</a>
                    @endif
                
                    {{-- Next Page Link --}}
                    @if ($doctors->hasMorePages())
                        <a href="{{ $doctors->nextPageUrl() }}" class="pg-btn" style="text-decoration: none;">Next</a>
                    @else
                        <button class="pg-btn" disabled>Next</button>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <div class="modal-overlay" id="registerModal">
        <div class="modal-card">
            <span class="close-modal" onclick="closeModal('registerModal')">&times;</span>
            <h2 style="color: var(--neon); margin-bottom: 5px;">New Doctor</h2>
            <p style="color: #556677; font-size: 12px; margin-bottom: 30px;">Enter credentials to authorize access.</p>

            @if($errors->any())
                <div class="alert alert-error">
                    <ul style="list-style: none;">
                        @foreach($errors->all() as $error)
                            <li><i class="fas fa-exclamation-triangle"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('admin.add-doctor') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="input-box"><label>First Name</label><input type="text" name="first_name" placeholder="John" value="{{ old('first_name') }}" required></div>
                    <div class="input-box"><label>Last Name</label><input type="text" name="last_name" placeholder="Doe" value="{{ old('last_name') }}" required></div>
                    <div class="input-box"><label>Email ID</label><input type="email" name="email" placeholder="john.doe@medai.com" value="{{ old('email') }}" required></div>
                    <div class="input-box"><label>System Password</label><input type="password" name="password" placeholder="••••••••" required></div>
                    <div class="input-box">
                        <label>Gender</label>
                        <select name="gender">
                            <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Select Gender</option>
                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div class="input-box"><label>Date of Birth</label><input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"></div>
                    <div class="input-box"><label>Phone Number</label><input type="text" name="phone" placeholder="+91 98765 43210" value="{{ old('phone') }}" required></div>
                    <div class="input-box"><label>Specialty</label><input type="text" name="specialty" placeholder="e.g., Neurology" value="{{ old('specialty') }}" required></div>
                    <div class="input-box"><label>License No.</label><input type="text" name="license_number" placeholder="MED-123456" value="{{ old('license_number') }}" required></div>
                    <div class="input-box"><label>Career Start Date</label><input type="date" name="career_start_date" value="{{ old('career_start_date') }}" required></div>
                </div>
                <div class="input-box" style="margin-top:20px;"><label>Professional Address</label><textarea name="address" rows="2" placeholder="Street, City, ZIP...">{{ old('address') }}</textarea></div>
                <button type="submit" class="btn-submit">AUTHORIZE DOCTOR</button>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="deleteModal">
        <div class="modal-card delete-card">
            <div class="warning-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <h2 style="color:white; margin-bottom:10px;">Remove Doctor?</h2>
            <p style="color:#8899aa; font-size:13px; margin-bottom:30px;">Deauthorizing <strong id="delName" style="color:var(--neon);"></strong> is permanent and will revoke all system access.</p>
            <form id="deleteForm" method="POST">
                @csrf @method('DELETE')
                <div style="display:flex; gap:15px;">
                    <button type="button" class="pg-btn" style="flex:1;" onclick="closeModal('deleteModal')">CANCEL</button>
                    <button type="submit" class="btn-submit" style="flex:1; margin-top:0; background:var(--error);">CONFIRM REMOVAL</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleDoctorDropdown(id) {
            const el = document.getElementById('details-' + id);
            const isVisible = el.style.display === 'table-row';
            document.querySelectorAll('.detail-row').forEach(row => row.style.display = 'none');
            el.style.display = isVisible ? 'none' : 'table-row';
        }

        function openRegisterModal() { document.getElementById('registerModal').style.display = 'flex'; }
        function closeModal(id) { document.getElementById(id).style.display = 'none'; }

        function openDeleteModal(id, name) {
            document.getElementById('delName').innerText = "Dr. " + name;
            document.getElementById('deleteForm').action = "/admin/delete-doctor/" + id;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        let currentPage = 1; const rowsPerPage = 10;
        function displayTable() {
            const rows = Array.from(document.getElementById("tableBody").querySelectorAll('tr.main-row'));
            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;
            rows.forEach((row, index) => {
                row.style.display = (index >= start && index < end) ? "" : "none";
                const detailId = row.querySelector('a').getAttribute('onclick').match(/'([^']+)'/)[1];
                document.getElementById('details-' + detailId).style.display = 'none';
            });
            const totalPages = Math.ceil(rows.length / rowsPerPage) || 1;
            document.getElementById("pageIndicator").innerText = `Page ${currentPage} of ${totalPages}`;
            document.getElementById("prevBtn").disabled = currentPage === 1;
            document.getElementById("nextBtn").disabled = (currentPage >= totalPages || rows.length === 0);
        }

        function changePage(step) { currentPage += step; displayTable(); }

        function filterTable() {
            const rows = Array.from(document.getElementById("tableBody").querySelectorAll('tr.main-row'));
            let criteria = document.getElementById("filterCriteria").value;
            let filter = document.getElementById("doctorSearch").value.toUpperCase();
            rows.forEach(row => {
                let td = row.getElementsByTagName("td")[criteria];
                row.style.display = (td && td.innerText.toUpperCase().indexOf(filter) > -1) ? "" : "none";
            });
            if (!filter) displayTable();
        }

        window.onclick = function(event) { if (event.target.classList.contains('modal-overlay')) event.target.style.display = 'none'; }
        document.addEventListener('DOMContentLoaded', displayTable);

        if(document.getElementById('successToast')) {
            setTimeout(() => {
                let toast = document.getElementById('successToast');
                toast.style.transition = "0.5s"; toast.style.opacity = "0";
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }
    </script>
</body>
</html>
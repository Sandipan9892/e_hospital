<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Command Center | Med AI</title>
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
        
        body { 
            background: var(--deep); 
            color: white; 
            display: flex; 
            height: 100vh; 
            width: 100vw;
            overflow: hidden; 
        }

        /* Sidebar - Strict Width to Prevent Shifting */
        aside { 
            width: 260px; 
            min-width: 260px;
            height: 100vh;
            background: rgba(5, 10, 20, 0.9); 
            border-right: 1px solid var(--border); 
            padding: 35px 20px; 
            display: flex; 
            flex-direction: column;
            backdrop-filter: blur(10px);
            z-index: 100;
        }

        .logo { font-size: 24px; font-weight: 700; margin-bottom: 50px; text-align: center; letter-spacing: 1px; }
        .logo span { color: var(--neon); }

        .nav-group { flex-grow: 1; }
        .nav-link { 
            display: flex; 
            align-items: center; 
            padding: 14px 18px; 
            color: #8899aa; 
            text-decoration: none; 
            border-radius: 14px; 
            transition: 0.3s; 
            margin-bottom: 8px;
            font-size: 14px;
        }

        .nav-link i { margin-right: 15px; width: 20px; font-size: 18px; }
        .nav-link:hover, .nav-link.active { 
            background: rgba(0, 224, 255, 0.08); 
            color: var(--neon); 
            box-shadow: inset 0 0 10px rgba(0, 224, 255, 0.05);
        }

        /* Main Workspace - overflow-y: scroll prevents the layout jump */
        main { 
            flex-grow: 1; 
            padding: 40px; 
            height: 100vh;
            overflow-y: scroll; 
            position: relative; 
            scrollbar-width: thin;
            scrollbar-color: var(--border) transparent;
        }
        
        header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 40px; 
            width: 100%;
        }

        .header-title h1 { font-size: 28px; font-weight: 700; }
        .header-title p { color: #556677; font-size: 13px; margin-top: 4px; }

        .session-badge { 
            background: rgba(0, 255, 136, 0.05); 
            border: 1px solid rgba(0, 255, 136, 0.2);
            padding: 8px 16px; 
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            white-space: nowrap;
        }
        .pulse-dot { 
            width: 8px; height: 8px; background: #00ff88; border-radius: 50%; 
            box-shadow: 0 0 10px #00ff88;
        }

        /* Metrics Grid */
        .metrics-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
            gap: 25px; 
            margin-bottom: 30px; 
        }

        .metric-card { 
            background: var(--card-bg); 
            border: 1px solid var(--border); 
            padding: 25px; 
            border-radius: 24px; 
            backdrop-filter: blur(15px);
            transition: 0.3s;
        }

        .metric-card h3 { font-size: 11px; color: #8899aa; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 12px; }
        .metric-card .value { font-size: 30px; font-weight: 700; color: white; }

        .data-section { 
            background: var(--card-bg); 
            border-radius: 28px; 
            padding: 30px; 
            border: 1px solid var(--border); 
        }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #445566; font-size: 11px; text-transform: uppercase; padding-bottom: 15px; }
        td { padding: 15px 0; font-size: 13px; border-bottom: 1px solid rgba(255, 255, 255, 0.03); color: #ccddee; }

        .status-pill { padding: 4px 10px; border-radius: 8px; font-size: 10px; font-weight: 600; text-transform: uppercase; background: rgba(0, 224, 255, 0.1); color: var(--neon); }

        .btn-logout { 
            margin-top: auto; background: rgba(255, 77, 77, 0.1); 
            border: 1px solid rgba(255, 77, 77, 0.2);
            color: #ff4d4d; padding: 12px; border-radius: 12px; cursor: pointer; font-weight: 600;
            width: 100%;
        }
        
        .health-bar { width: 100%; height: 4px; background: rgba(255,255,255,0.05); border-radius: 2px; margin-top: 8px; }
        .health-fill { height: 100%; background: var(--neon); box-shadow: 0 0 8px var(--neon); }
    </style>
</head>
<body>

    <aside>
        <div class="logo">🧠 Med<span>AI</span></div>
        <div class="nav-group">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Route::currentRouteName() == 'admin.dashboard' ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="{{ route('admin.overview') }}" class="nav-link {{ Route::currentRouteName() == 'admin.overview' ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Overview
            </a>
            <a href="{{ route('admin.doctors') }}" class="nav-link {{ Route::currentRouteName() == 'admin.doctors' ? 'active' : '' }}"><i class="fas fa-user-md"></i> Doctors</a>
            <a href="{{ route('admin.patient') }}" class="nav-link {{ Route::currentRouteName() == 'admin.patient' ? 'active' : '' }}"><i class="fas fa-hospital-user"></i> Patients</a>
            <a href="{{ route('admin.diagnostics') }}" class="nav-link {{ Route::currentRouteName() == 'admin.diagnostics' ? 'active' : '' }}"><i class="fas fa-wave-square"></i> Diagnostics</a>
        </div>
        <button class="btn-logout" onclick="window.location.href='/admin/logout'">Logout</button>
    </aside>

    <main>
        <header>
            <div class="header-title">
                <h1>Command Center</h1>
                <p>System monitoring and medical data synchronization.</p>
            </div>
            <div class="session-badge">
                <div class="pulse-dot"></div>
                <span>SECURE SESSION: <strong style="color: var(--neon);">{{ $adminName }}</strong></span>
            </div>
        </header>

        <div class="metrics-grid">
            <div class="metric-card"><h3>Total Records</h3><div class="value">24.8k</div></div>
            <div class="metric-card"><h3>Active Nodes</h3><div class="value">42</div></div>
            <div class="metric-card"><h3>AI Analysis</h3><div class="value">158</div></div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
            <div class="data-section">
                <h2 style="font-size: 18px; margin-bottom: 20px;">Recent Clinical Activity</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Provider</th>
                            <th>Action</th>
                            <th>Timestamp</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Dr. Sarah Chen</td><td>MRI Sync</td><td>10:14 AM</td><td><span class="status-pill">Synchronized</span></td></tr>
                        <tr><td>Dr. Arjan Mehta</td><td>Patient Intake</td><td>09:45 AM</td><td><span class="status-pill">Verified</span></td></tr>
                        <tr><td>System Bot</td><td>Cloud Backup</td><td>09:00 AM</td><td><span class="status-pill">Completed</span></td></tr>
                        <tr><td>Dr. Elena Ross</td><td>X-Ray Analysis</td><td>08:30 AM</td><td><span class="status-pill" style="color: #ffaa00; background: rgba(255, 170, 0, 0.1);">Processing</span></td></tr>
                    </tbody>
                </table>
            </div>

            <div style="display: flex; flex-direction: column; gap: 25px;">
                <div class="metric-card">
                    <h3>System Integrity</h3>
                    <div style="margin-top:15px; font-size: 12px;">AI Engine <span style="float:right; color:var(--neon)">98%</span></div>
                    <div class="health-bar"><div class="health-fill" style="width: 98%;"></div></div>
                    
                    <div style="margin-top:15px; font-size: 12px;">Cloud Sync <span style="float:right; color:#00ff88">100%</span></div>
                    <div class="health-bar"><div class="health-fill" style="width: 100%; background:#00ff88; box-shadow: 0 0 8px #00ff88;"></div></div>
                </div>

                <div class="metric-card" style="border: 1px solid rgba(255, 77, 77, 0.3); background: rgba(255, 77, 77, 0.05);">
                    <h3>Critical Alerts</h3>
                    <p style="font-size: 11px; color: #8899aa; margin: 10px 0;">No pending critical hardware failures detected.</p>
                    <button style="width: 100%; padding: 10px; background: rgba(0, 224, 255, 0.1); border: 1px solid var(--neon); color: var(--neon); border-radius: 8px; font-size: 10px; font-weight: 700; cursor: pointer;">RUN SYSTEM DIAGNOSTIC</button>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
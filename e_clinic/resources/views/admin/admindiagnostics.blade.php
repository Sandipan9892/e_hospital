<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Diagnostics | Med AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <style>
        :root { 
            --neon: #00e0ff; 
            --deep: #01040a; 
            --card-bg: rgba(10, 20, 40, 0.7);
            --border: rgba(0, 224, 255, 0.15);
            --warning: #ffaa00;
            --success: #00ff88;
        }

        * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
        
        body { 
            background: var(--deep); 
            color: white; 
            display: flex; 
            height: 100vh; 
            overflow: hidden; 
        }

        /* Sidebar Styling - Consistent */
        aside { 
            width: 260px; 
            background: rgba(5, 10, 20, 0.9); 
            border-right: 1px solid var(--border); 
            padding: 35px 20px; 
            display: flex; 
            flex-direction: column;
            backdrop-filter: blur(10px);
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

        /* Main Workspace */
        main { flex-grow: 1; padding: 40px; overflow-y: auto; position: relative; }
        
        header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 40px; 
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
        }
        .pulse-dot { 
            width: 8px; height: 8px; background: #00ff88; border-radius: 50%; 
            box-shadow: 0 0 10px #00ff88;
        }

        /* Diagnostic Metric Cards */
        .metrics-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 20px; 
            margin-bottom: 30px; 
        }

        .metric-card { 
            background: var(--card-bg); 
            border: 1px solid var(--border); 
            padding: 20px; 
            border-radius: 20px; 
            backdrop-filter: blur(15px);
        }

        .metric-card h3 { font-size: 10px; color: #8899aa; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .metric-card .value { font-size: 24px; font-weight: 700; color: white; }
        .status-text { font-size: 11px; margin-top: 5px; font-weight: 600;}

        /* Diagnostic Activity Table */
        .viz-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 30px;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 20px;}
        th { text-align: left; color: #445566; font-size: 11px; text-transform: uppercase; padding-bottom: 15px; }
        td { padding: 15px 0; font-size: 13px; border-bottom: 1px solid rgba(255, 255, 255, 0.03); color: #ccddee; }

        .ai-badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 10px;
            background: rgba(0, 224, 255, 0.1);
            color: var(--neon);
            border: 1px solid rgba(0, 224, 255, 0.2);
        }

        /* Scanning Animation Simulation */
        .scan-line {
            width: 100%;
            height: 2px;
            background: var(--neon);
            box-shadow: 0 0 15px var(--neon);
            position: relative;
            animation: moveScan 3s infinite ease-in-out;
        }
        @keyframes moveScan {
            0%, 100% { top: 0; opacity: 0; }
            50% { top: 100px; opacity: 1; }
        }

        .btn-logout { 
            margin-top: auto; background: rgba(255, 77, 77, 0.1); 
            border: 1px solid rgba(255, 77, 77, 0.2);
            color: #ff4d4d; padding: 12px; border-radius: 12px; cursor: pointer; font-weight: 600;
        }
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
            <a href="{{ route('admin.diagnostics')}}" class="nav-link {{ Route::currentRouteName() == 'admin.diagnostics' ? 'active' : '' }}"><i class="fas fa-wave-square"></i> Diagnostics</a>
        </div>
        <button class="btn-logout" onclick="window.location.href='/admin/logout'">Logout</button>
    </aside>

    <main>
        <header>
            <div class="header-title">
                <h1>AI Diagnostics Engine</h1>
                <p>Real-time neural network analysis and report generation status.</p>
            </div>
            <div class="session-badge">
                <div class="pulse-dot"></div>
                <span>SECURE SESSION: <strong style="color: var(--neon);">{{ $adminName }}</strong></span>
            </div>
        </header>

        <div class="metrics-grid">
            <div class="metric-card">
                <h3>AI Accuracy</h3>
                <div class="value">99.4%</div>
                <div class="status-text" style="color: var(--success);">OPTIMAL</div>
            </div>
            <div class="metric-card">
                <h3>Processing Latency</h3>
                <div class="value">124ms</div>
                <div class="status-text" style="color: var(--neon);">ULTRA-FAST</div>
            </div>
            <div class="metric-card">
                <h3>Active Scans</h3>
                <div class="value">18</div>
                <div class="status-text" style="color: var(--warning);">HIGH LOAD</div>
            </div>
            <div class="metric-card">
                <h3>Daily Reports</h3>
                <div class="value">1,240</div>
                <div class="status-text" style="color: var(--success);">100% SYNCED</div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
            <div class="viz-card">
                <h2 style="font-size: 18px;">Recent Diagnostic Requests</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Modality</th>
                            <th>Doctor</th>
                            <th>Priority</th>
                            <th>AI Confidence</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>MRI - Cranial</td><td>Dr. Sarah Chen</td><td>URGENT</td><td><span class="ai-badge">98.2%</span></td><td style="color: var(--success);">Finalizing</td></tr>
                        <tr><td>X-Ray - Thorax</td><td>Dr. Arjan Mehta</td><td>ROUTINE</td><td><span class="ai-badge">99.1%</span></td><td style="color: var(--neon);">Completed</td></tr>
                        <tr><td>CT - Abdominal</td><td>Dr. Elena Ross</td><td>URGENT</td><td><span class="ai-badge">94.8%</span></td><td style="color: var(--warning);">Reviewing</td></tr>
                        <tr><td>MRI - Spinal</td><td>Dr. Sarah Chen</td><td>ROUTINE</td><td><span class="ai-badge">97.5%</span></td><td style="color: var(--neon);">Queued</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="viz-card" style="text-align: center;">
                <h2 style="font-size: 16px; margin-bottom: 20px;">Engine Status</h2>
                <div style="height: 100px; background: rgba(0,0,0,0.3); border-radius: 15px; position: relative; overflow: hidden; margin-bottom: 20px;">
                    <div class="scan-line"></div>
                    <i class="fas fa-brain" style="font-size: 40px; color: var(--neon); margin-top: 30px; opacity: 0.5;"></i>
                </div>
                <div style="text-align: left; font-size: 12px; color: #8899aa;">
                    <div style="margin-bottom: 10px;">Neural Patches: <span style="float: right; color: var(--success);">v4.2.0 (Stable)</span></div>
                    <div style="margin-bottom: 10px;">GPU Clusters: <span style="float: right; color: var(--neon);">12 Active</span></div>
                    <div style="margin-bottom: 10px;">Memory Load: <span style="float: right; color: var(--warning);">76%</span></div>
                </div>
                <button style="margin-top: 20px; width: 100%; padding: 12px; background: rgba(0, 224, 255, 0.1); border: 1px solid var(--neon); color: var(--neon); border-radius: 12px; font-weight: 600; font-size: 11px; cursor: pointer;">RE-CALIBRATE NEURAL NET</button>
            </div>
        </div>
    </main>
</body>
</html>
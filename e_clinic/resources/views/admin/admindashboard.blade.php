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
            overflow: hidden; 
        }

        /* Sidebar Styling */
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
        
        /* Active Link Styling */
        .nav-link:hover, .nav-link.active { 
            background: rgba(0, 224, 255, 0.08); 
            color: var(--neon); 
            box-shadow: inset 0 0 10px rgba(0, 224, 255, 0.05);
        }

        /* Main Content Area */
        main { flex-grow: 1; padding: 40px; overflow-y: auto; position: relative; }
        
        header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 40px; 
        }

        .header-title h1 { font-size: 28px; font-weight: 700; }
        .header-title p { color: #556677; font-size: 13px; margin-top: 4px; }

        /* Status Indicator */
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

        /* Metrics Grid */
        .metrics-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
            gap: 25px; 
            margin-bottom: 40px; 
        }

        .metric-card { 
            background: var(--card-bg); 
            border: 1px solid var(--border); 
            padding: 25px; 
            border-radius: 24px; 
            backdrop-filter: blur(15px);
            transition: 0.3s;
        }
        .metric-card:hover { transform: translateY(-5px); border-color: var(--neon); }
        .metric-card h3 { font-size: 12px; color: #8899aa; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 15px; }
        .metric-card .value { font-size: 32px; font-weight: 700; color: white; }

        /* Analytics Workspace */
        .analytics-section { 
            background: var(--card-bg); 
            border-radius: 28px; 
            padding: 30px; 
            border: 1px solid var(--border); 
            min-height: 400px;
            display: flex;
            flex-direction: column;
        }

        .chart-placeholder {
            flex-grow: 1;
            margin-top: 20px;
            border: 1px dashed rgba(0, 224, 255, 0.2);
            border-radius: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(0, 224, 255, 0.02);
            position: relative;
        }

        .chart-placeholder i { font-size: 60px; color: var(--neon); opacity: 0.3; animation: pulse 2s infinite; }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 0.2; }
            50% { transform: scale(1.1); opacity: 0.4; }
            100% { transform: scale(1); opacity: 0.2; }
        }

        .btn-logout { 
            background: rgba(255, 77, 77, 0.1); 
            border: 1px solid rgba(255, 77, 77, 0.2);
            color: #ff4d4d;
            padding: 12px; border-radius: 12px; cursor: pointer;
            font-weight: 600; font-size: 13px; transition: 0.3s;
        }
        .btn-logout:hover { background: #ff4d4d; color: white; }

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

        <button class="btn-logout" onclick="window.location.href='/admin/logout'"><i class="fas fa-sign-out-alt"></i> Logout</button>
    </aside>

    <main>
        <header>
            <div class="header-title">
                <h1>Neural Analytics</h1>
                <p>Real-time diagnostic processing and neural engine performance.</p>
            </div>
            
            <div class="session-badge">
                <div class="pulse-dot"></div>
                <span>SECURE SESSION: <strong style="color: var(--neon); font-weight: 700;">{{ $adminName }}</strong></span>
            </div>
        </header>

        <div class="metrics-grid">
            <div class="metric-card">
                <h3>System Load</h3>
                <div class="value">24.8%</div>
                <p style="font-size: 11px; color: #00ff88; margin-top: 5px;">Optimized Performance</p>
            </div>
            <div class="metric-card">
                <h3>Active Queries</h3>
                <div class="value">1,402</div>
                <p style="font-size: 11px; color: var(--neon); margin-top: 5px;">Across 12 Nodes</p>
            </div>
            <div class="metric-card">
                <h3>Latency</h3>
                <div class="value">14ms</div>
                <p style="font-size: 11px; color: #8899aa; margin-top: 5px;">Ultra Low Response</p>
            </div>
        </div>

        <div class="analytics-section">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Diagnostic Throughput (24h)</h2>
                <div style="display: flex; gap: 10px;">
                    <span style="font-size: 11px; color: #8899aa; border: 1px solid var(--border); padding: 5px 12px; border-radius: 8px;">Weekly</span>
                    <span style="font-size: 11px; color: var(--neon); border: 1px solid var(--neon); padding: 5px 12px; border-radius: 8px; background: rgba(0, 224, 255, 0.05);">Real-time</span>
                </div>
            </div>

            <div class="chart-placeholder">
                <i class="fas fa-wave-square"></i>
                <p style="position: absolute; bottom: 40px; color: #445566; font-size: 12px; letter-spacing: 1px; text-transform: uppercase;">Awaiting Neural Data Stream...</p>
            </div>
        </div>
    </main>

    

</body>
</html>
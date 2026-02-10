<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registry | Med AI</title>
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

        /* Sidebar Styling - Identical for Smooth Transition */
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

        /* Metrics Grid */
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
        .metric-card .sub-text { font-size: 11px; color: var(--neon); margin-top: 5px; opacity: 0.8; }

        /* Data Visualization Area */
        .analytics-row {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .viz-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 25px;
        }

        /* Custom Distribution Chart */
        .dist-list { list-style: none; margin-top: 20px; }
        .dist-item { margin-bottom: 18px; }
        .dist-info { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 6px; }
        .dist-bar-bg { width: 100%; height: 6px; background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden; }
        .dist-bar-fill { height: 100%; background: linear-gradient(90deg, #0056b3, var(--neon)); border-radius: 10px; }

        /* Mini Trend Graph (CSS purely) */
        .trend-container {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            height: 100px;
            margin-top: 20px;
        }
        .trend-bar {
            flex: 1;
            background: rgba(0, 224, 255, 0.2);
            border-radius: 4px 4px 0 0;
            transition: 0.5s;
        }
        .trend-bar:hover { background: var(--neon); box-shadow: 0 0 15px var(--neon); }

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
            <a href="{{ route('admin.diagnostics') }}" class="nav-link {{ Route::currentRouteName() == 'admin.diagnostics' ? 'active' : '' }}"><i class="fas fa-wave-square"></i> Diagnostics</a>
        </div>
        <button class="btn-logout" onclick="window.location.href='/admin/logout'">Logout</button>
    </aside>

    <main>
        <header>
            <div class="header-title">
                <h1>Patient Demographics</h1>
                <p>Global patient distribution and provider mapping.</p>
            </div>
            <div class="session-badge">
                <div class="pulse-dot"></div>
                <span>SECURE SESSION: <strong style="color: var(--neon);">{{ $adminName }}</strong></span>
            </div>
        </header>

        <div class="metrics-grid">
            <div class="metric-card">
                <h3>Total Patients</h3>
                <div class="value">12,402</div>
                <div class="sub-text">+14% from last month</div>
            </div>
            <div class="metric-card">
                <h3>New Admissions</h3>
                <div class="value">84</div>
                <div class="sub-text">Last 24 hours</div>
            </div>
            <div class="metric-card">
                <h3>Avg. Recovery</h3>
                <div class="value">8.2d</div>
                <div class="sub-text">System-wide efficiency</div>
            </div>
            <div class="metric-card">
                <h3>Data Points</h3>
                <div class="value">1.2M</div>
                <div class="sub-text">Encrypted blocks</div>
            </div>
        </div>

        <div class="analytics-row">
            <div class="viz-card">
                <h2 style="font-size: 16px; letter-spacing: 0.5px;">Distribution by Specialty</h2>
                <div class="dist-list">
                    <div class="dist-item">
                        <div class="dist-info"><span>Cardiology</span><span>4,210 patients</span></div>
                        <div class="dist-bar-bg"><div class="dist-bar-fill" style="width: 85%;"></div></div>
                    </div>
                    <div class="dist-item">
                        <div class="dist-info"><span>Neurology</span><span>2,840 patients</span></div>
                        <div class="dist-bar-bg"><div class="dist-bar-fill" style="width: 65%;"></div></div>
                    </div>
                    <div class="dist-item">
                        <div class="dist-info"><span>General Medicine</span><span>3,900 patients</span></div>
                        <div class="dist-bar-bg"><div class="dist-bar-fill" style="width: 78%;"></div></div>
                    </div>
                    <div class="dist-item">
                        <div class="dist-info"><span>Orthopedics</span><span>1,452 patients</span></div>
                        <div class="dist-bar-bg"><div class="dist-bar-fill" style="width: 40%;"></div></div>
                    </div>
                </div>
            </div>

            <div class="viz-card">
                <h2 style="font-size: 16px; letter-spacing: 0.5px;">Weekly Admissions</h2>
                <div class="trend-container">
                    <div class="trend-bar" style="height: 40%;"></div>
                    <div class="trend-bar" style="height: 60%;"></div>
                    <div class="trend-bar" style="height: 35%;"></div>
                    <div class="trend-bar" style="height: 85%;"></div>
                    <div class="trend-bar" style="height: 50%;"></div>
                    <div class="trend-bar" style="height: 70%;"></div>
                    <div class="trend-bar" style="height: 95%;"></div>
                </div>
                <div style="display: flex; justify-content: space-between; margin-top: 10px; font-size: 10px; color: #556677;">
                    <span>MON</span><span>WED</span><span>SUN</span>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
            <div class="viz-card" style="padding: 20px; text-align: center;">
                <i class="fas fa-venus-mars" style="color: var(--neon); margin-bottom: 10px;"></i>
                <h4 style="font-size: 11px; color: #8899aa;">Gender Split</h4>
                <p style="font-size: 18px; font-weight: 600;">52% <span style="font-size: 12px; color: #556677;">Female</span></p>
            </div>
            <div class="viz-card" style="padding: 20px; text-align: center;">
                <i class="fas fa-hourglass-half" style="color: var(--neon); margin-bottom: 10px;"></i>
                <h4 style="font-size: 11px; color: #8899aa;">Avg. Age</h4>
                <p style="font-size: 18px; font-weight: 600;">44.5 <span style="font-size: 12px; color: #556677;">Years</span></p>
            </div>
            <div class="viz-card" style="padding: 20px; text-align: center;">
                <i class="fas fa-shield-alt" style="color: #00ff88; margin-bottom: 10px;"></i>
                <h4 style="font-size: 11px; color: #8899aa;">Insurance Coverage</h4>
                <p style="font-size: 18px; font-weight: 600;">91% <span style="font-size: 12px; color: #556677;">Verified</span></p>
            </div>
        </div>
    </main>
</body>
</html>
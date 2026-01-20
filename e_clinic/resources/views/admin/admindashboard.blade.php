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
        .metric-card .growth { font-size: 12px; color: #00ff88; margin-top: 5px; }

        /* Table Section */
        .data-section { 
            background: var(--card-bg); 
            border-radius: 28px; 
            padding: 30px; 
            border: 1px solid var(--border); 
        }

        .data-section h2 { font-size: 18px; margin-bottom: 20px; font-weight: 600; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #445566; font-size: 11px; text-transform: uppercase; padding-bottom: 15px; letter-spacing: 1px; }
        td { padding: 18px 0; font-size: 14px; border-bottom: 1px solid rgba(255, 255, 255, 0.03); color: #ccddee; }

        .status-pill { 
            padding: 4px 12px; border-radius: 12px; font-size: 11px; font-weight: 600; text-transform: uppercase;
        }
        .status-online { background: rgba(0, 224, 255, 0.1); color: var(--neon); }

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
            <a href="#" class="nav-link active"><i class="fas fa-th-large"></i> Overview</a>
            <a href="#" class="nav-link"><i class="fas fa-user-md"></i> Doctors</a>
            <a href="#" class="nav-link"><i class="fas fa-hospital-user"></i> Patients</a>
            <a href="#" class="nav-link"><i class="fas fa-wave-square"></i> Diagnostics</a>
            <a href="#" class="nav-link"><i class="fas fa-cog"></i> Settings</a>
        </div>

        <button class="btn-logout" onclick="window.location.href='/admin/logout'"><i class="fas fa-sign-out-alt"></i> Logout</button>
    </aside>

    <main>
        <header>
            <div class="header-title">
                <h1>Command Center</h1>
                <p>System monitoring and medical data synchronization.</p>
            </div>
            
            <div class="session-badge">
                <div class="pulse-dot"></div>
                <span>SECURE SESSION: <strong style="color: var(--neon); font-weight: 700;">{{ $adminName }}</strong></span>
            </div>
        </header>

        <div class="metrics-grid">
            <div class="metric-card">
                <h3>Total Records</h3>
                <div class="value">24.8k</div>
                <div class="growth">+12% this month</div>
            </div>
            <div class="metric-card">
                <h3>Active Nodes</h3>
                <div class="value">42</div>
                <div class="growth" style="color:var(--neon)">Stable Connection</div>
            </div>
            <div class="metric-card">
                <h3>AI Analysis</h3>
                <div class="value">158</div>
                <div class="growth">Processed Today</div>
            </div>
        </div>

        <div class="data-section">
            <h2>Recent Clinical Activity</h2>
            <table>
                <thead>
                    <tr>
                        <th>Provider</th>
                        <th>Department</th>
                        <th>Action</th>
                        <th>Timestamp</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Dr. Sarah Chen</td>
                        <td>Cardiology</td>
                        <td>MRI Analysis Sync</td>
                        <td>17:42:05</td>
                        <td><span class="status-pill status-online">Synchronized</span></td>
                    </tr>
                    <tr>
                        <td>Dr. Arjan Mehta</td>
                        <td>Neurology</td>
                        <td>Patient Intake #442</td>
                        <td>16:15:22</td>
                        <td><span class="status-pill status-online">Verified</span></td>
                    </tr>
                    <tr>
                        <td>System Bot</td>
                        <td>Security</td>
                        <td>Database Backup</td>
                        <td>15:00:00</td>
                        <td><span class="status-pill status-online">Completed</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
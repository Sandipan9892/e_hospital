<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control Center | Med AI</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Poppins", sans-serif; }
        body { color: white; background: #010814; overflow-x: hidden; scroll-behavior: smooth; }
        
        .background {
            position: fixed; inset: 0;
            background: radial-gradient(circle at 50% 50%, #0066ff10, transparent), #010814;
            z-index: -1;
        }

        /* UPDATED HEADER WITH BACK BUTTON */
        header {
            display: flex; justify-content: space-between; padding: 15px 60px;
            align-items: center; background: rgba(1, 8, 20, 0.9);
            backdrop-filter: blur(10px); border-bottom: 1px solid rgba(0, 224, 255, 0.2);
            position: sticky; top: 0; z-index: 1000;
        }
        
        .header-left { display: flex; align-items: center; gap: 30px; }
        .logo { font-weight: bold; font-size: 22px; text-decoration: none; color: white; }
        .logo span { color: #00e0ff; }

        .btn-back {
            background: transparent;
            border: 1px solid rgba(0, 224, 255, 0.4);
            color: #00e0ff;
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 13px;
            text-decoration: none;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-back:hover { background: rgba(0, 224, 255, 0.1); border-color: #00e0ff; box-shadow: 0 0 10px rgba(0, 224, 255, 0.2); }

        .header-right { display: flex; align-items: center; gap: 20px; }
        .sign-in { color: #62eb43; font-size: 13px; text-decoration: none; opacity: 0.8; transition: 0.3s; }
        .sign-in:hover { opacity: 1; text-shadow: 0 0 8px #04fc1c; }

        /* HERO & CONSOLE */
        .admin-hero { padding: 40px 60px; text-align: center; }
        .admin-hero h1 { font-size: 40px; margin-bottom: 10px; }
        .admin-hero h1 span { color: #00e0ff; }

        .console-container {
            max-width: 1100px; margin: 20px auto; background: #051124;
            border-radius: 12px; border: 1px solid #1e2d44; overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4); display: flex; flex-direction: column;
        }

        .console-nav {
            background: #0a192f; padding: 15px 25px; display: flex; gap: 25px;
            border-bottom: 1px solid #1e2d44;
        }
        .nav-tab { font-size: 13px; color: #8899aa; cursor: pointer; transition: 0.3s; position: relative; }
        .nav-tab.active { color: #00e0ff; font-weight: bold; }
        .nav-tab.active::after { content: ''; position: absolute; bottom: -15px; left: 0; width: 100%; height: 2px; background: #00e0ff; }

        .console-body { display: grid; grid-template-columns: 220px 1fr; min-height: 500px; }

        .sidebar { background: #071629; padding: 20px; border-right: 1px solid #1e2d44; }
        .sidebar ul { list-style: none; }
        .sidebar li {
            padding: 12px 15px; color: #8899aa; cursor: pointer; border-radius: 6px;
            margin-bottom: 5px; transition: 0.3s; font-size: 14px;
        }
        .sidebar li:hover { color: #00e0ff; background: rgba(0, 224, 255, 0.05); }
        .sidebar li.active { background: rgba(0, 224, 255, 0.1); color: #00e0ff; font-weight: bold; }

        .main-view { padding: 30px; }
        .tab-pane { display: none; animation: fadeIn 0.4s ease; }
        .tab-pane.active { display: block; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }

        .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 25px; }
        .small-stat { background: rgba(255,255,255,0.02); padding: 15px; border-radius: 8px; border: 1px solid #1e2d44; }
        .small-stat label { font-size: 10px; color: #8899aa; text-transform: uppercase; }
        .small-stat div { font-size: 20px; color: #00e0ff; margin-top: 5px; font-weight: bold; }

        .status-table { width: 100%; border-collapse: collapse; font-size: 13px; margin-top: 10px; }
        .status-table th { text-align: left; color: #445566; padding: 10px; border-bottom: 1px solid #1e2d44; }
        .status-table td { padding: 12px 10px; border-bottom: 1px solid rgba(255,255,255,0.02); }

        .dot { height: 8px; width: 8px; border-radius: 50%; display: inline-block; margin-right: 8px; }
        .online { background: #00ff88; box-shadow: 0 0 10px #00ff88; }
        .busy { background: #ffcc00; }

        .progress-container { background: #1a2a3a; height: 8px; border-radius: 4px; margin: 10px 0; overflow: hidden; }
        .progress-fill { height: 100%; background: linear-gradient(90deg, #00e0ff, #0066ff); }

        @media (max-width: 800px) { 
            .console-body { grid-template-columns: 1fr; } 
            .sidebar { display: none; }
            header { padding: 15px 20px; }
            .header-left { gap: 10px; }
        }
    </style>
</head>
<body>

<div class="background"></div>

<header>
    <div class="header-left">
        <a href="/" class="logo">🧠 Med<span>AI</span> Admin</a>
        <a href="{{ route('explore.platform') }}" class="btn-back">
            <span>←</span> Main Dashboard
        </a>
    </div>
    
    <div class="header-right">
        <div style="font-size: 11px; color: #00ff88; text-align: right;">
            <div>Status: Secure</div>
        </div>
        <a href="{{ route('admin.login') }}" class="sign-in">Sign In</a>
    </div>
</header>

<main>
    <section class="admin-hero">
        <h1>Governance <span>Dashboard</span></h1>
        <p style="font-size: 14px; opacity: 0.7;">Centralized read-only monitoring for clinical standards and system performance.</p>

        <div class="console-container">
            <div class="console-nav">
                <div class="nav-tab active" onclick="switchMainTab('overview', this)">Overview</div>
                <div class="nav-tab" onclick="switchMainTab('network', this)">Network Status</div>
                <div class="nav-tab" onclick="switchMainTab('api', this)">API Integration</div>
            </div>

            <div class="console-body">
                <aside class="sidebar">
                    <ul id="sidebar-menu">
                        <li class="active" onclick="switchSideTab('hospital-stats', this)">Hospital Stats</li>
                        <li onclick="switchSideTab('user-roles', this)">User Roles</li>
                        <li onclick="switchSideTab('ai-gov', this)">AI Governance</li>
                    </ul>
                </aside>

                <div class="main-view">
                    
                    <div id="overview" class="tab-pane active">
                        <div class="stats-row">
                            <div class="small-stat"><label>Daily Patients</label><div>1,284</div></div>
                            <div class="small-stat"><label>AI Accuracy</label><div>94.8%</div></div>
                            <div class="small-stat"><label>Active ERs</label><div>12 Units</div></div>
                        </div>
                        <h4 style="font-size: 14px; margin-bottom: 10px; color: #00e0ff;">System Load Density</h4>
                        <div class="progress-container"><div class="progress-fill" style="width: 65%;"></div></div>
                    </div>

                    <div id="network" class="tab-pane">
                        <h4 style="margin-bottom:15px;">Global Node Status</h4>
                        <table class="status-table">
                            <thead><tr><th>Node ID</th><th>Latency</th><th>Status</th></tr></thead>
                            <tbody>
                                <tr><td>US-EAST-01</td><td>12ms</td><td><span class="dot online"></span> Stable</td></tr>
                                <tr><td>EU-WEST-04</td><td>48ms</td><td><span class="dot online"></span> Stable</td></tr>
                                <tr><td>ASIA-SOUTH-02</td><td>110ms</td><td><span class="dot busy"></span> High Latency</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div id="api" class="tab-pane">
                        <h4>External Standards Sync</h4>
                        <div class="small-stat" style="margin-top:15px;">
                            <label>ICD-11 WHO Gateway</label>
                            <div style="font-size: 14px; color: #00ff88; margin-top:5px;">Connected (Last Sync: 2m ago)</div>
                        </div>
                        <div class="small-stat" style="margin-top:10px;">
                            <label>SNOMED-CT Database</label>
                            <div style="font-size: 14px; color: #00ff88; margin-top:5px;">Verified</div>
                        </div>
                    </div>

                    <div id="hospital-stats" class="tab-pane">
                        <h4>Departmental Utilization</h4>
                        <table class="status-table">
                            <thead><tr><th>Dept</th><th>Beds</th><th>Staff</th></tr></thead>
                            <tbody>
                                <tr><td>Cardiology</td><td>85%</td><td>12</td></tr>
                                <tr><td>Neurology</td><td>40%</td><td>8</td></tr>
                                <tr><td>Emergency</td><td>98%</td><td>24</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div id="user-roles" class="tab-pane">
                        <h4>Access Hierarchy</h4>
                        <table class="status-table">
                            <thead><tr><th>Role</th><th>Access Level</th><th>Users</th></tr></thead>
                            <tbody>
                                <tr><td>Admin</td><td>Tier 1</td><td>4</td></tr>
                                <tr><td>Chief Doctor</td><td>Tier 2</td><td>12</td></tr>
                                <tr><td>Clinical</td><td>Tier 3</td><td>145</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div id="ai-gov" class="tab-pane">
                        <h4>AI Logic Parameters</h4>
                        <div class="small-stat" style="margin-bottom:15px;">
                            <label>Confidence Threshold</label>
                            <div style="font-size: 24px;">85%</div>
                            <div class="progress-container"><div class="progress-fill" style="width: 85%;"></div></div>
                        </div>
                        <p style="font-size: 12px; opacity: 0.6;">Locked via Medical Ethics protocol.</p>
                    </div>

                </div>
            </div>
        </div>
    </section>
</main>

<script>
    function switchMainTab(tabId, element) {
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.nav-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.sidebar li').forEach(l => l.classList.remove('active'));
        
        document.getElementById(tabId).classList.add('active');
        element.classList.add('active');
    }

    function switchSideTab(tabId, element) {
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.sidebar li').forEach(l => l.classList.remove('active'));
        document.querySelectorAll('.nav-tab').forEach(t => t.classList.remove('active'));

        document.getElementById(tabId).classList.add('active');
        element.classList.add('active');
    }
</script>

</body>
</html>
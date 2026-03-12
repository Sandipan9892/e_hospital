<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neural Access | MedAI Engine</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { 
            --neon: #00e0ff; --deep: #01040a; 
            --card-bg: rgba(10, 20, 40, 0.6); --border: rgba(0, 224, 255, 0.2);
            --neon-green: #00ff88; --danger: #ff4d4d;
        }

        * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
        
        body { 
            background: var(--deep); 
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(0, 224, 255, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(0, 224, 255, 0.05) 0%, transparent 40%);
            color: white; display: flex; justify-content: center; align-items: center; height: 100vh; overflow: hidden; 
        }

        .login-card { 
            width: 400px; background: var(--card-bg); border: 1px solid var(--border); 
            border-radius: 30px; padding: 50px 40px; backdrop-filter: blur(20px); 
            box-shadow: 0 20px 50px rgba(0,0,0,0.5); position: relative;
        }

        /* --- FIXED LOGO STYLING --- */
        .logo { 
            font-size: 28px; 
            font-weight: 700; 
            margin-bottom: 30px; 
            text-align: center; 
            letter-spacing: 2px; 
            display: block;      /* Ensures centering works */
            text-decoration: none; /* Removes underline */
            color: white;        /* Overrides default link blue */
            transition: 0.3s;
        }
        .logo span { color: var(--neon); text-shadow: 0 0 15px var(--neon); }
        .logo:hover { opacity: 0.8; }

        .header-text { text-align: center; margin-bottom: 35px; }
        .header-text h2 { font-size: 20px; font-weight: 600; margin-bottom: 8px; }
        .header-text p { font-size: 10px; color: #8899aa; letter-spacing: 2px; text-transform: uppercase; }

        .input-group { position: relative; margin-bottom: 20px; }

        input { 
            width: 100%; padding: 14px 20px; border-radius: 12px; border: 1px solid var(--border); 
            background: rgba(0,0,0,0.3); color: white; outline: none; font-size: 14px; transition: 0.3s;
        }
        input:focus { border-color: var(--neon); background: rgba(0, 224, 255, 0.05); }

        input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(1); opacity: 0.5; cursor: pointer; }

        .btn-main { 
            width: 100%; padding: 15px; border-radius: 12px; border: 1px solid var(--neon); 
            background: rgba(0, 224, 255, 0.1); color: var(--neon); font-weight: 700; 
            cursor: pointer; transition: 0.3s; margin-top: 10px; text-transform: uppercase; letter-spacing: 2px;
        }
        .btn-main:hover { background: var(--neon); color: #000; box-shadow: 0 0 25px rgba(0, 224, 255, 0.4); }

        .footer-links { margin-top: 25px; text-align: center; font-size: 12px; color: #556677; }
        .footer-links a { color: var(--neon); text-decoration: none; cursor: pointer; }
        .footer-links a:hover { text-shadow: 0 0 10px var(--neon); }

        #reset-form { display: none; }

        .scan-line {
            position: absolute; top: 0; left: 0; width: 100%; height: 2px;
            background: linear-gradient(90deg, transparent, var(--neon), transparent);
            opacity: 0.3; animation: scanning 4s linear infinite;
        }
        @keyframes scanning { 0% { top: 0; } 100% { top: 100%; } }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="scan-line"></div>
        
        <a href="{{ route('explore.patient.view') }}" class="logo">🧠 Med<span>AI</span></a>
        
        <div id="login-form">
            <div class="header-text">
                <h2>Neural Uplink</h2>
                <p>Establish Secure Session</p>
            </div>
            <form action="{{ route('patient.auth.submit') }}" method="POST">
                @csrf
                <div class="input-group"><input type="text" name="aadhar" placeholder="Aadhar ID" required></div>
                <div class="input-group"><input type="password" name="password" placeholder="Access Password" required></div>
                <button type="submit" class="btn-main">Initiate Sync</button>
            </form>
            <div class="footer-links">
                Forgot Cipher? <a onclick="toggleForms()">Reset via Aadhar</a>
            </div>
        </div>

        <div id="reset-form">
            <div class="header-text">
                <h2 style="color: var(--warning);">Cipher Recovery</h2>
                <p>Validate Identity to Reset</p>
            </div>
            <form id="pwResetForm">
                <div class="input-group"><input type="text" id="resetAadhar" placeholder="Aadhar ID" required></div>
                <div class="input-group"><input type="date" id="resetDOB" required></div>
                <div class="input-group"><input type="password" id="newPass" placeholder="New Access Cipher" required></div>
                <button type="button" class="btn-main" onclick="handleReset()">Override & Update</button>
            </form>
            <div class="footer-links">
                Remembered? <a onclick="toggleForms()">Back to Login</a>
            </div>
        </div>
    </div>

    <script>
        function toggleForms() {
            const login = document.getElementById('login-form');
            const reset = document.getElementById('reset-form');
            
            if (login.style.display === "none") {
                login.style.display = "block";
                reset.style.display = "none";
            } else {
                login.style.display = "none";
                reset.style.display = "block";
            }
        }

        async function handleReset() {
            const aadhar = document.getElementById('resetAadhar').value;
            const dob = document.getElementById('resetDOB').value;
            const newPass = document.getElementById('newPass').value;

            const response = await fetch("{{ route('patient.reset.submit') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ resetAadhar: aadhar, resetDOB: dob, newPass: newPass })
            });
        
            const result = await response.json();
        
            if(result.success) {
                alert("🔒 Identity Validated. Cipher updated successfully.");
                toggleForms(); 
            } else {
                alert("⚠️ " + result.message);
            }
        }
    </script>
</body>
</html>
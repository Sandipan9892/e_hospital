<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Doctor Portal | Med AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
        
        body {
            color:white;
            background: #02060d; 
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            overflow:hidden;
            position: relative;
        }

        /* Cinematic Background Flares - Medical Green/Teal Shift */
        .flare {
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            filter: blur(60px);
            z-index: 0;
            opacity: 0.12;
            will-change: transform;
            animation: drift 12s infinite alternate ease-in-out;
        }
        .flare-1 { background: #2de2b4; top: -50px; right: -50px; }
        .flare-2 { background: #0085ff; bottom: -50px; left: -50px; animation-delay: -6s; }

        @keyframes drift {
            from { transform: translate(0, 0); }
            to { transform: translate(30px, 30px); }
        }

        .login-card {
            background: rgba(10, 25, 30, 0.7);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(45, 226, 180, 0.2);
            padding: 45px 40px;
            border-radius: 30px;
            width: 100%;
            max-width: 420px;
            text-align: center;
            z-index: 10;
            animation: subtle-pulse 5s infinite ease-in-out;
        }

        #errorMsg {
            color: #ff4d4d;
            font-size: 12px;
            margin-bottom: 15px;
            min-height: 18px;
            font-weight: 500;
            display: none;
        }

        h2 { font-size: 30px; margin-bottom: 5px; font-weight: 700; } 
        h2 span { color: #2de2b4; }
        .subtitle { color: #667788; font-size: 11px; margin-bottom: 25px; text-transform: uppercase; letter-spacing: 2px; }
        
        .input-group { margin-bottom: 20px; text-align: left; }
        label { font-size: 10px; color: #2de2b4; margin-bottom: 6px; display: block; font-weight: 600; text-transform: uppercase; }
        
        input { 
            width: 100%; padding: 14px 18px; 
            background: rgba(255, 255, 255, 0.04); 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            border-radius: 12px; color: white; outline: none; transition: 0.3s; 
        }
        input:focus { border-color: #2de2b4; background: rgba(45, 226, 180, 0.02); }

        button { 
            width: 100%; padding: 15px; 
            background: linear-gradient(45deg, #189e7d, #0066cc); 
            border: none; border-radius: 12px; color: #ffffff; 
            font-weight: 700; font-size: 14px; cursor: pointer; 
            text-transform: uppercase; letter-spacing: 1px;
            transition: 0.3s;
        }
        button:hover { filter: brightness(1.1); box-shadow: 0 4px 15px rgba(45, 226, 180, 0.3); }
        button:disabled { opacity: 0.6; cursor: not-allowed; }

        @keyframes subtle-pulse {
            0% { box-shadow: 0 0 0 0 rgba(45, 226, 180, 0.1); }
            50% { box-shadow: 0 0 0 10px rgba(45, 226, 180, 0); }
            100% { box-shadow: 0 0 0 0 rgba(45, 226, 180, 0); }
        }

        .modal { position: fixed; inset: 0; background: rgba(0, 0, 0, 0.9); backdrop-filter: blur(15px); display: none; justify-content: center; align-items: center; z-index: 1000; }
        .modal-box { background: #050a14; border: 1px solid rgba(45, 226, 180, 0.3); padding: 40px; border-radius: 28px; text-align: center; max-width: 380px; width: 90%; }
        .otp-input { text-align: center; font-size: 28px; letter-spacing: 12px; font-weight: 800; color: #2de2b4; margin: 20px 0; background: transparent; border: none; outline: none; }
        
        #resendContainer { margin-top: 20px; font-size: 12px; }
    </style>
</head>
<body>

<div class="flare flare-1"></div>
<div class="flare flare-2"></div>

<div class="login-card">
    <h2>Doctor <span>Portal</span></h2>
    <p class="subtitle">Practitioner Access</p>
    
    <div id="errorMsg"></div>
    
    <div class="input-group">
        <label>Medical Email / License ID</label>
        <input type="text" placeholder="dr.smith@medai.com" id="doctorId" autocomplete="email">
    </div>
    
    <div class="input-group">
        <label>Security Key</label>
        <input type="password" placeholder="••••••••" id="doctorPass">
    </div>
    
    <button id="loginBtn" onclick="doctorLogin()">Authenticate</button>
    <p style="margin-top: 25px; font-size: 10px; color: #556677; letter-spacing: 0.5px;">
        HIPAA Compliant Environment. System activity is logged by 
        <a href="{{ url('/') }}" 
           style="color: #2de2b4; text-decoration: none; font-weight: 600; cursor: pointer; transition: 0.3s;" 
           onmouseover="this.style.textShadow='0 0 8px #2de2b4'" 
           onmouseout="this.style.textShadow='none'">
            MedAI
        </a> 
        Security.
    </p>
</div>

<div class="modal" id="otpModal">
    <div class="modal-box">
        <h3 style="color:#2de2b4">2FA Verification</h3>
        <p style="font-size:13px;color:#8899aa;margin-top:10px;">Enter the secure code sent to your registered mobile/email.</p>
        
        <input type="text" id="otp" placeholder="000000" class="otp-input" maxlength="6" inputmode="numeric">
        
        <button id="verifyBtn" onclick="verifyOTP()">Verify & Proceed</button>
        
        <div id="resendContainer">
            <p id="timerText" style="color: #445566;">New code available in <span id="seconds" style="color: #2de2b4; font-weight: bold;">30</span>s</p>
            <span id="resendBtn" style="color: #2de2b4; cursor: pointer; display: none; font-weight: 600; text-transform: uppercase;" onclick="resendLogic()">Resend Code</span>
        </div>

        <p style="margin-top:20px;font-size:11px;color:#445566;cursor:pointer;" onclick="location.reload()">Abort Login</p>
    </div>
</div>

<script>
    let countdown;
    let timeLeft = 30;

    function startTimer() {
        timeLeft = 30;
        const modal = document.getElementById('otpModal');
        const timerText = document.getElementById('timerText');
        const resendBtn = document.getElementById('resendBtn');
        const secondsSpan = document.getElementById('seconds');
        const otpInput = document.getElementById('otp');

        modal.style.display = 'flex';
        timerText.style.display = 'block';
        resendBtn.style.display = 'none';
        secondsSpan.innerText = timeLeft;
        
        setTimeout(() => otpInput.focus(), 100);
        
        clearInterval(countdown);
        countdown = setInterval(() => {
            timeLeft--;
            secondsSpan.innerText = timeLeft;
            if (timeLeft <= 0) {
                clearInterval(countdown);
                timerText.style.display = 'none';
                resendBtn.style.display = 'inline';
            }
        }, 1000);
    }

    function showError(msg) {
        const errorDiv = document.getElementById('errorMsg');
        errorDiv.innerText = msg;
        errorDiv.style.display = 'block';
        document.getElementById('doctorPass').value = '';
    }

    document.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            const isModalOpen = document.getElementById('otpModal').style.display === 'flex';
            if (isModalOpen) {
                verifyOTP();
            } else {
                doctorLogin();
            }
        }
    });

    async function resendLogic() {
        const resendBtn = document.getElementById('resendBtn');
        resendBtn.innerText = "SENDING...";
        resendBtn.style.opacity = "0.5";
        resendBtn.style.pointerEvents = "none";
        await doctorLogin(); 
        resendBtn.innerText = "RESEND CODE";
        resendBtn.style.opacity = "1";
        resendBtn.style.pointerEvents = "auto";
    }

    async function doctorLogin() {
        const email = document.getElementById('doctorId').value;
        const password = document.getElementById('doctorPass').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const loginBtn = document.getElementById('loginBtn');

        if(!email || !password){ showError("Required fields empty."); return; }

        loginBtn.innerText = "Verifying...";
        loginBtn.disabled = true;

        try {
            const res = await fetch('/doctor/login-step-1', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ email, password })
            });

            const data = await res.json();
            
            if(data.success) { 
                startTimer(); 
            } else { 
                showError(data.message || "Invalid Credentials"); 
                loginBtn.innerText = "Authenticate";
                loginBtn.disabled = false;
            }
        } catch(err) { 
            showError("Server Connection Failed."); 
            loginBtn.innerText = "Authenticate";
            loginBtn.disabled = false;
        }
    }

    async function verifyOTP(){
        const otpInput = document.getElementById('otp');
        const verifyBtn = document.getElementById('verifyBtn');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        if(otpInput.value.length !== 6){ alert("Security code must be 6 digits."); return; }

        verifyBtn.innerText = "Granting Access...";
        verifyBtn.disabled = true;

        try{
            const res = await fetch('/doctor/verify-otp', {
                method:'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body:JSON.stringify({otp: otpInput.value})
            });
            const data = await res.json();
            if(data.success){ 
                window.location.href = '{{ route("doctor.dashboard") }}';
            } else { 
                alert(data.message || "Invalid Security Code.");
                verifyBtn.innerText = "Verify & Proceed";
                verifyBtn.disabled = false;
                otpInput.value = '';
                otpInput.focus();
            }
        } catch(err) { 
            alert("Security Handshake Failed.");
            verifyBtn.innerText = "Verify & Proceed";
            verifyBtn.disabled = false;
        }
    }
</script>
</body>
</html>
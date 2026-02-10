<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Portal | Med AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
        
        body {
            color:white;
            background: #01040a; 
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            overflow:hidden;
            position: relative;
        }

        /* Cinematic Background Flares */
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
        .flare-1 { background: #00e0ff; top: -50px; left: -50px; }
        .flare-2 { background: #0066ff; bottom: -50px; right: -50px; animation-delay: -6s; }

        @keyframes drift {
            from { transform: translate(0, 0); }
            to { transform: translate(30px, 30px); }
        }

        .login-card {
            background: rgba(10, 20, 40, 0.7);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 224, 255, 0.2);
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
        h2 span { color: #00e0ff; }
        .subtitle { color: #556677; font-size: 11px; margin-bottom: 25px; text-transform: uppercase; letter-spacing: 2px; }
        
        .input-group { margin-bottom: 20px; text-align: left; }
        label { font-size: 10px; color: #00e0ff; margin-bottom: 6px; display: block; font-weight: 600; text-transform: uppercase; }
        
        input { 
            width: 100%; padding: 14px 18px; 
            background: rgba(255, 255, 255, 0.04); 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            border-radius: 12px; color: white; outline: none; transition: 0.3s; 
        }
        input:focus { border-color: #00e0ff; background: rgba(0, 224, 255, 0.02); }

        button { 
            width: 100%; padding: 15px; 
            background: linear-gradient(45deg, #00b8d4, #0056b3); 
            border: none; border-radius: 12px; color: #010814; 
            font-weight: 700; font-size: 14px; cursor: pointer; 
            text-transform: uppercase; letter-spacing: 1px;
            transition: 0.3s;
        }
        button:disabled { opacity: 0.6; cursor: not-allowed; }

        @keyframes subtle-pulse {
            0% { box-shadow: 0 0 0 0 rgba(0, 224, 255, 0.1); }
            50% { box-shadow: 0 0 0 10px rgba(0, 224, 255, 0); }
            100% { box-shadow: 0 0 0 0 rgba(0, 224, 255, 0); }
        }

        .modal { position: fixed; inset: 0; background: rgba(0, 0, 0, 0.9); backdrop-filter: blur(15px); display: none; justify-content: center; align-items: center; z-index: 1000; }
        .modal-box { background: #050a14; border: 1px solid rgba(0, 224, 255, 0.3); padding: 40px; border-radius: 28px; text-align: center; max-width: 380px; width: 90%; }
        .otp-input { text-align: center; font-size: 28px; letter-spacing: 12px; font-weight: 800; color: #00e0ff; margin: 20px 0; background: transparent; border: none; outline: none; }
        
        #resendContainer { margin-top: 20px; font-size: 12px; }
    </style>
</head>
<body>

<div class="flare flare-1"></div>
<div class="flare flare-2"></div>

<div class="login-card">
    <h2>Admin <span>Portal</span></h2>
    <p class="subtitle">Clinical Gateway</p>
    
    <div id="errorMsg"></div>
    
    <div class="input-group">
        <label>Provider Email ID</label>
        <input type="text" placeholder="Enter Email ID" id="adminId" autocomplete="email">
    </div>
    
    <div class="input-group">
        <label>Secure Password</label>
        <input type="password" placeholder="••••••••" id="adminPass">
    </div>
    
    <button id="loginBtn" onclick="adminLogin()">Verify Identity</button>
    <p style="margin-top: 25px; font-size: 10px; color: #334455; letter-spacing: 0.5px;">
        Authorized Access Only. System activity is monitored by 
        <a href="{{ url('/') }}" 
           style="color: #00e0ff; text-decoration: none; font-weight: 600; cursor: pointer; transition: 0.3s;" 
           onmouseover="this.style.textShadow='0 0 8px #00e0ff'" 
           onmouseout="this.style.textShadow='none'">
            MedAI
        </a> 
        authorization system.
    </p>
</div>

<div class="modal" id="otpModal">
    <div class="modal-box">
        <h3 style="color:#00e0ff">Security Verification</h3>
        <p style="font-size:13px;color:#8899aa;margin-top:10px;">Authorization code sent to your device.</p>
        
        <input type="text" id="otp" placeholder="000000" class="otp-input" maxlength="6" inputmode="numeric">
        
        <button id="verifyBtn" onclick="verifyOTP()">Complete Authentication</button>
        
        <div id="resendContainer">
            <p id="timerText" style="color: #445566;">Resend code in <span id="seconds" style="color: #00e0ff; font-weight: bold;">30</span>s</p>
            <span id="resendBtn" style="color: #00e0ff; cursor: pointer; display: none; font-weight: 600; text-transform: uppercase;" onclick="resendLogic()">Resend OTP</span>
        </div>

        <p style="margin-top:20px;font-size:11px;color:#445566;cursor:pointer;" onclick="location.reload()">Cancel</p>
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
        
        // Auto-focus OTP input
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
        document.getElementById('adminId').value = '';
        document.getElementById('adminPass').value = '';
    }

    // Support "Enter" key for both login and OTP verification
    document.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            const isModalOpen = document.getElementById('otpModal').style.display === 'flex';
            if (isModalOpen) {
                verifyOTP();
            } else {
                adminLogin();
            }
        }
    });

    async function resendLogic() {
        const resendBtn = document.getElementById('resendBtn');
        resendBtn.innerText = "SENDING...";
        resendBtn.style.opacity = "0.5";
        resendBtn.style.pointerEvents = "none";

        await adminLogin(); 
        
        resendBtn.innerText = "RESEND OTP";
        resendBtn.style.opacity = "1";
        resendBtn.style.pointerEvents = "auto";
    }

    async function adminLogin() {
        const email = document.getElementById('adminId').value;
        const password = document.getElementById('adminPass').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const loginBtn = document.getElementById('loginBtn');

        if(!email || !password){ showError("Credentials missing."); return; }

        loginBtn.innerText = "Processing...";
        loginBtn.disabled = true;

        try {
            const res = await fetch('/admin/login-step-1', {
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
                showError(data.message || "Login Failed"); 
                loginBtn.innerText = "Verify Identity";
                loginBtn.disabled = false;
            }
        } catch(err) { 
            showError("Network Error."); 
            loginBtn.innerText = "Verify Identity";
            loginBtn.disabled = false;
        }
    }

    async function verifyOTP(){
        const otpInput = document.getElementById('otp');
        const verifyBtn = document.getElementById('verifyBtn');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        if(otpInput.value.length !== 6){ alert("OTP must be 6 digits."); return; }

        verifyBtn.innerText = "Authenticating...";
        verifyBtn.disabled = true;

        try{
            const res = await fetch('/admin/verify-otp', {
                method:'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body:JSON.stringify({otp: otpInput.value})
            });
            const data = await res.json();
            if(data.success){ 
                window.location.href = '{{ route("admin.dashboard") }}';
            } else { 
                alert(data.message || "Invalid OTP.");
                verifyBtn.innerText = "Complete Authentication";
                verifyBtn.disabled = false;
                otpInput.value = '';
                otpInput.focus();
            }
        } catch(err) { 
            alert("Verification Error.");
            verifyBtn.innerText = "Complete Authentication";
            verifyBtn.disabled = false;
        }
    }
</script>
</body>
</html>
@extends('layouts.app')
@section('title', 'Med AI | Future of Healthcare')
@section('extra_head')
    <style>
        /* Keep all your original dashboard CSS here */
        /* CSS STYLES */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            color: white;
            background: #020b18;
            overflow-x: hidden;
        }

        /* Animated Background */
        .background {
            position: fixed;
            inset: 0;
            background:
              radial-gradient(circle at 20% 20%, #00e0ff33, transparent),
              radial-gradient(circle at 80% 80%, #0059ff33, transparent);
            animation: moveBg 10s infinite alternate;
            z-index: -1;
        }

        @keyframes moveBg {
            from { filter: hue-rotate(0deg); }
            to { filter: hue-rotate(60deg); }
        }

        /* HEADER */
        header {
            display: flex;
            justify-content: space-between;
            padding: 25px 60px;
            align-items: center;
            position: sticky;
            top: 0;
            background: rgba(2, 11, 24, 0.8);
            backdrop-filter: blur(10px);
            z-index: 100;
        }

        .logo { font-weight: bold; font-size: 24px; }
        .logo span { color: #00e0ff; }

        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #cceeff;
            transition: 0.3s;
        }

        nav a:hover { color: #00e0ff; }

        .neon-btn {
            background: linear-gradient(45deg,#00e0ff,#0066ff);
            border: none;
            padding: 12px 26px;
            border-radius: 40px;
            color: black;
            font-weight: bold;
            box-shadow: 0 0 15px #00e0ff;
            cursor: pointer;
            transition: 0.3s;
        }

        .neon-btn:hover { transform: scale(1.05); box-shadow: 0 0 25px #00e0ff; }

        .ghost-btn {
            background: transparent;
            border: 1px solid #00e0ff;
            color: #00e0ff;
            padding: 12px 26px;
            border-radius: 40px;
            cursor: pointer;
            margin-left: 10px;
        }

        /* HERO */
        .hero {
            display: flex;
            padding: 100px 60px;
            align-items: center;
            justify-content: space-between;
            min-height: 80vh;
        }

        .hero-text h1 { font-size: 65px; line-height: 1.1; }
        .hero-text span { color: #00e0ff; }
        .hero-text p { margin: 20px 0; max-width: 500px; color: #cceeff; font-size: 18px; }

        .hero-visual { position: relative; }
        .hero-visual img {
            width: 380px;
            filter: drop-shadow(0 0 20px #00e0ff);
            animation: float 4s ease-in-out infinite;
        }

        .pulse {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 250px; height: 250px;
            border-radius: 50%;
            box-shadow: 0 0 80px #00e0ff;
            animation: pulse 2s infinite;
            z-index: -1;
        }

        @keyframes pulse {
            0% { opacity: .3; transform: translate(-50%, -50%) scale(1); }
            50% { opacity: .6; transform: translate(-50%, -50%) scale(1.1); }
            100% { opacity: .3; transform: translate(-50%, -50%) scale(1); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-30px); }
        }

        /* STATS (Converted from PHP) */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            padding: 60px;
            gap: 20px;
        }

        .stat-box {
            text-align: center;
            background: rgba(255,255,255,.06);
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(0, 224, 255, 0.1);
        }

        /* FEATURES */
        .features { padding: 80px 60px; text-align: center; }
        .features h2 { margin-bottom: 40px; font-size: 36px; }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .feature {
            background: rgba(255,255,255,.07);
            padding: 40px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            transition: .4s;
            opacity: 0;
            transform: translateY(30px);
        }

        .feature:hover {
            transform: translateY(-12px) !important;
            box-shadow: 0 0 25px #00e0ff;
            background: rgba(255,255,255,0.1);
        }

        .feature span { font-size: 40px; display: block; margin-bottom: 15px; }

        /* TIMELINE */
        .timeline { padding: 80px 60px; text-align: center; }
        .timeline-box {
            display: flex;
            justify-content: space-around;
            padding: 60px 0;
            flex-wrap: wrap;
            gap: 20px;
        }

        .timeline-box div {
            padding: 20px;
            border-bottom: 3px solid #00e0ff;
            font-weight: bold;
            position: relative;
        }

        /* INSIGHTS */
        .insights { padding: 80px 60px; text-align: center; }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            padding: 40px 0;
        }

        .card {
            padding: 40px;
            background: linear-gradient(135deg,#081d36,#020b18);
            border-radius: 20px;
            border-left: 4px solid #00e0ff;
            text-align: left;
            opacity: 0;
            transform: translateY(30px);
            transition: 0.6s ease-out;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 40px;
            background: #010814;
            border-top: 1px solid rgba(0, 224, 255, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero { flex-direction: column; text-align: center; padding: 60px 20px; }
            header { padding: 20px; flex-direction: column; gap: 15px; }
            .hero-text h1 { font-size: 40px; }
            .hero-visual img { width: 280px; }
        }
    </style>
@endsection

@section('content')

<div class="background"></div>

<header>
    <div class="logo">🧠 Med<span>AI</span></div>
    <nav>
        <a href="/">Home</a>
        <a href="{{ route('about.us') }}">About Us</a>
        <a href="#">Services</a>
        <a href="{{ route('research') }}">Research</a>
    </nav>
    <div>
        <button onclick="window.location.href='{{ route('patient.dashboard')}}'" class="neon-btn">Get Started</button>
    </div>
</header>

<section class="hero">
    <div class="hero-text">
        <h1>Reinventing<br><span>Healthcare</span> with AI</h1>
        <p>
            Intelligent diagnostics, predictive medicine, and AI-powered
            drug discovery for a healthier future.
        </p>
        <div class="hero-actions">
            <button class="neon-btn" onclick="window.location.href='{{ route('explore.platform') }}'">Explore Platform</button>
            <button onclick="window.startAssistant()" class="ghost-btn">On/Off Med AI Assistant</button>
        </div>
    </div>

    <div class="hero-visual">
        <img src="https://cdn-icons-png.flaticon.com/512/2103/2103633.png" alt="AI Brain">
        <div class="pulse"></div>
    </div>
</section>

<section class="stats">
    <div class='stat-box'><h2>95%</h2><p>Diagnosis Accuracy</p></div>
    <div class='stat-box'><h2>10M+</h2><p>Patient Records</p></div>
    <div class='stat-box'><h2>500+</h2><p>Hospitals Connected</p></div>
    <div class='stat-box'><h2>60%</h2><p>Faster Research</p></div>
</section>

<section class="features">
    <h2>AI Capabilities</h2>
    <div class="feature-grid">

        <div class="feature">
            <span>🧠</span>
            <h3>Clinical Decision Support</h3>
            <p>Assists doctors with diagnosis insights based on structured patient data.</p>
        </div>

        <div class="feature">
            <span>📈</span>
            <h3>Health Pattern Analysis</h3>
            <p>Identifies trends across vitals, symptoms, and medical history.</p>
        </div>

        <div class="feature">
            <span>⚠️</span>
            <h3>Disease Risk Prediction</h3>
            <p>Predicts potential conditions using longitudinal health records.</p>
        </div>

        <div class="feature">
            <span>💊</span>
            <h3>Prescription Safety Engine</h3>
            <p>Detects drug interactions, contraindications, and severe side effects.</p>
        </div>

        <div class="feature">
            <span>🛡️</span>
            <h3>Preventive Health Alerts</h3>
            <p>Warns patients and doctors before conditions escalate.</p>
        </div>

        <div class="feature">
            <span>🚑</span>
            <h3>Emergency Intelligence</h3>
            <p>Provides instant clinical context during emergency doctor calls.</p>
        </div>

    </div>
</section>

<section class="timeline">
    <h2>AI in Action</h2>
    <div class="timeline-box">
        <div>Data Collection</div>
        <div>AI Analysis</div>
        <div>Doctor Validation</div>
        <div>Patient Care</div>
    </div>
</section>

<section class="insights">
    <h2>Latest Research</h2>
    <div class="cards">
        <div class="card">AI detects cancer 3 years earlier than traditional methods.</div>
        <div class="card">Advanced ML models reduce ICU mortality rates by 24%.</div>
        <div class="card">AI-designed drug candidates reach clinical trials 2x faster.</div>
    </div>
</section>

<footer>
    © <span id="year"></span> Med AI | Designed for the Future
</footer>
@endsection

@section('scripts')
<script>
    // JS SCRIPTS
    const cards = document.querySelectorAll(".feature, .card");

    const revealOnScroll = () => {
        cards.forEach(card => {
            const top = card.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            if (top < windowHeight - 50) {
                card.style.opacity = 1;
                card.style.transform = "translateY(0)";
            }
        });
    };

    // Initial check
    window.addEventListener("scroll", revealOnScroll);
    window.addEventListener("load", revealOnScroll);

    // Set Current Year
    document.getElementById("year").textContent = new Date().getFullYear();
</script>
@endsection
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Experience | Med AI</title>
    <style>
        /* CSS STYLES - Inherited from Brand Identity */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            color: white;
            background: #020b18;
            overflow-x: hidden;
        }

        .background {
            position: fixed;
            inset: 0;
            background:
              radial-gradient(circle at 10% 10%, #00e0ff22, transparent),
              radial-gradient(circle at 90% 10%, #0066ff22, transparent);
            z-index: -1;
        }

        /* HEADER */
        header {
            display: flex;
            justify-content: space-between;
            padding: 20px 60px;
            align-items: center;
            background: rgba(2, 11, 24, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 224, 255, 0.1);
        }

        .logo { font-weight: bold; font-size: 22px; text-decoration: none; color: white;}
        .logo span { color: #00e0ff; }

        .back-link {
            color: #00e0ff;
            text-decoration: none;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* HERO SECTION */
        .patient-hero {
            padding: 80px 60px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 40px;
        }

        .hero-content h1 { font-size: 48px; line-height: 1.2; margin-bottom: 20px; }
        .hero-content h1 span { color: #00e0ff; }
        .hero-content p { color: #cceeff; font-size: 18px; margin-bottom: 30px; }

        /* MOCKUP UI ELEMENTS */
        .ui-preview {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 224, 255, 0.3);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }

        .timeline-item {
            border-left: 2px solid #00e0ff;
            padding-left: 20px;
            margin-bottom: 20px;
            position: relative;
        }

        .timeline-item::before {
            content: "";
            position: absolute;
            left: -7px;
            top: 0;
            width: 12px;
            height: 12px;
            background: #00e0ff;
            border-radius: 50%;
            box-shadow: 0 0 10px #00e0ff;
        }

        /* FEATURES GRID */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            padding: 60px;
        }

        .feature-card {
            background: rgba(255,255,255,0.03);
            padding: 30px;
            border-radius: 15px;
            border-top: 3px solid #00e0ff;
            transition: 0.3s;
        }

        .feature-card:hover {
            background: rgba(255,255,255,0.07);
            transform: translateY(-5px);
        }

        .icon { font-size: 30px; margin-bottom: 15px; display: block; }

        /* Vitals Tracker Mockup */
        .vitals-bar {
            height: 8px;
            background: #1a2a3a;
            border-radius: 4px;
            margin-top: 10px;
            overflow: hidden;
        }

        .vitals-fill {
            height: 100%;
            background: linear-gradient(90deg, #00e0ff, #0066ff);
            width: 75%;
        }

        .neon-btn {
            background: linear-gradient(45deg,#00e0ff,#0066ff);
            border: none;
            padding: 14px 30px;
            border-radius: 40px;
            color: black;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 0 15px rgba(0, 224, 255, 0.4);
        }

        @media (max-width: 900px) {
            .patient-hero { grid-template-columns: 1fr; padding: 40px 20px; }
            .features-grid { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="background"></div>

<header>
    <a href="{{ route('explore.platform') }}" class="back-link">← Back to Platform Overview</a>
    <a href="/" class="logo">🧠 Med<span>AI</span></a>
    <a href="{{ route('patient.dashboard')}}" class="neon-btn">Diagnose Now</a>
</header>

<main>
    <section class="patient-hero">
        <div class="hero-content">
            <h1>Your Health, <span>Digitally Empowered</span></h1>
            <p>No more paper files. No more forgotten symptoms. Med AI gives you a structured, AI-assisted view of your entire medical journey.</p>
            
            <div class="timeline-item">
                <strong>Today</strong>
                <p style="font-size: 14px; opacity: 0.7;">AI detected a 15% increase in resting heart rate. Suggesting a check-up.</p>
            </div>
            <div class="timeline-item">
                <strong>Oct 12, 2025</strong>
                <p style="font-size: 14px; opacity: 0.7;">General Consultation - Dr. Aris. Diagnosis: Seasonal Allergy.</p>
            </div>
        </div>

        <div class="ui-preview">
            <h3 style="margin-bottom: 20px; color: #00e0ff;">Vitals Tracker</h3>
            <div style="margin-bottom: 20px;">
                <div style="display:flex; justify-content:space-between;">
                    <span>Blood Pressure</span>
                    <span style="color:#00e0ff">120/80</span>
                </div>
                <div class="vitals-bar"><div class="vitals-fill" style="width: 70%;"></div></div>
            </div>
            <div style="margin-bottom: 20px;">
                <div style="display:flex; justify-content:space-between;">
                    <span>Oxygen Level</span>
                    <span style="color:#00e0ff">98%</span>
                </div>
                <div class="vitals-bar"><div class="vitals-fill" style="width: 98%;"></div></div>
            </div>
            <p style="font-size: 12px; color: #cceeff; background: rgba(0,224,255,0.1); padding: 10px; border-radius: 5px;">
                ✨ AI Insight: Your oxygen levels are optimal for your current altitude.
            </p>
        </div>
    </section>

    <section class="features-grid">
        <div class="feature-card">
            <span class="icon">📅</span>
            <h3>Smart Booking</h3>
            <p>Our system matches you with the right specialist based on your symptoms and history.</p>
        </div>

        <div class="feature-card">
            <span class="icon">🧬</span>
            <h3>Medical Timeline</h3>
            <p>A searchable, filterable history of every medicine, vaccine, and diagnosis you've ever had.</p>
        </div>

        <div class="feature-card">
            <span class="icon">🚨</span>
            <h3>Emergency Context</h3>
            <p>In an emergency call, the doctor instantly sees your allergies and current medications.</p>
        </div>

        <div class="feature-card">
            <span class="icon">📊</span>
            <h3>Risk Monitoring</h3>
            <p>AI scans your long-term data to predict potential health risks before they become symptoms.</p>
        </div>

        <div class="feature-card">
            <span class="icon">🔒</span>
            <h3>Secure Health Records</h3>
            <p>Your medical data is accessible only to you and authorized healthcare providers.</p>
        </div>

        <div class="feature-card">
            <span class="icon">🤖</span>
            <h3>AI Health Assistant</h3>
            <p>Get instant, personalized health guidance and reminders based on your records and lifestyle.</p>
        </div>

    </section>

    <section style="text-align:center; padding: 80px 20px;">
        <h2 style="font-size: 32px; margin-bottom: 20px;">Ready to take control?</h2>
        <p style="margin-bottom: 30px; opacity: 0.8;">Login to sync your records. Better data leads to better predictions. Authenticate now to begin your AI-assisted diagnostic scan.</p>
        <a href="{{ route('patient.login')}}" class="neon-btn">Log In to your Account</a>
    </section>
</main>

<footer>
    © 2026 Med AI | Patient Privacy & Data Security First
</footer>

</body>
</html>
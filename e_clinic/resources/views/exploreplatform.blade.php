<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Platform | Med AI</title>
    <style>
        /* CSS STYLES - Aligned with your Landing Page */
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

        /* Shared Animated Background */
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

        .logo { font-weight: bold; font-size: 24px; text-decoration: none; color: white;}
        .logo span { color: #00e0ff; }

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
            text-decoration: none;
            display: inline-block;
        }

        /* EXPLORE HERO */
        .explore-hero {
            text-align: center;
            padding: 100px 20px 60px;
        }

        .explore-hero h1 { font-size: 55px; margin-bottom: 15px; }
        .explore-hero h1 span { color: #00e0ff; }
        .explore-hero p { color: #cceeff; font-size: 18px; max-width: 700px; margin: 0 auto 40px; }

        /* HOW IT WORKS (Timeline Style) */
        .workflow { padding: 60px; text-align: center; }
        .flow-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 40px;
        }

        .flow-step {
            background: rgba(255,255,255,0.05);
            padding: 30px;
            border-radius: 15px;
            width: 250px;
            border: 1px solid rgba(0, 224, 255, 0.2);
            position: relative;
        }

        .flow-step::after {
            content: "→";
            position: absolute;
            right: -15px;
            top: 50%;
            color: #00e0ff;
            font-size: 24px;
        }
        .flow-step:last-child::after { content: ""; }

        /* ROLE EXPLORER */
        .roles { padding: 80px 60px; }
        .role-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .role-card {
            background: linear-gradient(135deg, rgba(8, 29, 54, 0.8), rgba(2, 11, 24, 0.9));
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(0, 224, 255, 0.1);
            transition: 0.4s;
            opacity: 0;
            transform: translateY(30px);
        }

        .role-card:hover {
            border-color: #00e0ff;
            box-shadow: 0 0 20px rgba(0, 224, 255, 0.2);
        }

        .role-card h3 { font-size: 28px; margin-bottom: 15px; color: #00e0ff; }
        .role-card ul { text-align: left; list-style: none; margin-bottom: 25px; }
        .role-card ul li { margin: 10px 0; color: #cceeff; }
        .role-card ul li::before { content: "▹ "; color: #00e0ff; }

        /* PRINCIPLES SECTION */
        .principles {
            padding: 80px 60px;
            background: rgba(0, 224, 255, 0.03);
            text-align: center;
        }

        .principle-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .principle-item {
            padding: 20px;
            border-left: 2px solid #00e0ff;
            text-align: left;
            background: rgba(255,255,255,0.02);
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 40px;
            background: #010814;
            border-top: 1px solid rgba(0, 224, 255, 0.1);
        }

        .ghost-btn {
            background: transparent;
            border: 1px solid #00e0ff;
            color: #00e0ff;
            padding: 10px 20px;
            border-radius: 40px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }
        .ghost-btn:hover { background: rgba(0, 224, 255, 0.1); }

        @media (max-width: 768px) {
            .flow-step::after { content: "↓"; right: 50%; top: auto; bottom: -20px; }
            .explore-hero h1 { font-size: 35px; }
        }
    </style>
</head>
<body>

<div class="background"></div>

<header>
    <a href="/" class="logo">🧠 Med<span>AI</span></a>
    <div>
        <a href="{{ route('patient.dashboard') }}" class="neon-btn">Patient Dashboard</a>
    </div>
</header>

<main>
    <section class="explore-hero">
        <h1>Explore the <span>Platform</span></h1>
        <p>Discover how our unified healthcare ecosystem utilizes structured data and assistive AI to bridge the gap between patients and providers.</p>
        <div class="flow-container">
            <div class="flow-step">
                <h4>1. Structured Data</h4>
                <p style="font-size: 0.9em; opacity: 0.7;">Vitals & Symptoms</p>
            </div>
            <div class="flow-step">
                <h4>2. AI Intelligence</h4>
                <p style="font-size: 0.9em; opacity: 0.7;">Risk & Analysis</p>
            </div>
            <div class="flow-step">
                <h4>3. Doctor Guidance</h4>
                <p style="font-size: 0.9em; opacity: 0.7;">Verified Consults</p>
            </div>
            <div class="flow-step">
                <h4>4. Healthy Future</h4>
                <p style="font-size: 0.9em; opacity: 0.7;">Continuous Care</p>
            </div>
        </div>
    </section>

    <section class="roles">
        <h2 style="text-align: center; font-size: 36px;">Choose Your <span>Perspective</span></h2>
        <div class="role-grid">
            
            <div class="role-card">
                <h3>Patient</h3>
                <ul>
                    <li>Track vitals & symptoms in real-time</li>
                    <li>Access a lifetime medical timeline</li>
                    <li>Receive AI-powered health alerts</li>
                    <li>Instant emergency doctor access</li>
                </ul>
                <a href="{{ route('explore.patient.view') }}" class="ghost-btn">Explore Patient View</a>
            </div>

            <div class="role-card">
                <h3>Doctor</h3>
                <ul>
                    <li>View deep-dive patient longitudinal data</li>
                    <li>Structured consultation templates</li>
                    <li>AI prescription safety screening</li>
                    <li>Specialization-filtered health history</li>
                </ul>
                <a href="{{ route('explore.doctor.workflow') }}" class="ghost-btn">Explore Doctor Workspace</a>
            </div>

            <div class="role-card">
                <h3>Administrator</h3>
                <ul>
                    <li>Manage hospital-wide departments</li>
                    <li>Monitor system-wide AI thresholds</li>
                    <li>Audit clinical decision logs</li>
                    <li>User role & access management</li>
                </ul>
                <a href="{{ route('explore.admin.controls') }}" class="ghost-btn">Explore Admin Controls</a>
            </div>

        </div>
    </section>

    <section class="principles">
        <h2>The <span>Med AI</span> Philosophy</h2>
        <div class="principle-grid">
            <div class="principle-item">
                <strong>Structured Only</strong>
                <p>We eliminate PDFs. Every data point is searchable and actionable.</p>
            </div>
            <div class="principle-item">
                <strong>Assistive AI</strong>
                <p>AI suggests; Doctors decide. We prioritize clinical safety over automation.</p>
            </div>
            <div class="principle-item">
                <strong>Zero Data Silos</strong>
                <p>Your history moves with you, instantly accessible to your care team.</p>
            </div>
            <div class="principle-item">
                <strong>Audit Ready</strong>
                <p>Every decision and AI insight is logged for full accountability.</p>
            </div>
        </div>
    </section>
</main>

<footer>
    © <span id="year"></span> Med AI | Pioneering Structured Healthcare
</footer>

<script>
    const cards = document.querySelectorAll(".role-card");

    const revealOnScroll = () => {
        cards.forEach(card => {
            const top = card.getBoundingClientRect().top;
            if (top < window.innerHeight - 50) {
                card.style.opacity = 1;
                card.style.transform = "translateY(0)";
            }
        });
    };

    window.addEventListener("scroll", revealOnScroll);
    window.addEventListener("load", revealOnScroll);
    document.getElementById("year").textContent = new Date().getFullYear();
</script>

</body>
</html>
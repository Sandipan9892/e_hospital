<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Workspace | Med AI</title>
    <style>
        /* INHERITED STYLES */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Poppins", sans-serif; }
        body { color: white; background: #010814; overflow-x: hidden; }
        
        .background {
            position: fixed;
            inset: 0;
            background: 
                radial-gradient(circle at 80% 20%, #0066ff15, transparent),
                radial-gradient(circle at 20% 80%, #00e0ff15, transparent);
            z-index: -1;
        }

        /* HEADER */
        header {
            display: flex;
            justify-content: space-between;
            padding: 20px 60px;
            align-items: center;
            background: rgba(1, 8, 20, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 224, 255, 0.2);
        }
        .logo { font-weight: bold; font-size: 22px; text-decoration: none; color: white;}
        .logo span { color: #00e0ff; }
        .back-link { color: #00e0ff; text-decoration: none; font-size: 14px; }

        /* HERO SECTION */
        .doctor-hero {
            padding: 80px 60px;
            display: flex;
            align-items: center;
            gap: 50px;
        }
        .hero-text { flex: 1; }
        .hero-text h1 { font-size: 42px; margin-bottom: 20px; }
        .hero-text h1 span { color: #00e0ff; }
        .hero-text p { color: #cceeff; line-height: 1.6; margin-bottom: 25px; font-size: 18px; }

        /* WORKSPACE MOCKUP */
        .workspace-preview {
            flex: 1.2;
            background: #081d36;
            border-radius: 12px;
            border: 1px solid #00e0ff;
            padding: 20px;
            box-shadow: 0 0 40px rgba(0, 224, 255, 0.1);
        }

        .interface-header {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .data-strip {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        .data-chip {
            background: rgba(0, 224, 255, 0.1);
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 12px;
            color: #00e0ff;
            border: 1px solid rgba(0, 224, 255, 0.3);
        }

        .ai-assist-box {
            background: rgba(0, 224, 255, 0.05);
            border-left: 4px solid #00e0ff;
            padding: 15px;
            margin: 15px 0;
        }

        /* CLINICAL CAPABILITIES */
        .caps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            padding: 60px;
        }

        .cap-card {
            background: rgba(255,255,255,0.03);
            padding: 30px;
            border-radius: 15px;
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.05);
        }
        .cap-card:hover {
            border-color: #00e0ff;
            background: rgba(0, 224, 255, 0.02);
        }
        .cap-card h3 { color: #00e0ff; margin-bottom: 10px; }

        .neon-btn {
            background: linear-gradient(45deg,#00e0ff,#0066ff);
            border: none;
            padding: 12px 28px;
            border-radius: 4px;
            color: black;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        @media (max-width: 900px) {
            .doctor-hero { flex-direction: column; padding: 40px 20px; }
            header { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="background"></div>

<header>
    <a href="{{ route('explore.platform') }}" class="back-link">← Platform Overview</a>
    <a href="/" class="logo">🧠 Med<span>AI</span></a>
    <a href="{{ route('doctor.login') }}" class="neon-btn">Doctor Portal</a>
</header>

<main>
    <section class="doctor-hero">
        <div class="hero-text">
            <h1>The <span>Clinical</span> Command Center</h1>
            <p>Empowering physicians with structured longitudinal data and AI-assisted diagnostics. Focus more on the patient, and less on the paperwork.</p>
            <div class="data-strip">
                <span class="data-chip">ICD-11 Integrated</span>
                <span class="data-chip">SNOMED-CT Mapping</span>
                <span class="data-chip">Real-time Analytics</span>
            </div>
        </div>

        <div class="workspace-preview">
            <div class="interface-header">
                <span>Patient: <strong>John Doe</strong> (ID: 4421)</span>
                <span style="color: #00e0ff;">● Live Session</span>
            </div>
            <p style="font-size: 13px; opacity: 0.7;">Current Vitals: 118/76 mmHg | 72 BPM | 98% SpO2</p>
            
            <div class="ai-assist-box">
                <h4 style="font-size: 14px; margin-bottom: 5px;">✨ AI Assist: Diagnostic Probability</h4>
                <p style="font-size: 13px; color: #cceeff;">Based on longitudinal history and current symptoms:</p>
                <div style="margin-top: 10px; font-size: 12px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom: 5px;">
                        <span>Type 2 Diabetes Risk</span>
                        <span style="color: #ff4444;">High (84%)</span>
                    </div>
                    <div style="height: 4px; background: #1a2a3a; border-radius: 2px;">
                        <div style="width: 84%; height: 100%; background: #ff4444;"></div>
                    </div>
                </div>
            </div>

            <div style="background: rgba(255,255,255,0.05); padding: 10px; border-radius: 4px; font-size: 13px;">
                <strong>Consultation Note:</strong>
                <p style="opacity: 0.6; font-style: italic;">Patient reports recurring fatigue and increased thirst over 3 weeks...</p>
            </div>
        </div>
    </section>

    <section class="caps-grid">
        <div class="cap-card">
            <h3>Longitudinal Analysis</h3>
            <p>Instantly view a patient's health trends over years, not just days. AI identifies patterns in vitals that the human eye might miss.</p>
        </div>
        <div class="cap-card">
            <h3>Prescription Safety</h3>
            <p>Automatic cross-referencing of new prescriptions against the patient's entire drug history to prevent adverse interactions.</p>
        </div>
        <div class="cap-card">
            <h3>Structured Consultations</h3>
            <p>Say goodbye to free-text mess. Our structured input ensures data is actionable, searchable, and research-ready.</p>
        </div>
        <div class="cap-card">
            <h3>Emergency Intelligence</h3>
            <p>Immediate access to critical data (Blood Group, Allergies, Recent Meds) during emergency calls via the doctor-on-call module.</p>
        </div>
    </section>

    <section style="text-align: center; padding: 60px 20px; background: rgba(0, 224, 255, 0.03);">
        <h2>Clinical Decision Support, Not Replacement.</h2>
        <p style="max-width: 600px; margin: 20px auto; opacity: 0.8;">Our AI provides the data and the probabilities; the doctor provides the expertise and the final decision. Every AI insight is citeable and auditable.</p>
        <button class="neon-btn">Request Clinical Demo</button>
    </section>
</main>

<footer>
    © 2026 Med AI | Built by Doctors, For Doctors.
</footer>

</body>
</html>
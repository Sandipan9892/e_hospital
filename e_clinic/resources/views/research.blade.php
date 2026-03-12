<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Research & Methodology | Med AI</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Poppins", sans-serif; }
        body { color: white; background: #010814; overflow-x: hidden; }
        
        .background {
            position: fixed; inset: 0;
            background: radial-gradient(circle at 50% 50%, #0066ff10, transparent), #010814;
            z-index: -1;
        }

        header {
            display: flex; justify-content: space-between; padding: 15px 60px;
            align-items: center; background: rgba(1, 8, 20, 0.9);
            backdrop-filter: blur(10px); border-bottom: 1px solid rgba(0, 224, 255, 0.2);
            position: sticky; top: 0; z-index: 1000;
        }
        .logo { font-weight: bold; font-size: 22px; text-decoration: none; color: white; }
        .logo span { color: #00e0ff; }
        .nav-links a { color: #cceeff; text-decoration: none; margin-left: 25px; font-size: 14px; }

        /* RESEARCH HERO */
        .research-hero {
            padding: 100px 60px 60px;
            text-align: center;
        }
        .research-hero h1 { font-size: 48px; margin-bottom: 20px; }
        .research-hero h1 span { color: #00e0ff; }
        .research-hero p { max-width: 800px; margin: 0 auto; color: #8899aa; font-size: 18px; }

        /* RESEARCH SECTIONS */
        .content-container { max-width: 1000px; margin: 0 auto; padding: 40px 20px; }

        .paper-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(0, 224, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 40px;
            transition: 0.3s;
        }
        .paper-card:hover {
            border-color: #00e0ff;
            background: rgba(0, 224, 255, 0.04);
            transform: translateY(-5px);
        }

        .paper-meta { color: #00e0ff; font-size: 12px; font-weight: bold; text-transform: uppercase; margin-bottom: 15px; display: block; }
        .paper-card h2 { font-size: 28px; margin-bottom: 20px; color: #fff; }
        .paper-card p { color: #cceeff; line-height: 1.8; margin-bottom: 25px; }

        /* TECHNICAL SPECS (GRID) */
        .tech-specs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
        }
        .spec-item {
            background: rgba(0, 224, 255, 0.05);
            padding: 20px;
            border-radius: 12px;
            border-left: 3px solid #00e0ff;
        }
        .spec-item h4 { font-size: 14px; margin-bottom: 5px; color: #00e0ff; }
        .spec-item p { font-size: 13px; color: #8899aa; margin: 0; }

        /* LATEX STYLE MATH */
        .math-block {
            background: #000;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            font-family: "Courier New", monospace;
            color: #00ff88;
            margin: 20px 0;
        }

        footer { text-align: center; padding: 60px; border-top: 1px solid rgba(0, 224, 255, 0.1); color: #445566; }

        @media (max-width: 768px) {
            .tech-specs { grid-template-columns: 1fr; }
            .research-hero h1 { font-size: 32px; }
        }
    </style>
</head>
<body>

<div class="background"></div>

<header>
    <a href="/" class="logo">🧠 Med<span>AI</span></a>
    <nav class="nav-links">
        <a href="{{ route('explore.platform') }}">Platform</a>
        <a href="{{ route('about.us') }}">About Us</a>
        <a href="{{ route('research') }}" style="color:#00e0ff;">Research</a>
        <a href="{{ route('contacts') }}">Contact</a>
    </nav>
</header>

<main class="content-container">
    <section class="research-hero">
        <h1>Research & <span>Methodology</span></h1>
        <p>A technical deep-dive into the algorithms, data standards, and security protocols that power the Med AI ecosystem.</p>
    </section>

    <div class="paper-card">
        <span class="paper-meta">Paper MED-01: Structured Informatics</span>
        <h2>Enforcing ICD-11 & SNOMED-CT Standards</h2>
        <p>Most electronic health records (EHR) fail due to "unstructured data decay." Our research focuses on a rule-based engine that maps clinical entries to global standards at the point of capture, ensuring $100\%$ searchability and interoperability.</p>
        
        

        <div class="tech-specs">
            <div class="spec-item">
                <h4>ICD-11 Integration</h4>
                <p>WHO standard codes for diagnostic precision and global billing alignment.</p>
            </div>
            <div class="spec-item">
                <h4>SNOMED-CT Mapping</h4>
                <p>Comprehensive clinical terminology for symptoms and procedures.</p>
            </div>
        </div>
    </div>

    <div class="paper-card">
        <span class="paper-meta">Paper MED-02: AI Ethics & CDS</span>
        <h2>Optimizing Clinical Decision Support (CDS)</h2>
        <p>To prevent "Alert Fatigue" in doctors, we researched the optimal confidence threshold for AI notifications. Our findings suggest that an $85\%$ threshold maximizes risk detection while minimizing non-critical interruptions.</p>
        
        

        <div class="math-block">
            F1 Score = 2 * (Precision * Recall) / (Precision + Recall)
        </div>
    </div>

    <div class="paper-card">
        <span class="paper-meta">Paper MED-03: Security & Privacy</span>
        <h2>Patient-Managed Shared-Key Exchange</h2>
        <p>We analyze a decentralized access model where the patient acts as the gatekeeper. By utilizing a zero-knowledge shared-key protocol, medical records remain encrypted until a specific "Clinical Key" is generated by the patient for the provider.</p>
        
        

        <div class="tech-specs">
            <div class="spec-item">
                <h4>Zero-Knowledge Protocol</h4>
                <p>System administrators cannot view raw patient data; only the key-holder can decrypt.</p>
            </div>
            <div class="spec-item">
                <h4>AES-256 Encryption</h4>
                <p>Military-grade data protection for all longitudinal health records at rest.</p>
            </div>
        </div>
    </div>

</main>

<footer>
    © 2026 Med AI | Final Year Project Submission | Academic Research Track
</footer>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Med AI</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Poppins", sans-serif; }
        body { color: white; background: #010814; overflow-x: hidden; }
        
        .background {
            position: fixed; inset: 0;
            background: radial-gradient(circle at 50% 50%, #0066ff10, transparent), #010814;
            z-index: -1;
        }

        /* HEADER */
        header {
            display: flex; justify-content: space-between; padding: 15px 60px;
            align-items: center; background: rgba(1, 8, 20, 0.9);
            backdrop-filter: blur(10px); border-bottom: 1px solid rgba(0, 224, 255, 0.2);
            position: sticky; top: 0; z-index: 1000;
        }
        .logo { font-weight: bold; font-size: 22px; text-decoration: none; color: white; }
        .logo span { color: #00e0ff; }
        
        .nav-links a { color: #cceeff; text-decoration: none; margin-left: 25px; font-size: 14px; transition: 0.3s; }
        .nav-links a:hover { color: #00e0ff; }

        /* HERO SECTION */
        .about-hero {
            padding: 100px 60px;
            text-align: center;
            background: linear-gradient(to bottom, rgba(0, 224, 255, 0.05), transparent);
        }
        .about-hero h1 { font-size: 50px; margin-bottom: 20px; }
        .about-hero h1 span { color: #00e0ff; }
        .about-hero p { max-width: 800px; margin: 0 auto; font-size: 18px; color: #cceeff; line-height: 1.6; }

        /* MISSION SECTION */
        .mission-grid {
            display: grid; grid-template-columns: 1fr 1fr;
            padding: 80px 60px; align-items: center; gap: 60px;
        }
        .mission-text h2 { font-size: 32px; color: #00e0ff; margin-bottom: 20px; }
        .mission-text p { font-size: 16px; color: #cceeff; margin-bottom: 20px; line-height: 1.8; }

        /* CORE VALUES */
        .values-section { padding: 80px 60px; background: rgba(255,255,255,0.02); text-align: center; }
        .values-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px; margin-top: 50px;
        }
        .value-card {
            padding: 40px 30px; background: #051124; border: 1px solid #1e2d44;
            border-radius: 20px; transition: 0.3s;
        }
        .value-card:hover { border-color: #00e0ff; transform: translateY(-10px); box-shadow: 0 10px 30px rgba(0, 224, 255, 0.1); }
        .value-card h3 { color: #00e0ff; margin-bottom: 15px; }

        /* CREATOR TEAM SECTION */
        .team-section { padding: 80px 60px; text-align: center; }
        .team-grid {
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 30px; 
            margin-top: 50px;
            justify-items: center;
        }
        .member-card { width: 100%; max-width: 220px; }
        .member-card img { width: 120px; height: 120px; border-radius: 50%; border: 2px solid #00e0ff; margin-bottom: 15px; filter: grayscale(100%); transition: 0.3s; }
        .member-card:hover img { filter: grayscale(0%); box-shadow: 0 0 20px #00e0ff; }
        .member-card h4 { font-size: 18px; margin-bottom: 5px; }
        .member-card p { font-size: 14px; color: #8899aa; }

        footer { text-align: center; padding: 40px; border-top: 1px solid rgba(0, 224, 255, 0.1); background: #010814; }

        @media (max-width: 768px) {
            .mission-grid { grid-template-columns: 1fr; text-align: center; padding: 40px 20px; }
            .about-hero h1 { font-size: 36px; }
        }
    </style>
</head>
<body>

<div class="background"></div>

<header>
    <a href="/" class="logo">🧠 Med<span>AI</span></a>
    <nav class="nav-links">
        <a href="{{ route('explore.platform') }}">Platform</a>
        <a href="{{ route('about.us') }}" style="color:#00e0ff;">About</a>
        <a href="{{ route('research') }}">Research</a>
        <a href="{{ route('contacts') }}">Contact</a>
    </nav>
</header>

<main>
    <section class="about-hero">
        <h1>Coding the Future of <span>Human Health</span></h1>
        <p>A unified healthcare ecosystem designed to solve the world's most fragmented data problem: Unstructured Medical Records.</p>
    </section>

    <section class="mission-grid">
        <div class="mission-text">
            <h2>Our Mission</h2>
            <p>Every year, millions of clinical insights are lost in paper files and unsearchable PDFs. This lack of structure leads to medical errors, delayed diagnoses, and inefficient care.</p>
            <p><strong>Med AI</strong> was created to bridge this gap. By enforcing <strong>ICD-11</strong> and <strong>SNOMED-CT</strong> standards at the point of care, we turn medical history into a mathematical roadmap for health.</p>
        </div>
        <div style="background: rgba(0, 224, 255, 0.05); border: 1px solid #00e0ff; border-radius: 20px; padding: 40px; text-align: center;">
            <div style="font-size: 60px; color: #00e0ff; font-weight: bold;">100%</div>
            <p style="color: #cceeff; text-transform: uppercase; letter-spacing: 2px;">Structured Data Goal</p>
        </div>
    </section>

    <section class="values-section">
        <h2>Core Principles</h2>
        <div class="values-grid">
            <div class="value-card">
                <h3>Interoperability</h3>
                <p>Medical data should move as freely as the patients it serves, regardless of the hospital system.</p>
            </div>
            <div class="value-card">
                <h3>Clinical Safety</h3>
                <p>AI is our passenger, not our driver. Every system we build prioritizes the doctor's final authority.</p>
            </div>
            <div class="value-card">
                <h3>Privacy by Design</h3>
                <p>Records are locked to your account; doctors can only view your history when you explicitly share your clinical access key.</p>
            </div>
        </div>
    </section>

    <section class="team-section">
        <h2>The <span>Creator</span> Team</h2>
        <div class="team-grid">
            
            <div class="member-card">
                <img src="https://cdn-icons-png.flaticon.com/512/4825/4825038.png" alt="Male Developer">
                <h4>[Name 1]</h4>
                <p>Lead Developer</p>
            </div>
            
            <div class="member-card">
                <img src="https://cdn-icons-png.flaticon.com/512/1154/1154444.png" alt="Female Designer with Glasses">
                <h4>Devlina Saha</h4>
                <p>UI/UX Designer</p>
            </div>
            
            <div class="member-card">
                <img src="https://cdn-icons-png.flaticon.com/512/4825/4825015.png" alt="Male AI Engineer with Glasses">
                <h4>[Name 3]</h4>
                <p>AI Architecture</p>
            </div>
            
            <div class="member-card">
                <img src="https://cdn-icons-png.flaticon.com/512/1154/1154481.png" alt="Female Backend Engineer">
                <h4>[Name 4]</h4>
                <p>Backend Engineer</p>
            </div>
            
            <div class="member-card">
                <img src="https://cdn-icons-png.flaticon.com/512/4825/4825044.png" alt="Male Data Analyst">
                <h4>[Name 5]</h4>
                <p>Data Analyst</p>
            </div>

        </div>
    </section>
</main>

<footer>
    <p>© 2026 Med AI | Engineered with Care by the Creator Team</p>
</footer>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Team | Med AI</title>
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

        /* HUB CONTAINER & CENTERING */
        .hub-container {
            max-width: 1100px;
            margin: 60px auto;
            padding: 0 20px;
            display: flex;
            flex-direction: column;
            align-items: center; /* Centers children horizontally */
        }

        .hub-header { margin-bottom: 50px; text-align: center; }
        .hub-header h1 { font-size: 42px; margin-bottom: 10px; }
        .hub-header h1 span { color: #00e0ff; }
        .hub-header p { color: #8899aa; font-size: 18px; }

        /* CENTERED GRID LOGIC */
        .contact-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center; /* Centers the cards in the row */
            gap: 30px;
            width: 100%;
        }

        .contact-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(0, 224, 255, 0.1);
            border-radius: 20px;
            padding: 30px;
            text-align: left;
            transition: 0.3s;
            width: 320px; /* Fixed width for consistent centering */
        }
        
        .contact-card:hover {
            border-color: #00e0ff;
            transform: translateY(-8px);
            background: rgba(0, 224, 255, 0.05);
            box-shadow: 0 10px 30px rgba(0, 224, 255, 0.1);
        }

        .card-top { display: flex; align-items: center; gap: 15px; margin-bottom: 25px; }
        .card-top img { 
            width: 65px; height: 65px; 
            border-radius: 50%; 
            border: 2px solid #00e0ff;
            background: #020b18;
        }
        
        .info h4 { font-size: 18px; color: #fff; }
        .info p { font-size: 13px; color: #00e0ff; font-weight: 500; }

        .contact-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .action-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            text-decoration: none;
            color: #cceeff;
            font-size: 13px;
            transition: 0.2s;
            border: 1px solid transparent;
        }
        .action-btn:hover { background: rgba(0, 224, 255, 0.1); border-color: rgba(0, 224, 255, 0.3); color: #fff; }
        .action-btn span { color: #00e0ff; font-size: 10px; text-transform: uppercase; font-weight: bold; }

        .copy-btn { cursor: pointer; }

        footer { text-align: center; padding: 60px; margin-top: 40px; border-top: 1px solid rgba(0, 224, 255, 0.1); color: #445566; }

        @media (max-width: 700px) {
            .contact-card { width: 100%; }
            header { padding: 15px 30px; }
        }
    </style>
</head>
<body>

<div class="background"></div>

<header>
    <a href="/" class="logo">🧠 Med<span>AI</span></a>
    <div style="font-size: 13px; color: #8899aa;">Project Creator Hub</div>
</header>

<main class="hub-container">
    <div class="hub-header">
        <h1>Contact the <span>Team</span></h1>
        <p>Connect with the engineers and designers behind the Med AI platform.</p>
    </div>

    <div class="contact-grid">
        <div class="contact-card">
            <div class="card-top">
                <img src="https://cdn-icons-png.flaticon.com/512/4825/4825038.png" alt="Lead Dev">
                <div class="info">
                    <h4>[Name 1]</h4>
                    <p>Lead Developer</p>
                </div>
            </div>
            <div class="contact-actions">
                <a href="mailto:name1@medai.com" class="action-btn">Email Me <span>Direct</span></a>
                <div class="action-btn copy-btn" onclick="copyEmail('name1@medai.com')">name1@medai.com <span>Copy</span></div>
            </div>
        </div>

        <div class="contact-card">
            <div class="card-top">
                <img src="https://cdn-icons-png.flaticon.com/512/1154/1154444.png" alt="UI Designer">
                <div class="info">
                    <h4>Devlina Saha</h4>
                    <p>UI/UX Designer</p>
                </div>
            </div>
            <div class="contact-actions">
                <a href="mailto:devlina@gmail.com" class="action-btn">Email Me <span>Direct</span></a>
                <div class="action-btn copy-btn" onclick="copyEmail('devlina@gmail.com')">devlina@gmail.com <span>Copy</span></div>
            </div>
        </div>

        <div class="contact-card">
            <div class="card-top">
                <img src="https://cdn-icons-png.flaticon.com/512/4825/4825015.png" alt="AI Engineer">
                <div class="info">
                    <h4>[Name 3]</h4>
                    <p>AI Architecture</p>
                </div>
            </div>
            <div class="contact-actions">
                <a href="mailto:name3@medai.com" class="action-btn">Email Me <span>Direct</span></a>
                <div class="action-btn copy-btn" onclick="copyEmail('name3@medai.com')">name3@medai.com <span>Copy</span></div>
            </div>
        </div>

        <div class="contact-card">
            <div class="card-top">
                <img src="https://cdn-icons-png.flaticon.com/512/1154/1154481.png" alt="Backend">
                <div class="info">
                    <h4>[Name 4]</h4>
                    <p>Backend Engineer</p>
                </div>
            </div>
            <div class="contact-actions">
                <a href="mailto:name4@medai.com" class="action-btn">Email Me <span>Direct</span></a>
                <div class="action-btn copy-btn" onclick="copyEmail('name4@medai.com')">name4@medai.com <span>Copy</span></div>
            </div>
        </div>

        <div class="contact-card">
            <div class="card-top">
                <img src="https://cdn-icons-png.flaticon.com/512/4825/4825044.png" alt="Analyst">
                <div class="info">
                    <h4>[Name 5]</h4>
                    <p>Data Analyst</p>
                </div>
            </div>
            <div class="contact-actions">
                <a href="mailto:name5@medai.com" class="action-btn">Email Me <span>Direct</span></a>
                <div class="action-btn copy-btn" onclick="copyEmail('name5@medai.com')">name5@medai.com <span>Copy</span></div>
            </div>
        </div>
    </div>
</main>

<footer>
    © 2026 Med AI Creator Team | Precision Engineered
</footer>

<script>
    function copyEmail(email) {
        navigator.clipboard.writeText(email).then(() => {
            alert("Success! Email copied: " + email);
        });
    }
</script>

</body>
</html>
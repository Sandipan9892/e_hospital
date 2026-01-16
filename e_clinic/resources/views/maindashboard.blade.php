<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Hospital | Your Health, Our Priority</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-teal: #00a884;
            --secondary-dark: #2c3e50;
            --light-bg: #f4f7f6;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--white);
            color: #333;
            line-height: 1.6;
        }

        /* Header & Nav */
        header {
            background: var(--white);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-teal);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 20px;
        }

        nav a {
            text-decoration: none;
            color: var(--secondary-dark);
            font-weight: 500;
            transition: 0.3s;
        }

        nav a:hover {
            color: var(--primary-teal);
        }

        .login-btn {
            background: var(--primary-teal);
            color: white;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(255,255,255,0.8), rgba(255,255,255,0.8)), 
                        url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&q=80&w=1453') center/cover;
            height: 500px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 20px;
        }

        .hero h1 {
            font-size: 3rem;
            color: var(--secondary-dark);
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            max-width: 600px;
        }

        .hero-btns {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-primary {
            background: var(--primary-teal);
            color: white;
        }

        .btn-outline {
            border: 2px solid var(--primary-teal);
            color: var(--primary-teal);
        }

        /* Services Grid */
        .services {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            padding: 80px 10%;
            background: var(--light-bg);
            margin-top: -50px;
        }

        .service-card {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .service-card:hover {
            transform: translateY(-10px);
        }

        .service-card i {
            font-size: 3rem;
            color: var(--primary-teal);
            margin-bottom: 20px;
        }

        /* Footer */
        footer {
            background: var(--secondary-dark);
            color: white;
            padding: 50px 10% 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
        }

        .footer-col h4 {
            margin-bottom: 20px;
            border-left: 3px solid var(--primary-teal);
            padding-left: 10px;
        }

        .footer-col p, .footer-col li {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-bottom: 10px;
            list-style: none;
        }

        @media (max-width: 768px) {
            nav { display: none; }
            .hero h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <i class="fas fa-hand-holding-medical"></i> e-Hospital
        </div>
        <nav>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Doctors</a></li>
                <li><a href="#">Appointments</a></li>
                <li><a href="#">Pharmacy</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </nav>
        <a href="#" class="login-btn">Login / Signup</a>
    </header>

    <section class="hero">
        <h1>Your Health, Our Priority</h1>
        <p>Connecting you to quality healthcare anytime and anywhere. Professional medical advice at your fingertips.</p>
        <div class="hero-btns">
            <a href="#" class="btn btn-primary">Book an Appointment</a>
            <a href="#" class="btn btn-outline">Virtual Consultation</a>
        </div>
    </section>

    <section class="services">
        <div class="service-card">
            <i class="fas fa-user-md"></i>
            <h3>Find a Doctor</h3>
            <p>Search for specialists across various medical fields.</p>
        </div>
        <div class="service-card">
            <i class="fas fa-calendar-check"></i>
            <h3>Manage Appointments</h3>
            <p>Easy scheduling and management of your visits.</p>
        </div>
        <div class="service-card">
            <i class="fas fa-pills"></i>
            <h3>Online Pharmacy</h3>
            <p>Get your prescriptions delivered to your doorstep.</p>
        </div>
    </section>

    <footer>
        <div class="footer-col">
            <h4>About e-Hospital</h4>
            <p>Providing world-class digital healthcare solutions for a healthier tomorrow.</p>
        </div>
        <div class="footer-col">
            <h4>Quick Links</h4>
            <li>Privacy Policy</li>
            <li>Terms of Service</li>
            <li>FAQ</li>
        </div>
        <div class="footer-col">
            <h4>Contact Us</h4>
            <p><i class="fas fa-phone"></i> +1 234 567 890</p>
            <p><i class="fas fa-envelope"></i> support@ehospital.com</p>
        </div>
    </footer >

</body>
</html>
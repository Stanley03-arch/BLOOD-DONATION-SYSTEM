<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn about White Crescent Blood Donation System, connecting donors and recipients to save lives.">
    <title>About Us - White Crescent Blood Donation System</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #D00000; /* Bright red */
            --secondary: #FFFFFF; /* White */
            --accent: #F5F5F5; /* Light gray */
            --dark: #333333; /* Dark gray */
            --highlight: #FF6200; /* Soft orange */
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            color: var(--dark);
            background: var(--secondary);
            line-height: 1.7;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        body.high-contrast {
            background: var(--dark);
            color: var(--secondary);
        }

        h1, h2, h3 {
            font-weight: 700;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Loader */
        .loader {
            position: fixed;
            inset: 0;
            background: var(--dark);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }

        .loader.hidden {
            opacity: 0;
            pointer-events: none;
        }

        .loader::before {
            content: '';
            width: 30px;
            height: 30px;
            border: 3px solid var(--primary);
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        /* Header */
        header {
            background: var(--secondary);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            min-height: 60px;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
            flex-wrap: wrap;
            overflow: visible;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo img {
            height: 36px;
            transition: transform 0.3s ease;
        }

        .logo:hover img {
            transform: scale(1.1);
        }

        .logo h1 {
            font-size: clamp(1.5rem, 2.2vw, 1.7rem);
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 0.8rem;
            align-items: center;
            flex-wrap: wrap;
            flex: 1;
            justify-content: flex-end;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 400;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .nav-links a.active {
            color: var(--primary);
            font-weight: 700;
        }

        .nav-links a:hover {
            color: var(--highlight);
        }

        .btn {
            padding: 0.4rem 1rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-login {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .btn-login:hover {
            background: var(--primary);
            color: var(--secondary);
        }

        .btn-register, .btn-logout {
            background: var(--primary);
            color: var(--secondary);
        }

        .btn-register:hover, .btn-logout:hover {
            background: var(--highlight);
        }

        /* Hero Section */
        .hero {
            min-height: 50vh;
            max-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            padding: 2rem 0;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113.64,28.06,1200,56.86V0Z" fill="%23FFFFFF"/></svg>');
            background-size: cover;
        }

        .hero-content {
            max-width: 700px;
            padding: 1.5rem;
        }

        .hero-content h1 {
            font-size: clamp(2rem, 3.5vw, 3.2rem);
            color: var(--secondary);
            margin-bottom: 1rem;
            overflow: hidden;
            white-space: nowrap;
            border-right: 3px solid var(--highlight);
            animation: typing 2s steps(30, end) forwards, blink 0.75s step-end infinite;
        }

        .hero-content p {
            font-size: clamp(0.9rem, 1.4vw, 1rem);
            color: var(--secondary);
            opacity: 0;
            animation: fadeIn 0.5s ease-in 2s forwards;
        }

        .hero-content .btn {
            margin-top: 1rem;
            background: var(--primary);
            color: var(--secondary);
        }

        .hero-content .btn:hover {
            background: var(--highlight);
        }

        /* About Content */
        .about-content {
            padding: 3rem 0;
            background: var(--secondary);
        }

        .section-title {
            font-size: clamp(1.6rem, 2.5vw, 2rem);
            color: var(--dark);
            text-align: center;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            width: 50px;
            height: 2px;
            background: var(--primary);
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* Mission */
        .mission {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 2rem;
            opacity: 0;
        }

        .mission.animate {
            animation: fadeIn 0.5s ease-out forwards;
        }

        .mission i {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .mission p {
            font-size: 0.95rem;
            color: var(--dark);
        }

        /* Why Donate */
        .why-donate .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .card {
            background: var(--accent);
            border: 1px solid var(--primary);
            border-radius: 5px;
            padding: 1rem;
            text-align: center;
            transition: transform 0.3s ease;
            opacity: 0;
        }

        .card.animate {
            animation: fadeIn 0.5s ease-out forwards;
        }

        .card:hover {
            transform: scale(1.03);
        }

        .card i {
            font-size: 1.8rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .card h3 {
            font-size: 1.2rem;
            color: var(--dark);
            margin-bottom: 0.3rem;
        }

        .card p {
            font-size: 0.85rem;
            color: var(--dark);
        }

        /* How It Works */
        .how-it-works .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        /* Blood Types */
        .blood-types table {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            border-collapse: collapse;
            background: var(--secondary);
            border: 1px solid var(--primary);
            opacity: 0;
        }

        .blood-types table.animate {
            animation: fadeIn 0.5s ease-out forwards;
        }

        .blood-types th {
            background: var(--primary);
            color: var(--secondary);
            padding: 0.7rem;
            font-size: 0.9rem;
            font-weight: 700;
        }

        .blood-types td {
            padding: 0.7rem;
            border-bottom: 1px solid var(--accent);
            font-size: 0.85rem;
            color: var(--dark);
            text-align: center;
        }

        .blood-types tr:hover {
            background: var(--accent);
        }

        /* Guidelines */
        .guidelines .accordion {
            max-width: 700px;
            margin: 0 auto;
        }

        .accordion-item {
            margin-bottom: 0.5rem;
            opacity: 0;
        }

        .accordion-item.animate {
            animation: fadeIn 0.5s ease-out forwards;
        }

        .accordion-header {
            background: var(--primary);
            color: var(--secondary);
            padding: 0.8rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .accordion-header:hover {
            background: var(--highlight);
        }

        .accordion-header i {
            transition: transform 0.3s ease;
        }

        .accordion-header.active i {
            transform: rotate(180deg);
        }

        .accordion-content {
            display: none;
            background: var(--accent);
            padding: 1rem;
            border-radius: 0 0 5px 5px;
            border: 1px solid var(--primary);
        }

        .accordion-content.active {
            display: block;
        }

        .accordion-content ul {
            list-style: none;
        }

        .accordion-content li {
            font-size: 0.85rem;
            color: var(--dark);
            margin-bottom: 0.3rem;
            position: relative;
            padding-left: 1.2rem;
        }

        .accordion-content li::before {
            content: '\f111';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: var(--primary);
            position: absolute;
            left: 0;
            top: 0.3rem;
            font-size: 0.5rem;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: var(--secondary);
            padding: 2rem 0;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            max-width: 1000px;
            margin: 0 auto;
            padding-bottom: 1rem;
        }

        .footer-section h3 {
            font-size: 1.1rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .footer-section p, .footer-section a {
            color: var(--secondary);
            font-size: 0.8rem;
            text-decoration: none;
            margin-bottom: 0.3rem;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: var(--highlight);
        }

        .social-links {
            display: flex;
            gap: 0.5rem;
        }

        .social-links a {
            width: 30px;
            height: 30px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary);
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--highlight);
        }

        .newsletter-form {
            display: flex;
            gap: 0.5rem;
            max-width: 250px;
            flex-wrap: wrap;
        }

        .newsletter-form input {
            padding: 0.5rem 0.8rem;
            border-radius: 5px;
            border: 1px solid var(--primary);
            background: var(--secondary);
            color: var(--dark);
            font-size: 0.8rem;
            flex: 1;
            min-width: 120px;
        }

        .newsletter-form input::placeholder {
            color: var(--dark);
        }

        .newsletter-form .btn {
            background: var(--primary);
            color: var(--secondary);
            padding: 0.5rem 1rem;
        }

        .newsletter-form .btn:hover {
            background: var(--highlight);
        }

        .footer-bottom {
            text-align: center;
            padding: 1rem 0;
            font-size: 0.75rem;
            color: var(--secondary);
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Accessibility Widget */
        .accessibility-widget {
            position: fixed;
            bottom: 1rem;
            right: 1rem;
            z-index: 1000;
            background: var(--primary);
            color: var(--secondary);
            padding: 0.5rem 0.8rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.75rem;
            transition: all 0.3s ease;
        }

        .accessibility-widget:hover {
            background: var(--highlight);
        }

        .accessibility-options {
            display: none;
            position: absolute;
            bottom: 2rem;
            right: 0;
            background: var(--secondary);
            border-radius: 5px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            padding: 0.5rem;
            flex-direction: column;
            gap: 0.3rem;
        }

        .accessibility-options.active {
            display: flex;
        }

        .accessibility-options button {
            background: var(--primary);
            color: var(--secondary);
            border: none;
            padding: 0.3rem 0.7rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.7rem;
            transition: all 0.3s ease;
        }

        .accessibility-options button:hover {
            background: var(--highlight);
        }

        /* Animations */
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes typing {
            from { width: 0; }
            to { width: 100%; }
        }

        @keyframes blink {
            50% { border-color: transparent; }
        }

        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            .animate, .card, .blood-types table, .accordion-item, .hero-content h1 {
                animation: none;
                transition: none;
            }
            .hero-content h1 {
                width: 100%;
                border-right: none;
            }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .hero {
                min-height: 40vh;
                padding: 1.5rem 0;
            }

            .blood-types table {
                max-width: 100%;
                overflow-x: auto;
                display: block;
            }
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 0.5rem;
                padding: 0.5rem 0;
            }

            .nav-links {
                flex-direction: column;
                justify-content: center;
                gap: 0.5rem;
                width: 100%;
                text-align: center;
            }

            .nav-links li {
                width: 100%;
            }

            .btn {
                width: 100%;
                max-width: 200px;
            }

            .hero-content {
                padding: 1rem;
            }

            .about-content {
                padding: 2rem 0;
            }

            .why-donate .cards, .how-it-works .cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .btn {
                max-width: 100%;
            }

            .newsletter-form {
                flex-direction: column;
                max-width: 100%;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }

            .blood-types th, .blood-types td {
                padding: 0.5rem;
                font-size: 0.8rem;
            }

            .hero-content h1 {
                font-size: clamp(1.6rem, 3vw, 2rem);
            }

            .container {
                padding: 0 0.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="loader"></div>

    <div class="accessibility-widget" onclick="toggleAccessibilityOptions()">
        Accessibility
        <div class="accessibility-options">
            <button onclick="toggleHighContrast()">High Contrast</button>
            <button onclick="increaseFontSize()">Larger Font</button>
            <button onclick="toggleKeyboardFocus()">Keyboard Focus</button>
        </div>
    </div>

    <div class="container">
        <header>
            <nav>
                <div class="logo">
                    <img src="assets/images/logo.png" alt="White Crescent Logo" aria-label="White Crescent Logo">
                    <h1>White Crescent</h1>
                </div>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php" class="active">About</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="logout.php" class="btn btn-logout">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="btn btn-login">Login</a></li>
                        <li><a href="register.php" class="btn btn-register">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>

        <main class="about-page">
            <section class="hero">
                <div class="hero-content">
                    <h1>About White Crescent</h1>
                    <p>Connecting donors and recipients to save lives.</p>
                    <a href="register.php" class="btn" aria-label="Join as a donor">Join Now</a>
                </div>
            </section>

            <section class="about-content">
                <!-- Mission -->
                <article class="mission animate">
                    <h2 class="section-title">Our Mission</h2>
                    <i class="fas fa-heartbeat"></i>
                    <p>White Crescent is dedicated to ensuring a reliable blood supply, saving lives through trusted partnerships.</p>
                </article>

                <!-- Why Donate -->
                <article class="why-donate">
                    <h2 class="section-title">Why Donate Blood?</h2>
                    <div class="cards">
                        <div class="card" style="animation-delay: 0s;">
                            <i class="fas fa-heartbeat"></i>
                            <h3>Save Lives</h3>
                            <p>Each donation can save up to three lives.</p>
                        </div>
                        <div class="card" style="animation-delay: 0.2s;">
                            <i class="fas fa-clock"></i>
                            <h3>Quick Process</h3>
                            <p>Donating takes about an hour.</p>
                        </div>
                        <div class="card" style="animation-delay: 0.4s;">
                            <i class="fas fa-shield-alt"></i>
                            <h3>Safe & Secure</h3>
                            <p>Certified processes ensure your safety.</p>
                        </div>
                    </div>
                </article>

                <!-- How It Works -->
                <article class="how-it-works">
                    <h2 class="section-title">How It Works</h2>
                    <div class="cards">
                        <div class="card" style="animation-delay: 0s;">
                            <i class="fas fa-user-plus"></i>
                            <h3>Register</h3>
                            <p>Sign up as a donor or recipient.</p>
                        </div>
                        <div class="card" style="animation-delay: 0.2s;">
                            <i class="fas fa-hand-holding-heart"></i>
                            <h3>Donate/Request</h3>
                            <p>Schedule a donation or request blood.</p>
                        </div>
                        <div class="card" style="animation-delay: 0.4s;">
                            <i class="fas fa-link"></i>
                            <h3>Connect</h3>
                            <p>We match donors with recipients.</p>
                        </div>
                        <div class="card" style="animation-delay: 0.6s;">
                            <i class="fas fa-heart"></i>
                            <h3>Save Lives</h3>
                            <p>Your contribution transforms lives.</p>
                        </div>
                    </div>
                </article>

                <!-- Blood Types -->
                <article class="blood-types">
                    <h2 class="section-title">Blood Types</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Blood Type</th>
                                <th>Can Donate To</th>
                                <th>Can Receive From</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>A+</td>
                                <td>A+, AB+</td>
                                <td>A+, A-, O+, O-</td>
                            </tr>
                            <tr>
                                <td>A-</td>
                                <td>A+, A-, AB+, AB-</td>
                                <td>A-, O-</td>
                            </tr>
                            <tr>
                                <td>B+</td>
                                <td>B+, AB+</td>
                                <td>B+, B-, O+, O-</td>
                            </tr>
                            <tr>
                                <td>B-</td>
                                <td>B+, B-, AB+, AB-</td>
                                <td>B-, O-</td>
                            </tr>
                            <tr>
                                <td>AB+</td>
                                <td>AB+</td>
                                <td>All blood types</td>
                            </tr>
                            <tr>
                                <td>AB-</td>
                                <td>AB+, AB-</td>
                                <td>A-, B-, AB-, O-</td>
                            </tr>
                            <tr>
                                <td>O+</td>
                                <td>A+, B+, AB+, O+</td>
                                <td>O+, O-</td>
                            </tr>
                            <tr>
                                <td>O-</td>
                                <td>All blood types</td>
                                <td>O-</td>
                            </tr>
                        </tbody>
                    </table>
                </article>

                <!-- Guidelines -->
                <article class="guidelines">
                    <h2 class="section-title">Donation Guidelines</h2>
                    <div class="accordion">
                        <div class="accordion-item" style="animation-delay: 0s;">
                            <div class="accordion-header">
                                <h3>Before Donation</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="accordion-content">
                                <ul>
                                    <li>Get a good night's sleep</li>
                                    <li>Eat a healthy meal</li>
                                    <li>Stay hydrated</li>
                                    <li>Bring valid ID</li>
                                </ul>
                            </div>
                        </div>
                        <div class="accordion-item" style="animation-delay: 0.2s;">
                            <div class="accordion-header">
                                <h3>Eligibility</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="accordion-content">
                                <ul>
                                    <li>Age: 18-65 years</li>
                                    <li>Weight: At least 50kg</li>
                                    <li>Good general health</li>
                                    <li>No recent illnesses</li>
                                </ul>
                            </div>
                        </div>
                        <div class="accordion-item" style="animation-delay: 0.4s;">
                            <div class="accordion-header">
                                <h3>After Donation</h3>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="accordion-content">
                                <ul>
                                    <li>Rest for 10-15 minutes</li>
                                    <li>Stay hydrated</li>
                                    <li>Avoid strenuous activity</li>
                                    <li>Eat iron-rich foods</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </article>
            </section>
        </main>

        <footer>
            <div class="footer-content">
                <div class="footer-section">
                    <h3>White Crescent</h3>
                    <p>Saving lives through blood donation since 2018.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="about.php">About Us</a>
                    <a href="privacy.php">Privacy Policy</a>
                    <a href="terms.php">Terms of Service</a>
                    <a href="contact.php">Contact Us</a>
                </div>
                <div class="footer-section">
                    <h3>Newsletter</h3>
                    <form class="newsletter-form" onsubmit="return validateForm(event)">
                        <input type="email" placeholder="Your email" aria-label="Email for newsletter" required>
                        <button type="submit" class="btn">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025 White Crescent Blood Donation System. All rights reserved.</p>
            </div>
        </footer>
    </div>

    <script>
        // Loader
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.querySelector('.loader').classList.add('hidden');
            }, 500);
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', e => {
                e.preventDefault();
                document.querySelector(anchor.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Newsletter form validation
        function validateForm(event) {
            event.preventDefault();
            const email = document.querySelector('.newsletter-form input').value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('Please enter a valid email address.');
                return false;
            }
            alert('Subscribed successfully!');
            document.querySelector('.newsletter-form').reset();
            return true;
        }

        // Accessibility controls
        function toggleAccessibilityOptions() {
            document.querySelector('.accessibility-options').classList.toggle('active');
        }

        function toggleHighContrast() {
            document.body.classList.toggle('high-contrast');
        }

        function increaseFontSize() {
            document.body.style.fontSize = '1.05rem';
        }

        function toggleKeyboardFocus() {
            document.body.classList.toggle('keyboard-focus');
            if (document.body.classList.contains('keyboard-focus')) {
                document.querySelectorAll('a, button, input').forEach(el => {
                    el.style.outline = '2px solid var(--primary)';
                });
            } else {
                document.querySelectorAll('a, button, input').forEach(el => {
                    el.style.outline = 'none';
                });
            }
        }

        // Accordion toggle
        document.querySelectorAll('.accordion-header').forEach(header => {
            header.addEventListener('click', () => {
                const content = header.nextElementSibling;
                const isActive = content.classList.contains('active');
                document.querySelectorAll('.accordion-content').forEach(c => c.classList.remove('active'));
                document.querySelectorAll('.accordion-header').forEach(h => h.classList.remove('active'));
                if (!isActive) {
                    content.classList.add('active');
                    header.classList.add('active');
                }
            });
        });

        // Scroll-triggered animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.mission, .card, .blood-types table, .accordion-item').forEach(el => observer.observe(el));
    </script>
</body>
</html>
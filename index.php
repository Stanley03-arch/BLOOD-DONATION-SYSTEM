<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="White Crescent Blood Donation Network: Inspiring hope through trusted blood donation.">
    <title>White Crescent | Inspiring Hope with Every Drop</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #D00000; /* Crimson red */
            --primary-dark: #A00000; /* Darker red */
            --secondary: #E6FFF6; /* Soft mint */
            --secondary-dark: #C8E6DC;
            --neutral: #D9D9D9; /* Warm gray */
            --dark: #1C1C1C;
            --text: #2D2D2D;
            --text-light: #6B7280;
            --accent: #FF4040; /* Coral */
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            color: var(--text);
            background: linear-gradient(180deg, var(--secondary), var(--neutral));
            line-height: 1.8;
            overflow-x: hidden;
        }

        body.high-contrast {
            background: var(--dark);
            color: var(--neutral);
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }

        .container {
            max-width: 1500px;
            margin: 0 auto;
            padding: 0 2.5rem;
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
            width: 32px;
            height: 32px;
            border: 3px solid var(--accent);
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        /* Header Styles */
        header {
            background: rgba(230, 255, 246, 0.95);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
            backdrop-filter: blur(5px);
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo img {
            height: 45px;
            transition: transform 0.3s ease;
        }

        .logo:hover img {
            transform: scale(1.1);
        }

        .logo h1 {
            font-size: 1.6rem;
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text);
            font-weight: 500;
            font-size: 0.9rem;
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .btn {
            padding: 0.6rem 1.8rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
        }

        .btn-login {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .btn-login:hover {
            background: var(--primary);
            color: var(--secondary);
            box-shadow: 0 3px 8px rgba(208, 0, 0, 0.2);
        }

        .btn-register {
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: var(--secondary);
        }

        .btn-register:hover {
            background: linear-gradient(45deg, var(--primary-dark), var(--accent));
            box-shadow: 0 3px 8px rgba(208, 0, 0, 0.2);
        }

        /* Hero Section */
        .hero {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: linear-gradient(135deg, var(--primary), var(--secondary-dark));
            position: relative;
            color: var(--secondary);
            padding: 4rem 0;
        }

        .hero-content {
            position: relative;
            max-width: 900px;
            padding: 2rem;
            opacity: 0;
            animation: fadeIn 0.7s ease-in forwards;
        }

        .hero-content h1 {
            font-size: clamp(2.8rem, 5vw, 4rem);
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 3px rgba(0, 0, 0, 0.15);
        }

        .hero-content p {
            font-size: clamp(1.1rem, 1.8vw, 1.3rem);
            margin-bottom: 2.5rem;
            color: var(--secondary);
        }

        .cta-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: var(--secondary);
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, var(--primary-dark), var(--accent));
            box-shadow: 0 3px 8px rgba(208, 0, 0, 0.2);
            transform: scale(1.05);
        }

        .btn-secondary {
            background: var(--secondary-dark);
            color: var(--text);
        }

        .btn-secondary:hover {
            background: var(--secondary);
            box-shadow: 0 3px 8px rgba(200, 230, 220, 0.2);
            transform: scale(1.05);
        }

        /* Mission Section */
        .mission {
            padding: 6rem 0;
            background: var(--neutral);
            text-align: center;
        }

        .mission h2 {
            font-size: clamp(2.2rem, 4vw, 3rem);
            color: var(--dark);
            margin-bottom: 1.5rem;
        }

        .mission p {
            font-size: clamp(1rem, 1.6vw, 1.2rem);
            color: var(--text-light);
            max-width: 800px;
            margin: 0 auto;
        }

        /* Features Section */
        .features {
            padding: 6rem 0;
            background: var(--secondary);
        }

        .features h2 {
            font-size: clamp(2.2rem, 4vw, 3rem);
            text-align: center;
            color: var(--dark);
            margin-bottom: 1.5rem;
        }

        .features p.subtitle {
            font-size: clamp(1rem, 1.6vw, 1.2rem);
            color: var(--text-light);
            text-align: center;
            max-width: 700px;
            margin: 0 auto 4rem;
        }

        .feature-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.07);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .card i {
            font-size: 2.5rem;
            color: var(--accent);
            margin-bottom: 1.5rem;
        }

        .card h3 {
            font-size: 1.5rem;
            color: var(--dark);
            margin-bottom: 1rem;
        }

        .card p {
            font-size: 0.95rem;
            color: var(--text-light);
        }

        /* Stats Section */
        .stats {
            padding: 5rem 0;
            background: var(--primary);
            color: var(--secondary);
            text-align: center;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
        }

        .stat-item {
            padding: 2rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            transition: transform 0.3s ease;
        }

        .stat-item:hover {
            transform: scale(1.03);
        }

        .stat-number {
            font-size: clamp(2.2rem, 3.8vw, 2.8rem);
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .stat-label {
            font-size: clamp(0.95rem, 1.4vw, 1.1rem);
        }

        /* Partner Section */
        .partner {
            padding: 6rem 0;
            background: var(--neutral);
            text-align: center;
        }

        .partner h2 {
            font-size: clamp(2.2rem, 4vw, 3rem);
            color: var(--dark);
            margin-bottom: 1.5rem;
        }

        .partner p {
            font-size: clamp(1rem, 1.6vw, 1.2rem);
            color: var(--text-light);
            max-width: 800px;
            margin: 0 auto 2.5rem;
        }

        /* Footer Styles */
        footer {
            background: var(--dark);
            color: var(--neutral);
            padding: 3rem 0;
        }

        .footer-content {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: space-between;
            align-items: center;
        }

        .footer-section h3 {
            font-size: 1.2rem;
            margin-bottom: 0.8rem;
            color: var(--accent);
        }

        .footer-section p, .footer-section a {
            color: var(--neutral);
            opacity: 0.9;
            margin-bottom: 0.5rem;
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: var(--accent);
        }

        .social-links {
            display: flex;
            gap: 0.8rem;
        }

        .social-links a {
            width: 32px;
            height: 32px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary);
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--accent);
        }

        .newsletter-form {
            display: flex;
            gap: 0.5rem;
            max-width: 300px;
        }

        .newsletter-form input {
            padding: 0.6rem 1rem;
            border-radius: 25px;
            border: none;
            background: rgba(255, 255, 255, 0.2);
            color: var(--neutral);
            font-size: 0.85rem;
            flex: 1;
        }

        .newsletter-form input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .newsletter-form .btn {
            padding: 0.6rem 1rem;
            background: var(--primary);
            color: var(--secondary);
        }

        .newsletter-form .btn:hover {
            background: var(--primary-dark);
        }

        .footer-bottom {
            text-align: center;
            padding: 1rem 0;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Accessibility Widget */
        .accessibility-widget {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 1000;
            background: var(--primary);
            color: var(--secondary);
            padding: 0.5rem 0.8rem;
            border-radius: 25px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }

        .accessibility-widget:hover {
            background: var(--primary-dark);
        }

        .accessibility-options {
            display: none;
            position: absolute;
            bottom: 2.5rem;
            right: 0;
            background: var(--neutral);
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
            padding: 0.8rem;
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
            padding: 0.4rem 0.8rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.75rem;
            transition: all 0.3s ease;
        }

        .accessibility-options button:hover {
            background: var(--primary-dark);
        }

        /* Animations */
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-slide {
            opacity: 0;
            animation: fadeIn 0.5s ease-out forwards;
        }

        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            .animate-slide, .btn, .card, .hero-content {
                animation: none;
                transition: none;
            }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .hero {
                min-height: 75vh;
            }

            .hero-content h1 {
                font-size: clamp(2.5rem, 4.5vw, 3.5rem);
            }

            .feature-cards {
                grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            }
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 1rem;
                padding: 0.8rem 0;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 0.8rem;
            }

            .hero-content {
                padding: 1.5rem;
            }

            .hero-content h1 {
                font-size: clamp(2rem, 4vw, 3rem);
            }

            .mission, .features, .stats, .partner {
                padding: 4rem 0;
            }

            .footer-content {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .cta-buttons {
                flex-direction: column;
                align-items: center;
                gap: 1rem;
            }

            .btn {
                width: 100%;
                text-align: center;
            }

            .newsletter-form {
                flex-direction: column;
                max-width: 100%;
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
            <button onclick="resetAccessibility()">Reset</button>
        </div>
    </div>

    <header>
        <nav class="container">
            <div class="logo">
                <img src="assets/images/logo.png" alt="White Crescent Logo" aria-label="White Crescent Logo">
                <h1>White Crescent</h1>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="donate.php">Donate</a></li>
                <li><a href="request.php">Request</a></li>
                <li><a href="login.php" class="btn btn-login">Login</a></li>
                <li><a href="register.php" class="btn btn-register">Register</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-content">
                <h1>Transform Lives with Every Donation</h1>
                <p>Join White Crescent to create a ripple effect of hope and healing.</p>
                <div class="cta-buttons">
                    <a href="register.php" class="btn btn-primary" aria-label="Join as a donor">Join as a Donor</a>
                    <a href="about.php" class="btn btn-secondary" aria-label="Learn more about us">Learn More</a>
                </div>
            </div>
        </section>

        <section class="mission">
            <div class="container">
                <h2 class="animate-slide">Our Mission</h2>
                <p class="animate-slide">White Crescent is dedicated to bridging the gap between donors and recipients with innovative solutions and unwavering commitment.</p>
            </div>
        </section>

        <section class="features">
            <div class="container">
                <h2 class="animate-slide">Why Choose Us?</h2>
                <p class="subtitle animate-slide">A seamless, trusted platform for blood donation.</p>
                <div class="feature-cards">
                    <div class="card animate-slide">
                        <i class="fas fa-heartbeat"></i>
                        <h3>Global Impact</h3>
                        <p>Your donation fuels life-saving medical care worldwide.</p>
                    </div>
                    <div class="card animate-slide" style="animation-delay: 0.2s;">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Safety First</h3>
                        <p>Certified processes ensure a secure and reliable experience.</p>
                    </div>
                    <div class="card animate-slide" style="animation-delay: 0.4s;">
                        <i class="fas fa-bell"></i>
                        <h3>Instant Alerts</h3>
                        <p>Stay connected with urgent blood needs in your community.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="stats">
            <div class="container">
                <h2 class="animate-slide">Our Impact</h2>
                <div class="stats-container">
                    <div class="stat-item animate-slide">
                        <div class="stat-number">30,000+</div>
                        <div class="stat-label">Lives Saved</div>
                    </div>
                    <div class="stat-item animate-slide" style="animation-delay: 0.2s;">
                        <div class="stat-number">15,000+</div>
                        <div class="stat-label">Donors</div>
                    </div>
                    <div class="stat-item animate-slide" style="animation-delay: 0.4s;">
                        <div class="stat-number">300+</div>
                        <div class="stat-label">Hospitals</div>
                    </div>
                    <div class="stat-item animate-slide" style="animation-delay: 0.6s;">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Support</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="partner">
            <div class="container">
                <h2 class="animate-slide">Partner with Us</h2>
                <p class="animate-slide">Join our network of hospitals and organizations to amplify the impact of blood donation.</p>
                <a href="contact.php" class="btn btn-primary" aria-label="Contact us for partnerships">Contact Us</a>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-content">
            <div class="footer-section">
                <h3>White Crescent</h3>
                <p>Empowering communities through blood donation since 2018.</p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Explore</h3>
                <a href="about.php">About Us</a>
                <a href="donate.php">How to Donate</a>
                <a href="request.php">Request Blood</a>
                <a href="faq.php">FAQ</a>
                <a href="contact.php">Contact</a>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <p><i class="fas fa-map-marker-alt"></i> 123 Health St, Medical City</p>
                <p><i class="fas fa-phone"></i> +1 (234) 567-8900</p>
                <p><i class="fas fa-envelope"></i> support@whitecrescent.org</p>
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
            <p>© 2025 White Crescent Blood Donation Network. All rights reserved. | <a href="privacy.php" style="color: var(--accent);">Privacy Policy</a> | <a href="terms.php" style="color: var(--accent);">Terms of Service</a></p>
        </div>
    </footer>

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
            document.body.style.fontSize = '1.1rem';
        }

        function resetAccessibility() {
            document.body.classList.remove('high-contrast');
            document.body.style.fontSize = '';
        }

        // Scroll-triggered animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-slide');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.animate-slide').forEach(el => observer.observe(el));
    </script>
</body>
</html>
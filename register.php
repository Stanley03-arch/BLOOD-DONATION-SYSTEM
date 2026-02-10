<?php
session_start();
require_once 'config/database.php';
require_once 'config/email_handler.php';

if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = filter_input(INPUT_POST, 'role', FILTER_SANITIZE_STRING);
    $blood_type = filter_input(INPUT_POST, 'blood_type', FILTER_SANITIZE_STRING);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $age = filter_input(INPUT_POST, 'age', FILTER_SANITIZE_NUMBER_INT);
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_STRING);
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING);
    $city = filter_input(INPUT_POST, 'city', FILTER_SANITIZE_STRING);
    $state = filter_input(INPUT_POST, 'state', FILTER_SANITIZE_STRING);
    $zip_code = filter_input(INPUT_POST, 'zip_code', FILTER_SANITIZE_STRING);
    $medical_conditions = filter_input(INPUT_POST, 'medical_conditions', FILTER_SANITIZE_STRING);
    $medications = filter_input(INPUT_POST, 'medications', FILTER_SANITIZE_STRING);
    $emergency_contact = filter_input(INPUT_POST, 'emergency_contact', FILTER_SANITIZE_STRING);
    $emergency_phone = filter_input(INPUT_POST, 'emergency_phone', FILTER_SANITIZE_STRING);
    $subscribe_newsletter = isset($_POST['subscribe_newsletter']) ? 1 : 0;

    // Validate inputs
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password) || 
        empty($role) || empty($blood_type) || empty($phone) || empty($age) || 
        empty($gender) || empty($address) || empty($city) || empty($state) || 
        empty($zip_code)) {
        $error = "All required fields must be filled out";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long";
    } elseif ($age < 18 || $age > 65) {
        $error = "Age must be between 18 and 65 years";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = "Email already registered";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user
            $stmt = $pdo->prepare("
                INSERT INTO users (
                    name, email, password, role, blood_type, phone, age, gender,
                    address, city, state, zip_code, medical_conditions, medications,
                    emergency_contact, emergency_phone
                ) VALUES (
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                )
            ");
            
            if ($stmt->execute([
                $name, $email, $hashed_password, $role, $blood_type, $phone,
                $age, $gender, $address, $city, $state, $zip_code,
                $medical_conditions, $medications, $emergency_contact, $emergency_phone
            ])) {
                $user_id = $pdo->lastInsertId();
                
                // Handle newsletter subscription
                if ($subscribe_newsletter) {
                    $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email) VALUES (?)");
                    $stmt->execute([$email]);
                }
                
                // Send welcome email
                $emailHandler = new EmailHandler();
                $emailHandler->sendWelcomeEmail($email, $name, $role);
                
                $success = "Registration successful! Please log in.";
                header("Location: login.php");
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Register for White Crescent Blood Donation System to join our mission of saving lives.">
    <title>Register - White Crescent Blood Donation System</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #D00000; /* Bright red */
            --secondary: #FFFFFF; /* White */
            --accent: #F5F5F5; /* Light gray */
            --dark: #333333; /* Dark gray */
            --highlight: #FF6200; /* Soft orange */
            --success: #28A745; /* Green for success */
            --error: #D00000; /* Red for errors */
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
            min-height: 40vh;
            max-height: 60vh;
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

        /* Form Section */
        .form-container {
            max-width: 600px;
            margin: 2rem auto;
            background: var(--secondary);
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            opacity: 0;
            animation: fadeIn 0.5s ease-out forwards;
        }

        .form-container h2 {
            font-size: clamp(1.6rem, 2.5vw, 2rem);
            color: var(--dark);
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .alert {
            padding: 0.8rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            text-align: center;
            font-size: 0.9rem;
            opacity: 0;
            animation: fadeIn 0.5s ease-out forwards;
        }

        .alert-danger {
            background: var(--error);
            color: var(--secondary);
        }

        .alert-success {
            background: var(--success);
            color: var(--secondary);
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            font-size: 0.9rem;
            color: var(--dark);
            margin-bottom: 0.3rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.6rem;
            border: 1px solid var(--primary);
            border-radius: 5px;
            font-size: 0.9rem;
            color: var(--dark);
            background: var(--accent);
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--highlight);
            box-shadow: 0 0 5px rgba(255, 98, 0, 0.3);
            outline: none;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-group small {
            font-size: 0.75rem;
            color: var(--dark);
            display: block;
            margin-top: 0.3rem;
        }

        .form-group select {
            appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12"><path fill="%23333333" d="M6 9l-4-4h8z"/></svg>');
            background-repeat: no-repeat;
            background-position: right 0.7rem center;
            background-size: 12px;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--secondary);
            padding: 0.6rem;
            border: none;
            border-radius: 5px;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.3s ease;
            width: 100%;
        }

        .btn-primary:hover {
            background: var(--highlight);
            transform: scale(1.03);
        }

        .form-container p {
            font-size: 0.9rem;
            color: var(--dark);
            text-align: center;
            margin-top: 1rem;
        }

        .form-container p a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
        }

        .form-container p a:hover {
            color: var(--highlight);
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

        .footer-section p,
        .footer-section a {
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
            .animate, .form-container, .alert, .hero-content h1 {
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
                min-height: 30vh;
                padding: 1.5rem 0;
            }

            .form-container {
                margin: 1.5rem auto;
                padding: 1.5rem;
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

            .form-container {
                padding: 1rem;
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

            .form-group input,
            .form-group select,
            .form-group textarea {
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
                    <li><a href="about.php">About</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="logout.php" class="btn btn-logout">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="btn btn-login">Login</a></li>
                        <li><a href="register.php" class="btn btn-register active">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>

        <main>
            <section class="hero">
                <div class="hero-content">
                    <h1>Join Our Mission</h1>
                    <p>Register to save lives with White Crescent.</p>
                </div>
            </section>

            <section class="form-container">
                <h2>Create an Account</h2>
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form action="register.php" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" required>
                        <small>Password must be at least 8 characters long</small>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password *</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>

                    <div class="form-group">
                        <label for="role">Register as *</label>
                        <select id="role" name="role" required>
                            <option value="">Select Role</option>
                            <option value="donor">Donor</option>
                            <option value="recipient">Recipient</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="blood_type">Blood Type *</label>
                        <select id="blood_type" name="blood_type" required>
                            <option value="">Select Blood Type</option>
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>

                    <div class="form-group">
                        <label for="age">Age *</label>
                        <input type="number" id="age" name="age" min="18" max="65" required>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="address">Address *</label>
                        <textarea id="address" name="address" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="city">City *</label>
                        <input type="text" id="city" name="city" required>
                    </div>

                    <div class="form-group">
                        <label for="state">State *</label>
                        <input type="text" id="state" name="state" required>
                    </div>

                    <div class="form-group">
                        <label for="zip_code">ZIP Code *</label>
                        <input type="text" id="zip_code" name="zip_code" required>
                    </div>

                    <div class="form-group">
                        <label for="medical_conditions">Medical Conditions</label>
                        <textarea id="medical_conditions" name="medical_conditions"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="medications">Current Medications</label>
                        <textarea id="medications" name="medications"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="emergency_contact">Emergency Contact Name</label>
                        <input type="text" id="emergency_contact" name="emergency_contact">
                    </div>

                    <div class="form-group">
                        <label for="emergency_phone">Emergency Contact Phone</label>
                        <input type="tel" id="emergency_phone" name="emergency_phone">
                    </div>

                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="subscribe_newsletter" value="1">
                            Subscribe to newsletter
                        </label>
                    </div>

                    <button type="submit" class="btn-primary">Register</button>
                </form>
                
                <p>Already have an account? <a href="login.php">Login here</a></p>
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
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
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
                document.querySelectorAll('a, button, input, select, textarea').forEach(el => {
                    el.style.outline = '2px solid var(--primary)';
                });
            } else {
                document.querySelectorAll('a, button, input, select, textarea').forEach(el => {
                    el.style.outline = 'none';
                });
            }
        }
    </script>
</body>
</html>
<?php
session_start();
require_once 'config/database.php';
require_once 'config/email_handler.php';

// Check if user is logged in and is a donor
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'donor') {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

// Get user's information
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Get user's donation history
$stmt = $pdo->prepare("
    SELECT d.*, 
           CASE 
               WHEN d.status = 'pending' THEN 'Scheduled'
               WHEN d.status = 'completed' THEN 'Completed'
               WHEN d.status = 'cancelled' THEN 'Cancelled'
           END as status_display
    FROM donations d 
    WHERE d.donor_id = ? 
    ORDER BY d.donation_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$donations = $stmt->fetchAll();

// Get available donation locations
$locations = [
    'Main Blood Bank Center - 123 Health Street',
    'City Hospital - 456 Medical Avenue',
    'Community Center - 789 Wellness Road',
    'Medical Plaza - 321 Care Boulevard',
    'Health Center - 654 Vitality Lane'
];

// Get blood requests matching user's blood type
$stmt = $pdo->prepare("
    SELECT br.*, u.name as recipient_name, u.phone as recipient_phone
    FROM blood_requests br
    JOIN users u ON br.recipient_id = u.id
    WHERE br.blood_type = ? 
    AND br.status = 'pending'
    AND br.pickup_date > NOW()
    ORDER BY br.pickup_date ASC
");
$stmt->execute([$user['blood_type']]);
$matching_requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Portal - White Crescent Blood Bank</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <nav>
                <div class="logo">
                    <img src="assets/images/logo.png" alt="White Crescent Logo">
                    <h1>White Crescent</h1>
                </div>
                <ul class="nav-links">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="donor.php" class="active">Donor Portal</a></li>
                    <li><a href="reports.php">Reports</a></li>
                    <li><a href="logout.php" class="btn-logout">Logout</a></li>
                </ul>
            </nav>
        </header>

        <main class="donor-portal">
            <div class="welcome-section">
                <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
                <p>Schedule your next donation and help save lives</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="donor-grid">
                <!-- Donor Information -->
                <div class="dashboard-card">
                    <h3>Your Information</h3>
                    <div class="info-list">
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                        <p><strong>Blood Type:</strong> <?php echo htmlspecialchars($user['blood_type']); ?></p>
                        <p><strong>Age:</strong> <?php echo htmlspecialchars($user['age']); ?> years</p>
                        <p><strong>Gender:</strong> <?php echo htmlspecialchars($user['gender']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                        <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
                    </div>
                </div>

                <!-- Schedule Donation -->
                <div class="dashboard-card">
                    <h3>Schedule a Donation</h3>
                    <form action="process_donation.php" method="POST" class="donation-form">
                        <div class="form-group">
                            <label for="donation_date">Preferred Donation Date and Time *</label>
                            <input type="datetime-local" id="donation_date" name="donation_date" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="location">Donation Location *</label>
                            <select id="location" name="location" required>
                                <option value="">Select Location</option>
                                <?php foreach($locations as $location): ?>
                                    <option value="<?php echo htmlspecialchars($location); ?>"><?php echo htmlspecialchars($location); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="medical_conditions">Current Medical Conditions</label>
                            <textarea id="medical_conditions" name="medical_conditions" rows="2"><?php echo htmlspecialchars($user['medical_conditions']); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="medications">Current Medications</label>
                            <textarea id="medications" name="medications" rows="2"><?php echo htmlspecialchars($user['medications']); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="last_donation">Last Donation Date</label>
                            <input type="date" id="last_donation" name="last_donation" value="<?php echo $user['last_donation_date']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="notes">Additional Notes</label>
                            <textarea id="notes" name="notes" rows="3"></textarea>
                        </div>
                        
                        <button type="submit" class="btn-primary">Schedule Donation</button>
                    </form>
                </div>

                <!-- Matching Blood Requests -->
                <div class="dashboard-card">
                    <h3>Urgent Blood Requests Matching Your Type</h3>
                    <?php if(count($matching_requests) > 0): ?>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Recipient</th>
                                        <th>Quantity</th>
                                        <th>Pickup Date</th>
                                        <th>Location</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($matching_requests as $request): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($request['recipient_name']); ?></td>
                                            <td><?php echo $request['quantity']; ?> units</td>
                                            <td><?php echo date('M d, Y H:i', strtotime($request['pickup_date'])); ?></td>
                                            <td><?php echo htmlspecialchars($request['pickup_location']); ?></td>
                                            <td>
                                                <a href="process_donation.php?match_request=<?php echo $request['id']; ?>" 
                                                   class="btn-small">Donate Now</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p>No urgent blood requests matching your blood type at the moment.</p>
                    <?php endif; ?>
                </div>

                <!-- Donation History -->
                <div class="dashboard-card">
                    <h3>Your Donation History</h3>
                    <?php if(count($donations) > 0): ?>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Location</th>
                                        <th>Status</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($donations as $donation): ?>
                                        <tr>
                                            <td><?php echo date('M d, Y H:i', strtotime($donation['donation_date'])); ?></td>
                                            <td><?php echo htmlspecialchars($donation['location']); ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo strtolower($donation['status']); ?>">
                                                    <?php echo $donation['status_display']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($donation['notes']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p>No donation history found.</p>
                    <?php endif; ?>
                </div>

                <!-- Donation Guidelines -->
                <div class="dashboard-card">
                    <h3>Donation Guidelines</h3>
                    <div class="guidelines-list">
                        <p><i class="fas fa-check-circle"></i> Be well-rested and hydrated</p>
                        <p><i class="fas fa-check-circle"></i> Eat a healthy meal before donating</p>
                        <p><i class="fas fa-check-circle"></i> Bring a valid ID</p>
                        <p><i class="fas fa-check-circle"></i> Wait at least 56 days between donations</p>
                        <p><i class="fas fa-check-circle"></i> Avoid strenuous activity after donation</p>
                        <p><i class="fas fa-check-circle"></i> Inform staff of any medications or health conditions</p>
                        <p><i class="fas fa-check-circle"></i> Stay for 15 minutes after donation for observation</p>
                    </div>
                </div>
            </div>
        </main>

        <footer>
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <p>Email: info@whitecrescent.com</p>
                    <p>Phone: (123) 456-7890</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="privacy.php">Privacy Policy</a></li>
                        <li><a href="terms.php">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 White Crescent Blood Bank. All rights reserved.</p>
            </div>
        </footer>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html> 
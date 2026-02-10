<?php
session_start();
require_once 'config/database.php';
require_once 'config/email_handler.php';

// Check if user is logged in and is a recipient
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'recipient') {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

// Get user's information
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Get user's blood requests
$stmt = $pdo->prepare("
    SELECT br.*, 
           CASE 
               WHEN br.status = 'pending' THEN 'Pending'
               WHEN br.status = 'approved' THEN 'Approved'
               WHEN br.status = 'completed' THEN 'Completed'
               WHEN br.status = 'cancelled' THEN 'Cancelled'
           END as status_display
    FROM blood_requests br 
    WHERE br.recipient_id = ? 
    ORDER BY br.request_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$requests = $stmt->fetchAll();

// Get blood inventory status
$stmt = $pdo->prepare("SELECT * FROM blood_inventory ORDER BY blood_type");
$stmt->execute();
$inventory = $stmt->fetchAll();

// Get available pickup locations
$locations = [
    'Main Blood Bank Center - 123 Health Street',
    'City Hospital - 456 Medical Avenue',
    'Community Center - 789 Wellness Road',
    'Medical Plaza - 321 Care Boulevard',
    'Health Center - 654 Vitality Lane'
];

// Get matching donors for user's blood type
$stmt = $pdo->prepare("
    SELECT u.*, d.donation_date, d.location
    FROM users u
    JOIN donations d ON u.id = d.donor_id
    WHERE u.blood_type = ?
    AND u.role = 'donor'
    AND d.status = 'pending'
    AND d.donation_date > NOW()
    ORDER BY d.donation_date ASC
");
$stmt->execute([$user['blood_type']]);
$matching_donors = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipient Portal - White Crescent Blood Bank</title>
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
                    <li><a href="recipient.php" class="active">Recipient Portal</a></li>
                    <li><a href="reports.php">Reports</a></li>
                    <li><a href="logout.php" class="btn-logout">Logout</a></li>
                </ul>
            </nav>
        </header>

        <main class="recipient-portal">
            <div class="welcome-section">
                <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
                <p>Request blood and track your requests</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="recipient-grid">
                <!-- Recipient Information -->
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

                <!-- Blood Request Form -->
                <div class="dashboard-card">
                    <h3>Request Blood</h3>
                    <form action="process_request.php" method="POST" class="request-form">
                        <div class="form-group">
                            <label for="blood_type">Blood Type Required *</label>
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
                            <label for="quantity">Quantity (units) *</label>
                            <input type="number" id="quantity" name="quantity" min="1" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="urgency_level">Urgency Level *</label>
                            <select id="urgency_level" name="urgency_level" required>
                                <option value="normal">Normal</option>
                                <option value="urgent">Urgent</option>
                                <option value="emergency">Emergency</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="pickup_date">Preferred Pickup Date and Time *</label>
                            <input type="datetime-local" id="pickup_date" name="pickup_date" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="pickup_location">Pickup Location *</label>
                            <select id="pickup_location" name="pickup_location" required>
                                <option value="">Select Location</option>
                                <?php foreach($locations as $location): ?>
                                    <option value="<?php echo htmlspecialchars($location); ?>"><?php echo htmlspecialchars($location); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="hospital_name">Hospital Name</label>
                            <input type="text" id="hospital_name" name="hospital_name">
                        </div>
                        
                        <div class="form-group">
                            <label for="doctor_name">Doctor's Name</label>
                            <input type="text" id="doctor_name" name="doctor_name">
                        </div>
                        
                        <div class="form-group">
                            <label for="doctor_contact">Doctor's Contact</label>
                            <input type="tel" id="doctor_contact" name="doctor_contact">
                        </div>
                        
                        <div class="form-group">
                            <label for="medical_conditions">Medical Conditions</label>
                            <textarea id="medical_conditions" name="medical_conditions" rows="2"><?php echo htmlspecialchars($user['medical_conditions']); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="medications">Current Medications</label>
                            <textarea id="medications" name="medications" rows="2"><?php echo htmlspecialchars($user['medications']); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="reason">Reason for Request *</label>
                            <textarea id="reason" name="reason" rows="3" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="request_notes">Additional Notes</label>
                            <textarea id="request_notes" name="request_notes" rows="3"></textarea>
                        </div>
                        
                        <button type="submit" class="btn-primary">Submit Request</button>
                    </form>
                </div>

                <!-- Available Donors -->
                <div class="dashboard-card">
                    <h3>Available Donors Matching Your Blood Type</h3>
                    <?php if(count($matching_donors) > 0): ?>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Donor Name</th>
                                        <th>Contact</th>
                                        <th>Donation Date</th>
                                        <th>Location</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($matching_donors as $donor): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($donor['name']); ?></td>
                                            <td><?php echo htmlspecialchars($donor['phone']); ?></td>
                                            <td><?php echo date('M d, Y H:i', strtotime($donor['donation_date'])); ?></td>
                                            <td><?php echo htmlspecialchars($donor['location']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p>No available donors matching your blood type at the moment.</p>
                    <?php endif; ?>
                </div>

                <!-- Request History -->
                <div class="dashboard-card">
                    <h3>Your Request History</h3>
                    <?php if(count($requests) > 0): ?>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Blood Type</th>
                                        <th>Quantity</th>
                                        <th>Pickup Date</th>
                                        <th>Location</th>
                                        <th>Status</th>
                                        <th>Reason</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($requests as $request): ?>
                                        <tr>
                                            <td><?php echo date('M d, Y H:i', strtotime($request['request_date'])); ?></td>
                                            <td><?php echo htmlspecialchars($request['blood_type']); ?></td>
                                            <td><?php echo $request['quantity']; ?> units</td>
                                            <td><?php echo date('M d, Y H:i', strtotime($request['pickup_date'])); ?></td>
                                            <td><?php echo htmlspecialchars($request['pickup_location']); ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo strtolower($request['status']); ?>">
                                                    <?php echo $request['status_display']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($request['reason']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p>No request history found.</p>
                    <?php endif; ?>
                </div>

                <!-- Blood Inventory Status -->
                <div class="dashboard-card">
                    <h3>Blood Inventory Status</h3>
                    <div class="inventory-grid">
                        <?php foreach($inventory as $item): ?>
                            <div class="inventory-item <?php echo $item['quantity'] < 5 ? 'low-stock' : ''; ?>">
                                <h4><?php echo htmlspecialchars($item['blood_type']); ?></h4>
                                <p><?php echo $item['quantity']; ?> units available</p>
                                <?php if($item['quantity'] < 5): ?>
                                    <span class="low-stock-warning">Low Stock</span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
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
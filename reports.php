<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

// Handle report submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'submit_report') {
    $report_type = filter_input(INPUT_POST, 'report_type', FILTER_SANITIZE_STRING);
    $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_STRING);
    $content = filter_input(INPUT_POST, 'content', FILTER_SANITIZE_STRING);
    
    if(empty($report_type) || empty($title) || empty($content)) {
        $error = "Please fill in all required fields";
    } else {
        $stmt = $pdo->prepare("INSERT INTO reports (user_id, report_type, title, content) VALUES (?, ?, ?, ?)");
        if($stmt->execute([$_SESSION['user_id'], $report_type, $title, $content])) {
            $success = "Report submitted successfully!";
        } else {
            $error = "Failed to submit report. Please try again.";
        }
    }
}

// Get user's reports
$stmt = $pdo->prepare("
    SELECT r.*, u.name as user_name 
    FROM reports r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.user_id = ? 
    ORDER BY r.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$reports = $stmt->fetchAll();

// Get user's information
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Get statistics based on user role
if($user['role'] === 'admin') {
    // Get total donations
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM donations");
    $stmt->execute();
    $total_donations = $stmt->fetch()['total'];

    // Get total requests
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM blood_requests");
    $stmt->execute();
    $total_requests = $stmt->fetch()['total'];

    // Get blood inventory summary
    $stmt = $pdo->prepare("SELECT blood_type, SUM(quantity) as total FROM blood_inventory GROUP BY blood_type");
    $stmt->execute();
    $inventory_summary = $stmt->fetchAll();
} else {
    // Get user's donations
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM donations WHERE donor_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $total_donations = $stmt->fetch()['total'];

    // Get user's requests
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM blood_requests WHERE recipient_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $total_requests = $stmt->fetch()['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - White Crescent Blood Donation System</title>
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
                    <?php if($user['role'] === 'donor'): ?>
                        <li><a href="donor.php">Donor Portal</a></li>
                    <?php endif; ?>
                    <?php if($user['role'] === 'recipient'): ?>
                        <li><a href="recipient.php">Recipient Portal</a></li>
                    <?php endif; ?>
                    <?php if($user['role'] === 'admin'): ?>
                        <li><a href="admin.php">Admin Panel</a></li>
                    <?php endif; ?>
                    <li><a href="reports.php" class="active">Reports</a></li>
                    <li><a href="logout.php" class="btn-logout">Logout</a></li>
                </ul>
            </nav>
        </header>

        <main class="reports-portal">
            <div class="welcome-section">
                <h1>Reports</h1>
                <p>Generate and view reports</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="reports-grid">
                <!-- Statistics Overview -->
                <div class="dashboard-card">
                    <h3>Statistics Overview</h3>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <h4>Total Donations</h4>
                            <p><?php echo $total_donations; ?></p>
                        </div>
                        <div class="stat-item">
                            <h4>Total Requests</h4>
                            <p><?php echo $total_requests; ?></p>
                        </div>
                        <?php if($user['role'] === 'admin'): ?>
                            <?php foreach($inventory_summary as $item): ?>
                                <div class="stat-item">
                                    <h4><?php echo htmlspecialchars($item['blood_type']); ?></h4>
                                    <p><?php echo $item['total']; ?> units</p>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Submit Report -->
                <div class="dashboard-card">
                    <h3>Submit a Report</h3>
                    <form action="reports.php" method="POST" class="report-form">
                        <input type="hidden" name="action" value="submit_report">
                        <div class="form-group">
                            <label for="report_type">Report Type</label>
                            <select id="report_type" name="report_type" required>
                                <option value="">Select Report Type</option>
                                <option value="donation">Donation Report</option>
                                <option value="request">Request Report</option>
                                <option value="inventory">Inventory Report</option>
                                <option value="system">System Report</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="title">Report Title</label>
                            <input type="text" id="title" name="title" required>
                        </div>
                        <div class="form-group">
                            <label for="content">Report Content</label>
                            <textarea id="content" name="content" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn-primary">Submit Report</button>
                    </form>
                </div>

                <!-- Report History -->
                <div class="dashboard-card">
                    <h3>Report History</h3>
                    <?php if(count($reports) > 0): ?>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Title</th>
                                        <th>Content</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($reports as $report): ?>
                                        <tr>
                                            <td><?php echo date('M d, Y H:i', strtotime($report['created_at'])); ?></td>
                                            <td><?php echo htmlspecialchars($report['report_type']); ?></td>
                                            <td><?php echo htmlspecialchars($report['title']); ?></td>
                                            <td><?php echo htmlspecialchars($report['content']); ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo strtolower($report['status'] ?? 'pending'); ?>">
                                                    <?php echo ucfirst($report['status'] ?? 'pending'); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p>No reports found.</p>
                    <?php endif; ?>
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
                <p>&copy; 2024 White Crescent Blood Donation System. All rights reserved.</p>
            </div>
        </footer>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html> 
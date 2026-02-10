<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

// Get user information
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get statistics based on user role
if($user_role === 'donor') {
    // Get donation history
    $stmt = $pdo->prepare("
        SELECT * FROM donations 
        WHERE donor_id = ? 
        ORDER BY donation_date DESC
    ");
    $stmt->execute([$user_id]);
    $donations = $stmt->fetchAll();

    // Get total donations
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as total_donations 
        FROM donations 
        WHERE donor_id = ? AND status = 'completed'
    ");
    $stmt->execute([$user_id]);
    $total_donations = $stmt->fetch()['total_donations'];

    // Get last donation date
    $stmt = $pdo->prepare("
        SELECT donation_date 
        FROM donations 
        WHERE donor_id = ? AND status = 'completed' 
        ORDER BY donation_date DESC 
        LIMIT 1
    ");
    $stmt->execute([$user_id]);
    $last_donation = $stmt->fetch();

} elseif($user_role === 'recipient') {
    // Get request history
    $stmt = $pdo->prepare("
        SELECT * FROM blood_requests 
        WHERE recipient_id = ? 
        ORDER BY request_date DESC
    ");
    $stmt->execute([$user_id]);
    $requests = $stmt->fetchAll();

    // Get total requests
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as total_requests 
        FROM blood_requests 
        WHERE recipient_id = ?
    ");
    $stmt->execute([$user_id]);
    $total_requests = $stmt->fetch()['total_requests'];

    // Get blood inventory
    $stmt = $pdo->prepare("SELECT * FROM blood_inventory");
    $stmt->execute();
    $inventory = $stmt->fetchAll();
}

// Get blood matches
$stmt = $pdo->prepare("
    SELECT bm.*, d.donation_date, d.location as donation_location,
           br.pickup_date, br.pickup_location, br.urgency_level,
           u1.name as donor_name, u2.name as recipient_name
    FROM blood_matches bm
    JOIN donations d ON bm.donation_id = d.id
    JOIN blood_requests br ON bm.request_id = br.id
    JOIN users u1 ON d.donor_id = u1.id
    JOIN users u2 ON br.recipient_id = u2.id
    WHERE (d.donor_id = ? OR br.recipient_id = ?)
    ORDER BY bm.match_date DESC
");
$stmt->execute([$user_id, $user_id]);
$matches = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - White Crescent Blood Donation System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #D00000;
            --secondary: #FFFFFF;
            --accent: #F5F5F5;
            --dark: #333333;
            --highlight: #FF6200;
            --success: #28A745;
            --warning: #FFC107;
            --danger: #DC3545;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: var(--accent);
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .dashboard-header {
            background: var(--primary);
            color: var(--secondary);
            padding: 2rem;
            margin-bottom: 2rem;
            border-radius: 10px;
        }

        .dashboard-header h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .dashboard-card {
            background: var(--secondary);
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .dashboard-card h2 {
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }

        .stat-item {
            text-align: center;
            padding: 1rem;
            background: var(--accent);
            border-radius: 5px;
        }

        .stat-item h3 {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .stat-item p {
            color: var(--dark);
            font-size: 0.9rem;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--accent);
        }

        th {
            background: var(--primary);
            color: var(--secondary);
        }

        tr:nth-child(even) {
            background: var(--accent);
        }

        .status-badge {
            padding: 0.3rem 0.6rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .status-pending {
            background: var(--warning);
            color: var(--dark);
        }

        .status-completed {
            background: var(--success);
            color: var(--secondary);
        }

        .status-cancelled {
            background: var(--danger);
            color: var(--secondary);
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background: var(--primary);
            color: var(--secondary);
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background: var(--highlight);
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .stat-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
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
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="donor.php">Donor Portal</a></li>
                    <li><a href="recipient.php">Recipient Portal</a></li>
                    <li><a href="reports.php">Reports</a></li>
                    <?php if($user['role'] === 'admin'): ?>
                        <li><a href="admin.php">Admin Panel</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php" class="btn-logout">Logout</a></li>
                </ul>
            </nav>
        </header>

        <main class="dashboard">
            <div class="dashboard-header">
                <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h1>
                <p>Here's your dashboard overview</p>
            </div>

            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h2>Profile Information</h2>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                    <p><strong>Blood Type:</strong> <?php echo htmlspecialchars($user['blood_type']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                    <a href="profile.php" class="btn">Edit Profile</a>
                </div>

                <?php if($user_role === 'donor'): ?>
                <div class="dashboard-card">
                    <h2>Donation Statistics</h2>
                    <div class="stat-grid">
                        <div class="stat-item">
                            <h3><?php echo $total_donations; ?></h3>
                            <p>Total Donations</p>
                        </div>
                        <div class="stat-item">
                            <h3><?php echo $last_donation ? date('M Y', strtotime($last_donation['donation_date'])) : 'N/A'; ?></h3>
                            <p>Last Donation</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($user_role === 'recipient'): ?>
                <div class="dashboard-card">
                    <h2>Request Statistics</h2>
                    <div class="stat-grid">
                        <div class="stat-item">
                            <h3><?php echo $total_requests; ?></h3>
                            <p>Total Requests</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <?php if($user_role === 'donor'): ?>
            <div class="dashboard-card">
                <h2>Donation History</h2>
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
                                <td><?php echo date('M d, Y', strtotime($donation['donation_date'])); ?></td>
                                <td><?php echo htmlspecialchars($donation['location']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($donation['status']); ?>">
                                        <?php echo ucfirst($donation['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($donation['donation_notes']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <?php if($user_role === 'recipient'): ?>
            <div class="dashboard-card">
                <h2>Request History</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Blood Type</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>Pickup Location</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($requests as $request): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($request['request_date'])); ?></td>
                                <td><?php echo htmlspecialchars($request['blood_type']); ?></td>
                                <td><?php echo $request['quantity']; ?> units</td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($request['status']); ?>">
                                        <?php echo ucfirst($request['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($request['pickup_location']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="dashboard-card">
                <h2>Blood Inventory</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Blood Type</th>
                                <th>Available Units</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($inventory as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['blood_type']); ?></td>
                                <td><?php echo $item['quantity']; ?> units</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <div class="dashboard-card">
                <h2>Blood Matches</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Donor</th>
                                <th>Recipient</th>
                                <th>Status</th>
                                <th>Location</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($matches as $match): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($match['match_date'])); ?></td>
                                <td><?php echo htmlspecialchars($match['donor_name']); ?></td>
                                <td><?php echo htmlspecialchars($match['recipient_name']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($match['status']); ?>">
                                        <?php echo ucfirst($match['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($match['pickup_location']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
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
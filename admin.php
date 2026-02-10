<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle form submissions
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['action'])) {
        switch($_POST['action']) {
            case 'add_inventory':
                $blood_type = filter_input(INPUT_POST, 'blood_type', FILTER_SANITIZE_STRING);
                $quantity = filter_input(INPUT_POST, 'quantity', FILTER_SANITIZE_NUMBER_INT);
                $stmt = $pdo->prepare("INSERT INTO blood_inventory (blood_type, quantity) VALUES (?, ?)");
                $stmt->execute([$blood_type, $quantity]);
                break;

            case 'update_user':
                $user_id = filter_input(INPUT_POST, 'user_id', FILTER_SANITIZE_NUMBER_INT);
                $role = filter_input(INPUT_POST, 'role', FILTER_SANITIZE_STRING);
                $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
                $stmt->execute([$role, $user_id]);
                break;

            case 'delete_user':
                $user_id = filter_input(INPUT_POST, 'user_id', FILTER_SANITIZE_NUMBER_INT);
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                break;
        }
    }
}

// Get all users
$stmt = $pdo->prepare("SELECT * FROM users ORDER BY name");
$stmt->execute();
$users = $stmt->fetchAll();

// Get blood inventory
$stmt = $pdo->prepare("SELECT * FROM blood_inventory ORDER BY blood_type");
$stmt->execute();
$inventory = $stmt->fetchAll();

// Get donation statistics
$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) as total_donations,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_donations,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_donations
    FROM donations
");
$stmt->execute();
$donation_stats = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - White Crescent Blood Donation System</title>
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
                    <li><a href="admin.php" class="active">Admin Panel</a></li>
                    <li><a href="reports.php">Reports</a></li>
                    <li><a href="logout.php" class="btn-logout">Logout</a></li>
                </ul>
            </nav>
        </header>

        <main class="admin-panel">
            <div class="welcome-section">
                <h1>Admin Panel</h1>
                <p>Manage users, inventory, and system settings</p>
            </div>

            <div class="admin-grid">
                <!-- Statistics Overview -->
                <div class="dashboard-card">
                    <h3>System Overview</h3>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <h4>Total Users</h4>
                            <p><?php echo count($users); ?></p>
                        </div>
                        <div class="stat-item">
                            <h4>Total Donations</h4>
                            <p><?php echo $donation_stats['total_donations']; ?></p>
                        </div>
                        <div class="stat-item">
                            <h4>Completed Donations</h4>
                            <p><?php echo $donation_stats['completed_donations']; ?></p>
                        </div>
                        <div class="stat-item">
                            <h4>Pending Donations</h4>
                            <p><?php echo $donation_stats['pending_donations']; ?></p>
                        </div>
                    </div>
                </div>

                <!-- User Management -->
                <div class="dashboard-card">
                    <h3>User Management</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($users as $user): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td>
                                            <form action="admin.php" method="POST" class="inline-form">
                                                <input type="hidden" name="action" value="update_user">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <select name="role" onchange="this.form.submit()">
                                                    <option value="donor" <?php echo $user['role'] === 'donor' ? 'selected' : ''; ?>>Donor</option>
                                                    <option value="recipient" <?php echo $user['role'] === 'recipient' ? 'selected' : ''; ?>>Recipient</option>
                                                    <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="admin.php" method="POST" class="inline-form">
                                                <input type="hidden" name="action" value="delete_user">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" class="btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Blood Inventory Management -->
                <div class="dashboard-card">
                    <h3>Blood Inventory Management</h3>
                    <form action="admin.php" method="POST" class="inventory-form">
                        <input type="hidden" name="action" value="add_inventory">
                        <div class="form-group">
                            <label for="blood_type">Blood Type</label>
                            <select name="blood_type" required>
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
                            <label for="quantity">Quantity</label>
                            <input type="number" name="quantity" required min="1">
                        </div>
                        <button type="submit" class="btn-primary">Add to Inventory</button>
                    </form>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Blood Type</th>
                                    <th>Quantity</th>
                                    <th>Last Updated</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($inventory as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['blood_type']); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td><?php echo date('M d, Y H:i', strtotime($item['updated_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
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
                <p>&copy; 2024 White Crescent Blood Donation System. All rights reserved.</p>
            </div>
        </footer>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html> 
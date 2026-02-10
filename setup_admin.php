<?php
require_once 'config/database.php';

// Admin user details
$admin = [
    'name' => 'Admin User',
    'email' => 'admin@whitecrescent.com',
    'password' => 'White001',
    'blood_type' => 'O+',
    'age' => 30,
    'gender' => 'Male',
    'phone' => '1234567890',
    'address' => 'Admin Address',
    'role' => 'admin'
];

try {
    // Check if admin user already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$admin['email']]);
    $existing_admin = $stmt->fetch();

    if ($existing_admin) {
        // Update existing admin
        $stmt = $pdo->prepare("
            UPDATE users 
            SET password = ?, 
                name = ?, 
                blood_type = ?, 
                age = ?, 
                gender = ?, 
                phone = ?, 
                address = ?, 
                role = 'admin',
                is_active = TRUE
            WHERE email = ?
        ");
        $stmt->execute([
            password_hash($admin['password'], PASSWORD_DEFAULT),
            $admin['name'],
            $admin['blood_type'],
            $admin['age'],
            $admin['gender'],
            $admin['phone'],
            $admin['address'],
            $admin['email']
        ]);
        echo "Admin user updated successfully!\n";
    } else {
        // Create new admin user
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, blood_type, age, gender, phone, address, role)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $admin['name'],
            $admin['email'],
            password_hash($admin['password'], PASSWORD_DEFAULT),
            $admin['blood_type'],
            $admin['age'],
            $admin['gender'],
            $admin['phone'],
            $admin['address'],
            $admin['role']
        ]);
        echo "Admin user created successfully!\n";
    }

    echo "You can now log in with:\n";
    echo "Email: " . $admin['email'] . "\n";
    echo "Password: " . $admin['password'] . "\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?> 
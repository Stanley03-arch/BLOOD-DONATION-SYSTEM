<?php
session_start();
require_once 'config/database.php';
require_once 'config/email_handler.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $donation_date = filter_input(INPUT_POST, 'donation_date', FILTER_SANITIZE_STRING);
    $location = filter_input(INPUT_POST, 'location', FILTER_SANITIZE_STRING);
    $medical_conditions = filter_input(INPUT_POST, 'medical_conditions', FILTER_SANITIZE_STRING);
    $medications = filter_input(INPUT_POST, 'medications', FILTER_SANITIZE_STRING);
    $last_donation = filter_input(INPUT_POST, 'last_donation', FILTER_SANITIZE_STRING);
    $notes = filter_input(INPUT_POST, 'notes', FILTER_SANITIZE_STRING);
    
    if (empty($donation_date) || empty($location)) {
        $error = "Please fill in all required fields";
    } else {
        // Get user's information
        $stmt = $pdo->prepare("SELECT name, email, blood_type, age, gender FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        // Check if enough time has passed since last donation (56 days)
        if ($last_donation) {
            $last_donation_date = new DateTime($last_donation);
            $next_donation_date = $last_donation_date->modify('+56 days');
            $donation_date_obj = new DateTime($donation_date);
            
            if ($donation_date_obj < $next_donation_date) {
                $error = "You must wait at least 56 days between donations. Your next eligible donation date is " . $next_donation_date->format('F j, Y');
            }
        }
        
        if (empty($error)) {
            // Schedule donation
            $stmt = $pdo->prepare("
                INSERT INTO donations (
                    donor_id, blood_type, donation_date, location, status, 
                    donor_age, donor_gender, medical_conditions, medications, 
                    donation_notes
                ) VALUES (
                    ?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?
                )
            ");
            
            if ($stmt->execute([
                $_SESSION['user_id'], 
                $user['blood_type'], 
                $donation_date, 
                $location, 
                $user['age'],
                $user['gender'],
                $medical_conditions,
                $medications,
                $notes
            ])) {
                // Update user's last donation date
                $stmt = $pdo->prepare("UPDATE users SET last_donation_date = ? WHERE id = ?");
                $stmt->execute([$donation_date, $_SESSION['user_id']]);
                
                // Check for matching blood requests
                $stmt = $pdo->prepare("
                    SELECT br.*, u.name as recipient_name, u.email as recipient_email 
                    FROM blood_requests br 
                    JOIN users u ON br.recipient_id = u.id 
                    WHERE br.blood_type = ? 
                    AND br.status = 'pending' 
                    AND br.pickup_date >= ?
                    ORDER BY br.urgency_level DESC, br.request_date ASC
                ");
                $stmt->execute([$user['blood_type'], $donation_date]);
                $matching_requests = $stmt->fetchAll();
                
                // Send confirmation email to donor
                $emailHandler = new EmailHandler();
                $emailHandler->sendDonationConfirmation(
                    $user['email'],
                    $user['name'],
                    $donation_date,
                    $location
                );
                
                // If there are matching requests, notify both donor and recipient
                if (!empty($matching_requests)) {
                    $request = $matching_requests[0]; // Get the most urgent request
                    
                    // Create blood match record
                    $stmt = $pdo->prepare("
                        INSERT INTO blood_matches (donation_id, request_id, status)
                        VALUES (?, ?, 'pending')
                    ");
                    $stmt->execute([$pdo->lastInsertId(), $request['id']]);
                    
                    // Send match notification emails
                    $emailHandler->sendBloodMatchNotification(
                        $user['email'],
                        $user['name'],
                        $request['recipient_email'],
                        $request['recipient_name'],
                        $user['blood_type'],
                        $request['quantity'],
                        $request['pickup_date'],
                        $request['pickup_location']
                    );
                }
                
                $success = "Donation scheduled successfully! A confirmation email has been sent to your email address.";
            } else {
                $error = "Failed to schedule donation. Please try again.";
            }
        }
    }
}

// Redirect back with status
if (!empty($error)) {
    $_SESSION['error'] = $error;
} else if (!empty($success)) {
    $_SESSION['success'] = $success;
}

header("Location: donor.php");
exit(); 
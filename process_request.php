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
    $blood_type = filter_input(INPUT_POST, 'blood_type', FILTER_SANITIZE_STRING);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_SANITIZE_NUMBER_INT);
    $urgency_level = filter_input(INPUT_POST, 'urgency_level', FILTER_SANITIZE_STRING);
    $pickup_date = filter_input(INPUT_POST, 'pickup_date', FILTER_SANITIZE_STRING);
    $pickup_location = filter_input(INPUT_POST, 'pickup_location', FILTER_SANITIZE_STRING);
    $hospital_name = filter_input(INPUT_POST, 'hospital_name', FILTER_SANITIZE_STRING);
    $doctor_name = filter_input(INPUT_POST, 'doctor_name', FILTER_SANITIZE_STRING);
    $doctor_contact = filter_input(INPUT_POST, 'doctor_contact', FILTER_SANITIZE_STRING);
    $medical_conditions = filter_input(INPUT_POST, 'medical_conditions', FILTER_SANITIZE_STRING);
    $medications = filter_input(INPUT_POST, 'medications', FILTER_SANITIZE_STRING);
    $reason = filter_input(INPUT_POST, 'reason', FILTER_SANITIZE_STRING);
    $request_notes = filter_input(INPUT_POST, 'request_notes', FILTER_SANITIZE_STRING);
    
    if (empty($blood_type) || empty($quantity) || empty($urgency_level) || 
        empty($pickup_date) || empty($pickup_location) || empty($reason)) {
        $error = "Please fill in all required fields";
    } else {
        // Check blood inventory
        $stmt = $pdo->prepare("SELECT quantity FROM blood_inventory WHERE blood_type = ?");
        $stmt->execute([$blood_type]);
        $inventory = $stmt->fetch();
        
        if ($inventory && $inventory['quantity'] >= $quantity) {
            // Get user's information
            $stmt = $pdo->prepare("SELECT name, email, age, gender FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
            
            // Create blood request
            $stmt = $pdo->prepare("
                INSERT INTO blood_requests (
                    recipient_id, blood_type, quantity, urgency_level, reason,
                    request_date, pickup_date, pickup_location, status,
                    hospital_name, doctor_name, doctor_contact,
                    recipient_age, recipient_gender, medical_conditions,
                    medications, request_notes
                ) VALUES (
                    ?, ?, ?, ?, ?, NOW(), ?, ?, 'pending',
                    ?, ?, ?, ?, ?, ?, ?, ?
                )
            ");
            
            if ($stmt->execute([
                $_SESSION['user_id'], $blood_type, $quantity, $urgency_level, $reason,
                $pickup_date, $pickup_location,
                $hospital_name, $doctor_name, $doctor_contact,
                $user['age'], $user['gender'], $medical_conditions,
                $medications, $request_notes
            ])) {
                // Update inventory
                $stmt = $pdo->prepare("UPDATE blood_inventory SET quantity = quantity - ? WHERE blood_type = ?");
                $stmt->execute([$quantity, $blood_type]);
                
                // Check for matching donors
                $stmt = $pdo->prepare("
                    SELECT d.*, u.name as donor_name, u.email as donor_email 
                    FROM donations d 
                    JOIN users u ON d.donor_id = u.id 
                    WHERE d.blood_type = ? 
                    AND d.status = 'pending' 
                    AND d.donation_date >= ?
                    ORDER BY d.donation_date ASC
                ");
                $stmt->execute([$blood_type, $pickup_date]);
                $matching_donations = $stmt->fetchAll();
                
                // Send confirmation email to recipient
                $emailHandler = new EmailHandler();
                $emailHandler->sendRequestConfirmation(
                    $user['email'],
                    $user['name'],
                    $blood_type,
                    $quantity,
                    $pickup_date,
                    $pickup_location
                );
                
                // If there are matching donations, notify both donor and recipient
                if (!empty($matching_donations)) {
                    $donation = $matching_donations[0]; // Get the earliest donation
                    
                    // Create blood match record
                    $stmt = $pdo->prepare("
                        INSERT INTO blood_matches (donation_id, request_id, status)
                        VALUES (?, ?, 'pending')
                    ");
                    $stmt->execute([$donation['id'], $pdo->lastInsertId()]);
                    
                    // Send match notification emails
                    $emailHandler->sendBloodMatchNotification(
                        $donation['donor_email'],
                        $donation['donor_name'],
                        $user['email'],
                        $user['name'],
                        $blood_type,
                        $quantity,
                        $pickup_date,
                        $pickup_location
                    );
                }
                
                $success = "Blood request submitted successfully! A confirmation email has been sent to your email address.";
            } else {
                $error = "Failed to submit request. Please try again.";
            }
        } else {
            $error = "Insufficient blood inventory for the requested type and quantity.";
        }
    }
}

// Redirect back with status
if (!empty($error)) {
    $_SESSION['error'] = $error;
} else if (!empty($success)) {
    $_SESSION['success'] = $success;
}

header("Location: recipient.php");
exit(); 
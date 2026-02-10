<?php
require_once 'config/database.php';
require_once 'config/email_handler.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address']);
        exit;
    }
    
    try {
        // Check if already subscribed
        $stmt = $pdo->prepare("SELECT id FROM newsletter_subscriptions WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'You are already subscribed to our newsletter']);
            exit;
        }
        
        // Add subscription
        $stmt = $pdo->prepare("INSERT INTO newsletter_subscriptions (email) VALUES (?)");
        if ($stmt->execute([$email])) {
            // Send welcome email
            $emailHandler = new EmailHandler();
            $emailHandler->sendNewsletterWelcome($email);
            
            echo json_encode(['success' => true, 'message' => 'Successfully subscribed to newsletter']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to subscribe to newsletter']);
        }
    } catch (PDOException $e) {
        error_log("Newsletter subscription error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again later.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
} 
<?php
require_once 'config/email_handler.php';

try {
    $emailHandler = new EmailHandler();
    
    // Test donation confirmation email
    $result = $emailHandler->sendDonationConfirmation(
        'recipient@example.com', // Replace with your test email
        'Test User',
        date('Y-m-d H:i:s'),
        'Main Blood Bank Center - 123 Health Street'
    );
    
    if ($result) {
        echo "Test email sent successfully!";
    } else {
        echo "Failed to send test email.";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
} 
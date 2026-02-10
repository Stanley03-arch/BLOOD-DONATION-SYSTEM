<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

class EmailHandler {
    private $mailer;
    private $from_email = 'your-email@gmail.com'; // Replace with your Gmail address
    private $from_name = 'White Crescent Blood Bank';

    public function __construct() {
        $this->mailer = new PHPMailer(true);
        
        // Server settings
        $this->mailer->isSMTP();
        $this->mailer->Host = 'smtp.gmail.com';
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = 'your-email@gmail.com'; // Replace with your Gmail address
        $this->mailer->Password = 'your-app-password'; // Replace with your Gmail app password
        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->Port = 587;
        
        // Default sender
        $this->mailer->setFrom($this->from_email, $this->from_name);
        $this->mailer->isHTML(true);
    }

    public function sendWelcomeEmail($to_email, $name, $role) {
        try {
            $this->mailer->addAddress($to_email);
            $this->mailer->Subject = 'Welcome to White Crescent Blood Bank';
            
            $body = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                    <h2 style='color: #D00000;'>Welcome to White Crescent Blood Bank!</h2>
                    <p>Dear {$name},</p>
                    <p>Thank you for registering as a {$role} with White Crescent Blood Bank. We're excited to have you join our mission of saving lives.</p>
                    <p>Your account has been successfully created. You can now:</p>
                    <ul>
                        <li>Schedule blood donations (if you're a donor)</li>
                        <li>Request blood (if you're a recipient)</li>
                        <li>Track your donation/request history</li>
                        <li>Update your profile information</li>
                    </ul>
                    <p>If you have any questions, please don't hesitate to contact us.</p>
                    <p>Best regards,<br>White Crescent Blood Bank Team</p>
                </div>
            ";
            
            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);
            
            return $this->mailer->send();
        } catch (Exception $e) {
            error_log("Email sending failed: " . $e->getMessage());
            return false;
        }
    }

    public function sendDonationConfirmation($to_email, $name, $donation_date, $location) {
        try {
            $this->mailer->addAddress($to_email);
            $this->mailer->Subject = 'Blood Donation Scheduled - White Crescent Blood Bank';
            
            $body = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                    <h2 style='color: #D00000;'>Donation Scheduled Successfully</h2>
                    <p>Dear {$name},</p>
                    <p>Your blood donation has been scheduled for:</p>
                    <p><strong>Date:</strong> {$donation_date}<br>
                    <strong>Location:</strong> {$location}</p>
                    <p>Please remember to:</p>
                    <ul>
                        <li>Get a good night's sleep</li>
                        <li>Eat a healthy meal before donating</li>
                        <li>Stay hydrated</li>
                        <li>Bring a valid ID</li>
                    </ul>
                    <p>Thank you for your life-saving contribution!</p>
                    <p>Best regards,<br>White Crescent Blood Bank Team</p>
                </div>
            ";
            
            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);
            
            return $this->mailer->send();
        } catch (Exception $e) {
            error_log("Email sending failed: " . $e->getMessage());
            return false;
        }
    }

    public function sendRequestConfirmation($to_email, $name, $blood_type, $quantity, $pickup_date, $location) {
        try {
            $this->mailer->addAddress($to_email);
            $this->mailer->Subject = 'Blood Request Confirmed - White Crescent Blood Bank';
            
            $body = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                    <h2 style='color: #D00000;'>Blood Request Confirmed</h2>
                    <p>Dear {$name},</p>
                    <p>Your blood request has been confirmed:</p>
                    <p><strong>Blood Type:</strong> {$blood_type}<br>
                    <strong>Quantity:</strong> {$quantity} units<br>
                    <strong>Pickup Date:</strong> {$pickup_date}<br>
                    <strong>Location:</strong> {$location}</p>
                    <p>We will notify you once the blood is ready for pickup.</p>
                    <p>Best regards,<br>White Crescent Blood Bank Team</p>
                </div>
            ";
            
            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);
            
            return $this->mailer->send();
        } catch (Exception $e) {
            error_log("Email sending failed: " . $e->getMessage());
            return false;
        }
    }

    public function sendBloodMatchNotification($donor_email, $donor_name, $recipient_email, $recipient_name, $blood_type, $quantity) {
        try {
            // Send to donor
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($donor_email);
            $this->mailer->Subject = 'Blood Match Found - White Crescent Blood Bank';
            
            $donor_body = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                    <h2 style='color: #D00000;'>Blood Match Found!</h2>
                    <p>Dear {$donor_name},</p>
                    <p>Your blood type ({$blood_type}) matches a current request for {$quantity} units.</p>
                    <p>Please visit your dashboard to confirm your availability for donation.</p>
                    <p>Thank you for your life-saving contribution!</p>
                    <p>Best regards,<br>White Crescent Blood Bank Team</p>
                </div>
            ";
            
            $this->mailer->Body = $donor_body;
            $this->mailer->AltBody = strip_tags($donor_body);
            $this->mailer->send();
            
            // Send to recipient
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($recipient_email);
            $this->mailer->Subject = 'Blood Match Found - White Crescent Blood Bank';
            
            $recipient_body = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                    <h2 style='color: #D00000;'>Blood Match Found!</h2>
                    <p>Dear {$recipient_name},</p>
                    <p>We have found a potential donor for your blood request:</p>
                    <p><strong>Blood Type:</strong> {$blood_type}<br>
                    <strong>Quantity:</strong> {$quantity} units</p>
                    <p>We will notify you once the donation is confirmed.</p>
                    <p>Best regards,<br>White Crescent Blood Bank Team</p>
                </div>
            ";
            
            $this->mailer->Body = $recipient_body;
            $this->mailer->AltBody = strip_tags($recipient_body);
            
            return $this->mailer->send();
        } catch (Exception $e) {
            error_log("Email sending failed: " . $e->getMessage());
            return false;
        }
    }

    public function sendPasswordReset($to_email, $name, $reset_link) {
        try {
            $this->mailer->addAddress($to_email);
            $this->mailer->Subject = 'Password Reset Request - White Crescent Blood Bank';
            
            $body = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                    <h2 style='color: #D00000;'>Password Reset Request</h2>
                    <p>Dear {$name},</p>
                    <p>We received a request to reset your password. Click the link below to reset your password:</p>
                    <p><a href='{$reset_link}' style='background-color: #D00000; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Reset Password</a></p>
                    <p>If you didn't request this, please ignore this email.</p>
                    <p>Best regards,<br>White Crescent Blood Bank Team</p>
                </div>
            ";
            
            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);
            
            return $this->mailer->send();
        } catch (Exception $e) {
            error_log("Email sending failed: " . $e->getMessage());
            return false;
        }
    }

    public function sendNewsletterWelcome($email) {
        try {
            $this->mailer->addAddress($email);
            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Welcome to Our Newsletter - White Crescent Blood Bank';
            
            $body = "
                <h2>Welcome to Our Newsletter!</h2>
                <p>Thank you for subscribing to the White Crescent Blood Bank newsletter!</p>
                <p>You will now receive updates about:</p>
                <ul>
                    <li>Blood donation drives and events</li>
                    <li>Urgent blood needs in your area</li>
                    <li>Success stories and impact reports</li>
                    <li>Health tips and blood donation guidelines</li>
                    <li>Special announcements and news</li>
                </ul>
                <p>If you wish to unsubscribe at any time, you can do so by clicking the unsubscribe link at the bottom of any newsletter email.</p>
                <br>
                <p>Best regards,<br>White Crescent Blood Bank Team</p>
            ";
            
            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);
            
            return $this->mailer->send();
        } catch (Exception $e) {
            error_log("Email sending failed: " . $e->getMessage());
            return false;
        }
    }
} 
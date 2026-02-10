<?php
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer {
    private $mail;

    public function __construct() {
        $this->mail = new PHPMailer(true);
        $this->configureSMTP();
    }

    private function configureSMTP() {
        $config = include 'config.php';
        $this->mail->isSMTP();
        $this->mail->Host = $config['smtp_host'];
        $this->mail->SMTPAuth = true;
        $this->mail->Username = $config['smtp_username'];
        $this->mail->Password = $config['smtp_password'];
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port = $config['smtp_port'];
    }

    public function sendEmail($to, $subject, $message) {
        try {
            $this->mail->setFrom($this->mail->Username);
            $this->mail->addAddress($to);
            $this->mail->Subject = $subject;
            $this->mail->Body = $message;
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
?>
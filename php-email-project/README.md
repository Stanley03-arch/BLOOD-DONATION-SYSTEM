# PHP Email Project

This project demonstrates how to send emails using PHPMailer with SMTP configuration. It includes a simple form for sending emails and utilizes Composer for dependency management.

## Project Structure

```
php-email-project
├── src
│   ├── Mailer.php
│   └── config.php
├── public
│   └── index.php
├── composer.json
├── composer.lock
└── README.md
```

## Installation

1. Clone the repository or download the project files.
2. Navigate to the project directory:
   ```
   cd php-email-project
   ```
3. Install the dependencies using Composer:
   ```
   composer install
   ```

## Configuration

Before sending emails, you need to configure the SMTP settings. Open the `src/config.php` file and update the following variables:

- `SMTP_HOST`: Your SMTP server host (e.g., smtp.example.com)
- `SMTP_USERNAME`: Your SMTP username (email address)
- `SMTP_PASSWORD`: Your SMTP password
- `SMTP_PORT`: The port number for SMTP (e.g., 587 for TLS)

## Usage

To send an email, navigate to `public/index.php` in your web browser. You will find a form where you can enter the recipient's email address, subject, and message. Upon submission, the email will be sent using the configured SMTP settings.

## Example

Here is a simple example of how to use the Mailer class:

```php
$mailer = new Mailer();
$mailer->sendEmail('recipient@example.com', 'Test Subject', 'This is a test message.');
```

## License

This project is open-source and available under the MIT License.
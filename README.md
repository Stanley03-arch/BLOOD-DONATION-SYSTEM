# White Crescent Blood Bank Management System

A comprehensive blood bank management system that connects blood donors with recipients, manages blood inventory, and facilitates the blood donation process.

## Features

- User Authentication (Donors, Recipients, and Admin)
- Blood Donation Management
- Blood Request System
- Inventory Management
- Email Notifications
- Admin Dashboard
- Responsive Design

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Composer (PHP package manager)
- SMTP server for email functionality

## Installation

1. Clone the repository:
```bash
git clone https://github.com/yourusername/white-crescent-blood-bank.git
cd white-crescent-blood-bank
```

2. Install dependencies:
```bash
composer install
```

3. Create a MySQL database:
```sql
CREATE DATABASE blood_bank;
```

4. Import the database schema:
```bash
mysql -u your_username -p blood_bank < database.sql
```

5. Copy the environment file and configure it:
```bash
cp .env.example .env
```

6. Update the `.env` file with your database and email settings:
```
DB_HOST=localhost
DB_NAME=blood_bank
DB_USER=your_database_user
DB_PASS=your_database_password

SMTP_HOST=your_smtp_host
SMTP_PORT=587
SMTP_USERNAME=your_email
SMTP_PASSWORD=your_email_password
SMTP_FROM_EMAIL=your_email
```

7. Set up the admin user:
```bash
php setup_admin.php
```

8. Configure your web server to point to the project directory.

9. Set proper permissions:
```bash
chmod 755 -R .
chmod 777 -R storage/
```

## Default Admin Credentials

- Email: admin@whitecrescent.com
- Password: White001

## Security Features

- Password hashing
- CSRF protection
- XSS prevention
- SQL injection prevention
- Secure session handling
- Input validation and sanitization

## Directory Structure

```
├── app/                    # Application core files
├── assets/                 # Static assets (CSS, JS, images)
├── config/                 # Configuration files
├── vendor/                 # Composer dependencies
├── .env                    # Environment configuration
├── .htaccess              # Apache configuration
├── composer.json          # Composer configuration
├── database.sql           # Database schema
└── README.md             # Project documentation
```

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Support

For support, email info@whitecrescent.com or create an issue in the repository.

## Acknowledgments

- PHPMailer for email functionality
- Bootstrap for the frontend framework
- Font Awesome for icons 
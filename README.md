# SMTP Mail Sender - PHP Project

A simple PHP project to send emails via SMTP using PHPMailer library.

## SMTP Configuration

- **SMTP Host:** ayodhyakashiyatra.com
- **SMTP Port:** 465
- **Encryption:** SSL
- **Username:** no-reply@ayodhyakashiyatra.com
- **Password:** Hanum

## Installation

### Option 1: Using Composer (Recommended)

1. Make sure you have PHP installed (PHP 7.4 or higher recommended)
2. Install Composer if you haven't already: https://getcomposer.org/
3. Install dependencies:
   ```bash
   composer install
   ```

### Option 2: Manual Installation (If Composer is not available)

1. Download PHPMailer from: https://github.com/PHPMailer/PHPMailer/releases
2. Extract the ZIP file
3. Copy the `src` folder from PHPMailer to your project directory
4. Rename it to `vendor/phpmailer/phpmailer`
5. Create `vendor/autoload.php` with the following content:

```php
<?php
spl_autoload_register(function ($class) {
    $prefix = 'PHPMailer\\PHPMailer\\';
    $base_dir = __DIR__ . '/phpmailer/phpmailer/src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});
```

**Quick Manual Setup:**
- Download PHPMailer: https://github.com/PHPMailer/PHPMailer/archive/refs/heads/master.zip
- Extract and copy `PHPMailer-master/src` to `vendor/phpmailer/phpmailer/src`
- Use the autoload.php above

## Usage

### Method 1: Using the Test Form (Recommended for Testing)

1. Start your local server (if using XAMPP, the project is already in htdocs)
2. Open your browser and navigate to: `http://localhost/MailTesting/test_mail.php`
3. Fill in the form and send a test email

### Method 2: Using the Function Directly

Include `send_mail.php` in your PHP file and use the `sendMail()` function:

```php
<?php
require_once 'send_mail.php';

$result = sendMail(
    'recipient@example.com',           // To email
    'Test Email Subject',               // Subject
    '<h1>Hello!</h1><p>This is a test email.</p>',  // Body (HTML)
    null,                               // From email (optional, uses default)
    'Ayodhya Kashi Yatra'              // From name (optional)
);

if ($result['success']) {
    echo "Success: " . $result['message'];
} else {
    echo "Error: " . $result['message'];
}
?>
```

### Function Parameters

```php
sendMail($to, $subject, $body, $fromEmail, $fromName, $isHTML)
```

- `$to` (string, required): Recipient email address
- `$subject` (string, required): Email subject
- `$body` (string, required): Email body (HTML or plain text)
- `$fromEmail` (string, optional): Sender email address (defaults to SMTP_USERNAME)
- `$fromName` (string, optional): Sender name (default: 'Ayodhya Kashi Yatra')
- `$isHTML` (bool, optional): Whether the body is HTML (default: true)

## Files

- `send_mail.php` - Main mail sending function
- `test_mail.php` - Web interface for testing email sending
- `example.php` - Example usage of the sendMail function
- `composer.json` - Dependency management file
- `README.md` - This file

## Troubleshooting

1. **Email not sending:**
   - Check your internet connection
   - Verify SMTP credentials are correct
   - Check if port 465 is not blocked by firewall
   - Enable debug mode in `send_mail.php` by uncommenting: `$mail->SMTPDebug = SMTP::DEBUG_SERVER;`

2. **Composer not found:**
   - Make sure Composer is installed and in your PATH
   - Or download PHPMailer manually from: https://github.com/PHPMailer/PHPMailer

3. **SSL/TLS errors:**
   - Ensure your PHP installation has OpenSSL extension enabled
   - Check `phpinfo()` to verify SSL support

## Security Notes

- Never commit sensitive credentials to version control
- Consider using environment variables for SMTP credentials in production
- Validate and sanitize all user inputs before sending emails

## License

This project is open source and available for use.


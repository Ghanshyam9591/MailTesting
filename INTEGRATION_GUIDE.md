# Email Integration Guide

This guide will help you integrate the SMTP email functionality into your existing PHP project.

## 📋 Prerequisites

- PHP 7.4 or higher
- OpenSSL extension enabled (for SSL/TLS connections)
- Internet connection (for SMTP server access)

## 🔧 SMTP Configuration

- **SMTP Host:** ayodhyakashiyatra.com
- **SMTP Port:** 465
- **Encryption:** SSL
- **Username:** no-reply@ayodhyakashiyatra.com
- **Password:** HanumanJi@2025

## 📦 Integration Steps

### Step 1: Copy Required Files

Copy the following file to your project:

```
your-project/
  └── send_mail.php  (Copy this file)
```

### Step 2: Install PHPMailer

You have two options to install PHPMailer:

#### Option A: Using Composer (Recommended)

1. Navigate to your project directory in terminal/command prompt
2. Run the following command:
   ```bash
   composer require phpmailer/phpmailer
   ```

#### Option B: Manual Installation

1. Download PHPMailer from: https://github.com/PHPMailer/PHPMailer/releases
2. Extract the ZIP file
3. Copy the `src` folder from PHPMailer to your project:
   ```
   your-project/
     └── vendor/
         └── phpmailer/
             └── phpmailer/
                 └── src/
                    ├── Exception.php
                    ├── PHPMailer.php
                    └── SMTP.php
   ```
4. Create `vendor/autoload.php` file with this content:

```php
<?php
/**
 * Simple autoloader for PHPMailer
 */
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

### Step 3: Update Configuration (Optional)

If you need to change SMTP settings, edit the constants in `send_mail.php`:

```php
define('SMTP_HOST', 'ayodhyakashiyatra.com');
define('SMTP_PORT', 465);
define('SMTP_USERNAME', 'no-reply@ayodhyakashiyatra.com');
define('SMTP_PASSWORD', 'HanumanJi@2025');
define('SMTP_ENCRYPTION', 'ssl');
```

### Step 4: Include in Your Project

In any PHP file where you want to send emails, include the `send_mail.php` file:

```php
<?php
require_once 'path/to/send_mail.php';

// Now you can use the sendMail() function
?>
```

## 💻 Usage Examples

### Basic HTML Email

```php
<?php
require_once 'send_mail.php';

$result = sendMail(
    'recipient@example.com',           // To email
    'Welcome Email',                    // Subject
    '<h1>Hello!</h1><p>Welcome to our service.</p>'  // HTML body
);

if ($result['success']) {
    echo "Email sent successfully!";
} else {
    echo "Error: " . $result['message'];
}
?>
```

### Plain Text Email

```php
<?php
require_once 'send_mail.php';

$result = sendMail(
    'recipient@example.com',
    'Order Confirmation',
    'Your order #12345 has been confirmed.',
    null,                              // From email (uses default)
    'Ayodhya Kashi Yatra',            // From name
    false                              // Plain text (not HTML)
);
?>
```

### Email with Custom Sender

```php
<?php
require_once 'send_mail.php';

$result = sendMail(
    'customer@example.com',
    'Support Ticket Response',
    '<p>Thank you for contacting us. We have received your ticket.</p>',
    'support@ayodhyakashiyatra.com',  // Custom from email
    'Support Team'                     // Custom from name
);
?>
```

### Integration in Contact Form

```php
<?php
// contact_form_handler.php
require_once 'send_mail.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    
    // Validate input
    if (empty($name) || empty($email) || empty($message)) {
        die("Please fill in all fields.");
    }
    
    // Send email
    $emailBody = "
        <h2>New Contact Form Submission</h2>
        <p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>
        <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
        <p><strong>Message:</strong></p>
        <p>" . nl2br(htmlspecialchars($message)) . "</p>
    ";
    
    $result = sendMail(
        'admin@yourdomain.com',        // Your admin email
        'New Contact Form Submission',
        $emailBody
    );
    
    if ($result['success']) {
        header('Location: contact.php?status=success');
    } else {
        header('Location: contact.php?status=error&msg=' . urlencode($result['message']));
    }
    exit;
}
?>
```

### Integration in User Registration

```php
<?php
// register.php
require_once 'send_mail.php';

// After successful user registration
$userEmail = $_POST['email'];
$userName = $_POST['name'];

$welcomeEmail = "
    <h1>Welcome, " . htmlspecialchars($userName) . "!</h1>
    <p>Thank you for registering with us.</p>
    <p>Your account has been successfully created.</p>
    <p>Best regards,<br>Ayodhya Kashi Yatra Team</p>
";

$result = sendMail(
    $userEmail,
    'Welcome to Ayodhya Kashi Yatra',
    $welcomeEmail
);

if ($result['success']) {
    echo "Registration successful! Welcome email sent.";
} else {
    echo "Registration successful, but email could not be sent.";
}
?>
```

### Integration in Order Processing

```php
<?php
// process_order.php
require_once 'send_mail.php';

function sendOrderConfirmation($customerEmail, $orderId, $orderDetails) {
    $emailBody = "
        <h2>Order Confirmation</h2>
        <p>Thank you for your order!</p>
        <p><strong>Order ID:</strong> #" . htmlspecialchars($orderId) . "</p>
        <h3>Order Details:</h3>
        " . $orderDetails . "
        <p>We will process your order shortly.</p>
    ";
    
    return sendMail(
        $customerEmail,
        'Order Confirmation - Order #' . $orderId,
        $emailBody
    );
}

// Usage
$result = sendOrderConfirmation(
    'customer@example.com',
    '12345',
    '<ul><li>Item 1 - $50</li><li>Item 2 - $30</li></ul>'
);
?>
```

## 📝 Function Reference

### sendMail() Function

```php
sendMail($to, $subject, $body, $fromEmail, $fromName, $isHTML)
```

**Parameters:**

| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `$to` | string | Yes | - | Recipient email address |
| `$subject` | string | Yes | - | Email subject line |
| `$body` | string | Yes | - | Email body content (HTML or plain text) |
| `$fromEmail` | string | No | SMTP_USERNAME | Sender email address |
| `$fromName` | string | No | 'Ayodhya Kashi Yatra' | Sender display name |
| `$isHTML` | bool | No | true | Whether body is HTML (true) or plain text (false) |

**Return Value:**

Returns an associative array:
```php
[
    'success' => true/false,
    'message' => 'Success or error message'
]
```

## 🔍 Error Handling

Always check the return value:

```php
<?php
require_once 'send_mail.php';

$result = sendMail(
    'recipient@example.com',
    'Test Email',
    'This is a test email.'
);

if ($result['success']) {
    // Email sent successfully
    echo "Success: " . $result['message'];
    // Proceed with your logic
} else {
    // Email failed
    echo "Error: " . $result['message'];
    // Log error or show user-friendly message
    error_log("Email failed: " . $result['message']);
}
?>
```

## 🐛 Troubleshooting

### Email Not Sending

1. **Check PHP Error Logs**
   - Enable error reporting: `error_reporting(E_ALL); ini_set('display_errors', 1);`
   - Check your server's error log file

2. **Enable Debug Mode**
   - In `send_mail.php`, uncomment this line:
     ```php
     $mail->SMTPDebug = SMTP::DEBUG_SERVER;
     ```
   - This will show detailed SMTP communication

3. **Verify SMTP Settings**
   - Double-check host, port, username, and password
   - Ensure port 465 is not blocked by firewall

4. **Check PHP Extensions**
   - Verify OpenSSL is enabled: `php -m | grep openssl`
   - If not enabled, uncomment `extension=openssl` in `php.ini`

### Common Errors

**Error: "Failed to connect to server"**
- Check internet connection
- Verify SMTP host is correct
- Check if port 465 is accessible

**Error: "Authentication failed"**
- Verify username and password are correct
- Check if account requires special authentication

**Error: "Could not instantiate mail function"**
- PHPMailer is not installed correctly
- Run `composer install` or manually install PHPMailer

## 🔒 Security Best Practices

1. **Never expose credentials**
   - Don't commit passwords to version control
   - Use environment variables in production:
     ```php
     define('SMTP_PASSWORD', getenv('SMTP_PASSWORD'));
     ```

2. **Validate user input**
   - Always sanitize email addresses and content
   - Use `filter_var()` for email validation:
     ```php
     if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
         die("Invalid email address");
     }
     ```

3. **Prevent email injection**
   - PHPMailer handles this automatically, but always validate inputs

4. **Rate limiting**
   - Implement rate limiting to prevent abuse
   - Limit number of emails per user/IP address

## 📁 Project Structure Example

After integration, your project might look like:

```
your-project/
├── config/
│   └── database.php
├── includes/
│   └── send_mail.php          ← Email functionality
├── vendor/
│   ├── autoload.php
│   └── phpmailer/
│       └── phpmailer/
│           └── src/
├── logs/                      ← Email logs (auto-created)
│   └── mail_2025-01-15.log
├── view_logs.php              ← Log viewer (optional)
├── contact.php
├── register.php
├── order.php
└── index.php
```

## 📊 Logging System

The email system includes comprehensive logging functionality to track all email activities.

### Log Features

- **Automatic Logging**: All email attempts, successes, and failures are automatically logged
- **Daily Log Files**: Logs are organized by date (e.g., `mail_2025-01-15.log`)
- **Multiple Log Levels**: DEBUG, INFO, and ERROR levels
- **Detailed Context**: Each log entry includes IP address, URI, timestamps, and context data
- **Performance Tracking**: Execution time for each email send is recorded

### Log Configuration

In `send_mail.php`, you can configure logging:

```php
define('LOG_DIR', __DIR__ . '/logs');        // Log directory
define('LOG_ENABLED', true);                  // Enable/disable logging
define('LOG_LEVEL', 'INFO');                  // Log level: DEBUG, INFO, ERROR
```

### Log Levels

- **DEBUG**: Detailed debugging information (SMTP communication, etc.)
- **INFO**: General information (email attempts, successes)
- **ERROR**: Error messages (failures, exceptions)

### Viewing Logs

#### Option 1: Web Interface

Access the log viewer at: `http://localhost/your-project/view_logs.php`

Features:
- View logs by date
- Filter by number of lines
- Statistics (total entries, info logs, errors)
- Color-coded log levels
- Auto-refresh every 30 seconds

#### Option 2: Direct File Access

Logs are stored in: `logs/mail_YYYY-MM-DD.log`

You can read them directly:
```php
<?php
require_once 'send_mail.php';

// Read last 100 log entries from today
$logs = readLogs(date('Y-m-d'), 100);

foreach ($logs as $log) {
    echo $log . "<br>";
}

// Read logs from a specific date
$logs = readLogs('2025-01-15', 50);
?>
```

### Log Entry Format

Each log entry includes:
- Timestamp
- Log level
- Message
- IP address
- Request URI
- Context data (JSON format)

Example log entry:
```
[2025-01-15 14:30:25] [INFO ] Email sent successfully | IP: 192.168.1.1 | URI: /contact.php | Context: {"to":"user@example.com","subject":"Contact Form","execution_time_ms":245.67}
```

### Log Functions

#### writeLog()
Manually write a log entry:
```php
writeLog(LOG_INFO, "Custom log message", [
    'custom_data' => 'value',
    'another_field' => 123
]);
```

#### readLogs()
Read log entries:
```php
// Read last 100 entries from today
$logs = readLogs();

// Read last 50 entries from specific date
$logs = readLogs('2025-01-15', 50);
```

### Log Analysis Example

```php
<?php
require_once 'send_mail.php';

// Analyze today's logs
$logs = readLogs();
$stats = [
    'total' => 0,
    'success' => 0,
    'failed' => 0
];

foreach ($logs as $log) {
    $stats['total']++;
    if (strpos($log, 'successfully') !== false) {
        $stats['success']++;
    } elseif (strpos($log, '[ERROR]') !== false) {
        $stats['failed']++;
    }
}

echo "Total emails: " . $stats['total'] . "\n";
echo "Successful: " . $stats['success'] . "\n";
echo "Failed: " . $stats['failed'] . "\n";
?>
```

### Security Note

**Important**: The `view_logs.php` file should be protected in production:
- Add authentication
- Restrict access by IP
- Or remove it entirely and access logs via file system only

## ✅ Testing

Create a test file to verify the integration:

```php
<?php
// test_email.php
require_once 'send_mail.php';

echo "Testing email functionality...\n\n";

$result = sendMail(
    'your-email@example.com',  // Replace with your email
    'Test Email',
    '<h1>Test</h1><p>This is a test email from the integration.</p>'
);

if ($result['success']) {
    echo "✓ Email sent successfully!\n";
    echo "Check your inbox.\n";
} else {
    echo "✗ Email failed:\n";
    echo $result['message'] . "\n";
}
?>
```

Run: `php test_email.php` or visit `http://localhost/your-project/test_email.php`

## 📞 Support

If you encounter issues:
1. Check the troubleshooting section above
2. Enable debug mode to see detailed error messages
3. Verify all SMTP credentials are correct
4. Check PHP and server error logs

## 📄 License

This email integration is provided as-is for use in your projects.


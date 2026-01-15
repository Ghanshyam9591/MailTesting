<?php
/**
 * SMTP Mail Sender
 * 
 * This script sends emails using SMTP configuration
 */

// Load PHPMailer autoloader
$autoloadPath = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    die("Error: PHPMailer is not installed. Please run setup.php first or install via Composer.\n");
}
require_once $autoloadPath;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// SMTP Configuration
define('SMTP_HOST', 'ayodhyakashiyatra.com');
define('SMTP_PORT', 465);
define('SMTP_USERNAME', 'no-reply@ayodhyakashiyatra.com');
define('SMTP_PASSWORD', 'HanumanJi@2025');
define('SMTP_ENCRYPTION', 'ssl');

// Logging Configuration
define('LOG_DIR', __DIR__ . '/logs');
define('LOG_ENABLED', true); // Set to false to disable logging
define('LOG_LEVEL', 'INFO'); // Options: DEBUG, INFO, ERROR

// Log levels
define('LOG_DEBUG', 'DEBUG');
define('LOG_INFO', 'INFO');
define('LOG_ERROR', 'ERROR');

/**
 * Write log entry to file
 * 
 * @param string $level Log level (DEBUG, INFO, ERROR)
 * @param string $message Log message
 * @param array $context Additional context data
 * @return void
 */
function writeLog($level, $message, $context = []) {
    if (!LOG_ENABLED) {
        return;
    }
    
    // Check log level
    $levels = [LOG_DEBUG => 1, LOG_INFO => 2, LOG_ERROR => 3];
    $currentLevel = isset($levels[LOG_LEVEL]) ? $levels[LOG_LEVEL] : 2;
    $messageLevel = isset($levels[$level]) ? $levels[$level] : 2;
    
    if ($messageLevel < $currentLevel) {
        return;
    }
    
    // Create logs directory if it doesn't exist
    if (!is_dir(LOG_DIR)) {
        @mkdir(LOG_DIR, 0755, true);
    }
    
    // Get client IP address
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'CLI';
    if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    
    // Get request URI
    $uri = $_SERVER['REQUEST_URI'] ?? 'CLI';
    
    // Format timestamp
    $timestamp = date('Y-m-d H:i:s');
    
    // Create log filename with date
    $logFile = LOG_DIR . '/mail_' . date('Y-m-d') . '.log';
    
    // Format log entry
    $logEntry = sprintf(
        "[%s] [%s] %s | IP: %s | URI: %s",
        $timestamp,
        str_pad($level, 5),
        $message,
        $ip,
        $uri
    );
    
    // Add context data if provided
    if (!empty($context)) {
        $logEntry .= " | Context: " . json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    
    $logEntry .= PHP_EOL;
    
    // Write to log file
    @file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
    
    // Also write to error log if it's an error
    if ($level === LOG_ERROR) {
        error_log("Email Error: " . $message);
    }
}

/**
 * Get log file path for a specific date
 * 
 * @param string $date Date in Y-m-d format (optional, defaults to today)
 * @return string Log file path
 */
function getLogFile($date = null) {
    if ($date === null) {
        $date = date('Y-m-d');
    }
    return LOG_DIR . '/mail_' . $date . '.log';
}

/**
 * Read log entries from a log file
 * 
 * @param string $date Date in Y-m-d format (optional, defaults to today)
 * @param int $lines Number of lines to read from end (optional, defaults to 100)
 * @return array Array of log entries
 */
function readLogs($date = null, $lines = 100) {
    $logFile = getLogFile($date);
    
    if (!file_exists($logFile)) {
        return [];
    }
    
    $content = file_get_contents($logFile);
    $allLines = explode(PHP_EOL, $content);
    $allLines = array_filter($allLines); // Remove empty lines
    
    // Return last N lines
    return array_slice($allLines, -$lines);
}

/**
 * Send email via SMTP
 * 
 * @param string $to Recipient email address
 * @param string $subject Email subject
 * @param string $body Email body (HTML or plain text)
 * @param string $fromEmail Sender email address (optional, defaults to SMTP_USERNAME)
 * @param string $fromName Sender name (optional)
 * @param bool $isHTML Whether the body is HTML (default: true)
 * @return array Result array with 'success' and 'message' keys
 */
function sendMail($to, $subject, $body, $fromEmail = null, $fromName = 'Ayodhya Kashi Yatra', $isHTML = true) {
    // Validate email address
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "Invalid recipient email address: {$to}";
        writeLog(LOG_ERROR, $errorMsg, [
            'to' => $to,
            'subject' => $subject
        ]);
        return [
            'success' => false,
            'message' => $errorMsg
        ];
    }
    
    // Log email attempt
    $logContext = [
        'to' => $to,
        'subject' => $subject,
        'from_email' => $fromEmail ?? SMTP_USERNAME,
        'from_name' => $fromName,
        'is_html' => $isHTML,
        'body_length' => strlen($body)
    ];
    
    writeLog(LOG_INFO, "Email send attempt initiated", $logContext);
    
    $mail = new PHPMailer(true);
    $startTime = microtime(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL
        $mail->Port       = SMTP_PORT;
        
        // Enable verbose debug output (optional, for testing)
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        
        // Recipients
        $mail->setFrom($fromEmail ?? SMTP_USERNAME, $fromName);
        $mail->addAddress($to);
        
        // Optional: Add reply-to
        // $mail->addReplyTo('info@example.com', 'Information');
        
        // Optional: Add CC or BCC
        // $mail->addCC('cc@example.com');
        // $mail->addBCC('bcc@example.com');
        
        // Optional: Add attachments
        // $mail->addAttachment('/path/to/file.pdf');
        
        // Content
        $mail->isHTML($isHTML);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        
        // Alternative plain text body (optional)
        if ($isHTML) {
            $mail->AltBody = strip_tags($body);
        }
        
        writeLog(LOG_DEBUG, "Attempting to send email via SMTP", [
            'smtp_host' => SMTP_HOST,
            'smtp_port' => SMTP_PORT
        ]);
        
        $mail->send();
        
        $endTime = microtime(true);
        $executionTime = round(($endTime - $startTime) * 1000, 2); // Convert to milliseconds
        
        // Log success
        writeLog(LOG_INFO, "Email sent successfully", array_merge($logContext, [
            'execution_time_ms' => $executionTime,
            'message_id' => $mail->getLastMessageID()
        ]));
        
        return [
            'success' => true,
            'message' => 'Email has been sent successfully!',
            'execution_time_ms' => $executionTime,
            'message_id' => $mail->getLastMessageID()
        ];
        
    } catch (Exception $e) {
        $endTime = microtime(true);
        $executionTime = round(($endTime - $startTime) * 1000, 2);
        
        $errorInfo = $mail->ErrorInfo ?? $e->getMessage();
        
        // Log error with full context
        writeLog(LOG_ERROR, "Email send failed", array_merge($logContext, [
            'error' => $errorInfo,
            'exception_message' => $e->getMessage(),
            'execution_time_ms' => $executionTime,
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]));
        
        return [
            'success' => false,
            'message' => "Message could not be sent. Mailer Error: {$errorInfo}",
            'error_details' => [
                'error_info' => $errorInfo,
                'exception' => $e->getMessage(),
                'execution_time_ms' => $executionTime
            ]
        ];
    }
}

// Example usage (uncomment to test)
/*
$result = sendMail(
    'recipient@example.com',  // To email
    'Test Email Subject',      // Subject
    '<h1>Hello!</h1><p>This is a test email sent via SMTP.</p>',  // Body (HTML)
    null,                      // From email (uses default)
    'Ayodhya Kashi Yatra'      // From name
);

if ($result['success']) {
    echo "Success: " . $result['message'];
} else {
    echo "Error: " . $result['message'];
}
*/


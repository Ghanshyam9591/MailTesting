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
    $mail = new PHPMailer(true);
    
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
        
        $mail->send();
        
        return [
            'success' => true,
            'message' => 'Email has been sent successfully!'
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"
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


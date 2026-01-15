<?php
/**
 * Example: How to send an email steps
 * 
 * This file demonstrates how to use the send_mail.php function 11
 */

require_once 'send_mail.php';

// Example 1: Simple HTML email
echo "<h2>Example 1: Sending a simple HTML email</h2>";
$result1 = sendMail(
    'recipient@example.com',  // Replace with actual email
    'Welcome to Ayodhya Kashi Yatra',
    '<h1>Welcome!</h1><p>Thank you for joining us. We hope you have a wonderful journey.</p>',
    null,
    'Ayodhya Kashi Yatra'
);

if ($result1['success']) {
    echo "<p style='color: green;'>✓ " . htmlspecialchars($result1['message']) . "</p>";
} else {
    echo "<p style='color: red;'>✗ " . htmlspecialchars($result1['message']) . "</p>";
}

// Example 2: Plain text email
echo "<h2>Example 2: Sending a plain text email</h2>";
$result2 = sendMail(
    'recipient@example.com',  // Replace with actual email
    'Booking Confirmation',
    'Your booking has been confirmed. Booking ID: ABC123',
    null,
    'Ayodhya Kashi Yatra',
    false  // Plain text, not HTML
);

if ($result2['success']) {
    echo "<p style='color: green;'>✓ " . htmlspecialchars($result2['message']) . "</p>";
} else {
    echo "<p style='color: red;'>✗ " . htmlspecialchars($result2['message']) . "</p>";
}

// Example 3: Email with custom sender
echo "<h2>Example 3: Email with custom sender</h2>";
$result3 = sendMail(
    'recipient@example.com',  // Replace with actual email
    'Special Offer',
    '<h2>Special Offer!</h2><p>Get 20% off on your next booking.</p>',
    'no-reply@ayodhyakashiyatra.com',  // Custom from email
    'Ayodhya Kashi Yatra Team'
);

if ($result3['success']) {
    echo "<p style='color: green;'>✓ " . htmlspecialchars($result3['message']) . "</p>";
} else {
    echo "<p style='color: red;'>✗ " . htmlspecialchars($result3['message']) . "</p>";
}

?>


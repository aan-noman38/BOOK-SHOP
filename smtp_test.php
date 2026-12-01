<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Dream Book Shop - SMTP Test</h2>";

$configFile = __DIR__ . '/email_config.local.php';
$autoload = __DIR__ . '/vendor/autoload.php';

// Check config file
if (!file_exists($configFile)) {
    die("❌ email_config.local.php file not found!");
}

$config = require $configFile;

// Check PHPMailer
if (!file_exists($autoload)) {
    die("❌ PHPMailer not found! Run composer install.");
}

require_once $autoload;

// Check config values
if (
    empty($config['smtp_username']) ||
    empty($config['smtp_password'])
) {
    die("❌ SMTP Username or Password missing!");
}

try {

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    // SMTP Settings
    $mail->isSMTP();
    $mail->Host = $config['smtp_host'];
    $mail->SMTPAuth = true;
    $mail->Username = $config['smtp_username'];
    $mail->Password = $config['smtp_password'];
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $config['smtp_port'] ?? 587;

    $mail->CharSet = 'UTF-8';

    // Sender
    $mail->setFrom(
        $config['from_email'] ?? $config['smtp_username'],
        $config['from_name'] ?? 'Dream Book Shop'
    );

    // Recipient: send test to your own Gmail
    $mail->addAddress($config['smtp_username']);

    // Email content
    $mail->isHTML(true);
    $mail->Subject = 'Dream Book Shop SMTP Test';
    $mail->Body = '
        <h2>SMTP Test Successful!</h2>
        <p>Your Dream Book Shop Gmail SMTP is working properly.</p>
        <p>This is a test email.</p>
    ';
    $mail->AltBody = 'Dream Book Shop SMTP test successful.';

    // Send
    $mail->send();

    echo "<h3 style='color:green'>✅ SUCCESS! Email sent successfully.</h3>";
    echo "<p>Check your Gmail Inbox or Spam folder.</p>";

} catch (Throwable $e) {

    echo "<h3 style='color:red'>❌ SMTP FAILED</h3>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";

}
?>
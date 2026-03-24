<?php

echo "=== PHP Mail Configuration Test ===\n\n";

// Check if mail function exists
echo "Mail function exists: " . (function_exists('mail') ? "YES" : "NO") . "\n";

// Try to get mail configuration
echo "Sendmail path: " . ini_get('sendmail_path') . "\n";
echo "SMTP: " . ini_get('SMTP') . "\n";
echo "SMTP port: " . ini_get('smtp_port') . "\n";

echo "\n=== Attempting to send test email ===\n";

$to = 'info@prismadot.com';
$subject = 'Test Email from PrismaDot';
$message = 'This is a test email to verify mail configuration.';
$headers = "From: noreply@prismadot.com\r\nContent-Type: text/plain; charset=UTF-8";

$result = @mail($to, $subject, $message, $headers);

echo "Mail send result: " . ($result ? "SUCCESS" : "FAILED") . "\n";
echo "\nNote: On development server, mail may not be fully configured.\n";
echo "Check email.log file for details.\n";

?>

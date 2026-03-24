<?php
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars(trim($_POST["name"] ?? ''));
    $email = htmlspecialchars(trim($_POST["email"] ?? ''));
    $phone = htmlspecialchars(trim($_POST["phone"] ?? ''));
    $message = htmlspecialchars(trim($_POST["message"] ?? ''));

    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        $response['message'] = "All fields are required.";
        echo json_encode($response);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = "Please enter a valid email address.";
        echo json_encode($response);
        exit;
    }

    $to = "info@prismadot.com";
    $subject = "New Contact Form Submission from $name";

    // ✅ Build email body
    $body  = "Name: $name\n";
    $body .= "Email: $email\n";
    $body .= "Phone: $phone\n";
    $body .= "Message:\n$message\n";

    $headers  = "From: Prismadot Website <info@prismadot.com>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    if (mail($to, $subject, $body, $headers)) {
        $response['success'] = true;
        $response['message'] = "Thank you! Your message has been sent successfully.";
    } else {
        file_put_contents('email_errors.log', date('Y-m-d H:i:s') . " - Mail failed for $email\n", FILE_APPEND);
        $response['message'] = "Sorry, there was a problem sending your message. Please check server mail settings.";
    }
} else {
    $response['message'] = "Invalid request method.";
}

echo json_encode($response);
exit;
?>

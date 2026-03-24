<?php
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars(trim($_POST["name"] ?? ''));
    $email = htmlspecialchars(trim($_POST["email"] ?? ''));
    $phone = htmlspecialchars(trim($_POST["phone"] ?? ''));
    $project_type = htmlspecialchars(trim($_POST["project_type"] ?? ''));
    $requirements = htmlspecialchars(trim($_POST["requirements"] ?? ''));

    if (empty($name) || empty($email) || empty($phone) || empty($project_type) || empty($requirements)) {
        $response['message'] = "All fields are required.";
        echo json_encode($response);
        exit;
    }

    $to = "info@prismadot.com";  // Your company email
    $subject = "New Project Requirement from $name";

    $message  = "You have received a new project requirement:\n\n";
    $message .= "---------------------------------------------\n";
    $message .= "Name: $name\n";
    $message .= "Email: $email\n";
    $message .= "Phone: $phone\n";
    $message .= "Project Type: $project_type\n\n";
    $message .= "Requirements:\n$requirements\n";
    $message .= "---------------------------------------------\n";

    $headers  = "From: Prismadot Website <info@prismadot.com>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    if (mail($to, $subject, $message, $headers)) {
        $response['success'] = true;
        $response['message'] = "✅ Thank you! We'll review your requirements and get back to you soon.";
    } else {
        $response['message'] = "❌ Sorry, there was a problem sending your requirements.";
    }
} else {
    $response['message'] = "Invalid request method.";
}

echo json_encode($response);
exit;
?>

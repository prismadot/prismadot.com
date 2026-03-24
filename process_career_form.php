<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect and sanitize inputs
    $name = htmlspecialchars(trim($_POST["name"] ?? ''));
    $email = htmlspecialchars(trim($_POST["email"] ?? ''));
    $phone = htmlspecialchars(trim($_POST["phone"] ?? ''));
    $position = htmlspecialchars(trim($_POST["position"] ?? ''));

    // Validate required fields
    if (empty($name) || empty($email) || empty($phone) || empty($position)) {
        $response['message'] = "All required fields must be filled.";
        echo json_encode($response);
        exit;
    }

    // Handle file upload
    $uploadOk = false;
    $resumePath = "";
    $resumeFileName = "";

    if (isset($_FILES["resume"]) && $_FILES["resume"]["error"] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . "/uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $resumeFileName = time() . "_" . basename($_FILES["resume"]["name"]);
        $resumePath = $uploadDir . $resumeFileName;

        if (move_uploaded_file($_FILES["resume"]["tmp_name"], $resumePath)) {
            $uploadOk = true;
        }
    }

    $to = "info@prismadot.com";
    $subject = "New Career Application from $name";

    $messageText  = "You have received a new career application:\n\n";
    $messageText .= "---------------------------------------------\n";
    $messageText .= "Name: $name\n";
    $messageText .= "Email: $email\n";
    $messageText .= "Phone: $phone\n";
    $messageText .= "Position: $position\n";
    $messageText .= "---------------------------------------------\n";

    $from = "Prismadot Careers <info@prismadot.com>";
    $boundary = md5(time());

    // Headers
    $headers  = "From: $from\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"\r\n";

    // Message body
    $body  = "--{$boundary}\r\n";
    $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
    $body .= $messageText . "\r\n";

    // Attachment
    if ($uploadOk && file_exists($resumePath)) {
        $fileContent = chunk_split(base64_encode(file_get_contents($resumePath)));
        $body .= "--{$boundary}\r\n";
        $body .= "Content-Type: application/octet-stream; name=\"{$resumeFileName}\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n";
        $body .= "Content-Disposition: attachment; filename=\"{$resumeFileName}\"\r\n\r\n";
        $body .= $fileContent . "\r\n";
    }

    $body .= "--{$boundary}--";

    // Send mail
    if (mail($to, $subject, $body, $headers)) {
        $response['success'] = true;
        $response['message'] = "✅ Thank you! Your application has been submitted successfully.";
    } else {
        $response['message'] = "❌ Sorry, there was a problem sending your application email.";
    }

} else {
    $response['message'] = "Invalid request method.";
}

echo json_encode($response);
exit;
?>

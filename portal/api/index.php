<?php

// CORS and Headers Configuration
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Error handling
ini_set('display_errors', 0);
error_reporting(E_ALL);

set_error_handler(function($errno, $errstr, $errfile, $errline) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error', 'message' => $errstr]);
    exit;
});

// Include configuration and utilities
require_once __DIR__ . '/router.php';
require_once __DIR__ . '/utils/response.php';
require_once __DIR__ . '/utils/helper.php';
require_once __DIR__ . '/utils/MailService.php';

// Initialize router
$router = new Router();

// ==================== HEALTH CHECK ====================
$router->get('/health', function() {
    Response::success(['status' => 'ok'], 'API is running');
});

// ==================== INQUIRIES / CONTACT FORM ====================
$router->post('/inquiries', function() {
    
    // Get form data from POST (supports multipart form-data)
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $college = trim($_POST['college'] ?? '');
    $duration = trim($_POST['duration'] ?? '3 Months');
    $password = trim($_POST['password'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email)) {
        Response::error('Name and email are required', 400);
        return;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        Response::error('Invalid email format', 400);
        return;
    }
    
    try {
        // Generate unique ID for this inquiry
        $inquiryId = uniqid('INQ-', true);
        $createdAt = date('Y-m-d H:i:s');
        
        // Store inquiry in JSON file (for local development)
        $inquiriesDir = __DIR__ . '/storage/inquiries';
        if (!is_dir($inquiriesDir)) {
            mkdir($inquiriesDir, 0777, true);
        }
        
        // Handle resume file upload
        $resumeFile = false;
        $resumeFileName = 'N/A';
        $resumeFilePath = null;
        
        if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
            $resumeFileName = basename($_FILES['resume']['name']);
            $resumeFile = true;
            
            // Save resume to storage directory
            $resumeDir = __DIR__ . '/storage/resumes';
            if (!is_dir($resumeDir)) {
                mkdir($resumeDir, 0777, true);
            }
            
            // Save with inquiry ID to make it unique
            $resumeExt = pathinfo($resumeFileName, PATHINFO_EXTENSION);
            $uniqueResumeName = $inquiryId . '.' . $resumeExt;
            $resumeFilePath = $resumeDir . '/' . $uniqueResumeName;
            
            // Move uploaded file to storage
            if (move_uploaded_file($_FILES['resume']['tmp_name'], $resumeFilePath)) {
                // File saved successfully
                chmod($resumeFilePath, 0644);
            } else {
                $resumeFile = false;
                $resumeFilePath = null;
            }
        }
        
        $inquiryData = [
            'id' => $inquiryId,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'college' => $college,
            'duration' => $duration,
            'password' => $password,
            'resume' => $resumeFile,
            'message' => $message,
            'created_at' => $createdAt,
            'status' => 'new'
        ];
        
        $filePath = $inquiriesDir . '/' . $inquiryId . '.json';
        file_put_contents($filePath, json_encode($inquiryData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        
        // Send email notification to admin
        $adminEmail = 'info@prismadot.com';
        $adminSubject = "🎯 New Internship Application from {$name}";
        $adminHtmlBody = "
        <html>
            <head>
                <style>
                    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background: #f5f5f5; }
                    .container { max-width: 700px; margin: 0 auto; padding: 20px; background: #ffffff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
                    .header { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 30px 20px; text-align: center; border-radius: 8px 8px 0 0; }
                    .header h2 { margin: 0; font-size: 24px; }
                    .content { padding: 30px 20px; }
                    .section { margin-bottom: 25px; }
                    .section-title { font-size: 16px; font-weight: bold; color: #1e3c72; border-bottom: 2px solid #1e3c72; padding-bottom: 10px; margin-bottom: 15px; }
                    .field-row { display: flex; margin-bottom: 12px; background: #f9f9f9; padding: 12px; border-radius: 5px; border-left: 4px solid #2a5298; }
                    .field-label { font-weight: bold; color: #1e3c72; min-width: 150px; }
                    .field-value { color: #555; flex-grow: 1; word-break: break-word; }
                    .footer { background: #f5f5f5; padding: 20px; border-top: 1px solid #ddd; border-radius: 0 0 8px 8px; font-size: 12px; color: #666; }
                    .footer p { margin: 8px 0; }
                    .badge { display: inline-block; background: #1e3c72; color: white; padding: 5px 10px; border-radius: 20px; font-size: 11px; margin-right: 5px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>🎯 New Internship Application</h2>
                        <p style='margin: 10px 0 0 0; font-size: 14px; opacity: 0.9;'>Submitted on {$createdAt}</p>
                    </div>
                    <div class='content'>
                        <div class='section'>
                            <div class='section-title'>👤 Personal Information</div>
                            <div class='field-row'>
                                <span class='field-label'>Full Name:</span>
                                <span class='field-value'><strong>{$name}</strong></span>
                            </div>
                            <div class='field-row'>
                                <span class='field-label'>Email:</span>
                                <span class='field-value'><a href='mailto:{$email}'>{$email}</a></span>
                            </div>
                            <div class='field-row'>
                                <span class='field-label'>Phone:</span>
                                <span class='field-value'>" . ($phone ? $phone : '<em style=\"color: #999;\">Not provided</em>') . "</span>
                            </div>
                        </div>

                        <div class='section'>
                            <div class='section-title'>🎓 Academic Information</div>
                            <div class='field-row'>
                                <span class='field-label'>College/University:</span>
                                <span class='field-value'>" . ($college ? $college : '<em style=\"color: #999;\">Not provided</em>') . "</span>
                            </div>
                        </div>

                        <div class='section'>
                            <div class='section-title'>📋 Internship Details</div>
                            <div class='field-row'>
                                <span class='field-label'>Duration:</span>
                                <span class='field-value'><span class='badge'>{$duration}</span></span>
                            </div>
                            <div class='field-row'>
                                <span class='field-label'>Resume:</span>
                                <span class='field-value'>" . ($resumeFile ? '✅ <strong>File Uploaded</strong>' : '❌ <em style=\"color: #999;\">No file uploaded</em>') . "</span>
                            </div>
                        </div>

                        <div class='section'>
                            <div class='section-title'>🔐 Application Reference</div>
                            <div class='field-row'>
                                <span class='field-label'>Application ID:</span>
                                <span class='field-value'><strong style='font-family: monospace; font-size: 12px;'>{$inquiryId}</strong></span>
                            </div>
                            <div class='field-row'>
                                <span class='field-label'>Submitted At:</span>
                                <span class='field-value'>{$createdAt}</span>
                            </div>
                        </div>
                    </div>
                    <div class='footer'>
                        <p><strong>Next Steps:</strong> Please review this application and reach out to the candidate within 3-5 business days.</p>
                        <p style='margin-top: 15px; border-top: 1px solid #ddd; padding-top: 15px;'>
                            This is an automated email from PrismaDot Internship Portal.<br/>
                            © 2025 PRISMADOT Technologies Pvt. Ltd. | All Rights Reserved
                        </p>
                    </div>
                </div>
            </body>
        </html>";
        
        // Send email to user (confirmation)
        $userEmail = $email;
        $userSubject = "✅ Welcome to PrismaDot - We Received Your Application";
        $userHtmlBody = "
        <html>
            <head>
                <style>
                    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background: #f5f5f5; }
                    .container { max-width: 700px; margin: 0 auto; padding: 20px; background: #ffffff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
                    .header { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 30px 20px; text-align: center; border-radius: 8px 8px 0 0; }
                    .header h1 { margin: 0; font-size: 28px; }
                    .content { padding: 30px 20px; }
                    .section { margin-bottom: 25px; }
                    .section-title { font-size: 16px; font-weight: bold; color: #1e3c72; border-bottom: 2px solid #1e3c72; padding-bottom: 10px; margin-bottom: 15px; }
                    .field-row { display: flex; margin-bottom: 12px; background: #f9f9f9; padding: 12px; border-radius: 5px; border-left: 4px solid #2a5298; }
                    .field-label { font-weight: bold; color: #1e3c72; min-width: 150px; }
                    .field-value { color: #555; flex-grow: 1; word-break: break-word; }
                    .cta-button { display: inline-block; padding: 14px 28px; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; text-decoration: none; border-radius: 5px; font-weight: bold; margin: 20px 0; text-align: center; }
                    .timeline { background: #f9f9f9; padding: 20px; border-radius: 5px; border-left: 4px solid #2a5298; margin: 20px 0; }
                    .timeline-item { margin-bottom: 15px; }
                    .timeline-item:last-child { margin-bottom: 0; }
                    .timeline-dot { display: inline-block; width: 12px; height: 12px; background: #2a5298; border-radius: 50%; margin-right: 10px; vertical-align: middle; }
                    .footer { background: #f5f5f5; padding: 20px; border-top: 1px solid #ddd; border-radius: 0 0 8px 8px; font-size: 12px; color: #666; }
                    .footer p { margin: 8px 0; }
                    .badge { display: inline-block; background: #1e3c72; color: white; padding: 5px 10px; border-radius: 20px; font-size: 11px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>🎉 Welcome to PrismaDot!</h1>
                    </div>
                    <div class='content'>
                        <p>Hi <strong>{$name}</strong>,</p>
                        <p>Thank you for applying to the <strong>PrismaDot Internship Program</strong>! We're excited to have received your application. Our team will review it and get back to you soon.</p>

                        <div class='section'>
                            <div class='section-title'>📋 Your Application Details</div>
                            <div class='field-row'>
                                <span class='field-label'>Full Name:</span>
                                <span class='field-value'>{$name}</span>
                            </div>
                            <div class='field-row'>
                                <span class='field-label'>Email:</span>
                                <span class='field-value'>{$email}</span>
                            </div>
                            <div class='field-row'>
                                <span class='field-label'>Phone:</span>
                                <span class='field-value'>" . ($phone ? $phone : '<em style=\"color: #999;\">Not provided</em>') . "</span>
                            </div>
                            <div class='field-row'>
                                <span class='field-label'>College/University:</span>
                                <span class='field-value'>" . ($college ? $college : '<em style=\"color: #999;\">Not provided</em>') . "</span>
                            </div>
                            <div class='field-row'>
                                <span class='field-label'>Internship Duration:</span>
                                <span class='field-value'><span class='badge'>{$duration}</span></span>
                            </div>
                            <div class='field-row'>
                                <span class='field-label'>Application ID:</span>
                                <span class='field-value'><strong style='font-family: monospace;'>{$inquiryId}</strong></span>
                            </div>
                        </div>

                        <div class='timeline'>
                            <p style='margin-top: 0; color: #1e3c72; font-weight: bold;'>📅 What Happens Next?</p>
                            <div class='timeline-item'>
                                <span class='timeline-dot'></span>
                                <strong>Review Phase:</strong> 3-5 business days
                            </div>
                            <div class='timeline-item'>
                                <span class='timeline-dot'></span>
                                <strong>Selection:</strong> Top candidates will be contacted
                            </div>
                            <div class='timeline-item'>
                                <span class='timeline-dot'></span>
                                <strong>Internship Begins:</strong> Start your real-world experience
                            </div>
                        </div>

                        <p style='text-align: center; margin: 30px 0;'>
                            <a href='https://portal.prismadot.com' class='cta-button'>Visit Our Portal</a>
                        </p>

                        <p><strong>Have Questions?</strong> Feel free to reach out to us at <strong><a href='mailto:info@prismadot.com'>info@prismadot.com</a></strong></p>
                    </div>
                    <div class='footer'>
                        <p style='margin-bottom: 15px;'>We're looking forward to working with you!</p>
                        <p style='border-top: 1px solid #ddd; padding-top: 15px; margin-top: 15px;'>
                            PrismaDot Internship Portal<br/>
                            © 2025 PRISMADOT Technologies Pvt. Ltd. | All Rights Reserved
                        </p>
                    </div>
                </div>
            </body>
        </html>";
        
        $mailService = new MailService();
        
        // Send to admin with resume attachment
        $adminMailSent = $mailService->send($adminEmail, $adminSubject, $adminHtmlBody, 'PrismaDot Internship Portal', $resumeFilePath);
        
        // Send confirmation to user
        $userMailSent = $mailService->send($userEmail, $userSubject, $userHtmlBody, 'PrismaDot Internship Portal', null);
        
        Response::success([
            'id' => $inquiryId,
            'name' => $name,
            'email' => $email,
            'created_at' => $createdAt
        ], 'Thank you for your inquiry. We will contact you soon.');
        
    } catch (Exception $e) {
        Response::error($e->getMessage(), 500);
    }
});

// Dispatch the route
$router->dispatch();

?>

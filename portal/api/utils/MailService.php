<?php

class MailService {
    private $config;
    private $service;
    
    public function __construct() {
        $this->config = require __DIR__ . '/../config/mail.php';
        $this->service = $this->config['service'];
    }
    
    public function send($to, $subject, $message, $fromName = null, $attachmentPath = null) {
        try {
            $cfg = $this->config[$this->service];
            
            if (!$fromName) {
                $fromName = $cfg['from_name'];
            }
            
            // Use Hostinger SMTP with attachment support
            if ($this->service === 'hostinger' || $attachmentPath) {
                return $this->sendViaHostingerSMTP($to, $subject, $message, $fromName, $attachmentPath);
            }
            
            // Use PHPMailer if available for reliable SMTP (RECOMMENDED)
            if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
                return $this->sendViaPhpMailer($to, $subject, $message, $fromName, $attachmentPath);
            }
            
            // Fallback: Use basic mail function
            return $this->sendViaBasicMail($to, $subject, $message, $fromName);
            
        } catch (Exception $e) {
            $this->logError($e->getMessage());
            return false;
        }
    }
    
    private function sendViaHostingerSMTP($to, $subject, $message, $fromName, $attachmentPath = null) {
        try {
            $cfg = $this->config[$this->service];
            
            // Build email headers with attachment support
            $boundary = md5(time());
            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "From: {$fromName} <{$cfg['email']}>\r\n";
            $headers .= "Reply-To: {$cfg['email']}\r\n";
            $headers .= "Return-Path: {$cfg['email']}\r\n";
            $headers .= "X-Mailer: PHP " . phpversion() . "\r\n";
            $headers .= "X-Priority: 3\r\n";
            $headers .= "X-MSMail-Priority: Normal\r\n";
            $headers .= "Importance: Normal\r\n";
            
            $body = $message;
            
            // If there's an attachment, use multipart
            if ($attachmentPath && file_exists($attachmentPath)) {
                $headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"\r\n";
                
                // Email body part
                $body = "--{$boundary}\r\n";
                $body .= "Content-Type: text/html; charset=UTF-8\r\n";
                $body .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
                $body .= $message . "\r\n\r\n";
                
                // Attachment part
                $fileContent = file_get_contents($attachmentPath);
                $fileName = basename($attachmentPath);
                $fileSize = filesize($attachmentPath);
                $encoded = chunk_split(base64_encode($fileContent), 76, "\r\n");
                
                $body .= "--{$boundary}\r\n";
                $body .= "Content-Type: application/octet-stream; name=\"{$fileName}\"\r\n";
                $body .= "Content-Transfer-Encoding: base64\r\n";
                $body .= "Content-Disposition: attachment; filename=\"{$fileName}\"\r\n";
                $body .= "Content-Length: {$fileSize}\r\n\r\n";
                $body .= $encoded . "\r\n";
                $body .= "--{$boundary}--\r\n";
            } else {
                $headers .= "Content-type: text/html; charset=UTF-8\r\n";
            }
            
            // Use mail() with proper headers for Hostinger
            $result = @mail($to, $subject, $body, $headers);
            
            // Log the attempt
            $method = $attachmentPath ? "Mail with Attachment" : "Mail";
            $this->logEmail($to, $subject, $result, $method);
            
            return $result;
            
        } catch (Exception $e) {
            $this->logError("Hostinger Mail Error: " . $e->getMessage());
            return false;
        }
    }
    
    private function sendViaBasicMail($to, $subject, $message, $fromName) {
        $cfg = $this->config[$this->service];
        
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: {$fromName} <{$cfg['email']}>\r\n";
        $headers .= "Reply-To: {$cfg['email']}\r\n";
        $headers .= "Return-Path: {$cfg['email']}\r\n";
        $headers .= "X-Mailer: PHP " . phpversion() . "\r\n";
        $headers .= "X-Priority: 3\r\n";
        $headers .= "X-MSMail-Priority: Normal\r\n";
        $headers .= "Importance: Normal\r\n";
        
        $result = @mail($to, $subject, $message, $headers);
        
        $this->logEmail($to, $subject, $result, "Basic Mail");
        
        return $result;
    }
    
    private function sendViaPhpMailer($to, $subject, $message, $fromName, $attachmentPath = null) {
        try {
            $cfg = $this->config[$this->service];
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            
            // Server settings
            $mail->isSMTP();
            $mail->Host = $cfg['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $cfg['email'];
            $mail->Password = $cfg['password'];
            $mail->SMTPSecure = $cfg['encryption'] === 'tls' ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = $cfg['port'];
            $mail->SMTPDebug = 0;
            $mail->Timeout = 10;
            $mail->ConnectTimeout = 10;
            
            // Sender
            $mail->setFrom($cfg['email'], $fromName);
            $mail->addReplyTo($cfg['email'], $fromName);
            
            // Recipients
            $mail->addAddress($to);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $message;
            $mail->AltBody = strip_tags($message);
            
            // Add attachment if provided and file exists
            if ($attachmentPath && file_exists($attachmentPath)) {
                try {
                    $mail->addAttachment($attachmentPath);
                    $this->logEmail($to, $subject, true, "PHPMailer with Attachment");
                } catch (Exception $e) {
                    $this->logError("Failed to attach file: " . $e->getMessage());
                }
            }
            
            $result = $mail->send();
            if (!$attachmentPath) {
                $this->logEmail($to, $subject, $result, "PHPMailer");
            }
            
            return $result;
            
        } catch (\PHPMailer\PHPMailer\Exception $e) {
            $this->logError("PHPMailer Error: " . $e->errorMessage());
            return false;
        }
    }
    
    private function logEmail($to, $subject, $success, $method = "Basic") {
        $logFile = __DIR__ . '/../../logs/email.log';
        if (!is_dir(dirname($logFile))) {
            mkdir(dirname($logFile), 0777, true);
        }
        $entry = date('Y-m-d H:i:s') . " - [{$method}] " . ($success ? "SENT" : "FAILED") . " - To: {$to} - Subject: {$subject}\n";
        file_put_contents($logFile, $entry, FILE_APPEND);
    }
    
    private function logError($error) {
        $logFile = __DIR__ . '/../../logs/email-error.log';
        if (!is_dir(dirname($logFile))) {
            mkdir(dirname($logFile), 0777, true);
        }
        $entry = date('Y-m-d H:i:s') . " - ERROR: {$error}\n";
        file_put_contents($logFile, $entry, FILE_APPEND);
    }
}

?>


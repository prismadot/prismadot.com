<?php

// Hostinger Email Configuration
// =============================

$MAIL_CONFIG = [
    'service' => 'hostinger', // 'hostinger' or 'gmail' or 'sendgrid'
    
    // Hostinger Email Configuration
    'hostinger' => [
        'host' => 'smtp.hostinger.com',
        'port' => 587,
        'encryption' => 'tls', // 'tls' for port 587 or 'ssl' for port 465
        'email' => 'info@prismadot.com',
        'password' => 'Prismadot@123',
        'from_name' => 'PrismaDot Internship Portal'
    ],
    
    // Gmail Configuration (alternative)
    'gmail' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'encryption' => 'tls',
        'email' => 'your-email@gmail.com',
        'password' => 'your-app-password',
        'from_name' => 'PrismaDot Internship Portal'
    ],
    
    // SendGrid Configuration (alternative)
    'sendgrid' => [
        'host' => 'smtp.sendgrid.net',
        'port' => 587,
        'encryption' => 'tls',
        'email' => 'apikey',
        'password' => 'SG.your-api-key-here',
        'from_name' => 'PrismaDot Internship Portal'
    ]
];

return $MAIL_CONFIG;

?>

<?php
/**
 * Aspire Solution — Contact Form Processor
 * Validates, sanitizes and saves lead to database
 * Returns JSON response for AJAX
 */
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Rate limit: max 3 submissions per IP per hour
session_start();
$ip  = clientIP();
$now = time();
$key = 'form_attempts_' . md5($ip);

if (!isset($_SESSION[$key])) {
    $_SESSION[$key] = ['count' => 0, 'first' => $now];
}
if ($now - $_SESSION[$key]['first'] > 3600) {
    $_SESSION[$key] = ['count' => 0, 'first' => $now];
}
$_SESSION[$key]['count']++;
if ($_SESSION[$key]['count'] > 5) {
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Too many submissions. Please try again later.']);
    exit;
}

// Collect & sanitize
$name    = sanitize($_POST['name']    ?? '');
$email   = sanitize($_POST['email']   ?? '');
$phone   = sanitize($_POST['phone']   ?? '');
$service = sanitize($_POST['service'] ?? '');
$message = sanitize($_POST['message'] ?? '');

// Validate
$errors = [];
if (strlen($name) < 2)           $errors[] = 'Please enter your full name (at least 2 characters).';
if (!isValidEmail($email))        $errors[] = 'Please enter a valid email address.';
if (!isValidPhone($phone))        $errors[] = 'Please enter a valid phone number.';
if (empty($service))              $errors[] = 'Please select a service.';
if (strlen($message) < 10)       $errors[] = 'Please describe your project (at least 10 characters).';

if ($errors) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// Honeypot (spam bot check — hidden field in form)
if (!empty($_POST['website_url'])) {
    echo json_encode(['success' => true, 'message' => 'Thank you! We will be in touch soon.']);
    exit;
}

// Insert into DB
try {
    $pdo = getPDO();
    $stmt = $pdo->prepare("
        INSERT INTO leads (name, email, phone, service, message, ip_address)
        VALUES (:name, :email, :phone, :service, :message, :ip)
    ");
    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':phone'   => $phone,
        ':service' => $service,
        ':message' => $message,
        ':ip'      => $ip,
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Thank you, ' . $name . '! Your message has been received. We\'ll contact you within 24 hours.',
    ]);

} catch (PDOException $e) {
    // Log error securely — don't expose details
    error_log('[Aspire Contact Form] DB Error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'A server error occurred. Please contact us directly via WhatsApp or email.',
    ]);
}

<?php
/**
 * Global Era - AJAX Enquiry Submission Handler
 */
header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed.']);
    exit;
}

// 1. CSRF Protection
if (!ge_verify_csrf($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Security token expired. Please refresh the page and try again.']);
    exit;
}

// 2. Honeypot Spam Protection
if (!empty($_POST['website'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid submission detected.']);
    exit;
}

// 3. Sanitize & Validate Inputs
$fullName = trim((string) ($_POST['full_name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$country = trim((string) ($_POST['preferred_country'] ?? ''));
$service = trim((string) ($_POST['interested_service'] ?? ''));
$qualification = trim((string) ($_POST['qualification'] ?? ''));
$experience = trim((string) ($_POST['work_experience'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$formSource = trim((string) ($_POST['form_source'] ?? 'Website Enquiry'));
$consent = !empty($_POST['consent']);

$errors = [];
if (mb_strlen($fullName) < 2) {
    $errors[] = 'Please enter your full name.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
    $errors[] = 'Please enter a valid phone number.';
}
if ($country === '') {
    $errors[] = 'Please select a preferred country.';
}
if ($service === '') {
    $errors[] = 'Please select an interested service.';
}
if (!$consent) {
    $errors[] = 'Please confirm your consent to the Privacy Policy.';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => implode(' ', $errors)]);
    exit;
}

// 4. Configurable Delivery Check (No False Success)
$emailConfigured = (GE_ENQUIRY_EMAIL_TO !== '');
$crmConfigured = (GE_ENQUIRY_CRM_WEBHOOK !== '');

if (!$emailConfigured && !$crmConfigured) {
    echo json_encode([
        'status' => 'unconfigured',
        'message' => 'Enquiry delivery is not yet configured on this server. Please configure GE_ENQUIRY_EMAIL_TO or GE_ENQUIRY_CRM_WEBHOOK in includes/config.php, or contact us directly by phone/WhatsApp.'
    ]);
    exit;
}

$delivered = false;

// Email Delivery
if ($emailConfigured) {
    $subject = '[Job Recruiters Pvt. Ltd.] New Enquiry: ' . $service . ' (' . $country . ')';
    $body = "New enquiry received via {$formSource}\n\n"
        . "Full Name: {$fullName}\n"
        . "Email: {$email}\n"
        . "Phone: {$phone}\n"
        . "Preferred Country: {$country}\n"
        . "Interested Service: {$service}\n"
        . ($qualification !== '' ? "Qualification: {$qualification}\n" : '')
        . ($experience !== '' ? "Work Experience: {$experience}\n" : '')
        . ($message !== '' ? "Message: {$message}\n" : '');

    $headers = "From: noreply@" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . "\r\n"
        . "Reply-To: {$email}\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n";

    if (@mail(GE_ENQUIRY_EMAIL_TO, $subject, $body, $headers)) {
        $delivered = true;
    }
}

// Optional CRM Webhook Delivery
if ($crmConfigured && function_exists('curl_init')) {
    $payload = json_encode([
        'source' => $formSource,
        'full_name' => $fullName,
        'email' => $email,
        'phone' => $phone,
        'preferred_country' => $country,
        'interested_service' => $service,
        'qualification' => $qualification,
        'work_experience' => $experience,
        'message' => $message,
        'submitted_at' => date('c')
    ]);

    $ch = curl_init(GE_ENQUIRY_CRM_WEBHOOK);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 8
    ]);
    $res = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($res !== false && $httpCode >= 200 && $httpCode < 300) {
        $delivered = true;
    }
}

if ($delivered) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Thank you for contacting Job Recruiters Pvt. Ltd.. Our advisory team will get back to you shortly.'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'We could not deliver your enquiry at this moment. Please try again or reach us via phone or WhatsApp.'
    ]);
}

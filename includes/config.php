<?php
/**
 * Global Era - Site Configuration
 *
 * Central configuration for company details, contact information,
 * social media links, SEO defaults, and enquiry delivery settings.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base URL auto-detection for XAMPP / standard PHP shared hosting
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$basePath = rtrim($scriptDir, '/');
if (basename($basePath) === 'ajax' || basename($basePath) === 'includes') {
    $basePath = rtrim(dirname($basePath), '/');
}

define('GE_PRODUCTION_URL', 'https://jobrecruiterspvtltd.com');
$isLocalHost = in_array(strtolower(strtok($host, ':')), ['localhost', '127.0.0.1'], true);
define('GE_BASE_URL', $isLocalHost ? ($protocol . '://' . $host . ($basePath === '' ? '' : $basePath)) : GE_PRODUCTION_URL);
define('GE_SITE_NAME', 'Job Recruiters Pvt. Ltd.');
define('GE_TAGLINE', 'Immigration & Overseas Education');

// Configurable Contact Information (Update with confirmed business details)
define('GE_PHONE_DISPLAY', '+91 98765 43210'); // Placeholder: update with official phone
define('GE_PHONE_LINK', '+919876543210');
define('GE_WHATSAPP_NUMBER', '919876543210'); // Digits only with country code
define('GE_WHATSAPP_MESSAGE', 'Hello Job Recruiters Pvt. Ltd., I would like to book a free consultation.');
define('GE_EMAIL', 'info@jobrecruiterspvtltd.com'); // Update with official email if different
define('GE_ADDRESS', 'Suite 402, Global Business Tower, Sector 17, Chandigarh 160017, India'); // Placeholder: update with official office address
define('GE_OFFICE_HOURS', 'Mon – Sat: 9:30 AM – 6:30 PM');

// Configurable Social Media URLs (Update with official handles)
define('GE_SOCIAL_FACEBOOK', 'https://www.facebook.com/');
define('GE_SOCIAL_INSTAGRAM', 'https://www.instagram.com/');
define('GE_SOCIAL_LINKEDIN', 'https://www.linkedin.com/');
define('GE_SOCIAL_YOUTUBE', 'https://www.youtube.com/');

// Developer Credit
define('GE_DEVELOPER_NAME', 'Job Recruiters Pvt. Ltd. Digital Team');

// Enquiry Delivery Configuration
// Leave empty until SMTP / PHP mail() / CRM webhook is configured on the server.
// Per project requirements, when no destination is configured, the form will not report a false success.
define('GE_ENQUIRY_EMAIL_TO', ''); // e.g. 'admissions@jobrecruiters.com'
define('GE_ENQUIRY_CRM_WEBHOOK', ''); // e.g. 'https://hooks.example.com/enquiries'

// Default SEO Metadata
define('GE_DEFAULT_TITLE', 'Job Recruiters Pvt. Ltd. | Immigration, Visa Consultancy & Overseas Education');
define('GE_DEFAULT_DESCRIPTION', 'Job Recruiters Pvt. Ltd. provides transparent, personalized guidance for overseas education, study visas, work visas, visitor visas, and permanent residency pathways.');
define('GE_DEFAULT_KEYWORDS', 'Job Recruiters Pvt. Ltd., immigration consultancy, overseas education, study abroad, student visa, work visa, permanent residency, IELTS coaching');

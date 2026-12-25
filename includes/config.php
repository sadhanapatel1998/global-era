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

define('GE_BASE_URL', $protocol . '://' . $host . ($basePath === '' ? '' : $basePath));
define('GE_SITE_NAME', 'Global Era');
define('GE_TAGLINE', 'Immigration & Overseas Education');

// Configurable Contact Information (Update with confirmed business details)
define('GE_PHONE_DISPLAY', '+91 98765 43210'); // Placeholder: update with official phone
define('GE_PHONE_LINK', '+919876543210');
define('GE_WHATSAPP_NUMBER', '919876543210'); // Digits only with country code
define('GE_WHATSAPP_MESSAGE', 'Hello Global Era, I would like to book a free consultation.');
define('GE_EMAIL', 'info@globalera.example.com'); // Placeholder: update with official email
define('GE_ADDRESS', 'Suite 402, Global Business Tower, Sector 17, Chandigarh 160017, India'); // Placeholder: update with official office address
define('GE_OFFICE_HOURS', 'Mon – Sat: 9:30 AM – 6:30 PM');

// Configurable Social Media URLs (Update with official handles)
define('GE_SOCIAL_FACEBOOK', 'https://www.facebook.com/');
define('GE_SOCIAL_INSTAGRAM', 'https://www.instagram.com/');
define('GE_SOCIAL_LINKEDIN', 'https://www.linkedin.com/');
define('GE_SOCIAL_YOUTUBE', 'https://www.youtube.com/');

// Developer Credit
define('GE_DEVELOPER_NAME', 'Global Era Digital Team');

// Enquiry Delivery Configuration
// Leave empty until SMTP / PHP mail() / CRM webhook is configured on the server.
// Per project requirements, when no destination is configured, the form will not report a false success.
define('GE_ENQUIRY_EMAIL_TO', ''); // e.g. 'admissions@globalera.com'
define('GE_ENQUIRY_CRM_WEBHOOK', ''); // e.g. 'https://hooks.example.com/enquiries'

// Default SEO Metadata
define('GE_DEFAULT_TITLE', 'Global Era | Immigration, Visa Consultancy & Overseas Education');
define('GE_DEFAULT_DESCRIPTION', 'Global Era provides transparent, personalized guidance for overseas education, study visas, work visas, visitor visas, and permanent residency pathways.');
define('GE_DEFAULT_KEYWORDS', 'Global Era, immigration consultancy, overseas education, study abroad, student visa, work visa, permanent residency, IELTS coaching');

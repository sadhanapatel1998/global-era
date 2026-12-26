<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Privacy Policy | Job Recruiters Pvt. Ltd.';
$metaDescription = 'Privacy Policy for Job Recruiters Pvt. Ltd. – Immigration & Overseas Education.';
$metaKeywords = 'Privacy Policy, Job Recruiters Pvt. Ltd.';
$activePage = 'privacy';

$breadcrumbTitle = 'Privacy Policy';
$breadcrumbCurrent = 'Privacy Policy';
$breadcrumbBanner = ge_image('assets/images/banners/default-banner.webp', 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1920&q=80');

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="col-lg-9 mx-auto">
            <h2 class="h4 fw-bold mb-3">1. Information We Collect</h2>
            <p class="mb-4">When you submit an enquiry or eligibility assessment form on Job Recruiters Pvt. Ltd., we collect the contact details, educational background, and destination preferences you voluntarily provide so our team can respond to your request.</p>

            <h2 class="h4 fw-bold mb-3">2. How We Use Information</h2>
            <p class="mb-4">Your information is used strictly to evaluate your preliminary enquiry, communicate consultation options, and share relevant documentation checklists. We do not sell personal data to third parties.</p>

            <h2 class="h4 fw-bold mb-3">3. Data Security &amp; Retention</h2>
            <p class="mb-4">We apply reasonable administrative and technical safeguards to protect submitted information and retain enquiry records only as long as necessary to fulfill your request or comply with applicable laws.</p>

            <h2 class="h4 fw-bold mb-3">4. Contact</h2>
            <p class="mb-0">For privacy-related questions, contact us at <a href="mailto:<?= e(GE_EMAIL); ?>" class="text-secondary-ge"><?= e(GE_EMAIL); ?></a>.</p>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>

<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Terms & Conditions | Job Recruiters Pvt. Ltd.';
$metaDescription = 'Terms and Conditions governing the use of the Job Recruiters Pvt. Ltd. website and advisory services.';
$metaKeywords = 'Terms and Conditions, Job Recruiters Pvt. Ltd.';
$activePage = 'terms';

$breadcrumbTitle = 'Terms & Conditions';
$breadcrumbCurrent = 'Terms & Conditions';
$breadcrumbBanner = ge_image('assets/images/banners/default-banner.webp', 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1920&q=80');

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="col-lg-9 mx-auto">
            <h2 class="h4 fw-bold mb-3">1. Advisory Scope</h2>
            <p class="mb-4">Job Recruiters Pvt. Ltd. provides overseas education counselling, documentation review, and visa application guidance. Admission decisions rest solely with educational institutions, and visa decisions rest solely with government immigration authorities.</p>

            <h2 class="h4 fw-bold mb-3">2. Preliminary Assessments</h2>
            <p class="mb-4">Online eligibility forms and consultations provide preliminary guidance based on the information you supply and do not guarantee visa approval or university admission.</p>

            <h2 class="h4 fw-bold mb-3">3. Accuracy of Applicant Information</h2>
            <p class="mb-4">Applicants are responsible for ensuring that all academic, employment, identity, and financial documents provided are genuine and accurate.</p>

            <h2 class="h4 fw-bold mb-3">4. Policy Updates</h2>
            <p class="mb-0">Immigration rules, official government fees, and university admission criteria change periodically. Always verify final requirements against official government portals.</p>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>

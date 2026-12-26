<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

http_response_code(404);
$pageTitle = 'Page Not Found (404) | Job Recruiters Pvt. Ltd.';
$metaDescription = 'The requested page could not be found on Job Recruiters Pvt. Ltd..';
$metaKeywords = '404, Page Not Found, Job Recruiters Pvt. Ltd.';
$activePage = '404';

ob_start();
?>

<section class="ge-section text-center py-5">
    <div class="container py-5">
        <span class="ge-eyebrow">Error 404</span>
        <h1 class="display-3 fw-bold text-primary-ge mb-3">Page Not Found</h1>
        <p class="text-muted mx-auto mb-4" style="max-width: 520px;">
            The page or service you requested could not be found. It may have been moved or the link may be incorrect.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="index.php" class="ge-btn-primary">Return Home</a>
            <a href="visa-services.php" class="ge-btn-outline">Explore Visa Services</a>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>

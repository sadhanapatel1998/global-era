<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Language Coaching (IELTS, PTE, TOEFL, Duolingo) | Job Recruiters Pvt. Ltd.';
$metaDescription = 'Structured coaching for IELTS, PTE, TOEFL iBT, and Duolingo English Test at Job Recruiters Pvt. Ltd..';
$metaKeywords = 'IELTS coaching, PTE coaching, TOEFL coaching, Duolingo English Test, Job Recruiters Pvt. Ltd.';
$activePage = 'coaching';

$breadcrumbTitle = 'Language Test Coaching';
$breadcrumbCurrent = 'Coaching';
$breadcrumbSubtitle = 'Focused preparation, mock tests, and personalized feedback for IELTS, PTE, TOEFL, and DET.';
$breadcrumbBanner = ge_image('assets/images/banners/coaching-banner.webp', 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1920&q=80');

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($geData['coaching_programs'] as $i => $coach): ?>
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="<?= ($i % 2) * 80; ?>">
                    <div class="ge-service-card flex-md-row">
                        <div class="ge-service-img-wrap" style="min-width: 220px;">
                            <img src="<?= e($coach['image']); ?>" alt="<?= e($coach['title']); ?>" loading="lazy">
                        </div>
                        <div class="ge-service-body">
                            <h2 class="h4 fw-bold mb-2"><?= e($coach['title']); ?></h2>
                            <p class="small text-muted mb-3"><?= e($coach['short_description']); ?></p>
                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                <a href="coaching-details.php?slug=<?= e($coach['slug']); ?>" class="ge-btn-navy ge-btn-sm">
                                    View Curriculum
                                </a>
                                <button type="button" class="ge-btn-primary ge-btn-sm" data-bs-toggle="modal" data-bs-target="#globalEraEnquiryModal" data-service="Language Coaching">
                                    Book Demo
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>

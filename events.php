<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Events & Webinars | Job Recruiters Pvt. Ltd.';
$metaDescription = 'Join Job Recruiters Pvt. Ltd. info sessions and webinars on study abroad intakes, European education, and skilled migration.';
$metaKeywords = 'Job Recruiters Pvt. Ltd. Events, Study Abroad Webinars, Education Fairs';
$activePage = 'events';

$breadcrumbTitle = 'Events & Webinars';
$breadcrumbCurrent = 'Events';
$breadcrumbSubtitle = 'Interactive information sessions covering intakes, documentation, and destination pathways.';
$breadcrumbBanner = ge_image('assets/images/banners/events-banner.webp', 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=1920&q=80');

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($geData['events'] as $i => $ev): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 80; ?>">
                    <div class="ge-why-card d-flex flex-column">
                        <span class="badge bg-light text-secondary-ge border align-self-start mb-3"><?= e($ev['mode']); ?></span>
                        <h2 class="h5 fw-bold mb-2"><?= e($ev['title']); ?></h2>
                        <p class="small text-muted mb-3"><?= e($ev['description']); ?></p>
                        <div class="small fw-semibold text-primary-ge mb-3"><i class="bi bi-calendar-event me-1 text-secondary-ge"></i><?= e($ev['date']); ?></div>
                        <button type="button" class="ge-btn-primary ge-btn-sm mt-auto align-self-start" data-bs-toggle="modal" data-bs-target="#globalEraEnquiryModal" data-service="General Consultation">
                            Register Interest
                        </button>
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

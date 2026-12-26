<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Immigration Pathways | Job Recruiters Pvt. Ltd.';
$metaDescription = 'Explore Canada, Australia, Germany immigration, Express Entry, PNP, and Permanent Residency pathways with Job Recruiters Pvt. Ltd..';
$metaKeywords = 'Immigration, Canada PR, Australia PR, Express Entry, PNP, Germany Opportunity Card';
$activePage = 'immigration';

$breadcrumbTitle = 'Immigration Pathways';
$breadcrumbCurrent = 'Immigration';
$breadcrumbSubtitle = 'Structured guidance for permanent residency, Express Entry, provincial nominations, and skilled migration.';
$breadcrumbBanner = ge_image('assets/images/banners/immigration-banner.webp', 'https://images.unsplash.com/photo-1503614472-8c93d56e92ce?auto=format&fit=crop&w=1920&q=80');

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 700px;">
            <span class="ge-eyebrow">Global Mobility</span>
            <h2 class="ge-section-title">Skilled &amp; Permanent Residency Programs</h2>
            <p class="ge-section-subtitle mx-auto">Review leading points-based and nomination-backed immigration pathways with transparent documentation support.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($geData['immigration_services'] as $i => $item): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 70; ?>">
                    <article class="ge-service-card">
                        <div class="ge-service-img-wrap">
                            <img src="<?= e($item['image']); ?>" alt="<?= e($item['title']); ?>" loading="lazy">
                            <span class="ge-service-icon-badge"><i class="bi <?= e($item['icon']); ?>"></i></span>
                        </div>
                        <div class="ge-service-body">
                            <h3 class="h5 fw-bold mb-2"><?= e($item['title']); ?></h3>
                            <p class="small text-muted mb-3"><?= e($item['short_description']); ?></p>
                            <a href="immigration-details.php?slug=<?= e($item['slug']); ?>" class="ge-read-more">
                                View Program Details <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-5 p-4 p-md-5 rounded-4 bg-light-blue-ge d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h3 class="h4 fw-bold mb-1">Not sure which immigration stream fits your profile?</h3>
                <p class="small text-muted mb-0">Complete our preliminary eligibility assessment or speak with a counsellor.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="eligibility-assessment.php" class="ge-btn-navy">Check Eligibility</a>
                <button type="button" class="ge-btn-primary" data-bs-toggle="modal" data-bs-target="#globalEraEnquiryModal" data-service="Immigration / PR">
                    Free Consultation
                </button>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>

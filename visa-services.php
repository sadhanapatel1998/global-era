<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Visa Services | Job Recruiters Pvt. Ltd.';
$metaDescription = 'Comprehensive visa documentation support for Student, Work, Visitor, Business, Family, Spouse, Super, and PR visas.';
$metaKeywords = 'Visa Services, Student Visa, Work Visa, Visitor Visa, Super Visa, PR Visa';
$activePage = 'visa-services';

$breadcrumbTitle = 'Visa Services';
$breadcrumbCurrent = 'Visa Services';
$breadcrumbSubtitle = 'End-to-end documentation checklists, form review, and filing guidance across major visa categories.';
$breadcrumbBanner = ge_image('assets/images/banners/visa-banner.webp', 'https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1920&q=80');

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 700px;">
            <span class="ge-eyebrow">Visa Categories</span>
            <h2 class="ge-section-title">All Visa &amp; Mobility Services</h2>
            <p class="ge-section-subtitle mx-auto">Select a visa category below to view eligibility criteria, required documents, and step-by-step workflows.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($geData['visa_services'] as $i => $item): ?>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 60; ?>">
                    <article class="ge-service-card">
                        <div class="ge-service-img-wrap">
                            <img src="<?= e($item['image']); ?>" alt="<?= e($item['title']); ?>" loading="lazy">
                            <span class="ge-service-icon-badge"><i class="bi <?= e($item['icon']); ?>"></i></span>
                        </div>
                        <div class="ge-service-body">
                            <h3 class="h5 fw-bold mb-2"><?= e($item['title']); ?></h3>
                            <p class="small text-muted mb-3"><?= e($item['short_description']); ?></p>
                            <a href="visa-details.php?slug=<?= e($item['slug']); ?>" class="ge-read-more">
                                Read More <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>

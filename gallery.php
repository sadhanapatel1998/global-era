<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Gallery | Job Recruiters Pvt. Ltd.';
$metaDescription = 'Explore Job Recruiters Pvt. Ltd. counselling moments, international campuses, and student milestones.';
$metaKeywords = 'Job Recruiters Pvt. Ltd. Gallery, Student Counselling, International Campuses';
$activePage = 'gallery';

$breadcrumbTitle = 'Photo Gallery';
$breadcrumbCurrent = 'Gallery';
$breadcrumbSubtitle = 'Moments from counselling sessions, test prep, and international academic life.';
$breadcrumbBanner = ge_image('assets/images/banners/gallery-banner.webp', 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1920&q=80');

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($geData['gallery'] as $i => $item): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 70; ?>">
                    <a href="<?= e($item['image']); ?>" class="glightbox d-block ge-service-card" data-gallery="ge-gallery" data-title="<?= e($item['title']); ?>">
                        <div class="ge-service-img-wrap">
                            <img src="<?= e($item['image']); ?>" alt="<?= e($item['title']); ?>" loading="lazy">
                        </div>
                        <div class="p-3 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-primary-ge small"><?= e($item['title']); ?></span>
                            <span class="badge bg-light text-secondary-ge border"><?= e($item['category']); ?></span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>

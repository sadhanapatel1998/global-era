<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Study Abroad Programs | Job Recruiters Pvt. Ltd.';
$metaDescription = 'Explore study abroad opportunities in Canada, Australia, USA, UK, Germany, New Zealand, and Europe with Job Recruiters Pvt. Ltd..';
$metaKeywords = 'Study Abroad, Study in Canada, Study in Australia, Study in UK, Study in USA, Job Recruiters Pvt. Ltd.';
$activePage = 'study-abroad';

$breadcrumbTitle = 'Study Abroad';
$breadcrumbCurrent = 'Study Abroad';
$breadcrumbSubtitle = 'Personalized university shortlisting, admissions guidance, SOP support, and student visa assistance.';
$breadcrumbBanner = ge_image('assets/images/banners/study-abroad-banner.webp', 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1920&q=80');

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 700px;">
            <span class="ge-eyebrow">International Education</span>
            <h2 class="ge-section-title">Choose Your Study Destination</h2>
            <p class="ge-section-subtitle mx-auto">Compare leading higher-education destinations, intake schedules, and post-study work opportunities.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($geData['study_abroad'] as $i => $item): ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 70; ?>">
                    <article class="ge-service-card">
                        <div class="ge-service-img-wrap">
                            <img src="<?= e($item['image']); ?>" alt="<?= e($item['title']); ?>" loading="lazy">
                            <span class="ge-service-icon-badge"><i class="bi <?= e($item['icon']); ?>"></i></span>
                        </div>
                        <div class="ge-service-body">
                            <h3 class="h5 fw-bold mb-2"><?= e($item['title']); ?></h3>
                            <p class="small text-muted mb-3"><?= e($item['short_description']); ?></p>
                            <a href="study-details.php?slug=<?= e($item['slug']); ?>" class="ge-read-more">
                                Explore Program <i class="bi bi-arrow-right"></i>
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

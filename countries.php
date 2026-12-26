<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Popular Destinations | Job Recruiters Pvt. Ltd.';
$metaDescription = 'Explore top global study and migration destinations including Canada, Australia, UK, USA, Germany, New Zealand, France, and Ireland.';
$metaKeywords = 'Study Destinations, Canada, Australia, UK, USA, Germany, New Zealand, France, Ireland';
$activePage = 'countries';

$breadcrumbTitle = 'Study & Migration Destinations';
$breadcrumbCurrent = 'Countries';
$breadcrumbSubtitle = 'Discover academic intakes, key highlights, and visa pathways across our featured global destinations.';
$breadcrumbBanner = ge_image('assets/images/banners/countries-banner.webp', 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=1920&q=80');

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($geData['countries'] as $i => $country): ?>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 60; ?>">
                    <div class="ge-country-card">
                        <img src="<?= e($country['image']); ?>" alt="<?= e($country['name']); ?>" loading="lazy">
                        <div class="ge-country-overlay">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <img src="https://flagcdn.com/w80/<?= e($country['flag_code']); ?>.png" alt="<?= e($country['name']); ?> flag" class="ge-flag-circle ge-flag-circle-lg" loading="lazy">
                                <h2 class="h4 text-white fw-bold mb-0"><?= e($country['name']); ?></h2>
                            </div>
                            <p class="small text-white-50 mb-3"><?= e($country['short_description']); ?></p>
                            <a href="country-details.php?slug=<?= e($country['slug']); ?>" class="ge-country-link">
                                Explore Country <i class="bi bi-arrow-right"></i>
                            </a>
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

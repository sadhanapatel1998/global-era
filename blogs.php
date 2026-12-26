<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Blogs & Guides | Job Recruiters Pvt. Ltd.';
$metaDescription = 'Read practical guides on study abroad destinations, student visas, essential documents, and IELTS/PTE preparation.';
$metaKeywords = 'Study Abroad Blog, Visa Guides, IELTS vs PTE, Job Recruiters Pvt. Ltd.';
$activePage = 'blogs';

$breadcrumbTitle = 'Blogs & Guides';
$breadcrumbCurrent = 'Blogs';
$breadcrumbSubtitle = 'Insights, checklists, and practical guidance for international students and skilled applicants.';
$breadcrumbBanner = ge_image('assets/images/banners/blog-banner.webp', 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=1920&q=80');

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($geData['blogs'] as $i => $blog): ?>
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="<?= ($i % 2) * 80; ?>">
                    <article class="ge-blog-card">
                        <img src="<?= e($blog['image']); ?>" alt="<?= e($blog['title']); ?>" class="ge-blog-img" loading="lazy">
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                                <span class="badge bg-light text-secondary-ge border"><?= e($blog['category']); ?></span>
                                <span><?= e($blog['date']); ?></span>
                            </div>
                            <h2 class="h4 fw-bold mb-2"><?= e($blog['title']); ?></h2>
                            <p class="text-muted mb-3"><?= e($blog['excerpt']); ?></p>
                            <a href="blog-details.php?slug=<?= e($blog['slug']); ?>" class="ge-read-more">
                                Read Full Article <i class="bi bi-arrow-right"></i>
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

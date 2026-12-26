<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$slug = trim($_GET['slug'] ?? '');
$blog = ge_find_by_slug($geData['blogs'], $slug);

if (!$blog) {
    ge_abort_404();
}

$pageTitle = $blog['meta_title'] ?: ($blog['title'] . ' | Job Recruiters Pvt. Ltd.');
$metaDescription = $blog['meta_description'] ?: $blog['excerpt'];
$metaKeywords = $blog['category'] . ', ' . $blog['title'] . ', Job Recruiters Pvt. Ltd.';
$activePage = 'blog-details';

$breadcrumbTitle = $blog['title'];
$breadcrumbCurrent = 'Article';
$breadcrumbParent = 'Blogs';
$breadcrumbParentUrl = 'blogs.php';
$breadcrumbSubtitle = $blog['category'] . ' • ' . $blog['date'];
$breadcrumbBanner = $blog['image'];

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <article>
                    <img src="<?= e($blog['image']); ?>" alt="<?= e($blog['title']); ?>" class="w-100 rounded-4 mb-4" style="max-height: 440px; object-fit: cover;">
                    <div class="d-flex flex-wrap gap-3 small text-muted mb-4">
                        <span><i class="bi bi-person me-1 text-secondary-ge"></i><?= e($blog['author']); ?></span>
                        <span><i class="bi bi-calendar3 me-1 text-secondary-ge"></i><?= e($blog['date']); ?></span>
                        <span><i class="bi bi-tag me-1 text-secondary-ge"></i><?= e($blog['category']); ?></span>
                    </div>
                    <div class="ge-blog-content">
                        <?= $blog['content']; ?>
                    </div>
                </article>
            </div>

            <div class="col-lg-4">
                <aside class="ge-detail-sidebar">
                    <div class="ge-sidebar-card">
                        <h3 class="h5 fw-bold mb-3">Recent Articles</h3>
                        <nav class="ge-sidebar-nav d-flex flex-column gap-2">
                            <?php foreach ($geData['blogs'] as $b): ?>
                                <a href="blog-details.php?slug=<?= e($b['slug']); ?>" class="<?= $b['slug'] === $blog['slug'] ? 'active' : ''; ?>">
                                    <span><?= e($b['title']); ?></span>
                                </a>
                            <?php endforeach; ?>
                        </nav>
                    </div>
                    <div class="ge-sidebar-card bg-light-blue-ge border-0">
                        <h3 class="h5 fw-bold mb-2">Have Questions?</h3>
                        <p class="small text-muted mb-3">Book a free consultation with Job Recruiters Pvt. Ltd. to discuss your study or visa plans.</p>
                        <button type="button" class="ge-btn-primary w-100 justify-content-center" data-bs-toggle="modal" data-bs-target="#globalEraEnquiryModal" data-service="General Consultation">
                            Free Consultation
                        </button>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>

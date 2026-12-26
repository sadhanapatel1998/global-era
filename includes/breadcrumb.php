<?php
/**
 * Global Era - Internal Page Breadcrumb Banner
 *
 * Expected variables before include:
 *   $breadcrumbTitle (string)
 *   $breadcrumbCurrent (string)
 *   $breadcrumbBanner (string, optional image URL)
 *   $breadcrumbSubtitle (string, optional)
 */
$bcTitle = $breadcrumbTitle ?? 'Job Recruiters Pvt. Ltd.';
$bcCurrent = $breadcrumbCurrent ?? $bcTitle;
$bcBanner = $breadcrumbBanner ?? ge_image('assets/images/banners/default-banner.webp', 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1920&q=80');
$bcSubtitle = $breadcrumbSubtitle ?? '';
?>
<section class="ge-breadcrumb-section" style="background-image: url('<?= e($bcBanner); ?>');">
    <div class="ge-breadcrumb-overlay"></div>
    <div class="container position-relative z-2">
        <div class="ge-breadcrumb-content" data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb ge-breadcrumb-list mb-3">
                    <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house-door me-1"></i>Home</a></li>
                    <?php if (!empty($breadcrumbParent) && !empty($breadcrumbParentUrl)): ?>
                        <li class="breadcrumb-item"><a href="<?= e($breadcrumbParentUrl); ?>"><?= e($breadcrumbParent); ?></a></li>
                    <?php endif; ?>
                    <li class="breadcrumb-item active" aria-current="page"><?= e($bcCurrent); ?></li>
                </ol>
            </nav>
            <h1 class="ge-breadcrumb-title"><?= e($bcTitle); ?></h1>
            <?php if ($bcSubtitle !== ''): ?>
                <p class="ge-breadcrumb-subtitle mb-0"><?= e($bcSubtitle); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>

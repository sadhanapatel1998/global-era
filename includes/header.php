<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/data.php';

$pageTitle = $pageTitle ?? GE_DEFAULT_TITLE;
$metaDescription = $metaDescription ?? GE_DEFAULT_DESCRIPTION;
$metaKeywords = $metaKeywords ?? GE_DEFAULT_KEYWORDS;
$activePage = $activePage ?? 'home';
$canonicalUrl = ge_canonical_url();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle); ?></title>
    <meta name="description" content="<?= e($metaDescription); ?>">
    <meta name="keywords" content="<?= e($metaKeywords); ?>">
    <link rel="canonical" href="<?= e($canonicalUrl); ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($pageTitle); ?>">
    <meta property="og:description" content="<?= e($metaDescription); ?>">
    <meta property="og:url" content="<?= e($canonicalUrl); ?>">
    <meta property="og:site_name" content="<?= e(GE_SITE_NAME); ?>">

    <!-- Google Fonts: Sora & Muli / Mulish -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;500;600;700&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <!-- Swiper.js CSS -->
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <!-- AOS CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- GLightbox CSS -->
    <link href="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/css/glightbox.min.css" rel="stylesheet">

    <!-- Custom Stylesheets -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">

    <!-- Organization Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "<?= e(GE_SITE_NAME); ?>",
        "description": "<?= e(GE_TAGLINE); ?>",
        "url": "<?= e(GE_BASE_URL); ?>",
        "email": "<?= e(GE_EMAIL); ?>",
        "telephone": "<?= e(GE_PHONE_DISPLAY); ?>"
    }
    </script>
</head>
<body>
    <a class="visually-hidden-focusable ge-skip-link" href="#main-content">Skip to main content</a>

    <!-- Top Utility Bar (Visible on Mobile, Tablet & Desktop) -->
    <div class="ge-topbar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center py-2 gap-2">
                <div class="ge-topbar-tagline d-none d-lg-flex align-items-center gap-2">
                    <i class="bi bi-globe2"></i>
                    <div class="ge-topbar-ticker" aria-live="polite">
                        <span class="ge-ticker-item active"><?= e(GE_TAGLINE); ?></span>
                        <span class="ge-ticker-item">Study • Work • Settle Abroad</span>
                        <span class="ge-ticker-item">Transparent Visa &amp; Admission Guidance</span>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between justify-content-lg-end flex-grow-1 flex-lg-grow-0 gap-3 gap-xl-4 ge-topbar-info">
                    <a href="tel:<?= e(GE_PHONE_LINK); ?>" class="ge-topbar-link">
                        <i class="bi bi-telephone-fill me-1"></i> <?= e(GE_PHONE_DISPLAY); ?>
                    </a>
                    <a href="https://wa.me/<?= e(GE_WHATSAPP_NUMBER); ?>" target="_blank" rel="noopener noreferrer" class="ge-topbar-link">
                        <i class="fa-brands fa-whatsapp me-1 text-success"></i> WhatsApp
                    </a>
                    <a href="mailto:<?= e(GE_EMAIL); ?>" class="ge-topbar-link d-none d-xl-inline-flex">
                        <i class="bi bi-envelope me-1"></i> <?= e(GE_EMAIL); ?>
                    </a>
                    <span class="ge-topbar-divider d-none d-lg-inline-block"></span>
                    <a href="eligibility-assessment.php" class="ge-topbar-link fw-semibold d-none d-lg-inline-flex">Eligibility Check</a>
                    <button type="button" class="ge-topbar-link bg-transparent border-0 p-0 fw-semibold" data-bs-toggle="modal" data-bs-target="#globalEraEnquiryModal" data-service="General Consultation">Free Consultation</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Sticky Boxed-Tab Header -->
    <header class="ge-header sticky-top" id="geMainHeader">
        <nav class="navbar navbar-expand-xl ge-navbar py-0" aria-label="Primary Navigation">
            <div class="container">
                <div class="ge-nav-shell d-flex align-items-stretch justify-content-between w-100">
                    <!-- Brand Logo Cell -->
                    <a class="navbar-brand ge-brand ge-brand-cell m-0" href="index.php" aria-label="Global Era Home">
                        <img src="<?= e(ge_logo_src('light')); ?>"
                             alt="Global Era – Immigration & Overseas Education"
                             class="ge-logo-img"
                             width="210"
                             height="56"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='inline-flex';">
                        <span class="ge-logo-fallback" style="display:none;">
                            <span class="ge-logo-mark">G</span>
                            <span class="ge-logo-text-wrap">
                                <span class="ge-logo-name">GLOBAL <span>ERA</span></span>
                                <span class="ge-logo-sub">Immigration &amp; Overseas Education</span>
                            </span>
                        </span>
                    </a>

                    <!-- Mobile Controls -->
                    <div class="d-flex align-items-center px-2 d-xl-none">
                        <button class="navbar-toggler ge-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#geMobileMenu" aria-controls="geMobileMenu" aria-label="Toggle navigation">
                            <i class="bi bi-list fs-2"></i>
                        </button>
                    </div>

                    <!-- Desktop Boxed-Tab Navigation -->
                    <div class="collapse navbar-collapse justify-content-end" id="geDesktopNav">
                        <ul class="navbar-nav align-items-xl-stretch ge-nav-list">
                            <li class="nav-item ge-tab-item ge-tab-red">
                                <a class="nav-link ge-nav-link <?= ge_is_active($activePage, 'home'); ?>" href="index.php">Home</a>
                            </li>
                            <li class="nav-item ge-tab-item ge-tab-navy">
                                <a class="nav-link ge-nav-link <?= ge_is_active($activePage, 'about'); ?>" href="about.php">About Us</a>
                            </li>

                            <!-- Immigration -->
                            <li class="nav-item dropdown ge-dropdown ge-tab-item ge-tab-gold">
                                <a class="nav-link ge-nav-link dropdown-toggle <?= ge_is_active($activePage, ['immigration', 'immigration-details']); ?>" href="immigration.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Immigration
                                </a>
                                <div class="dropdown-menu ge-mega-menu ge-mega-md p-3">
                                    <div class="row g-2">
                                        <div class="col-12 mb-1">
                                            <span class="ge-mega-heading">Skilled &amp; PR Pathways</span>
                                        </div>
                                        <?php foreach ($geData['immigration_services'] as $item): ?>
                                            <div class="col-6">
                                                <a class="dropdown-item ge-mega-item" href="immigration-details.php?slug=<?= e($item['slug']); ?>">
                                                    <i class="bi <?= e($item['icon']); ?> me-2"></i><?= e($item['title']); ?>
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                        <div class="col-12 pt-2 mt-1 border-top">
                                            <a href="immigration.php" class="ge-mega-all">View All Immigration Programs <i class="bi bi-arrow-right ms-1"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- Study Abroad -->
                            <li class="nav-item dropdown ge-dropdown ge-tab-item ge-tab-red">
                                <a class="nav-link ge-nav-link dropdown-toggle <?= ge_is_active($activePage, ['study-abroad', 'study-details', 'countries', 'country-details']); ?>" href="study-abroad.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Study Abroad
                                </a>
                                <div class="dropdown-menu ge-mega-menu ge-mega-md p-3">
                                    <div class="row g-2">
                                        <div class="col-12 mb-1">
                                            <span class="ge-mega-heading">Top Study Destinations</span>
                                        </div>
                                        <?php foreach ($geData['study_abroad'] as $item): ?>
                                            <div class="col-6">
                                                <a class="dropdown-item ge-mega-item" href="study-details.php?slug=<?= e($item['slug']); ?>">
                                                    <i class="bi <?= e($item['icon']); ?> me-2"></i><?= e($item['title']); ?>
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                        <div class="col-12 pt-2 mt-1 border-top d-flex justify-content-between">
                                            <a href="study-abroad.php" class="ge-mega-all">All Study Programs <i class="bi bi-arrow-right ms-1"></i></a>
                                            <a href="countries.php" class="ge-mega-all">Country Guides <i class="bi bi-globe ms-1"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- Work Abroad -->
                            <li class="nav-item dropdown ge-dropdown ge-tab-item ge-tab-navy">
                                <a class="nav-link ge-nav-link dropdown-toggle <?= ge_is_active($activePage, ['work-abroad', 'work-details']); ?>" href="work-abroad.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Work Abroad
                                </a>
                                <ul class="dropdown-menu ge-dropdown-menu">
                                    <?php foreach ($geData['work_abroad'] as $item): ?>
                                        <li>
                                            <a class="dropdown-item ge-dropdown-item" href="work-details.php?slug=<?= e($item['slug']); ?>">
                                                <?= e($item['title']); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item ge-dropdown-item fw-semibold text-danger" href="work-abroad.php">All Work Programs</a></li>
                                </ul>
                            </li>

                            <!-- Visa Services -->
                            <li class="nav-item dropdown ge-dropdown ge-tab-item ge-tab-gold">
                                <a class="nav-link ge-nav-link dropdown-toggle <?= ge_is_active($activePage, ['visa-services', 'visa-details']); ?>" href="visa-services.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Visa Services
                                </a>
                                <div class="dropdown-menu ge-mega-menu ge-mega-md p-3">
                                    <div class="row g-2">
                                        <div class="col-12 mb-1">
                                            <span class="ge-mega-heading">Visa Categories</span>
                                        </div>
                                        <?php foreach ($geData['visa_services'] as $item): ?>
                                            <div class="col-6">
                                                <a class="dropdown-item ge-mega-item" href="visa-details.php?slug=<?= e($item['slug']); ?>">
                                                    <i class="bi <?= e($item['icon']); ?> me-2"></i><?= e($item['title']); ?>
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                        <div class="col-12 pt-2 mt-1 border-top">
                                            <a href="visa-services.php" class="ge-mega-all">Explore All Visa Services <i class="bi bi-arrow-right ms-1"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- Coaching -->
                            <li class="nav-item dropdown ge-dropdown ge-tab-item ge-tab-navy">
                                <a class="nav-link ge-nav-link dropdown-toggle <?= ge_is_active($activePage, ['coaching', 'coaching-details', 'eligibility']); ?>" href="coaching.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Coaching
                                </a>
                                <ul class="dropdown-menu ge-dropdown-menu">
                                    <?php foreach ($geData['coaching_programs'] as $item): ?>
                                        <li>
                                            <a class="dropdown-item ge-dropdown-item" href="coaching-details.php?slug=<?= e($item['slug']); ?>">
                                                <?= e($item['title']); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item ge-dropdown-item fw-semibold" href="eligibility-assessment.php"><i class="bi bi-clipboard-check me-2 text-danger"></i>Eligibility Assessment</a></li>
                                </ul>
                            </li>

                            <!-- Resources -->
                            <li class="nav-item dropdown ge-dropdown ge-tab-item ge-tab-gold">
                                <a class="nav-link ge-nav-link dropdown-toggle <?= ge_is_active($activePage, ['blogs', 'blog-details', 'events', 'gallery', 'faqs']); ?>" href="blogs.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Resources
                                </a>
                                <ul class="dropdown-menu ge-dropdown-menu">
                                    <li><a class="dropdown-item ge-dropdown-item" href="blogs.php">Blogs &amp; Guides</a></li>
                                    <li><a class="dropdown-item ge-dropdown-item" href="events.php">Events &amp; Webinars</a></li>
                                    <li><a class="dropdown-item ge-dropdown-item" href="gallery.php">Gallery</a></li>
                                    <li><a class="dropdown-item ge-dropdown-item" href="faqs.php">FAQs</a></li>
                                </ul>
                            </li>

                            <!-- Contact Us Nav Link -->
                            <li class="nav-item ge-tab-item">
                                <a class="nav-link ge-nav-link <?= ge_is_active($activePage, 'contact'); ?>" href="contact.php">Contact Us</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Mobile Offcanvas Menu -->
    <div class="offcanvas offcanvas-end ge-offcanvas" tabindex="-1" id="geMobileMenu" aria-labelledby="geMobileMenuLabel">
        <div class="offcanvas-header border-bottom">
            <a class="navbar-brand ge-brand" href="index.php" id="geMobileMenuLabel">
                <img src="<?= e(ge_logo_src('light')); ?>"
                     alt="Global Era"
                     class="ge-logo-img"
                     height="40"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='inline-flex';">
                <span class="ge-logo-fallback" style="display:none;">
                    <span class="ge-logo-mark">G</span>
                    <span class="ge-logo-text-wrap">
                        <span class="ge-logo-name">GLOBAL <span>ERA</span></span>
                    </span>
                </span>
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between">
            <ul class="list-unstyled ge-mobile-nav mb-4">
                <li><a href="index.php" class="ge-mobile-link <?= ge_is_active($activePage, 'home'); ?>">Home</a></li>
                <li><a href="about.php" class="ge-mobile-link <?= ge_is_active($activePage, 'about'); ?>">About Us</a></li>

                <!-- Immigration Mobile Submenu -->
                <li>
                    <button class="ge-mobile-collapse-btn" type="button" data-bs-toggle="collapse" data-bs-target="#mobImmigration" aria-expanded="false">
                        <span>Immigration</span><i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="collapse" id="mobImmigration">
                        <ul class="list-unstyled ge-mobile-sub">
                            <li><a href="immigration.php">All Immigration Programs</a></li>
                            <?php foreach ($geData['immigration_services'] as $item): ?>
                                <li><a href="immigration-details.php?slug=<?= e($item['slug']); ?>"><?= e($item['title']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </li>

                <!-- Study Abroad Mobile Submenu -->
                <li>
                    <button class="ge-mobile-collapse-btn" type="button" data-bs-toggle="collapse" data-bs-target="#mobStudy" aria-expanded="false">
                        <span>Study Abroad</span><i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="collapse" id="mobStudy">
                        <ul class="list-unstyled ge-mobile-sub">
                            <li><a href="study-abroad.php">All Study Programs</a></li>
                            <li><a href="countries.php">Popular Countries</a></li>
                            <?php foreach ($geData['study_abroad'] as $item): ?>
                                <li><a href="study-details.php?slug=<?= e($item['slug']); ?>"><?= e($item['title']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </li>

                <!-- Work Abroad Mobile Submenu -->
                <li>
                    <button class="ge-mobile-collapse-btn" type="button" data-bs-toggle="collapse" data-bs-target="#mobWork" aria-expanded="false">
                        <span>Work Abroad</span><i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="collapse" id="mobWork">
                        <ul class="list-unstyled ge-mobile-sub">
                            <li><a href="work-abroad.php">All Work Programs</a></li>
                            <?php foreach ($geData['work_abroad'] as $item): ?>
                                <li><a href="work-details.php?slug=<?= e($item['slug']); ?>"><?= e($item['title']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </li>

                <!-- Visa Services Mobile Submenu -->
                <li>
                    <button class="ge-mobile-collapse-btn" type="button" data-bs-toggle="collapse" data-bs-target="#mobVisa" aria-expanded="false">
                        <span>Visa Services</span><i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="collapse" id="mobVisa">
                        <ul class="list-unstyled ge-mobile-sub">
                            <li><a href="visa-services.php">All Visa Services</a></li>
                            <?php foreach ($geData['visa_services'] as $item): ?>
                                <li><a href="visa-details.php?slug=<?= e($item['slug']); ?>"><?= e($item['title']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </li>

                <!-- Coaching Mobile Submenu -->
                <li>
                    <button class="ge-mobile-collapse-btn" type="button" data-bs-toggle="collapse" data-bs-target="#mobCoaching" aria-expanded="false">
                        <span>Coaching</span><i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="collapse" id="mobCoaching">
                        <ul class="list-unstyled ge-mobile-sub">
                            <li><a href="coaching.php">All Coaching Programs</a></li>
                            <?php foreach ($geData['coaching_programs'] as $item): ?>
                                <li><a href="coaching-details.php?slug=<?= e($item['slug']); ?>"><?= e($item['title']); ?></a></li>
                            <?php endforeach; ?>
                            <li><a href="eligibility-assessment.php">Eligibility Assessment</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Resources Mobile Submenu -->
                <li>
                    <button class="ge-mobile-collapse-btn" type="button" data-bs-toggle="collapse" data-bs-target="#mobResources" aria-expanded="false">
                        <span>Resources</span><i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="collapse" id="mobResources">
                        <ul class="list-unstyled ge-mobile-sub">
                            <li><a href="blogs.php">Blogs &amp; Guides</a></li>
                            <li><a href="events.php">Events &amp; Webinars</a></li>
                            <li><a href="gallery.php">Gallery</a></li>
                            <li><a href="faqs.php">FAQs</a></li>
                        </ul>
                    </div>
                </li>

                <li><a href="contact.php" class="ge-mobile-link <?= ge_is_active($activePage, 'contact'); ?>">Contact Us</a></li>
            </ul>

            <div class="pt-3 border-top">
                <button type="button"
                        class="ge-btn-primary w-100 justify-content-center mb-3"
                        data-bs-dismiss="offcanvas"
                        data-bs-toggle="modal"
                        data-bs-target="#globalEraEnquiryModal"
                        data-service="General Consultation">
                    Free Consultation
                </button>
                <div class="small text-muted">
                    <div class="mb-1"><i class="bi bi-telephone me-2 text-danger"></i><?= e(GE_PHONE_DISPLAY); ?></div>
                    <div><i class="bi bi-envelope me-2 text-danger"></i><?= e(GE_EMAIL); ?></div>
                </div>
            </div>
        </div>
    </div>

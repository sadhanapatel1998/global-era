<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Job Recruiters Pvt. Ltd. | Immigration, Visa Consultancy & Overseas Education';
$metaDescription = 'Explore global opportunities to study, work, and settle abroad with transparent, personalized guidance from Job Recruiters Pvt. Ltd..';
$metaKeywords = 'Job Recruiters Pvt. Ltd., study abroad, immigration consultancy, student visa, work visa, permanent residency, IELTS coaching';
$activePage = 'home';

$csrfToken = ge_csrf_token();

$heroSlides = [
    [
        'kicker' => 'Overseas Education & Immigration',
        'title' => 'Your Future Has No Borders.',
        'text' => 'Explore global opportunities to study, work, and settle abroad with transparent, personalized guidance from Global Era.',
        'image' => ge_image('assets/images/banners/hero-1.webp', 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1920&q=80'),
        'cta_link' => 'study-abroad.php',
        'cta_label' => 'Explore Opportunities'
    ],
    [
        'kicker' => 'Global Study Destinations',
        'title' => 'World-Class Campuses Await You.',
        'text' => 'Get structured support for university shortlisting, SOP preparation, scholarships, and student visa documentation.',
        'image' => ge_image('assets/images/banners/hero-2.webp', 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1920&q=80'),
        'cta_link' => 'countries.php',
        'cta_label' => 'Explore Destinations'
    ],
    [
        'kicker' => 'Skilled Migration & Work Visas',
        'title' => 'Take Your Career Beyond Borders.',
        'text' => 'Navigate Canada Express Entry, Australia SkillSelect, Germany Opportunity Card, and global work visa routes clearly.',
        'image' => ge_image('assets/images/banners/hero-3.webp', 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1920&q=80'),
        'cta_link' => 'immigration.php',
        'cta_label' => 'View Immigration Pathways'
    ]
];

ob_start();
?>

<!-- =======================================================================
     SECTION 01: UNIQUE DARK NAVY ARCHITECTURAL HERO WITH BG IMAGE
======================================================================= -->
<?php
$heroBgImage = ge_image(
    'assets/images/banners/hero-bg.webp',
    'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1920&q=80'
);
?>
<section class="ge-hero-section" style="background-image: url('<?= e($heroBgImage); ?>');">
    <div class="ge-hero-bg-glow" aria-hidden="true"></div>
    <div class="container position-relative z-2">
        <div class="row align-items-center g-4 g-lg-5">
            <!-- Left: Editorial Headline, CTAs & Destination Pills -->
            <div class="col-lg-7">
                <div class="ge-hero-badge">
                    <span class="ge-hero-badge-dot"></span>
                    Immigration &amp; Overseas Education
                </div>
                <h1 class="ge-hero-title">
                    <span class="ge-hero-line-1">Your Future Has</span>
                    <span class="ge-hero-line-2" aria-live="polite">
                        <span id="geHeroTypewriter" class="ge-hero-typewriter"
                            data-words='["No Borders", "Global Horizons", "Endless Opportunities"]'>No
                            Borders</span><span class="ge-type-cursor" aria-hidden="true"></span>
                    </span>
                </h1>
                <p class="ge-hero-text">
                    Explore global opportunities to study, work, and settle abroad with transparent, personalized
                    guidance from Job Recruiters Pvt. Ltd..
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4 pb-2">
                    <a href="study-abroad.php" class="ge-btn-primary">
                        Explore Opportunities <i class="bi bi-arrow-right"></i>
                    </a>
                    <button type="button" class="ge-btn-outline ge-btn-outline-white" data-bs-toggle="modal"
                        data-bs-target="#globalEraEnquiryModal" data-service="General Consultation">
                        Book Free Consultation
                    </button>
                </div>

                <!-- Destination Quick Links -->
                <div class="ge-hero-dest-wrap">
                    <div class="small text-white-50 fw-semibold text-uppercase mb-2"
                        style="letter-spacing: 0.08em; font-size: 0.72rem;">
                        Popular Destinations
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="country-details.php?slug=canada" class="ge-hero-flag-btn" title="Canada"
                            aria-label="Canada"><img src="https://flagcdn.com/w80/ca.png" alt="Canada"></a>
                        <a href="country-details.php?slug=australia" class="ge-hero-flag-btn" title="Australia"
                            aria-label="Australia"><img src="https://flagcdn.com/w80/au.png" alt="Australia"></a>
                        <a href="country-details.php?slug=united-kingdom" class="ge-hero-flag-btn"
                            title="United Kingdom" aria-label="United Kingdom"><img src="https://flagcdn.com/w80/gb.png"
                                alt="United Kingdom"></a>
                        <a href="country-details.php?slug=united-states" class="ge-hero-flag-btn" title="United States"
                            aria-label="United States"><img src="https://flagcdn.com/w80/us.png"
                                alt="United States"></a>
                        <a href="country-details.php?slug=germany" class="ge-hero-flag-btn" title="Germany"
                            aria-label="Germany"><img src="https://flagcdn.com/w80/de.png" alt="Germany"></a>
                        <a href="country-details.php?slug=new-zealand" class="ge-hero-flag-btn" title="New Zealand"
                            aria-label="New Zealand"><img src="https://flagcdn.com/w80/nz.png" alt="New Zealand"></a>
                    </div>
                </div>
            </div>

            <!-- Right: Generous Consultation Card -->
            <div class="col-lg-5">
                <div class="ge-hero-form-card ms-lg-auto">
                    <div
                        class="ge-hero-form-head d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                        <div>
                            <span class="d-block text-uppercase fw-bold text-secondary-ge"
                                style="font-size: 0.7rem; letter-spacing: 0.1em;">Free Profile Review</span>
                            <h2 class="h4 fw-bold text-primary-ge mb-0">Get a Free Consultation</h2>
                        </div>
                        <span class="ge-hero-form-icon"><i class="bi bi-compass"></i></span>
                    </div>

                    <form class="ge-ajax-form needs-validation" action="ajax/submit-enquiry.php" method="POST"
                        novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken); ?>">
                        <input type="hidden" name="form_source" value="Hero Consultation Card">
                        <div class="d-none" aria-hidden="true"><input type="text" name="website" tabindex="-1"
                                autocomplete="off"></div>

                        <div class="row g-2 g-sm-3">
                            <div class="col-12">
                                <div class="ge-input-icon-wrap">
                                    <i class="bi bi-person"></i>
                                    <input type="text" class="form-control ge-form-control" name="full_name"
                                        placeholder="Full Name *" required minlength="2">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="ge-input-icon-wrap">
                                    <i class="bi bi-envelope"></i>
                                    <input type="email" class="form-control ge-form-control" name="email"
                                        placeholder="Email Address *" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="ge-input-icon-wrap">
                                    <i class="bi bi-telephone"></i>
                                    <input type="tel" class="form-control ge-form-control" name="phone"
                                        placeholder="Phone Number *" required pattern="^[0-9+\-\s()]{7,20}$">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="ge-input-icon-wrap">
                                    <i class="bi bi-briefcase"></i>
                                    <select class="form-select ge-form-control" name="interested_service" required>
                                        <option value="">Interested Service *</option>
                                        <option value="Study Abroad">Study Abroad</option>
                                        <option value="Work Abroad">Work Abroad</option>
                                        <option value="Immigration / PR">Immigration / PR</option>
                                        <option value="Visitor Visa">Visitor Visa</option>
                                        <option value="Language Coaching">Language Coaching</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="ge-input-icon-wrap">
                                    <i class="bi bi-globe2"></i>
                                    <select class="form-select ge-form-control" name="preferred_country" required>
                                        <option value="">Preferred Country *</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Australia">Australia</option>
                                        <option value="United Kingdom">United Kingdom</option>
                                        <option value="United States">United States</option>
                                        <option value="Germany">Germany</option>
                                        <option value="New Zealand">New Zealand</option>
                                        <option value="Europe">Europe</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" name="consent" value="1"
                                        id="heroConsentInline" required>
                                    <label class="form-check-label" for="heroConsentInline">
                                        I accept the <a href="privacy-policy.php"
                                            class="text-decoration-underline">Privacy Policy</a> and request a callback.
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="ge-btn-primary w-100 justify-content-center py-2">
                                    <span class="ge-btn-text">Submit Enquiry</span>
                                    <i class="bi bi-arrow-right"></i>
                                    <span class="spinner-border spinner-border-sm ms-1 d-none ge-btn-spinner"
                                        role="status" aria-hidden="true"></span>
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="ge-hero-form-trust d-flex justify-content-between pt-3 mt-3 border-top">
                        <span><i class="bi bi-shield-check text-secondary-ge me-1"></i>Transparent Advice</span>
                        <span><i class="bi bi-person-check text-secondary-ge me-1"></i>1-on-1 Guidance</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =======================================================================
     SECTION 02: QUICK SERVICE CATEGORIES (FEATURE CARDS WITH WAVE & CIRCLE CTA)
======================================================================= -->
<section class="ge-quick-categories">
    <div class="container">
        <div class="row g-3 g-lg-4">
            <div class="col-lg-3 col-sm-6">
                <a href="study-abroad.php" class="ge-quick-strip-item ge-strip-red">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="ge-strip-icon"><i class="bi bi-mortarboard"></i></span>
                        <span class="ge-quick-index">01 / STUDY</span>
                    </div>
                    <h2 class="h5 fw-bold mb-2">Study Abroad</h2>
                    <p class="small">University admissions, course selection, SOP guidance, and student visa filing.</p>
                    <div class="mt-auto d-flex justify-content-end position-relative z-2">
                        <span class="ge-circle-arrow ge-arrow-red"><i class="bi bi-arrow-right"></i></span>
                    </div>
                    <svg class="ge-card-wave" viewBox="0 0 300 44" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,0 115,38 220,44 L0,44 Z" fill="currentColor" />
                    </svg>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6">
                <a href="work-abroad.php" class="ge-quick-strip-item ge-strip-blue">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="ge-strip-icon"><i class="bi bi-briefcase"></i></span>
                        <span class="ge-quick-index">02 / WORK</span>
                    </div>
                    <h2 class="h5 fw-bold mb-2">Work Abroad</h2>
                    <p class="small">Skilled worker permits, EU Blue Card, and employer-sponsored visa guidance.</p>
                    <div class="mt-auto d-flex justify-content-end position-relative z-2">
                        <span class="ge-circle-arrow ge-arrow-navy"><i class="bi bi-arrow-right"></i></span>
                    </div>
                    <svg class="ge-card-wave" viewBox="0 0 300 44" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,0 115,38 220,44 L0,44 Z" fill="currentColor" />
                    </svg>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6">
                <a href="immigration.php" class="ge-quick-strip-item ge-strip-gold">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="ge-strip-icon"><i class="bi bi-globe2"></i></span>
                        <span class="ge-quick-index">03 / MIGRATE</span>
                    </div>
                    <h2 class="h5 fw-bold mb-2">Migrate Abroad</h2>
                    <p class="small">Permanent residency pathways including Express Entry, PNP, and SkillSelect.</p>
                    <div class="mt-auto d-flex justify-content-end position-relative z-2">
                        <span class="ge-circle-arrow ge-arrow-red"><i class="bi bi-arrow-right"></i></span>
                    </div>
                    <svg class="ge-card-wave" viewBox="0 0 300 44" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,0 115,38 220,44 L0,44 Z" fill="currentColor" />
                    </svg>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6">
                <a href="visa-services.php" class="ge-quick-strip-item ge-strip-indigo">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="ge-strip-icon"><i class="bi bi-airplane"></i></span>
                        <span class="ge-quick-index">04 / VISIT</span>
                    </div>
                    <h2 class="h5 fw-bold mb-2">Visit Abroad</h2>
                    <p class="small">Tourist, family visit, business, and parent Super Visa documentation support.</p>
                    <div class="mt-auto d-flex justify-content-end position-relative z-2">
                        <span class="ge-circle-arrow ge-arrow-navy"><i class="bi bi-arrow-right"></i></span>
                    </div>
                    <svg class="ge-card-wave" viewBox="0 0 300 44" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,0 115,38 220,44 L0,44 Z" fill="currentColor" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- =======================================================================
     SECTION 03: ABOUT GLOBAL ERA
======================================================================= -->
<section class="ge-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="ge-about-media">
                    <div class="ge-about-dot-shape"></div>
                    <img src="assets/images/about/about-main.jpg"
                        alt="Job Recruiters Pvt. Ltd. education consultant guiding students" class="ge-about-main-img"
                        loading="lazy">
                    <img src="assets/images/about/about-small.jpg"
                        alt="International university students collaborating" class="ge-about-sub-img" loading="lazy">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="ge-eyebrow">About Job Recruiters Pvt. Ltd.</span>
                <h2 class="ge-section-title">Your Trusted Partner for Global Opportunities</h2>
                <p class="mb-4">
                    At Job Recruiters Pvt. Ltd., we believe international education and global mobility begin with
                    honest advice, thorough preparation, and clear communication. We support students, professionals,
                    and families at every stage—from choosing the right destination to organizing complete, compliant
                    visa files.
                </p>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="ge-feature-pill">
                            <i class="bi bi-person-check-fill"></i>
                            <h3 class="h6 fw-bold mb-0">Personalized Guidance</h3>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="ge-feature-pill">
                            <i class="bi bi-file-earmark-check-fill"></i>
                            <h3 class="h6 fw-bold mb-0">Application Assistance</h3>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="ge-feature-pill">
                            <i class="bi bi-compass-fill"></i>
                            <h3 class="h6 fw-bold mb-0">Country &amp; Course Selection</h3>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="ge-feature-pill">
                            <i class="bi bi-shield-check"></i>
                            <h3 class="h6 fw-bold mb-0">Transparent Process</h3>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-3">
                    <a href="about.php" class="ge-btn-navy">Learn More About Us <i
                            class="bi bi-arrow-right ms-1"></i></a>
                    <button type="button" class="ge-btn-outline" data-bs-toggle="modal"
                        data-bs-target="#globalEraEnquiryModal" data-service="General Consultation">
                        Speak to a Counsellor
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =======================================================================
     SECTION 04: POPULAR STUDY DESTINATIONS
======================================================================= -->
<section class="ge-section bg-light-ge">
    <div class="container">
        <div class="row align-items-end mb-4 gy-3">
            <div class="col-lg-8" data-aos="fade-up">
                <span class="ge-eyebrow">Explore The World</span>
                <h2 class="ge-section-title mb-2">Find Your Dream Study Destination</h2>
                <p class="ge-section-subtitle mb-0">Compare academic ecosystems, post-study work pathways, and intake
                    timelines across top international destinations.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="countries.php" class="ge-btn-outline">View All Countries <i
                        class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>

        <div class="swiper ge-country-swiper pb-5" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php foreach ($geData['countries'] as $country): ?>
                    <div class="swiper-slide">
                        <div class="ge-country-card">
                            <img src="<?= e($country['image']); ?>" alt="Study in <?= e($country['name']); ?>"
                                loading="lazy">
                            <div class="ge-country-overlay">
                                <div class="d-block d-md-flex align-items-center gap-2 mb-3">
                                    <img src="https://flagcdn.com/w80/<?= e($country['flag_code']); ?>.png"
                                        alt="<?= e($country['name']); ?> flag"
                                        class="ge-flag-circle ge-flag-circle-lg mb-2 mb-md-0" loading="lazy">

                                    <h5 class="text-white mb-0">
                                        <?= e($country['name']); ?>
                                    </h5>
                                </div>
                                <p class="small text-white-50 mb-4"><?= e($country['short_description']); ?></p>
                                <a href="country-details.php?slug=<?= e($country['slug']); ?>" class="ge-country-link">
                                    Explore Country <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- =======================================================================
     SECTION 05: VISA & IMMIGRATION SERVICES (EDITORIAL BENTO)
======================================================================= -->
<section class="ge-section">
    <div class="container">
        <div class="row align-items-end mb-5 gy-3">
            <div class="col-lg-8" data-aos="fade-up">
                <span class="ge-eyebrow">Our Expertise</span>
                <h2 class="ge-section-title mb-2">Comprehensive Solutions for Your Global Journey</h2>
                <p class="ge-section-subtitle mb-0">Structured documentation and advisory services tailored to students,
                    skilled workers, business travellers, and families.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="visa-services.php" class="ge-btn-outline">All Visa Services <i
                        class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>

        <div class="row g-4">
            <?php
            $homeVisas = array_slice($geData['visa_services'], 0, 6);
            foreach ($homeVisas as $index => $visa):
                if ($index < 2):
                    ?>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="<?= $index * 80; ?>">
                        <article class="ge-service-card ge-service-featured flex-md-row">
                            <div class="ge-service-img-wrap" style="min-width: 220px;">
                                <img src="<?= e($visa['image']); ?>" alt="<?= e($visa['title']); ?>" loading="lazy">
                            </div>
                            <div class="ge-service-body">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="ge-visa-pill">Featured Pathway</span>
                                    <span class="ge-visa-svg-box ge-visa-svg-sm"><?= ge_visa_svg($visa['slug']); ?></span>
                                </div>
                                <h3 class="h5 fw-bold mb-2"><?= e($visa['title']); ?></h3>
                                <p class="small mb-3"><?= e($visa['short_description']); ?></p>
                                <a href="visa-details.php?slug=<?= e($visa['slug']); ?>" class="ge-read-more">
                                    Explore Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php else: ?>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($index % 4) * 60; ?>">
                        <article class="ge-service-row-card">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="ge-visa-svg-box"><?= ge_visa_svg($visa['slug']); ?></span>
                                <span class="ge-visa-num">0<?= $index + 1; ?></span>
                            </div>
                            <h3 class="h5 fw-bold mb-2"><?= e($visa['title']); ?></h3>
                            <p class="small mb-3"><?= e($visa['short_description']); ?></p>
                            <a href="visa-details.php?slug=<?= e($visa['slug']); ?>" class="ge-read-more">
                                Read More <i class="bi bi-arrow-right"></i>
                            </a>
                        </article>
                    </div>
                    <?php
                endif;
            endforeach;
            ?>
        </div>
    </div>
</section>

<!-- =======================================================================
     SECTION 06: STUDY ABROAD SPLIT SECTION
======================================================================= -->
<section class="ge-section bg-light-blue-ge">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="ge-eyebrow">Overseas Education</span>
                <h2 class="ge-section-title">Take the First Step Towards World-Class Education</h2>
                <p class="mb-4">From selecting the right academic program to settling into your new campus, Job
                    Recruiters Pvt. Ltd. provides step-by-step guidance designed around your academic profile and career
                    aspirations.</p>
                <div class="row g-2 mb-4">
                    <?php
                    $studyFeatures = [
                        ['bi-building', 'University & Course Selection'],
                        ['bi-journal-text', 'Admission Guidance'],
                        ['bi-check2-square', 'Application Support'],
                        ['bi-award', 'Scholarship Guidance'],
                        ['bi-passport', 'Student Visa Assistance'],
                        ['bi-luggage', 'Pre-Departure Guidance']
                    ];
                    foreach ($studyFeatures as $feat):
                        ?>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center gap-2 bg-white px-3 py-2 rounded-3 border">
                                <span class="text-secondary-ge fs-5"><i class="bi <?= e($feat[0]); ?>"></i></span>
                                <span class="h6 fw-normal mb-0"><?= e($feat[1]); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="d-flex flex-wrap gap-3">
                    <a href="study-abroad.php" class="ge-btn-primary">Explore Study Programs <i
                            class="bi bi-arrow-right ms-1"></i></a>
                    <button type="button" class="ge-btn-outline" data-bs-toggle="modal"
                        data-bs-target="#globalEraEnquiryModal" data-service="Study Abroad">
                        Book Study Consultation
                    </button>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <img src="assets/images/about/study-split.jpg" alt="International university students studying together"
                    class="ge-study-split-img" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- =======================================================================
     SECTION 07: WHY CHOOSE GLOBAL ERA (EDITORIAL SPLIT LEDGER)
======================================================================= -->
<section class="ge-section pb-0">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-4" data-aos="fade-right">
                <span class="ge-eyebrow">Our Commitment</span>
                <h2 class="ge-section-title">Guidance That Goes Beyond Borders</h2>
                <p class="text-muted mb-4">We prioritize accuracy, transparency, and dedicated one-on-one support
                    throughout your application journey.</p>
                <button type="button" class="ge-btn-navy" data-bs-toggle="modal" data-bs-target="#globalEraEnquiryModal"
                    data-service="General Consultation">
                    Speak With an Advisor <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </div>
            <div class="col-lg-8" data-aos="fade-left">
                <div class="row g-4">
                    <?php
                    $whyItems = [
                        ['01', 'Personalized Counselling', 'Every profile is evaluated individually to recommend suitable countries, universities, and visa categories.'],
                        ['02', 'Country-Specific Guidance', 'Up-to-date insights aligned with official immigration portals for Canada, Australia, UK, USA, and Europe.'],
                        ['03', 'Transparent Application Process', 'Clear communication on requirements, official fees, and realistic timelines at every milestone.'],
                        ['04', 'Documentation Assistance', 'Structured checklists and thorough verification of academic, employment, and financial records.'],
                        ['05', 'Student-Focused Approach', 'Recommendations based on academic fit, career outcomes, and affordability—never one-size-fits-all.'],
                        ['06', 'End-to-End Support', 'Continuous assistance from initial profile evaluation through visa filing and pre-departure readiness.']
                    ];
                    foreach ($whyItems as $item):
                        ?>
                        <div class="col-md-6">
                            <div class="ge-ledger-item d-flex gap-3">
                                <span class="ge-ledger-num"><?= e($item[0]); ?></span>
                                <div>
                                    <h3 class="h6 fw-bold mb-1"><?= e($item[1]); ?></h3>
                                    <p class="small text-muted mb-0"><?= e($item[2]); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =======================================================================
     SECTION 08: FREE ELIGIBILITY ASSESSMENT
======================================================================= -->
<section class="ge-section">
    <div class="container">
        <div class="ge-eligibility-wrapper" data-aos="fade-up">
            <div class="row g-0">
                <div class="col-lg-5 ge-eligibility-left d-flex flex-column justify-content-between">
                    <div>
                        <span class="ge-badge-accent mb-3 d-inline-block">Preliminary Profile Check</span>
                        <h2 class="h2 text-white fw-bold mb-3">Free Eligibility Assessment</h2>
                        <p class="text-white-50 mb-4">
                            Share your academic background and destination preferences to receive a structured
                            preliminary review from our advisory team.
                        </p>
                        <img src="assets/images/about/form-img.jpg" alt="Student planning international education"
                            class="rounded-3 mb-4 w-100" style="max-height: 220px; object-fit: cover;" loading="lazy">
                    </div>
                    <div class="p-3 rounded-3 bg-white bg-opacity-10 small text-white-50">
                        <i class="bi bi-info-circle text-warning me-1"></i>
                        <strong>Disclaimer:</strong> This is a preliminary eligibility assessment only and does not
                        constitute a guarantee of visa or admission approval.
                    </div>
                </div>

                <div class="col-lg-7 ge-eligibility-right">
                    <h3 class="h4 fw-bold text-primary-ge mb-1">Check Your Profile Today</h3>
                    <p class="small text-muted mb-4">Complete all required fields for an accurate preliminary review.
                    </p>
                    <form class="ge-ajax-form needs-validation" action="ajax/submit-enquiry.php" method="POST"
                        novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken); ?>">
                        <input type="hidden" name="form_source" value="Homepage Eligibility Assessment">
                        <div class="d-none" aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="elig_name" class="form-label ge-form-label">Full Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control ge-form-control" id="elig_name" name="full_name"
                                    placeholder="Your full name" required minlength="2">
                            </div>
                            <div class="col-md-6">
                                <label for="elig_email" class="form-label ge-form-label">Email Address <span
                                        class="text-danger">*</span></label>
                                <input type="email" class="form-control ge-form-control" id="elig_email" name="email"
                                    placeholder="you@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label for="elig_phone" class="form-label ge-form-label">Phone Number <span
                                        class="text-danger">*</span></label>
                                <input type="tel" class="form-control ge-form-control" id="elig_phone" name="phone"
                                    placeholder="+91 98765 43210" required pattern="^[0-9+\-\s()]{7,20}$">
                            </div>
                            <div class="col-md-6">
                                <label for="elig_country" class="form-label ge-form-label">Preferred Country <span
                                        class="text-danger">*</span></label>
                                <select class="form-select ge-form-control" id="elig_country" name="preferred_country"
                                    required>
                                    <option value="">Select Country</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Australia">Australia</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="United States">United States</option>
                                    <option value="Germany">Germany</option>
                                    <option value="New Zealand">New Zealand</option>
                                    <option value="France">France</option>
                                    <option value="Ireland">Ireland</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="elig_service" class="form-label ge-form-label">Interested Service <span
                                        class="text-danger">*</span></label>
                                <select class="form-select ge-form-control" id="elig_service" name="interested_service"
                                    required>
                                    <option value="">Select Service</option>
                                    <option value="Study Abroad">Study Abroad</option>
                                    <option value="Work Abroad">Work Abroad</option>
                                    <option value="Immigration / PR">Immigration / PR</option>
                                    <option value="Visitor Visa">Visitor Visa</option>
                                    <option value="Language Coaching">Language Coaching</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="elig_qual" class="form-label ge-form-label">Highest Qualification <span
                                        class="text-danger">*</span></label>
                                <select class="form-select ge-form-control" id="elig_qual" name="qualification"
                                    required>
                                    <option value="">Select Qualification</option>
                                    <option value="High School (12th)">High School (12th)</option>
                                    <option value="Diploma">Diploma</option>
                                    <option value="Bachelor's Degree">Bachelor's Degree</option>
                                    <option value="Master's Degree">Master's Degree</option>
                                    <option value="Doctorate (PhD)">Doctorate (PhD)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="elig_exp" class="form-label ge-form-label">Work Experience</label>
                                <select class="form-select ge-form-control" id="elig_exp" name="work_experience">
                                    <option value="None / Fresher">None / Fresher</option>
                                    <option value="1-2 Years">1 – 2 Years</option>
                                    <option value="3-5 Years">3 – 5 Years</option>
                                    <option value="5+ Years">5+ Years</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="elig_consent" name="consent"
                                        value="1" required>
                                    <label class="form-check-label small text-muted" for="elig_consent">
                                        I understand this is a preliminary assessment and consent to Job Recruiters Pvt.
                                        Ltd. contacting me.
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit" class="ge-btn-primary w-100 justify-content-center">
                                    <span class="ge-btn-text">Check My Eligibility</span>
                                    <span class="spinner-border spinner-border-sm ms-2 d-none ge-btn-spinner"
                                        role="status" aria-hidden="true"></span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =======================================================================
     SECTION 09: OUR PROCESS (5 STEPS)
======================================================================= -->
<section class="ge-section bg-light-ge">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="ge-eyebrow">How We Work</span>
            <h2 class="ge-section-title">Your Global Journey in Simple Steps</h2>
            <p class="ge-section-subtitle mx-auto">A structured, five-stage workflow designed to keep your application
                organized from day one.</p>
        </div>

        <div class="row ge-process-track g-2" data-aos="fade-up">
            <?php
            $steps = [
                ['01', 'Free Consultation', 'Discuss your academic, career, or migration goals with an advisor.'],
                ['02', 'Profile Assessment', 'Evaluate eligibility, test requirements, and destination options.'],
                ['03', 'Documentation', 'Compile and verify transcripts, SOPs, and financial records.'],
                ['04', 'Application Submission', 'Submit complete university or visa files accurately on time.'],
                ['05', 'Decision & Travel Preparation', 'Post-decision briefing, accommodation tips, and pre-departure checklist.']
            ];
            foreach ($steps as $step):
                ?>
                <div class="col-lg ge-process-step">
                    <div class="ge-process-num"><?= e($step[0]); ?></div>
                    <div>
                        <h3 class="h6 fw-bold mb-1"><?= e($step[1]); ?></h3>
                        <p class="small text-muted mb-0"><?= e($step[2]); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =======================================================================
     SECTION 10: LANGUAGE COACHING
======================================================================= -->
<section class="ge-section">
    <div class="container">
        <div class="row align-items-end mb-4 gy-3">
            <div class="col-lg-8" data-aos="fade-up">
                <span class="ge-eyebrow">Test Preparation</span>
                <h2 class="ge-section-title mb-2">Prepare Today for a Global Tomorrow</h2>
                <p class="ge-section-subtitle mb-0">Build exam confidence with structured modules, mock assessments, and
                    rubric-aligned feedback.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="coaching.php" class="ge-btn-outline">View All Coaching <i
                        class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($geData['coaching_programs'] as $i => $coach): ?>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 70; ?>">
                    <div class="ge-coaching-card">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="ge-coach-icon-box"><i class="bi <?= e($coach['icon']); ?>"></i></span>
                            <span class="ge-coach-tag"><?= e(strtoupper($coach['slug'])); ?></span>
                        </div>
                        <h3 class="h5 fw-bold mb-2"><?= e($coach['title']); ?></h3>
                        <p class="small mb-4"><?= e($coach['short_description']); ?></p>
                        <a href="coaching-details.php?slug=<?= e($coach['slug']); ?>" class="ge-read-more">
                            Explore Coaching <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =======================================================================
     SECTION 11: UNIVERSITIES & EDUCATION OPPORTUNITIES
======================================================================= -->
<section class="ge-section d-none">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 720px;" data-aos="fade-up">
            <span class="ge-eyebrow">Academic Pathways</span>
            <h2 class="ge-section-title">Explore Global Education Opportunities</h2>
            <p class="ge-section-subtitle mx-auto">We provide independent admissions guidance for leading public and
                private universities worldwide.</p>
        </div>

        <div class="swiper ge-uni-swiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php foreach ($geData['universities'] as $uni): ?>
                    <div class="swiper-slide">
                        <div class="ge-uni-card">
                            <div class="text-secondary-ge fs-3 mb-2"><i class="bi bi-mortarboard-fill"></i></div>
                            <h3 class="h6 fw-bold mb-1"><?= e($uni['name']); ?></h3>
                            <div class="small text-muted"><?= e($uni['city']); ?></div>
                            <span class="badge bg-light text-primary-ge border mt-2"><?= e($uni['country']); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <p class="text-center small text-muted mt-3 mb-0">
            Note: Institutions listed above represent verified global academic destinations for which Job Recruiters
            Pvt. Ltd. offers independent admissions guidance, without implying official institutional partnerships.
        </p>
    </div>
</section>

<!-- =======================================================================
     SECTION 12: TESTIMONIALS (Placeholder Profiles)
======================================================================= -->
<section class="ge-section bg-light-blue-ge">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="ge-eyebrow">Student &amp; Client Stories</span>
            <h2 class="ge-section-title">Real Journeys, Inspiring Stories</h2>
            <p class="ge-section-subtitle mx-auto">Illustrative sample profiles demonstrating our advisory approach
                (placeholder content during site launch).</p>
        </div>

        <div class="swiper ge-testimonial-swiper pb-5" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php foreach ($geData['testimonials'] as $testi): ?>
                    <div class="swiper-slide">
                        <div class="ge-testimonial-card d-flex flex-column justify-content-between">
                            <div>
                                <div class="text-warning mb-3" aria-label="<?= (int) $testi['rating']; ?> out of 5 stars">
                                    <?php for ($s = 0; $s < (int) $testi['rating']; $s++): ?>
                                        <i class="bi bi-star-fill"></i>
                                    <?php endfor; ?>
                                </div>
                                <p class="mb-4 fst-italic">"<?= e($testi['quote']); ?>"</p>
                            </div>
                            <div class="d-flex align-items-center gap-3 pt-3 border-top">
                                <img src="<?= e($testi['image']); ?>" alt="<?= e($testi['name']); ?>"
                                    class="ge-testimonial-avatar" loading="lazy">
                                <div>
                                    <h3 class="h6 fw-bold mb-0"><?= e($testi['name']); ?></h3>
                                    <span
                                        class="small text-secondary-ge fw-semibold"><?= e($testi['destination']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- =======================================================================
     SECTION 14 & 15: UNIFIED FAQ & CTA SECTION
======================================================================= -->
<section class="ge-section">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-start">
            <!-- Left: Dark Navy CTA Card -->
            <div class="col-lg-5" data-aos="fade-right">
                <div class="ge-faq-cta-card">
                    <span class="ge-badge-accent mb-3 d-inline-block">Common Questions &amp; Support</span>
                    <h2 class="ge-section-title text-white mb-3">Ready to Begin Your Global Journey?</h2>
                    <p class="mb-4" style="color: rgba(255, 255, 255, 0.85);">
                        Take the next step towards your international education, career, or immigration goals with
                        transparent guidance from Job Recruiters Pvt. Ltd..
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <button type="button" class="ge-btn-primary" data-bs-toggle="modal"
                            data-bs-target="#globalEraEnquiryModal" data-service="General Consultation">
                            Book Free Consultation <i class="bi bi-arrow-right"></i>
                        </button>
                        <a href="contact.php" class="ge-btn-outline ge-btn-outline-white">
                            Contact Us
                        </a>
                    </div>
                    <div class="pt-3 border-top border-white border-opacity-15 small"
                        style="color: rgba(255, 255, 255, 0.85);">
                        <div class="mb-1"><i
                                class="bi bi-telephone-fill text-warning me-2"></i><?= e(GE_PHONE_DISPLAY); ?></div>
                        <div><i class="bi bi-envelope-fill text-warning me-2"></i><?= e(GE_EMAIL); ?></div>
                    </div>
                </div>
            </div>

            <!-- Right: FAQ Accordion -->
            <div class="col-lg-7" data-aos="fade-left">
                <div class="mb-4">
                    <span class="ge-eyebrow">Frequently Asked Questions</span>
                    <h2 class="h2 fw-bold mb-0">Everything You Need to Know</h2>
                </div>

                <div class="accordion ge-accordion" id="geHomeFaqAccordion">
                    <?php foreach ($geData['faqs'] as $idx => $faq): ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="faqHead<?= $idx; ?>">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqCol<?= $idx; ?>" aria-expanded="false"
                                    aria-controls="faqCol<?= $idx; ?>">
                                    <?= e($faq['q']); ?>
                                </button>
                            </h3>
                            <div id="faqCol<?= $idx; ?>" class="accordion-collapse collapse"
                                aria-labelledby="faqHead<?= $idx; ?>" data-bs-parent="#geHomeFaqAccordion">
                                <div class="accordion-body">
                                    <?= e($faq['a']); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>
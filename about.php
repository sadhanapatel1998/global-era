<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'About Us | Job Recruiters Pvt. Ltd.';
$metaDescription = 'Learn about Job Recruiters Pvt. Ltd., our transparent approach to overseas education, visa documentation, and skilled immigration guidance.';
$metaKeywords = 'About Job Recruiters Pvt. Ltd., overseas education consultancy, immigration advisors';
$activePage = 'about';

$breadcrumbTitle = 'About Job Recruiters Pvt. Ltd.';
$breadcrumbCurrent = 'About Us';
$breadcrumbSubtitle = 'Transparent, student-first, and detail-driven guidance for international education and global mobility.';
$breadcrumbBanner = ge_image('assets/images/banners/about-banner.webp', 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1920&q=80');

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="ge-about-media">
                    <div class="ge-about-dot-shape"></div>
                    <img src="assets/images/about/about-main.jpg"
                        alt="Job Recruiters Pvt. Ltd. education consultant guiding students" class="ge-about-main-img"
                        loading="lazy">
                    <img src="assets/images/about/about-small.jpg" alt="International university students collaborating"
                        class="ge-about-sub-img" loading="lazy">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="ge-eyebrow">Who We Are</span>
                <h2 class="ge-section-title">Clarity, Integrity &amp; Personalized Guidance</h2>
                <p>
                    Job Recruiters Pvt. Ltd. is an overseas education and visa consultancy dedicated to helping
                    students, skilled professionals, and families navigate international opportunities with confidence.
                </p>
                <p class="mb-4">
                    We focus on objective profile evaluation, accurate documentation, and adherence to official
                    university and immigration authority guidelines—ensuring every applicant understands their options,
                    requirements, and timelines clearly.
                </p>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="ge-feature-pill">
                            <i class="bi bi-check2-circle"></i>
                            <div>
                                <h3 class="h6 fw-bold mb-1">Honest Assessments</h3>
                                <p class="small text-muted mb-0">Realistic pathway recommendations without false
                                    guarantees.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="ge-feature-pill">
                            <i class="bi bi-journal-check"></i>
                            <div>
                                <h3 class="h6 fw-bold mb-1">Thorough Review</h3>
                                <p class="small text-muted mb-0">Careful verification of SOPs, transcripts, and
                                    financial files.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="ge-btn-primary" data-bs-toggle="modal"
                    data-bs-target="#globalEraEnquiryModal" data-service="General Consultation">
                    Book a Free Consultation <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<section class="ge-section bg-light-ge">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="ge-why-card">
                    <div class="ge-why-icon"><i class="bi bi-bullseye"></i></div>
                    <h3 class="h5 fw-bold mb-2">Our Mission</h3>
                    <p class="small text-muted mb-0">To empower aspiring students and professionals with accurate,
                        accessible, and ethical guidance for global education and mobility.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="80">
                <div class="ge-why-card">
                    <div class="ge-why-icon"><i class="bi bi-eye"></i></div>
                    <h3 class="h5 fw-bold mb-2">Our Vision</h3>
                    <p class="small text-muted mb-0">To be a trusted advisory partner recognized for transparency,
                        preparation quality, and long-term student and client trust.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="160">
                <div class="ge-why-card">
                    <div class="ge-why-icon"><i class="bi bi-shield-check"></i></div>
                    <h3 class="h5 fw-bold mb-2">Our Values</h3>
                    <p class="small text-muted mb-0">Ethical counselling, clear communication, respect for official
                        immigration laws, and unwavering attention to detail.</p>
                </div>
            </div>
        </div>
    </div>
</section>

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
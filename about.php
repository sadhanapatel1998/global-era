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
                    <img src="<?= e(ge_image('assets/images/about/about-consultant.webp', 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80')); ?>"
                         alt="Job Recruiters Pvt. Ltd. counselling session"
                         class="ge-about-main-img">
                    <img src="<?= e(ge_image('assets/images/about/about-students.webp', 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80')); ?>"
                         alt="Students preparing for study abroad"
                         class="ge-about-sub-img">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="ge-eyebrow">Who We Are</span>
                <h2 class="ge-section-title">Clarity, Integrity &amp; Personalized Guidance</h2>
                <p>
                    Job Recruiters Pvt. Ltd. is an overseas education and visa consultancy dedicated to helping students, skilled professionals, and families navigate international opportunities with confidence.
                </p>
                <p class="mb-4">
                    We focus on objective profile evaluation, accurate documentation, and adherence to official university and immigration authority guidelines—ensuring every applicant understands their options, requirements, and timelines clearly.
                </p>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="ge-feature-pill">
                            <i class="bi bi-check2-circle"></i>
                            <div>
                                <h3 class="h6 fw-bold mb-1">Honest Assessments</h3>
                                <p class="small text-muted mb-0">Realistic pathway recommendations without false guarantees.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="ge-feature-pill">
                            <i class="bi bi-journal-check"></i>
                            <div>
                                <h3 class="h6 fw-bold mb-1">Thorough Review</h3>
                                <p class="small text-muted mb-0">Careful verification of SOPs, transcripts, and financial files.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="ge-btn-primary" data-bs-toggle="modal" data-bs-target="#globalEraEnquiryModal" data-service="General Consultation">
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
                    <p class="small text-muted mb-0">To empower aspiring students and professionals with accurate, accessible, and ethical guidance for global education and mobility.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="80">
                <div class="ge-why-card">
                    <div class="ge-why-icon"><i class="bi bi-eye"></i></div>
                    <h3 class="h5 fw-bold mb-2">Our Vision</h3>
                    <p class="small text-muted mb-0">To be a trusted advisory partner recognized for transparency, preparation quality, and long-term student and client trust.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="160">
                <div class="ge-why-card">
                    <div class="ge-why-icon"><i class="bi bi-shield-check"></i></div>
                    <h3 class="h5 fw-bold mb-2">Our Values</h3>
                    <p class="small text-muted mb-0">Ethical counselling, clear communication, respect for official immigration laws, and unwavering attention to detail.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>

<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Free Eligibility Assessment | Job Recruiters Pvt. Ltd.';
$metaDescription = 'Submit your profile for a preliminary study abroad, work visa, or permanent residency eligibility review with Job Recruiters Pvt. Ltd..';
$metaKeywords = 'Eligibility Assessment, Study Abroad Eligibility, Immigration Assessment, Job Recruiters Pvt. Ltd.';
$activePage = 'eligibility';

$breadcrumbTitle = 'Free Eligibility Assessment';
$breadcrumbCurrent = 'Eligibility Assessment';
$breadcrumbSubtitle = 'Get a preliminary evaluation of your profile for overseas education, work, or skilled migration.';
$breadcrumbBanner = ge_image('assets/images/banners/eligibility-banner.webp', 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=1920&q=80');

$csrfToken = ge_csrf_token();

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="ge-eligibility-wrapper">
            <div class="row g-0">
                <div class="col-lg-5 ge-eligibility-left d-flex flex-column justify-content-between">
                    <div>
                        <span class="ge-badge-accent mb-3 d-inline-block">Preliminary Profile Review</span>
                        <h2 class="h2 text-white fw-bold mb-3">Assess Your Global Options</h2>
                        <p class="text-white-50 mb-4">
                            Share your education, work history, and target country so our counsellors can outline suitable programs and official documentation requirements.
                        </p>
                        <ul class="list-unstyled small text-white-50 mb-4">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i>Study Abroad &amp; Scholarship Readiness</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i>Express Entry &amp; PNP Overview</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i>Language Score Benchmarking</li>
                        </ul>
                    </div>
                    <div class="p-3 rounded-3 bg-white bg-opacity-10 small text-white-50">
                        <i class="bi bi-info-circle text-warning me-1"></i>
                        <strong>Important Notice:</strong> This is a preliminary assessment only and does not guarantee visa or admission approval.
                    </div>
                </div>
                <div class="col-lg-7 ge-eligibility-right">
                    <h3 class="h4 fw-bold text-primary-ge mb-1">Profile Assessment Form</h3>
                    <p class="small text-muted mb-4">All fields marked with * are required.</p>
                    <form class="ge-ajax-form needs-validation" action="ajax/submit-enquiry.php" method="POST" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken); ?>">
                        <input type="hidden" name="form_source" value="Eligibility Assessment Page">
                        <div class="d-none" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="ea_name" class="form-label ge-form-label">Full Name *</label>
                                <input type="text" class="form-control ge-form-control" id="ea_name" name="full_name" required minlength="2">
                            </div>
                            <div class="col-md-6">
                                <label for="ea_email" class="form-label ge-form-label">Email Address *</label>
                                <input type="email" class="form-control ge-form-control" id="ea_email" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label for="ea_phone" class="form-label ge-form-label">Phone Number *</label>
                                <input type="tel" class="form-control ge-form-control" id="ea_phone" name="phone" required pattern="^[0-9+\-\s()]{7,20}$">
                            </div>
                            <div class="col-md-6">
                                <label for="ea_country" class="form-label ge-form-label">Preferred Country *</label>
                                <select class="form-select ge-form-control" id="ea_country" name="preferred_country" required>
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
                                <label for="ea_service" class="form-label ge-form-label">Interested Service *</label>
                                <select class="form-select ge-form-control" id="ea_service" name="interested_service" required>
                                    <option value="">Select Service</option>
                                    <option value="Study Abroad">Study Abroad</option>
                                    <option value="Work Abroad">Work Abroad</option>
                                    <option value="Immigration / PR">Immigration / PR</option>
                                    <option value="Visitor Visa">Visitor Visa</option>
                                    <option value="Language Coaching">Language Coaching</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="ea_qual" class="form-label ge-form-label">Highest Qualification *</label>
                                <select class="form-select ge-form-control" id="ea_qual" name="qualification" required>
                                    <option value="">Select Qualification</option>
                                    <option value="High School (12th)">High School (12th)</option>
                                    <option value="Diploma">Diploma</option>
                                    <option value="Bachelor's Degree">Bachelor's Degree</option>
                                    <option value="Master's Degree">Master's Degree</option>
                                    <option value="Doctorate (PhD)">Doctorate (PhD)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="ea_exp" class="form-label ge-form-label">Work Experience</label>
                                <select class="form-select ge-form-control" id="ea_exp" name="work_experience">
                                    <option value="None / Fresher">None / Fresher</option>
                                    <option value="1-2 Years">1 – 2 Years</option>
                                    <option value="3-5 Years">3 – 5 Years</option>
                                    <option value="5+ Years">5+ Years</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="ea_lang" class="form-label ge-form-label">English Test Status</label>
                                <select class="form-select ge-form-control" id="ea_lang" name="message">
                                    <option value="Not taken yet">Not taken yet</option>
                                    <option value="IELTS Completed">IELTS Completed</option>
                                    <option value="PTE Completed">PTE Completed</option>
                                    <option value="TOEFL / DET Completed">TOEFL / DET Completed</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="ea_consent" name="consent" value="1" required>
                                    <label class="form-check-label small text-muted" for="ea_consent">
                                        I confirm this is a preliminary assessment and consent to Job Recruiters Pvt. Ltd. contacting me.
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit" class="ge-btn-primary w-100 justify-content-center">
                                    <span class="ge-btn-text">Check My Eligibility</span>
                                    <span class="spinner-border spinner-border-sm ms-2 d-none ge-btn-spinner" role="status" aria-hidden="true"></span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>

<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Contact Us | Job Recruiters Pvt. Ltd.';
$metaDescription = 'Contact Job Recruiters Pvt. Ltd. for overseas education counselling, visa documentation assistance, and language test preparation.';
$metaKeywords = 'Contact Job Recruiters Pvt. Ltd., Immigration Office, Study Abroad Counselling';
$activePage = 'contact';

$breadcrumbTitle = 'Contact Us';
$breadcrumbCurrent = 'Contact Us';
$breadcrumbSubtitle = 'Reach out to our counselling team by phone, email, or the enquiry form below.';
$breadcrumbBanner = ge_image('assets/images/banners/contact-banner.webp', 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1920&q=80');

$csrfToken = ge_csrf_token();

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <span class="ge-eyebrow">Get In Touch</span>
                <h2 class="ge-section-title">We Are Here to Help</h2>
                <p class="mb-4">Have questions about studying abroad, work permits, or permanent residency? Contact our advisory desk during office hours.</p>

                <div class="d-flex flex-column gap-3">
                    <div class="p-3 bg-light-ge rounded-3 d-flex gap-3">
                        <i class="bi bi-geo-alt-fill text-secondary-ge fs-4"></i>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Office Address</h3>
                            <p class="small text-muted mb-0"><?= e(GE_ADDRESS); ?></p>
                        </div>
                    </div>
                    <div class="p-3 bg-light-ge rounded-3 d-flex gap-3">
                        <i class="bi bi-telephone-fill text-secondary-ge fs-4"></i>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Phone</h3>
                            <a href="tel:<?= e(GE_PHONE_LINK); ?>" class="small text-muted"><?= e(GE_PHONE_DISPLAY); ?></a>
                        </div>
                    </div>
                    <div class="p-3 bg-light-ge rounded-3 d-flex gap-3">
                        <i class="bi bi-envelope-fill text-secondary-ge fs-4"></i>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Email</h3>
                            <a href="mailto:<?= e(GE_EMAIL); ?>" class="small text-muted"><?= e(GE_EMAIL); ?></a>
                        </div>
                    </div>
                    <div class="p-3 bg-light-ge rounded-3 d-flex gap-3">
                        <i class="bi bi-clock-fill text-secondary-ge fs-4"></i>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Office Hours</h3>
                            <p class="small text-muted mb-0"><?= e(GE_OFFICE_HOURS); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="p-4 p-md-5 bg-white border rounded-4 shadow-sm">
                    <h3 class="h4 fw-bold mb-1">Send Us a Message</h3>
                    <p class="small text-muted mb-4">We will review your message and respond promptly.</p>
                    <form class="ge-ajax-form needs-validation" action="ajax/submit-enquiry.php" method="POST" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken); ?>">
                        <input type="hidden" name="form_source" value="Contact Us Page">
                        <div class="d-none" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="c_name" class="form-label ge-form-label">Full Name *</label>
                                <input type="text" class="form-control ge-form-control" id="c_name" name="full_name" required minlength="2">
                            </div>
                            <div class="col-md-6">
                                <label for="c_email" class="form-label ge-form-label">Email Address *</label>
                                <input type="email" class="form-control ge-form-control" id="c_email" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label for="c_phone" class="form-label ge-form-label">Phone Number *</label>
                                <input type="tel" class="form-control ge-form-control" id="c_phone" name="phone" required pattern="^[0-9+\-\s()]{7,20}$">
                            </div>
                            <div class="col-md-6">
                                <label for="c_country" class="form-label ge-form-label">Preferred Country *</label>
                                <select class="form-select ge-form-control" id="c_country" name="preferred_country" required>
                                    <option value="">Select Country</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Australia">Australia</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="United States">United States</option>
                                    <option value="Germany">Germany</option>
                                    <option value="New Zealand">New Zealand</option>
                                    <option value="Europe">Europe</option>
                                    <option value="UAE">UAE</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="c_service" class="form-label ge-form-label">Interested Service *</label>
                                <select class="form-select ge-form-control" id="c_service" name="interested_service" required>
                                    <option value="">Select Service</option>
                                    <option value="Study Abroad">Study Abroad</option>
                                    <option value="Work Abroad">Work Abroad</option>
                                    <option value="Immigration / PR">Immigration / PR</option>
                                    <option value="Visitor Visa">Visitor Visa</option>
                                    <option value="Language Coaching">Language Coaching</option>
                                    <option value="General Consultation">General Consultation</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="c_msg" class="form-label ge-form-label">Message</label>
                                <textarea class="form-control ge-form-control" id="c_msg" name="message" rows="4" placeholder="How can we assist you?"></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="c_consent" name="consent" value="1" required>
                                    <label class="form-check-label small text-muted" for="c_consent">I agree to the <a href="privacy-policy.php" class="text-decoration-underline">Privacy Policy</a>.</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="ge-btn-primary">
                                    <span class="ge-btn-text">Send Message</span>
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

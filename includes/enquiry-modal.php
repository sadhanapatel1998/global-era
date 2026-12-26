<?php
/**
 * Global Era - Single Reusable Enquiry Modal (#globalEraEnquiryModal)
 * Included once via includes/footer.php.
 */
$csrfToken = ge_csrf_token();
?>
<div class="modal fade ge-enquiry-modal" id="globalEraEnquiryModal" tabindex="-1" aria-labelledby="globalEraEnquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="row g-0">
                <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-between ge-modal-aside text-white p-4">
                    <div>
                        <span class="ge-badge-accent mb-3 d-inline-block">Free Consultation</span>
                        <h3 class="h4 text-white fw-bold mb-3">Speak with a Job Recruiters Pvt. Ltd. Counsellor</h3>
                        <p class="small text-white-50 mb-4">Get transparent, personalized guidance for your study abroad, work, or immigration goals.</p>
                        <ul class="list-unstyled ge-modal-checklist small">
                            <li><i class="bi bi-check-circle-fill text-warning me-2"></i>Profile &amp; eligibility review</li>
                            <li><i class="bi bi-check-circle-fill text-warning me-2"></i>Country &amp; course shortlisting</li>
                            <li><i class="bi bi-check-circle-fill text-warning me-2"></i>Document checklist guidance</li>
                            <li><i class="bi bi-check-circle-fill text-warning me-2"></i>Clear, honest process overview</li>
                        </ul>
                    </div>
                    <div class="pt-3 border-top border-white border-opacity-10 small">
                        <div class="mb-1"><i class="bi bi-telephone me-2 text-warning"></i><?= e(GE_PHONE_DISPLAY); ?></div>
                        <div><i class="bi bi-envelope me-2 text-warning"></i><?= e(GE_EMAIL); ?></div>
                    </div>
                </div>
                <div class="col-lg-7 p-4 p-md-5 bg-white">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="h4 fw-bold text-primary-ge mb-1" id="globalEraEnquiryModalLabel">Book Free Consultation</h2>
                            <p class="text-muted small mb-0">Fill in your details and our team will reach out.</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close modal"></button>
                    </div>

                    <form id="geModalEnquiryForm" class="ge-ajax-form needs-validation" action="ajax/submit-enquiry.php" method="POST" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken); ?>">
                        <input type="hidden" name="form_source" value="Enquiry Modal">
                        <!-- Honeypot spam trap -->
                        <div class="d-none" aria-hidden="true">
                            <label for="ge_modal_website">Website</label>
                            <input type="text" id="ge_modal_website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="ge_modal_name" class="form-label ge-form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control ge-form-control" id="ge_modal_name" name="full_name" placeholder="Enter your full name" required minlength="2">
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="ge_modal_email" class="form-label ge-form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control ge-form-control" id="ge_modal_email" name="email" placeholder="name@example.com" required>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="ge_modal_phone" class="form-label ge-form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control ge-form-control" id="ge_modal_phone" name="phone" placeholder="+91 98765 43210" required pattern="^[0-9+\-\s()]{7,20}$">
                                <div class="invalid-feedback">Please enter a valid phone number.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="ge_modal_country" class="form-label ge-form-label">Preferred Country <span class="text-danger">*</span></label>
                                <select class="form-select ge-form-control" id="ge_modal_country" name="preferred_country" required>
                                    <option value="">Select Country</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Australia">Australia</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="United States">United States</option>
                                    <option value="Germany">Germany</option>
                                    <option value="New Zealand">New Zealand</option>
                                    <option value="France">France</option>
                                    <option value="Ireland">Ireland</option>
                                    <option value="Europe">Europe (Other)</option>
                                    <option value="UAE">UAE</option>
                                </select>
                                <div class="invalid-feedback">Please select a preferred country.</div>
                            </div>
                            <div class="col-12">
                                <label for="ge_modal_service" class="form-label ge-form-label">Interested Service <span class="text-danger">*</span></label>
                                <select class="form-select ge-form-control" id="ge_modal_service" name="interested_service" required>
                                    <option value="">Select Service</option>
                                    <option value="Study Abroad">Study Abroad</option>
                                    <option value="Work Abroad">Work Abroad</option>
                                    <option value="Immigration / PR">Immigration / PR</option>
                                    <option value="Student Visa">Student Visa</option>
                                    <option value="Work Visa">Work Visa</option>
                                    <option value="Visitor Visa">Visitor Visa</option>
                                    <option value="Business Visa">Business Visa</option>
                                    <option value="Family & Spouse Visa">Family &amp; Spouse Visa</option>
                                    <option value="Super Visa">Super Visa</option>
                                    <option value="Language Coaching">Language Coaching (IELTS / PTE / TOEFL / DET)</option>
                                    <option value="Eligibility Assessment">Eligibility Assessment</option>
                                    <option value="General Consultation">General Consultation</option>
                                </select>
                                <div class="invalid-feedback">Please select an interested service.</div>
                            </div>
                            <div class="col-12">
                                <label for="ge_modal_message" class="form-label ge-form-label">Message</label>
                                <textarea class="form-control ge-form-control" id="ge_modal_message" name="message" rows="3" placeholder="Tell us briefly about your education, work experience, or target intake..."></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="ge_modal_consent" name="consent" value="1" required>
                                    <label class="form-check-label small text-muted" for="ge_modal_consent">
                                        I consent to Job Recruiters Pvt. Ltd. contacting me regarding my enquiry and accept the <a href="privacy-policy.php" class="text-decoration-underline">Privacy Policy</a>.
                                    </label>
                                    <div class="invalid-feedback">Please confirm your consent before submitting.</div>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <button type="submit" class="ge-btn-primary w-100 justify-content-center">
                                    <span class="ge-btn-text">Submit Enquiry</span>
                                    <span class="spinner-border spinner-border-sm ms-2 d-none ge-btn-spinner" role="status" aria-hidden="true"></span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

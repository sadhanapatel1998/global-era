    <!-- Global Era Footer -->
    <footer class="ge-footer">
        <div class="ge-footer-bg-overlay"></div>
        <div class="container position-relative z-2">
            <div class="row g-4 pb-5">
                <!-- Brand & Description -->
                <div class="col-lg-4 col-md-6">
                    <a href="index.php" class="d-inline-block mb-3" aria-label="Global Era Home">
                        <img src="<?= e(ge_logo_src('dark')); ?>"
                             alt="Global Era – Immigration & Overseas Education"
                             class="ge-footer-logo"
                             width="190"
                             height="52"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='inline-flex';">
                        <span class="ge-logo-fallback ge-logo-fallback-white" style="display:none;">
                            <span class="ge-logo-mark">G</span>
                            <span class="ge-logo-text-wrap">
                                <span class="ge-logo-name text-white">GLOBAL <span>ERA</span></span>
                                <span class="ge-logo-sub text-white-50">Immigration &amp; Overseas Education</span>
                            </span>
                        </span>
                    </a>
                    <p class="ge-footer-desc mb-4">
                        Global Era provides transparent, personalized counselling for overseas education, student visas, skilled work permits, and permanent residency pathways.
                    </p>
                    <div class="ge-footer-socials d-flex gap-2">
                        <a href="<?= e(GE_SOCIAL_FACEBOOK); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="<?= e(GE_SOCIAL_INSTAGRAM); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="<?= e(GE_SOCIAL_LINKEDIN); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="<?= e(GE_SOCIAL_YOUTUBE); ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h3 class="ge-footer-heading">Quick Links</h3>
                    <ul class="list-unstyled ge-footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="coaching.php">Language Coaching</a></li>
                        <li><a href="eligibility-assessment.php">Eligibility Check</a></li>
                        <li><a href="blogs.php">Blogs &amp; Guides</a></li>
                        <li><a href="faqs.php">FAQs</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Immigration & Visa Services -->
                <div class="col-lg-3 col-md-6 col-6">
                    <h3 class="ge-footer-heading">Visa &amp; Immigration</h3>
                    <ul class="list-unstyled ge-footer-links">
                        <li><a href="immigration-details.php?slug=canada-immigration">Canada Immigration</a></li>
                        <li><a href="immigration-details.php?slug=australia-immigration">Australia Immigration</a></li>
                        <li><a href="immigration-details.php?slug=germany-immigration">Germany Immigration</a></li>
                        <li><a href="visa-details.php?slug=student-visa">Student Visa</a></li>
                        <li><a href="visa-details.php?slug=work-visa">Work Visa</a></li>
                        <li><a href="visa-details.php?slug=visitor-visa">Visitor Visa</a></li>
                        <li><a href="visa-details.php?slug=pr-visa">Permanent Residency</a></li>
                    </ul>
                </div>

                <!-- Study Destinations & Contact -->
                <div class="col-lg-3 col-md-6">
                    <h3 class="ge-footer-heading">Contact Information</h3>
                    <ul class="list-unstyled ge-footer-contact mb-3">
                        <li>
                            <i class="bi bi-geo-alt-fill"></i>
                            <span><?= e(GE_ADDRESS); ?></span>
                        </li>
                        <li>
                            <i class="bi bi-telephone-fill"></i>
                            <a href="tel:<?= e(GE_PHONE_LINK); ?>"><?= e(GE_PHONE_DISPLAY); ?></a>
                        </li>
                        <li>
                            <i class="bi bi-envelope-fill"></i>
                            <a href="mailto:<?= e(GE_EMAIL); ?>"><?= e(GE_EMAIL); ?></a>
                        </li>
                        <li>
                            <i class="bi bi-clock-fill"></i>
                            <span><?= e(GE_OFFICE_HOURS); ?></span>
                        </li>
                    </ul>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="study-details.php?slug=study-in-canada" class="ge-footer-chip">Canada</a>
                        <a href="study-details.php?slug=study-in-australia" class="ge-footer-chip">Australia</a>
                        <a href="study-details.php?slug=study-in-uk" class="ge-footer-chip">UK</a>
                        <a href="study-details.php?slug=study-in-usa" class="ge-footer-chip">USA</a>
                        <a href="study-details.php?slug=study-in-germany" class="ge-footer-chip">Germany</a>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="ge-footer-bottom py-3 border-top border-white border-opacity-10">
                <div class="row align-items-center gy-2">
                    <div class="col-md-6 text-center text-md-start small text-white-50">
                        &copy; <?= date('Y'); ?> <?= e(GE_SITE_NAME); ?>. All Rights Reserved. | Developed by: <?= e(GE_DEVELOPER_NAME); ?>
                    </div>
                    <div class="col-md-6 text-center text-md-end small">
                        <a href="privacy-policy.php" class="ge-footer-legal-link me-3">Privacy Policy</a>
                        <a href="terms-and-conditions.php" class="ge-footer-legal-link">Terms &amp; Conditions</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Action Buttons (WhatsApp, Call, Back to Top) -->
    <div class="ge-floating-actions" aria-label="Quick Contact Actions">
        <a href="https://wa.me/<?= e(GE_WHATSAPP_NUMBER); ?>?text=<?= rawurlencode(GE_WHATSAPP_MESSAGE); ?>"
           target="_blank"
           rel="noopener noreferrer"
           class="ge-float-btn ge-float-whatsapp"
           aria-label="Chat on WhatsApp"
           data-bs-toggle="tooltip"
           data-bs-placement="left"
           title="Chat on WhatsApp">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
        <a href="tel:<?= e(GE_PHONE_LINK); ?>"
           class="ge-float-btn ge-float-call"
           aria-label="Call Global Era"
           data-bs-toggle="tooltip"
           data-bs-placement="left"
           title="Call Us">
            <i class="bi bi-telephone-fill"></i>
        </a>
        <button type="button"
                id="geBackToTop"
                class="ge-float-btn ge-float-top"
                aria-label="Back to Top"
                title="Back to Top">
            <i class="bi bi-arrow-up"></i>
        </button>
    </div>

    <!-- Single Reusable Enquiry Modal -->
    <?php require_once __DIR__ . '/enquiry-modal.php'; ?>

    <!-- Global JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/js/glightbox.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js" defer></script>
    <script src="assets/js/main.js" defer></script>
</body>
</html>

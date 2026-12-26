<?php
/**
 * Shared Two-Column Service Detail Template (Section 13)
 *
 * Expected variables:
 *   $detailItem (array)
 *   $detailCollection (array)
 *   $detailRoute (string) e.g. 'visa-details.php'
 *   $detailModalService (string) e.g. 'Student Visa'
 */
$csrfToken = ge_csrf_token();
?>
<section class="ge-section">
    <div class="container">
        <div class="row g-5">
            <!-- Main Content Area -->
            <div class="col-lg-8">
                <div class="mb-4">
                    <img src="<?= e($detailItem['image']); ?>"
                         alt="<?= e($detailItem['title']); ?>"
                         class="w-100 rounded-4 shadow-sm"
                         style="max-height: 420px; object-fit: cover;">
                </div>

                <h2 class="h3 fw-bold mb-3">Overview</h2>
                <p class="mb-4"><?= e($detailItem['description']); ?></p>

                <?php if (!empty($detailItem['benefits'])): ?>
                    <h2 class="h4 fw-bold mb-3">Key Benefits</h2>
                    <div class="row g-3 mb-4">
                        <?php foreach ($detailItem['benefits'] as $benefit): ?>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start gap-2 p-3 bg-light-ge rounded-3 h-100">
                                    <i class="bi bi-check-circle-fill text-secondary-ge mt-1"></i>
                                    <span class="small"><?= e($benefit); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($detailItem['eligibility'])): ?>
                    <h2 class="h4 fw-bold mb-3">Eligibility Criteria</h2>
                    <ul class="list-group list-group-flush border rounded-3 mb-4">
                        <?php foreach ($detailItem['eligibility'] as $crit): ?>
                            <li class="list-group-item py-3 d-flex align-items-start gap-2">
                                <i class="bi bi-dot fs-4 text-primary-ge lh-1"></i>
                                <span><?= e($crit); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($detailItem['documents'])): ?>
                    <h2 class="h4 fw-bold mb-3">Required Documents</h2>
                    <ul class="list-unstyled bg-light-blue-ge p-4 rounded-3 mb-4">
                        <?php foreach ($detailItem['documents'] as $doc): ?>
                            <li class="mb-2 d-flex align-items-start gap-2">
                                <i class="bi bi-file-earmark-text text-primary-ge mt-1"></i>
                                <span><?= e($doc); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($detailItem['process'])): ?>
                    <h2 class="h4 fw-bold mb-3">Step-by-Step Application Process</h2>
                    <div class="mb-4">
                        <?php foreach ($detailItem['process'] as $stepIdx => $stepText): ?>
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <span class="badge rounded-pill bg-primary text-white px-3 py-2"><?= sprintf('%02d', $stepIdx + 1); ?></span>
                                <div class="pt-1"><?= e($stepText); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($detailItem['fees_processing']) || !empty($detailItem['official_source'])): ?>
                    <div class="p-4 rounded-3 border border-warning-subtle bg-light mb-4">
                        <h2 class="h5 fw-bold mb-2"><i class="bi bi-info-circle text-secondary-ge me-2"></i>Fees, Processing Time &amp; Official Sources</h2>
                        <?php if (!empty($detailItem['fees_processing'])): ?>
                            <p class="small mb-2"><?= e($detailItem['fees_processing']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($detailItem['official_source'])): ?>
                            <p class="small text-muted mb-2"><strong>Official Reference:</strong> <?= e($detailItem['official_source']); ?></p>
                        <?php endif; ?>
                        <p class="small text-muted mb-0">
                            Job Recruiters Pvt. Ltd. does not guarantee visa or admission approval; final decisions are made solely by the respective institutions or government authorities.
                        </p>
                    </div>
                <?php endif; ?>

                <div class="p-4 rounded-3 bg-light-ge mb-4">
                    <h2 class="h5 fw-bold mb-2">How Job Recruiters Pvt. Ltd. Can Help</h2>
                    <p class="small mb-3">
                        Our counsellors help you review eligibility, organize compliant checklists, refine Statements of Purpose, and submit accurate applications within official timelines.
                    </p>
                    <button type="button"
                            class="ge-btn-primary ge-btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#globalEraEnquiryModal"
                            data-service="<?= e($detailModalService); ?>">
                        Book Consultation for <?= e($detailItem['title']); ?>
                    </button>
                </div>

                <?php if (!empty($detailItem['faqs'])): ?>
                    <h2 class="h4 fw-bold mb-3">Frequently Asked Questions</h2>
                    <div class="accordion ge-accordion mb-4" id="geDetailFaq">
                        <?php foreach ($detailItem['faqs'] as $fIdx => $fItem): ?>
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="dfaqH<?= $fIdx; ?>">
                                    <button class="accordion-button <?= $fIdx !== 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#dfaqC<?= $fIdx; ?>">
                                        <?= e($fItem['q']); ?>
                                    </button>
                                </h3>
                                <div id="dfaqC<?= $fIdx; ?>" class="accordion-collapse collapse <?= $fIdx === 0 ? 'show' : ''; ?>" data-bs-parent="#geDetailFaq">
                                    <div class="accordion-body small text-muted"><?= e($fItem['a']); ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sticky Sidebar -->
            <div class="col-lg-4">
                <aside class="ge-detail-sidebar">
                    <!-- Quick Enquiry Form -->
                    <div class="ge-sidebar-card border-top border-2 border-danger">
                        <h3 class="h5 fw-bold mb-1">Quick Enquiry</h3>
                        <p class="small text-muted mb-3">Ask about <?= e($detailItem['title']); ?> requirements.</p>
                        <form class="ge-ajax-form needs-validation" action="ajax/submit-enquiry.php" method="POST" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken); ?>">
                            <input type="hidden" name="form_source" value="Sidebar: <?= e($detailItem['title']); ?>">
                            <input type="hidden" name="interested_service" value="<?= e($detailModalService); ?>">
                            <div class="d-none" aria-hidden="true">
                                <input type="text" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="mb-2">
                                <input type="text" class="form-control ge-form-control" name="full_name" placeholder="Full Name *" required minlength="2">
                            </div>
                            <div class="mb-2">
                                <input type="email" class="form-control ge-form-control" name="email" placeholder="Email Address *" required>
                            </div>
                            <div class="mb-2">
                                <input type="tel" class="form-control ge-form-control" name="phone" placeholder="Phone Number *" required pattern="^[0-9+\-\s()]{7,20}$">
                            </div>
                            <div class="mb-2">
                                <select class="form-select ge-form-control" name="preferred_country" required>
                                    <option value="">Preferred Country *</option>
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
                            <div class="mb-2">
                                <textarea class="form-control ge-form-control" name="message" rows="2" placeholder="Your question..."></textarea>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="consent" value="1" id="sideConsent" required>
                                <label class="form-check-label small text-muted" for="sideConsent">I accept the Privacy Policy.</label>
                            </div>
                            <button type="submit" class="ge-btn-primary w-100 justify-content-center">
                                <span class="ge-btn-text">Send Enquiry</span>
                                <span class="spinner-border spinner-border-sm ms-2 d-none ge-btn-spinner" role="status" aria-hidden="true"></span>
                            </button>
                        </form>
                    </div>

                    <!-- Related Navigation -->
                    <div class="ge-sidebar-card">
                        <h3 class="h6 fw-bold text-uppercase text-muted mb-3">Related Programs</h3>
                        <nav class="ge-sidebar-nav d-flex flex-column gap-1" aria-label="Related Programs">
                            <?php foreach ($detailCollection as $rel): ?>
                                <a href="<?= e($detailRoute); ?>?slug=<?= e($rel['slug']); ?>" class="<?= $rel['slug'] === $detailItem['slug'] ? 'active' : ''; ?>">
                                    <span><?= e($rel['title']); ?></span>
                                    <i class="bi bi-chevron-right small"></i>
                                </a>
                            <?php endforeach; ?>
                        </nav>
                    </div>

                    <!-- Contact CTA -->
                    <div class="ge-sidebar-card bg-primary text-white border-0" style="background: var(--ge-primary) !important;">
                        <h3 class="h5 text-white fw-bold mb-2">Need Direct Assistance?</h3>
                        <p class="small text-white-50 mb-3">Speak directly with our counselling desk during office hours.</p>
                        <a href="tel:<?= e(GE_PHONE_LINK); ?>" class="ge-btn-primary w-100 justify-content-center mb-2">
                            <i class="bi bi-telephone me-1"></i> <?= e(GE_PHONE_DISPLAY); ?>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

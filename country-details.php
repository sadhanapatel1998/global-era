<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$slug = trim($_GET['slug'] ?? '');
$country = ge_find_by_slug($geData['countries'], $slug);

if (!$country) {
    ge_abort_404();
}

$pageTitle = $country['meta_title'] ?: ('Study & Immigrate to ' . $country['name'] . ' | Job Recruiters Pvt. Ltd.');
$metaDescription = $country['meta_description'] ?: $country['short_description'];
$metaKeywords = $country['name'] . ', Study Abroad, Immigration, Job Recruiters Pvt. Ltd.';
$activePage = 'country-details';

$breadcrumbTitle = $country['name'];
$breadcrumbCurrent = $country['name'];
$breadcrumbParent = 'Countries';
$breadcrumbParentUrl = 'countries.php';
$breadcrumbSubtitle = $country['short_description'];
$breadcrumbBanner = $country['banner'];

$csrfToken = ge_csrf_token();

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="https://flagcdn.com/w80/<?= e($country['flag_code']); ?>.png" alt="<?= e($country['name']); ?> flag" class="ge-flag-circle ge-flag-circle-xl">
                    <div>
                        <h2 class="h3 fw-bold mb-0">Explore <?= e($country['name']); ?></h2>
                        <span class="small text-muted">Study, Work &amp; Mobility Overview</span>
                    </div>
                </div>
                <p class="mb-4"><?= e($country['description']); ?></p>

                <h3 class="h4 fw-bold mb-3">Key Destination Highlights</h3>
                <div class="row g-3 mb-4">
                    <?php foreach ($country['highlights'] as $hl): ?>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2 p-3 bg-light-ge rounded-3">
                                <i class="bi bi-check-circle-fill text-secondary-ge"></i>
                                <span class="small fw-semibold"><?= e($hl); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="p-4 border rounded-3 h-100">
                            <h3 class="h5 fw-bold mb-2"><i class="bi bi-calendar-event text-secondary-ge me-2"></i>Major Academic Intakes</h3>
                            <p class="small text-muted mb-0"><?= e($country['intakes']); ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 border rounded-3 h-100">
                            <h3 class="h5 fw-bold mb-2"><i class="bi bi-book text-secondary-ge me-2"></i>Popular Study Fields</h3>
                            <ul class="list-unstyled small text-muted mb-0">
                                <?php foreach ($country['popular_programs'] as $prog): ?>
                                    <li class="mb-1"><i class="bi bi-dot text-primary-ge"></i><?= e($prog); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-3 bg-light-blue-ge">
                    <h3 class="h5 fw-bold mb-2">Plan Your Application to <?= e($country['name']); ?></h3>
                    <p class="small text-muted mb-3">Get personalized guidance on universities, eligibility, documentation, and official visa requirements.</p>
                    <button type="button" class="ge-btn-primary ge-btn-sm" data-bs-toggle="modal" data-bs-target="#globalEraEnquiryModal" data-service="Study Abroad">
                        Book Free Consultation
                    </button>
                </div>
            </div>

            <div class="col-lg-4">
                <aside class="ge-detail-sidebar">
                    <div class="ge-sidebar-card border-top border-4 border-danger">
                        <h3 class="h5 fw-bold mb-1">Enquire About <?= e($country['name']); ?></h3>
                        <p class="small text-muted mb-3">Speak with a destination specialist.</p>
                        <form class="ge-ajax-form needs-validation" action="ajax/submit-enquiry.php" method="POST" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken); ?>">
                            <input type="hidden" name="form_source" value="Country Page: <?= e($country['name']); ?>">
                            <input type="hidden" name="preferred_country" value="<?= e($country['name']); ?>">
                            <div class="d-none" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                            <div class="mb-2"><input type="text" class="form-control ge-form-control" name="full_name" placeholder="Full Name *" required minlength="2"></div>
                            <div class="mb-2"><input type="email" class="form-control ge-form-control" name="email" placeholder="Email Address *" required></div>
                            <div class="mb-2"><input type="tel" class="form-control ge-form-control" name="phone" placeholder="Phone Number *" required pattern="^[0-9+\-\s()]{7,20}$"></div>
                            <div class="mb-2">
                                <select class="form-select ge-form-control" name="interested_service" required>
                                    <option value="">Interested Service *</option>
                                    <option value="Study Abroad">Study Abroad</option>
                                    <option value="Work Abroad">Work Abroad</option>
                                    <option value="Immigration / PR">Immigration / PR</option>
                                    <option value="Visitor Visa">Visitor Visa</option>
                                </select>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="consent" value="1" id="cSideConsent" required>
                                <label class="form-check-label small text-muted" for="cSideConsent">I accept the Privacy Policy.</label>
                            </div>
                            <button type="submit" class="ge-btn-primary w-100 justify-content-center">
                                <span class="ge-btn-text">Request Callback</span>
                                <span class="spinner-border spinner-border-sm ms-2 d-none ge-btn-spinner" role="status" aria-hidden="true"></span>
                            </button>
                        </form>
                    </div>

                    <div class="ge-sidebar-card">
                        <h3 class="h6 fw-bold text-uppercase text-muted mb-3">Other Destinations</h3>
                        <nav class="ge-sidebar-nav d-flex flex-column gap-1" aria-label="Countries">
                            <?php foreach ($geData['countries'] as $c): ?>
                                <a href="country-details.php?slug=<?= e($c['slug']); ?>" class="<?= $c['slug'] === $country['slug'] ? 'active' : ''; ?>">
                                    <span class="d-inline-flex align-items-center gap-2"><img src="https://flagcdn.com/w80/<?= e($c['flag_code']); ?>.png" alt="<?= e($c['name']); ?> flag" class="ge-flag-circle"> <?= e($c['name']); ?></span>
                                    <i class="bi bi-chevron-right small"></i>
                                </a>
                            <?php endforeach; ?>
                        </nav>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>

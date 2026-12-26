<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Frequently Asked Questions | Job Recruiters Pvt. Ltd.';
$metaDescription = 'Find answers to common questions about study abroad, visa applications, documentation, and language coaching at Job Recruiters Pvt. Ltd..';
$metaKeywords = 'Job Recruiters Pvt. Ltd. FAQs, Study Abroad Questions, Visa FAQs';
$activePage = 'faqs';

$breadcrumbTitle = 'Frequently Asked Questions';
$breadcrumbCurrent = 'FAQs';
$breadcrumbSubtitle = 'Clear answers to common questions about overseas education, visas, and our advisory process.';
$breadcrumbBanner = ge_image('assets/images/banners/faq-banner.webp', 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1920&q=80');

ob_start();
require 'includes/breadcrumb.php';
?>

<section class="ge-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="accordion ge-accordion" id="gePageFaqAccordion">
                    <?php foreach ($geData['faqs'] as $idx => $faq): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="pfaqH<?= $idx; ?>">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pfaqC<?= $idx; ?>" aria-expanded="false" aria-controls="pfaqC<?= $idx; ?>">
                                    <?= e($faq['q']); ?>
                                </button>
                            </h2>
                            <div id="pfaqC<?= $idx; ?>" class="accordion-collapse collapse" data-bs-parent="#gePageFaqAccordion">
                                <div class="accordion-body text-muted"><?= e($faq['a']); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="text-center mt-5">
                    <p class="text-muted mb-3">Still have specific questions about your profile?</p>
                    <button type="button" class="ge-btn-primary" data-bs-toggle="modal" data-bs-target="#globalEraEnquiryModal" data-service="General Consultation">
                        Book Free Consultation
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>

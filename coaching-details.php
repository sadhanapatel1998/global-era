<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$slug = trim($_GET['slug'] ?? '');
$detailItem = ge_find_by_slug($geData['coaching_programs'], $slug);

if (!$detailItem) {
    ge_abort_404();
}

$pageTitle = $detailItem['meta_title'] ?: ($detailItem['title'] . ' | Job Recruiters Pvt. Ltd.');
$metaDescription = $detailItem['meta_description'] ?: $detailItem['short_description'];
$metaKeywords = $detailItem['title'] . ', Language Coaching, Job Recruiters Pvt. Ltd.';
$activePage = 'coaching-details';

$breadcrumbTitle = $detailItem['title'];
$breadcrumbCurrent = $detailItem['title'];
$breadcrumbParent = 'Coaching';
$breadcrumbParentUrl = 'coaching.php';
$breadcrumbSubtitle = $detailItem['short_description'];
$breadcrumbBanner = $detailItem['banner'];

$detailCollection = $geData['coaching_programs'];
$detailRoute = 'coaching-details.php';
$detailModalService = 'Language Coaching';

ob_start();
require 'includes/breadcrumb.php';
require 'includes/service-detail-template.php';
$content = ob_get_clean();
require 'layout.php';
?>

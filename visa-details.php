<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$slug = trim($_GET['slug'] ?? '');
$detailItem = ge_find_by_slug($geData['visa_services'], $slug);

if (!$detailItem) {
    ge_abort_404();
}

$pageTitle = $detailItem['meta_title'] ?: ($detailItem['title'] . ' | Job Recruiters Pvt. Ltd.');
$metaDescription = $detailItem['meta_description'] ?: $detailItem['short_description'];
$metaKeywords = $detailItem['meta_keywords'] ?: $detailItem['title'];
$activePage = 'visa-details';

$breadcrumbTitle = $detailItem['title'];
$breadcrumbCurrent = $detailItem['title'];
$breadcrumbParent = 'Visa Services';
$breadcrumbParentUrl = 'visa-services.php';
$breadcrumbSubtitle = $detailItem['short_description'];
$breadcrumbBanner = $detailItem['banner'];

$detailCollection = $geData['visa_services'];
$detailRoute = 'visa-details.php';
$detailModalService = $detailItem['title'];

ob_start();
require 'includes/breadcrumb.php';
require 'includes/service-detail-template.php';
$content = ob_get_clean();
require 'layout.php';
?>

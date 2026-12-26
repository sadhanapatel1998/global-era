<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$slug = trim($_GET['slug'] ?? '');
$detailItem = ge_find_by_slug($geData['immigration_services'], $slug);

if (!$detailItem) {
    ge_abort_404();
}

$pageTitle = $detailItem['meta_title'] ?: ($detailItem['title'] . ' | Job Recruiters Pvt. Ltd.');
$metaDescription = $detailItem['meta_description'] ?: $detailItem['short_description'];
$metaKeywords = $detailItem['meta_keywords'] ?: $detailItem['title'];
$activePage = 'immigration-details';

$breadcrumbTitle = $detailItem['title'];
$breadcrumbCurrent = $detailItem['title'];
$breadcrumbParent = 'Immigration';
$breadcrumbParentUrl = 'immigration.php';
$breadcrumbSubtitle = $detailItem['short_description'];
$breadcrumbBanner = $detailItem['banner'];

$detailCollection = $geData['immigration_services'];
$detailRoute = 'immigration-details.php';
$detailModalService = 'Immigration / PR';

ob_start();
require 'includes/breadcrumb.php';
require 'includes/service-detail-template.php';
$content = ob_get_clean();
require 'layout.php';
?>

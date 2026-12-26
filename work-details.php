<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$slug = trim($_GET['slug'] ?? '');
$detailItem = ge_find_by_slug($geData['work_abroad'], $slug);

if (!$detailItem) {
    ge_abort_404();
}

$pageTitle = $detailItem['meta_title'] ?: ($detailItem['title'] . ' | Job Recruiters Pvt. Ltd.');
$metaDescription = $detailItem['meta_description'] ?: $detailItem['short_description'];
$metaKeywords = $detailItem['meta_keywords'] ?: $detailItem['title'];
$activePage = 'work-details';

$breadcrumbTitle = $detailItem['title'];
$breadcrumbCurrent = $detailItem['title'];
$breadcrumbParent = 'Work Abroad';
$breadcrumbParentUrl = 'work-abroad.php';
$breadcrumbSubtitle = $detailItem['short_description'];
$breadcrumbBanner = $detailItem['banner'];

$detailCollection = $geData['work_abroad'];
$detailRoute = 'work-details.php';
$detailModalService = 'Work Abroad';

ob_start();
require 'includes/breadcrumb.php';
require 'includes/service-detail-template.php';
$content = ob_get_clean();
require 'layout.php';
?>

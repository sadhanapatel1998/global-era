<?php
/**
 * Global Era - Helper Functions
 */

/**
 * Escape HTML output safely.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Generate or retrieve the current session CSRF token.
 */
function ge_csrf_token(): string
{
    if (empty($_SESSION['ge_csrf_token'])) {
        $_SESSION['ge_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['ge_csrf_token'];
}

/**
 * Verify a submitted CSRF token.
 */
function ge_verify_csrf(?string $token): bool
{
    if (empty($token) || empty($_SESSION['ge_csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['ge_csrf_token'], $token);
}

/**
 * Resolve local WebP/PNG image if present; otherwise return curated placeholder URL.
 */
function ge_image(string $relativePath, string $fallbackUrl): string
{
    $cleanPath = ltrim($relativePath, '/');
    $fullPath = __DIR__ . '/../' . $cleanPath;
    if (file_exists($fullPath) && is_file($fullPath)) {
        return $cleanPath;
    }
    return $fallbackUrl;
}

/**
 * Resolve the Global Era logo from assets/images/logo/ across common formats.
 *
 * @param string $variant 'light' (header) or 'dark' (footer)
 */
function ge_logo_src(string $variant = 'light'): string
{
    $searchDirs = [
        __DIR__ . '/../assets/images/' => 'assets/images/',
        __DIR__ . '/../assets/images/logo/' => 'assets/images/logo/',
    ];

    $candidates = $variant === 'dark'
        ? ['logo-white.png', 'logo-white.webp', 'logo-white.svg', 'logo-white.jpg', 'logo-white.jpeg', 'logo-dark.png', 'logo-dark.webp', 'logo.png', 'logo.webp', 'logo.svg', 'logo.jpg', 'logo.jpeg']
        : ['logo.png', 'logo.webp', 'logo.svg', 'logo.jpg', 'logo.jpeg', 'logo-light.png', 'logo-light.webp'];

    foreach ($searchDirs as $absDir => $relDir) {
        foreach ($candidates as $file) {
            if (file_exists($absDir . $file)) {
                return $relDir . $file;
            }
        }
    }

    // Fallback: pick any image file placed in assets/images/logo/ regardless of filename
    $logoDir = __DIR__ . '/../assets/images/logo/';
    $allLogos = glob($logoDir . '*.{png,webp,svg,jpg,jpeg,PNG,WEBP,SVG,JPG,JPEG}', GLOB_BRACE) ?: [];
    if (!empty($allLogos)) {
        if ($variant === 'dark') {
            foreach ($allLogos as $path) {
                $name = strtolower(basename($path));
                if (strpos($name, 'white') !== false || strpos($name, 'dark') !== false) {
                    return 'assets/images/logo/' . basename($path);
                }
            }
        }
        return 'assets/images/logo/' . basename($allLogos[0]);
    }

    return $variant === 'dark'
        ? 'assets/images/logo-white.png'
        : 'assets/images/logo.png';
}

/**
 * Check if a navigation item is currently active.
 */
function ge_is_active(string $activePage, $targets): string
{
    $targets = is_array($targets) ? $targets : [$targets];
    return in_array($activePage, $targets, true) ? 'active' : '';
}

/**
 * Find an item by slug inside an associative array list.
 */
function ge_find_by_slug(array $items, string $slug): ?array
{
    foreach ($items as $item) {
        if (isset($item['slug']) && $item['slug'] === $slug) {
            return $item;
        }
    }
    return null;
}

/**
 * Render a 404 response and load 404.php cleanly.
 */
function ge_abort_404(): void
{
    http_response_code(404);
    require __DIR__ . '/../404.php';
    exit;
}

/**
 * Get current canonical URL.
 */
function ge_canonical_url(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = strtok($uri, '?');
    $query = $_GET['slug'] ?? '';
    $base = rtrim(defined('GE_PRODUCTION_URL') ? GE_PRODUCTION_URL : GE_BASE_URL, '/');
    $file = basename($path);
    if ($file === '' || $file === 'global-era') {
        return $base . '/';
    }
    return $base . '/' . $file . ($query !== '' ? '?slug=' . urlencode($query) : '');
}

/**
 * Return a crisp inline SVG icon for each visa category.
 */
function ge_visa_svg(string $slug): string
{
    $icons = [
        'student-visa' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12.5V17c0 1.66 2.69 3 6 3s6-1.34 6-3v-4.5"/><path d="M22 10v6"/></svg>',
        'work-visa' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><path d="M2 13h20"/></svg>',
        'pr-visa' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2l7 4v6c0 5-3.5 8.5-7 10-3.5-1.5-7-5-7-10V6l7-4z"/><path d="M9 12l2 2 4-4"/></svg>',
        'visitor-visa' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.8 19.2L16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>',
        'business-visa' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/></svg>',
        'family-visa' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'spouse-visa' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>',
        'super-visa' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10l9-7 9 7v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V10z"/><path d="M9 21V12h6v9"/></svg>'
    ];

    return $icons[$slug] ?? $icons['pr-visa'];
}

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
    $base = rtrim(GE_BASE_URL, '/');
    $file = basename($path);
    if ($file === '' || $file === 'global-era') {
        return $base . '/index.php';
    }
    return $base . '/' . $file . ($query !== '' ? '?slug=' . urlencode($query) : '');
}

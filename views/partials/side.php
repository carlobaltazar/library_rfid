<?php
// Get current URI path for active state detection
$currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = defined('BASE_PATH') ? BASE_PATH : '';

/**
 * Check if the given path matches the current URI
 */
function isActivePage($path, $currentUri, $basePath) {
    $fullPath = rtrim($basePath, '/') . $path;
    $currentPath = rtrim($currentUri, '/');

    // Exact match
    if ($currentPath === rtrim($fullPath, '/')) {
        return true;
    }

    // For root path, only match exactly
    if ($path === '/' || $path === '') {
        return $currentPath === rtrim($basePath, '/') || $currentPath === rtrim($basePath, '/') . '/';
    }

    // For other paths, check if current URI starts with the path (for sub-pages)
    return strpos($currentPath, rtrim($fullPath, '/')) === 0;
}

/**
 * Return 'active' class if path matches current page
 */
function activeClass($path, $currentUri, $basePath) {
    return isActivePage($path, $currentUri, $basePath) ? 'active' : '';
}
?>
<nav id="sidebar">
    <div class="sidebar-header">
        <img src="<?= BASE_PATH ?>/assets/img/school-logo.png" alt="ISU Library" class="app-logo">
        <span class="app-name">ISU Library</span>
    </div>
    <ul class="list-unstyled components">
        <li>
            <a href="<?= BASE_PATH ?>/" class="<?= activeClass('/', $currentUri, $basePath) ?>">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="<?= BASE_PATH ?>/students" class="<?= activeClass('/students', $currentUri, $basePath) ?>">
                <i class="fas fa-user-graduate"></i>
                <span>Students</span>
            </a>
        </li>
        <li>
            <a href="<?= BASE_PATH ?>/rfid" class="<?= activeClass('/rfid', $currentUri, $basePath) ?>">
                <i class="fas fa-id-card"></i>
                <span>Student ID Scan</span>
            </a>
        </li>
        <li>
            <a href="<?= BASE_PATH ?>/logs" class="<?= activeClass('/logs', $currentUri, $basePath) ?>">
                <i class="fas fa-history"></i>
                <span>Login Logs</span>
            </a>
        </li>
        <li>
            <a href="<?= BASE_PATH ?>/audit-logs" class="<?= activeClass('/audit-logs', $currentUri, $basePath) ?>">
                <i class="fas fa-clipboard-list"></i>
                <span>Audit Logs</span>
            </a>
        </li>
        <li>
            <a href="<?= BASE_PATH ?>/analytics" class="<?= activeClass('/analytics', $currentUri, $basePath) ?>">
                <i class="fas fa-chart-bar"></i>
                <span>Analytics</span>
            </a>
        </li>
        <li>
            <a href="<?= BASE_PATH ?>/import-students" class="<?= activeClass('/import-students', $currentUri, $basePath) ?>">
                <i class="fas fa-file-import"></i>
                <span>Import Students</span>
            </a>
        </li>
        <li>
            <a href="<?= BASE_PATH ?>/setup" class="<?= activeClass('/setup', $currentUri, $basePath) ?>">
                <i class="fas fa-cog"></i>
                <span>Setup</span>
            </a>
        </li>
    </ul>
</nav>

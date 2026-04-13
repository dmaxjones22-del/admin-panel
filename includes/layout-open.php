<?php
/**
 * Opens the HTML document through <div class="content-area" id="main-content">.
 *
 * Before include, set:
 *   $page_title — short title (e.g. "Clients"); " - Fusion Admin" is appended if missing.
 * Optional:
 *   $extra_stylesheets — array of paths relative to project root, e.g. ['assets/css/users.css']
 *   $app_layout_class — extra class on .app-layout (e.g. 'no-sidebar')
 */
$__layout_prefix = basename(dirname($_SERVER['SCRIPT_NAME'])) === 'pages' ? '../' : '';

$page_title = isset($page_title) ? (string) $page_title : 'Dashboard';
if (stripos($page_title, 'Fusion Admin') === false) {
    $page_title = $page_title . ' - Fusion Admin';
}

$extra_stylesheets = (isset($extra_stylesheets) && is_array($extra_stylesheets)) ? $extra_stylesheets : [];
$app_layout_class = isset($app_layout_class) ? trim((string) $app_layout_class) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars($__layout_prefix, ENT_QUOTES, 'UTF-8') ?>assets/css/style.css">
<?php foreach ($extra_stylesheets as $sheet) :
    $href = $__layout_prefix . ltrim((string) $sheet, '/');
?>
    <link rel="stylesheet" href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>">
<?php endforeach; ?>
</head>
<body>
<a href="#main-content" class="skip-link">Skip to main content</a>
<div class="app-layout<?= $app_layout_class !== '' ? ' ' . htmlspecialchars($app_layout_class, ENT_QUOTES, 'UTF-8') : '' ?>">

<?php include __DIR__ . '/sidebar.php'; ?>

<div class="main-wrapper">
<?php include __DIR__ . '/header.php'; ?>

<div class="content-area" id="main-content" role="main" tabindex="-1">

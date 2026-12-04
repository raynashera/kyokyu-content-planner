<?php

/**
 * Bagian atas setiap halaman: <head>, sidebar menu, dan top bar.
 *
 * Variabel yang diharapkan dari halaman pemanggil:
 * - $pageTitle  (string) judul halaman
 * - $activePage (string) nama file aktif, mis. "view.php"
 * - $pageSubtitle (string, opsional) keterangan di bawah judul
 */

// Session dimulai sebelum HTML dikirim, agar pesan flash bisa dibaca di footer
ensureSession();

$pageSubtitle = $pageSubtitle ?? '';

$navItems = [
    'index.php'  => ['icon' => 'bi-grid-1x2', 'label' => 'Dashboard'],
    'view.php'   => ['icon' => 'bi-collection', 'label' => 'All Content'],
    'add.php'    => ['icon' => 'bi-plus-square', 'label' => 'Add Content'],
    'filter.php' => ['icon' => 'bi-funnel', 'label' => 'Filter'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · KyoKyu Content Planner</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <?php if (!empty($useCalendar)) : ?>
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <?php endif; ?>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<div class="app">
    <aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-label="Main menu">
        <div class="sidebar-brand">
            <span class="brand-mark"><i class="bi bi-calendar2-week"></i></span>
            <div>
                <div class="brand-name">KyoKyu</div>
                <div class="brand-sub">Content Planner</div>
            </div>
            <button type="button" class="btn-close d-lg-none ms-auto" data-bs-dismiss="offcanvas"
                    data-bs-target="#sidebar" aria-label="Close menu"></button>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">Menu</div>
            <?php foreach ($navItems as $file => $item) : ?>
                <a href="<?= e($file) ?>" class="nav-link-item <?= $activePage === $file ? 'active' : '' ?>"
                   <?= $activePage === $file ? 'aria-current="page"' : '' ?>>
                    <i class="bi <?= e($item['icon']) ?>"></i>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <button class="btn btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Open menu">
                <i class="bi bi-list"></i>
            </button>
            <div class="topbar-titles">
                <h1 class="page-title"><?= e($pageTitle) ?></h1>
                <?php if ($pageSubtitle !== '') : ?>
                    <p class="page-subtitle"><?= e($pageSubtitle) ?></p>
                <?php endif; ?>
            </div>
            <?php if ($activePage !== 'add.php') : ?>
                <a href="add.php" class="btn btn-primary ms-auto">
                    <i class="bi bi-plus-lg"></i><span class="d-none d-sm-inline ms-1">New Content</span>
                </a>
            <?php endif; ?>
        </header>
        <div class="content">

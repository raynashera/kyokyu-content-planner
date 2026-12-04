<?php

require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/functions.php';

// Nama kolom tidak bisa dikirim sebagai parameter prepared statement,
// jadi urutan dibatasi dengan whitelist.
$sortOptions = [
    'date'     => ['label' => 'Publish date', 'sql' => 'publish_date ASC, id ASC'],
    'priority' => ['label' => 'Priority', 'sql' => 'priority_level ASC, publish_date ASC'],
    'newest'   => ['label' => 'Recently added', 'sql' => 'id DESC'],
];
$sort = $_GET['sort'] ?? 'date';
if (!array_key_exists($sort, $sortOptions)) {
    $sort = 'date';
}

$conn = getConnectionToDatabase();
$result = $conn->query('SELECT * FROM content ORDER BY ' . $sortOptions[$sort]['sql']);
$rows = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();

$pageTitle = 'All Content';
$pageSubtitle = count($rows) . ' items in your plan';
$activePage = 'view.php';
require __DIR__ . '/includes/header.php';
?>
<section class="card-panel p-0">
    <div class="table-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="search" id="searchInput" class="form-control" placeholder="Search title or platform"
                   aria-label="Search title or platform">
        </div>
        <div class="btn-group status-tabs" role="group" aria-label="Filter status">
            <button type="button" class="btn active" data-status="">All</button>
            <?php foreach (STATUS_OPTIONS as $status) : ?>
                <button type="button" class="btn" data-status="<?= e($status) ?>"><?= e($status) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="dropdown ms-lg-auto">
            <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-sort-down me-1"></i>Sort: <?= e($sortOptions[$sort]['label']) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <?php foreach ($sortOptions as $key => $option) : ?>
                    <li>
                        <a class="dropdown-item <?= $key === $sort ? 'active' : '' ?>"
                           href="view.php?sort=<?= e($key) ?>"><?= e($option['label']) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <?php if (!$rows) : ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p>No content yet. Start by planning your first post.</p>
            <a href="add.php" class="btn btn-primary">Add content</a>
        </div>
    <?php else : ?>
        <?php require __DIR__ . '/includes/content_table.php'; ?>
        <div class="empty-state compact" id="noMatch" hidden>
            <i class="bi bi-search"></i>
            <p>No content matches your search.</p>
        </div>
        <div class="table-footer" id="rowCount"></div>
    <?php endif; ?>
</section>
<?php
require __DIR__ . '/includes/footer.php';

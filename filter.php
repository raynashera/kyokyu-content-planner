<?php

require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/functions.php';

$filters = [
    'platform' => trim((string) ($_GET['platform'] ?? '')),
    'status'   => (string) ($_GET['status'] ?? ''),
    'from'     => (string) ($_GET['from'] ?? ''),
    'to'       => (string) ($_GET['to'] ?? ''),
    'priority' => (string) ($_GET['priority'] ?? ''),
];

// Susun query secara dinamis, tetapi nilai input SELALU lewat parameter (?)
$sql = 'SELECT * FROM content WHERE 1 = 1';
$types = '';
$params = [];

if ($filters['platform'] !== '') {
    $sql .= ' AND platform LIKE ?';
    $types .= 's';
    $params[] = '%' . $filters['platform'] . '%';
}
if (in_array($filters['status'], STATUS_OPTIONS, true)) {
    $sql .= ' AND status = ?';
    $types .= 's';
    $params[] = $filters['status'];
}
if (DateTime::createFromFormat('Y-m-d', $filters['from'])) {
    $sql .= ' AND publish_date >= ?';
    $types .= 's';
    $params[] = $filters['from'];
}
if (DateTime::createFromFormat('Y-m-d', $filters['to'])) {
    $sql .= ' AND publish_date <= ?';
    $types .= 's';
    $params[] = $filters['to'];
}
$priority = filter_var($filters['priority'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
if ($priority !== false) {
    $sql .= ' AND priority_level = ?';
    $types .= 'i';
    $params[] = $priority;
}
$sql .= ' ORDER BY publish_date ASC';

$conn = getConnectionToDatabase();
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

$isFiltered = count($params) > 0;

$pageTitle = 'Filter Content';
$pageSubtitle = 'Find content by platform, status, date, or priority';
$activePage = 'filter.php';
require __DIR__ . '/includes/header.php';
?>
<form method="get" action="filter.php" class="card-panel filter-panel mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-md-6 col-xl-3">
            <label for="platform" class="form-label">Platform</label>
            <input type="text" id="platform" name="platform" class="form-control" list="platformList"
                   value="<?= e($filters['platform']) ?>" placeholder="Any platform">
            <datalist id="platformList">
                <?php foreach (PLATFORM_SUGGESTIONS as $option) : ?>
                    <option value="<?= e($option) ?>"></option>
                <?php endforeach; ?>
            </datalist>
        </div>
        <div class="col-md-6 col-xl-2">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Any status</option>
                <?php foreach (STATUS_OPTIONS as $option) : ?>
                    <option value="<?= e($option) ?>" <?= $filters['status'] === $option ? 'selected' : '' ?>>
                        <?= e($option) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-xl-2">
            <label for="from" class="form-label">From</label>
            <input type="date" id="from" name="from" class="form-control" value="<?= e($filters['from']) ?>">
        </div>
        <div class="col-6 col-xl-2">
            <label for="to" class="form-label">To</label>
            <input type="date" id="to" name="to" class="form-control" value="<?= e($filters['to']) ?>">
        </div>
        <div class="col-md-6 col-xl-1">
            <label for="priority" class="form-label">Priority</label>
            <select id="priority" name="priority" class="form-select">
                <option value="">Any</option>
                <?php for ($level = 1; $level <= 5; $level++) : ?>
                    <option value="<?= $level ?>" <?= $priority === $level ? 'selected' : '' ?>>P<?= $level ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-6 col-xl-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-funnel me-1"></i>Apply</button>
            <a href="filter.php" class="btn btn-light" title="Reset filters" aria-label="Reset filters">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        </div>
    </div>
</form>

<section class="card-panel p-0">
    <div class="table-toolbar">
        <h2 class="panel-title mb-0">
            <?= $isFiltered ? 'Results' : 'All content' ?>
            <span class="count-badge"><?= count($rows) ?></span>
        </h2>
    </div>
    <?php if (!$rows) : ?>
        <div class="empty-state">
            <i class="bi bi-funnel"></i>
            <p>No content matches these filters.</p>
            <a href="filter.php" class="btn btn-light">Reset filters</a>
        </div>
    <?php else : ?>
        <?php require __DIR__ . '/includes/content_table.php'; ?>
    <?php endif; ?>
</section>
<?php
require __DIR__ . '/includes/footer.php';

<?php

require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/functions.php';

$id = requireIdFromQuery();
$conn = getConnectionToDatabase();

$content = findContent($conn, $id);
if ($content === null) {
    $conn->close();
    redirectWithFlash('view.php', 'Content not found.', 'danger');
}

// Data hanya dihapus lewat POST (setelah pengguna menekan tombol konfirmasi),
// sehingga membuka link delete.php?id=... saja tidak akan menghapus apa pun.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare('DELETE FROM content WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    redirectWithFlash('view.php', 'Content "' . $content['title'] . '" deleted.');
}
$conn->close();

$pageTitle = 'Delete Content';
$activePage = 'view.php';
require __DIR__ . '/includes/header.php';
?>
<div class="card-panel confirm-panel">
    <span class="confirm-icon"><i class="bi bi-trash3"></i></span>
    <h2 class="h5 mt-3">Delete this content?</h2>
    <p class="text-secondary mb-4">
        <strong><?= e($content['title']) ?></strong> (<?= e($content['platform']) ?>,
        <?= e(formatDate($content['publish_date'])) ?>) will be permanently removed.
    </p>
    <form method="post" action="delete.php?id=<?= e($id) ?>" class="d-flex gap-2 justify-content-center">
        <a href="view.php" class="btn btn-light">Cancel</a>
        <button type="submit" class="btn btn-danger"><i class="bi bi-trash3 me-1"></i>Yes, delete</button>
    </form>
</div>
<?php
require __DIR__ . '/includes/footer.php';

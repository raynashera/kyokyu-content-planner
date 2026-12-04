<?php

/**
 * Tabel daftar konten, dipakai oleh view.php dan filter.php.
 *
 * Variabel yang diharapkan:
 * - $rows (array) daftar konten dari database
 */

?>
<div class="table-responsive">
    <table class="table content-table align-middle mb-0" id="contentTable">
        <thead>
        <tr>
            <th scope="col">Title</th>
            <th scope="col">Platform</th>
            <th scope="col">Status</th>
            <th scope="col">Publish date</th>
            <th scope="col">Priority</th>
            <th scope="col" class="text-end">Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $row) : ?>
            <tr data-status="<?= e($row['status']) ?>">
                <td>
                    <div class="cell-title"><?= e($row['title']) ?></div>
                    <?php if ($row['notes'] !== null && $row['notes'] !== '') : ?>
                        <div class="cell-notes" title="<?= e($row['notes']) ?>"><?= e($row['notes']) ?></div>
                    <?php endif; ?>
                </td>
                <td>
                    <div><?= e($row['platform']) ?></div>
                    <div class="cell-muted"><?= e($row['content_type']) ?></div>
                </td>
                <td><span class="status-pill <?= statusClass($row['status']) ?>"><?= e($row['status']) ?></span></td>
                <td class="text-nowrap"><?= e(formatDate($row['publish_date'])) ?></td>
                <td><span class="priority-badge p<?= e($row['priority_level']) ?>">P<?= e($row['priority_level']) ?></span></td>
                <td class="text-end text-nowrap">
                    <a href="edit.php?id=<?= e($row['id']) ?>" class="btn btn-icon" title="Edit"
                       aria-label="Edit <?= e($row['title']) ?>"><i class="bi bi-pencil"></i></a>
                    <button type="button" class="btn btn-icon btn-icon-danger" title="Delete"
                            aria-label="Delete <?= e($row['title']) ?>"
                            data-bs-toggle="modal" data-bs-target="#deleteModal"
                            data-id="<?= e($row['id']) ?>" data-title="<?= e($row['title']) ?>">
                        <i class="bi bi-trash3"></i>
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" id="deleteForm" action="delete.php">
                <div class="modal-body text-center pt-4">
                    <span class="confirm-icon"><i class="bi bi-trash3"></i></span>
                    <h5 class="mt-3" id="deleteModalLabel">Delete this content?</h5>
                    <p class="text-secondary mb-0"><strong id="deleteTitle"></strong> will be permanently removed.</p>
                </div>
                <div class="modal-footer justify-content-center border-0 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Yes, delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php

/**
 * Form konten yang dipakai bersama oleh add.php dan edit.php.
 *
 * Variabel yang diharapkan:
 * - $formData   (array)  nilai field
 * - $errors     (array)  pesan error server per field
 * - $formAction (string) URL tujuan form
 * - $submitLabel (string) teks tombol simpan
 * - $confirmBeforeSubmit (bool) tampilkan modal konfirmasi sebelum menyimpan
 */

/**
 * Kelas Bootstrap untuk field yang punya error dari server.
 */
$invalid = static fn (string $field): string => isset($errors[$field]) ? ' is-invalid' : '';
?>
<form method="post" action="<?= e($formAction) ?>" class="card-panel content-form" novalidate
      data-validate data-confirm="<?= $confirmBeforeSubmit ? 'true' : 'false' ?>">
    <?php if ($errors) : ?>
        <div class="alert alert-danger d-flex gap-2" role="alert">
            <i class="bi bi-exclamation-octagon"></i>
            <div>Please fix the highlighted fields.</div>
        </div>
    <?php endif; ?>

    <div class="form-section">
        <h2 class="form-section-title">Content</h2>
        <div class="mb-3">
            <label for="title" class="form-label">Title <span class="req">*</span></label>
            <input type="text" id="title" name="title" class="form-control<?= $invalid('title') ?>"
                   value="<?= e($formData['title']) ?>" maxlength="255" required
                   placeholder="e.g. Spring Promo Video">
            <div class="invalid-feedback"><?= e($errors['title'] ?? 'Title is required.') ?></div>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="platform" class="form-label">Platform <span class="req">*</span></label>
                <input type="text" id="platform" name="platform" class="form-control<?= $invalid('platform') ?>"
                       value="<?= e($formData['platform']) ?>" maxlength="100" required list="platformList"
                       placeholder="Instagram, YouTube, ...">
                <datalist id="platformList">
                    <?php foreach (PLATFORM_SUGGESTIONS as $option) : ?>
                        <option value="<?= e($option) ?>"></option>
                    <?php endforeach; ?>
                </datalist>
                <div class="invalid-feedback"><?= e($errors['platform'] ?? 'Platform is required.') ?></div>
            </div>
            <div class="col-md-6">
                <label for="content_type" class="form-label">Content type <span class="req">*</span></label>
                <input type="text" id="content_type" name="content_type"
                       class="form-control<?= $invalid('content_type') ?>"
                       value="<?= e($formData['content_type']) ?>" maxlength="100" required list="typeList"
                       placeholder="Post, Reel, Video, ...">
                <datalist id="typeList">
                    <?php foreach (TYPE_SUGGESTIONS as $option) : ?>
                        <option value="<?= e($option) ?>"></option>
                    <?php endforeach; ?>
                </datalist>
                <div class="invalid-feedback"><?= e($errors['content_type'] ?? 'Content type is required.') ?></div>
            </div>
        </div>
    </div>

    <div class="form-section">
        <h2 class="form-section-title">Schedule</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="status" class="form-label">Status <span class="req">*</span></label>
                <select id="status" name="status" class="form-select<?= $invalid('status') ?>" required>
                    <?php foreach (STATUS_OPTIONS as $option) : ?>
                        <option value="<?= e($option) ?>" <?= $formData['status'] === $option ? 'selected' : '' ?>>
                            <?= e($option) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback"><?= e($errors['status'] ?? 'Choose a status.') ?></div>
            </div>
            <div class="col-md-6">
                <label for="publish_date" class="form-label">Publish date <span class="req">*</span></label>
                <input type="date" id="publish_date" name="publish_date"
                       class="form-control<?= $invalid('publish_date') ?>"
                       value="<?= e($formData['publish_date']) ?>" required>
                <div class="invalid-feedback"><?= e($errors['publish_date'] ?? 'Choose a publish date.') ?></div>
            </div>
        </div>
        <div class="mt-3">
            <span class="form-label d-block" id="priorityLabel">Priority <span class="req">*</span></span>
            <div class="priority-picker<?= $invalid('priority_level') ?>" role="radiogroup"
                 aria-labelledby="priorityLabel">
                <?php for ($level = 1; $level <= 5; $level++) : ?>
                    <input type="radio" class="btn-check" name="priority_level" id="priority<?= $level ?>"
                           value="<?= $level ?>" <?= (string) $formData['priority_level'] === (string) $level ? 'checked' : '' ?>
                           required>
                    <label class="btn priority-btn p<?= $level ?>" for="priority<?= $level ?>">P<?= $level ?></label>
                <?php endfor; ?>
            </div>
            <div class="form-text">P1 = most urgent, P5 = least urgent.</div>
            <div class="invalid-feedback priority-feedback" <?= isset($errors['priority_level']) ? '' : 'hidden' ?>>
                <?= e($errors['priority_level'] ?? 'Choose a priority from P1 to P5.') ?>
            </div>
        </div>
    </div>

    <div class="form-section">
        <h2 class="form-section-title">Notes</h2>
        <label for="notes" class="form-label visually-hidden">Notes</label>
        <textarea id="notes" name="notes" rows="4" maxlength="2000" class="form-control<?= $invalid('notes') ?>"
                  placeholder="Ideas, production needs, or review notes (optional)"><?= e($formData['notes']) ?></textarea>
        <div class="invalid-feedback"><?= e($errors['notes'] ?? 'Notes can be at most 2000 characters.') ?></div>
    </div>

    <div class="form-actions">
        <a href="view.php" class="btn btn-light">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i><?= e($submitLabel) ?></button>
    </div>
</form>

<?php if ($confirmBeforeSubmit) : ?>
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmModalLabel">Save this content?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-secondary mb-3">Double-check the details before saving.</p>
                    <dl class="detail-list" id="confirmSummary"></dl>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Go back</button>
                    <button type="button" class="btn btn-primary" id="confirmSubmit">Yes, save</button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

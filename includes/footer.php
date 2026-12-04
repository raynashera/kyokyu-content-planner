<?php

/**
 * Bagian bawah setiap halaman: script dan notifikasi (toast) dari pesan flash.
 */

$flash = takeFlash();
?>
        </div>
    </main>
</div>

<?php if ($flash) : ?>
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div class="toast align-items-center border-0 toast-<?= e($flash['type']) ?>" role="status"
             aria-live="polite" aria-atomic="true" id="flashToast">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi <?= $flash['type'] === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle' ?> me-2"></i>
                    <?= e($flash['message']) ?>
                </div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/validate.js"></script>
<script>
    $(function () {
        const toastEl = document.getElementById('flashToast');
        if (toastEl) {
            bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 4000 }).show();
        }
    });
</script>
<?php if (!empty($pageScript)) : ?>
    <?= $pageScript ?>
<?php endif; ?>
</body>
</html>

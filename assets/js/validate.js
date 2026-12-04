/**
 * Validasi form dan interaksi halaman (jQuery).
 * Validasi di sini hanya untuk kenyamanan pengguna; server tetap memvalidasi ulang.
 */
$(function () {
    'use strict';

    /**
     * Cek satu field. Mengembalikan true jika valid.
     *
     * @param {jQuery} $field input, select, atau textarea
     * @returns {boolean}
     */
    function validateField($field) {
        const value = String($field.val() || '').trim();
        const max = parseInt($field.attr('maxlength'), 10);
        let valid = true;

        if ($field.prop('required') && value === '') {
            valid = false;
        }
        if (valid && max && value.length > max) {
            valid = false;
        }
        if (valid && $field.attr('type') === 'date' && value !== '' && isNaN(Date.parse(value))) {
            valid = false;
        }

        $field.toggleClass('is-invalid', !valid);
        return valid;
    }

    /**
     * Cek pilihan prioritas (radio 1-5).
     *
     * @param {jQuery} $form
     * @returns {boolean}
     */
    function validatePriority($form) {
        const $picker = $form.find('.priority-picker');
        if ($picker.length === 0) {
            return true;
        }
        const value = parseInt($form.find('input[name="priority_level"]:checked').val(), 10);
        const valid = value >= 1 && value <= 5;
        $picker.toggleClass('is-invalid', !valid);
        $form.find('.priority-feedback').prop('hidden', valid);
        return valid;
    }

    /**
     * Isi ringkasan pada modal konfirmasi sebelum data disimpan.
     *
     * @param {jQuery} $form
     */
    function fillSummary($form) {
        const fields = [
            ['Title', $form.find('#title').val()],
            ['Platform', $form.find('#platform').val()],
            ['Type', $form.find('#content_type').val()],
            ['Status', $form.find('#status').val()],
            ['Publish date', $form.find('#publish_date').val()],
            ['Priority', 'P' + $form.find('input[name="priority_level"]:checked').val()]
        ];
        const $summary = $('#confirmSummary').empty();
        fields.forEach(function (pair) {
            // .text() dipakai agar input pengguna tidak dieksekusi sebagai HTML
            $summary.append($('<dt>').text(pair[0]), $('<dd>').text(pair[1]));
        });
    }

    $('form[data-validate]').each(function () {
        const $form = $(this);
        const $fields = $form.find('input:not([type="radio"]), select, textarea');
        let confirmed = false;

        $fields.on('input change', function () {
            if ($(this).hasClass('is-invalid')) {
                validateField($(this));
            }
        });
        $form.find('input[name="priority_level"]').on('change', function () {
            validatePriority($form);
        });

        $form.on('submit', function (event) {
            let allValid = true;
            $fields.each(function () {
                allValid = validateField($(this)) && allValid;
            });
            allValid = validatePriority($form) && allValid;

            if (!allValid) {
                event.preventDefault();
                $form.find('.is-invalid').first().trigger('focus');
                return;
            }

            if ($form.data('confirm') === true && !confirmed) {
                event.preventDefault();
                fillSummary($form);
                bootstrap.Modal.getOrCreateInstance(document.getElementById('confirmModal')).show();
            }
        });

        $('#confirmSubmit').on('click', function () {
            confirmed = true;
            $(this).prop('disabled', true);
            $form.trigger('submit');
        });
    });

    // Modal hapus: isi judul dan tujuan form sesuai baris yang diklik
    $('#deleteModal').on('show.bs.modal', function (event) {
        const $button = $(event.relatedTarget);
        $('#deleteTitle').text($button.data('title'));
        $('#deleteForm').attr('action', 'delete.php?id=' + encodeURIComponent($button.data('id')));
    });

    // Pencarian dan filter status di halaman All Content
    const $rows = $('#contentTable tbody tr');
    if ($('#searchInput').length && $rows.length) {
        let activeStatus = '';

        function applyTableFilter() {
            const keyword = String($('#searchInput').val() || '').toLowerCase().trim();
            let visible = 0;

            $rows.each(function () {
                const $row = $(this);
                const text = $row.find('td:nth-child(1), td:nth-child(2)').text().toLowerCase();
                const match = text.includes(keyword) &&
                    (activeStatus === '' || $row.data('status') === activeStatus);
                $row.toggle(match);
                if (match) {
                    visible += 1;
                }
            });

            $('#noMatch').prop('hidden', visible !== 0);
            $('#rowCount').text('Showing ' + visible + ' of ' + $rows.length + ' items');
        }

        $('#searchInput').on('input', applyTableFilter);
        $('.status-tabs .btn').on('click', function () {
            $('.status-tabs .btn').removeClass('active');
            $(this).addClass('active');
            activeStatus = $(this).data('status');
            applyTableFilter();
        });
        applyTableFilter();
    }
});

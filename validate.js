$(document).ready(function() {
    $('form').on('submit', function () {
        let valid = true;
        $(this).find('input[required], select[required]').each(function () {
            if (!$(this).val()) {
                valid = false;
                alert('Please fill in all required fields.');
                return false;
            }
        });
        return valid;
    });
});
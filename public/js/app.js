/**
 * =================================================
 * TOASTR GLOBAL CONFIG
 * =================================================
 */
toastr.options = {
    closeButton: true,
    progressBar: true,
    newestOnTop: true,
    positionClass: "toast-top-right",
    timeOut: "3000",
    extendedTimeOut: "1000",
    preventDuplicates: true,
};

/**
 * =================================================
 * UNIVERSAL TOAST HELPER
 * =================================================
 */
function showToast(title = '', message = '', type = 'success', redirectUrl = null) {
    if (!title && !message) return;

    let options = {
        closeButton: true,
        progressBar: true,
        timeOut: 2500,        // toast visible time
        extendedTimeOut: 500,
        onHidden: function () {
            if (redirectUrl) {
                window.location.href = redirectUrl;
            }
        }
    };

    switch (type) {
        case 'success':
            toastr.success(message, title, options);
            break;

        case 'error':
            toastr.error(message, title, options);
            break;

        case 'warning':
            toastr.warning(message, title, options);
            break;

        default:
            toastr.info(message, title, options);
    }
}



/**
 * =================================================
 * UNIVERSAL AJAX FORM SUBMIT
 * =================================================
 */
$(document).on('submit', '.ajax-form', function (e) {
    e.preventDefault();

    let form = $(this);
    let url  = form.data('action') ?? form.attr('action');
    let btn  = form.find('button[type=submit]');

    // Disable submit button
    btn.prop('disabled', true);

    // Clear all field errors
    form.find('[class^="error-"]').text('');

    $.ajax({
        url: url,
        type: form.attr('method') ?? "POST",
        data: form.serialize(),

        success: function (res) {

            // Show success toast
            if (res.message) {
                showToast(
                    res.title ?? 'Success',
                    res.message ?? '',
                    'success'
                );

            }

            // Redirect if exists
            if (res.status && res.redirect) {
                setTimeout(() => {
                    window.location.href = res.redirect;
                }, 1000);
            }
            if (res.status) {
                $('#commonModal').modal('hide');

                if ($.fn.DataTable.isDataTable('.dataTable')) {
                    $('.dataTable').DataTable().ajax.reload(null, false);
                }
                setTimeout(() => {
                location.reload();
            }, 800);
            }
        },

        error: function (xhr) {

            // Validation errors (422)
            if (xhr.status === 422 && xhr.responseJSON?.errors) {
                $.each(xhr.responseJSON.errors, function (field, messages) {
                    form.find('.error-' + field).text(messages[0]);
                });
            }

            // Auth / general error (401, 403, etc.)
            else if (xhr.responseJSON?.message) {
                showToast(xhr.responseJSON.message, '', 'error');
            }

            // Fallback
            else {
                showToast('Something went wrong. Please try again.', '', 'error');
            }
        },

        complete: function () {
            btn.prop('disabled', false);
        }
    });
});

/**
 * =================================================
 * LIVE ERROR CLEARING ON INPUT
 * =================================================
 */
$(document).on(
    'input change',
    '.ajax-form input, .ajax-form textarea, .ajax-form select',
    function () {
        let input = $(this);
        let name  = input.attr('name');

        if (!name) return;

        let form = input.closest('form');

        // Clear field error
        form.find('.error-' + name).text('');

        // Clear general error
        form.find('.error-general').text('');
    }
);

window.AjaxForm = {
    init(formSelector, options = {}) {
        const form = document.querySelector(formSelector);
        if (!form) return;

        const submitBtn = form.querySelector('[type="submit"]');

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            AjaxForm.clearErrors(form);
            AjaxForm.startLoading(submitBtn);

            try {
                const res = await fetch(form.action, {
                    method: form.method || 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: new FormData(form)
                });

                const data = await res.json();

                /* 🔴 VALIDATION ERROR */
                if (res.status === 422) {
                    AjaxForm.showErrors(form, data.errors);
                    toastr.error(data.message || 'Validation error');
                    AjaxForm.stopLoading(submitBtn);
                    return;
                }

                /* 🔴 SERVER ERROR */
                if (!res.ok) {
                    toastr.error(data.message || 'Server error');
                    AjaxForm.stopLoading(submitBtn);
                    return;
                }

                /* ✅ SUCCESS */
                if (data.success === true || data.status === true) {

                    if (options.redirect) {
                        // Store message for next page
                        sessionStorage.setItem('toast_success', data.message || 'Saved successfully');

                        // Redirect after small delay
                        setTimeout(() => {
                            window.location.href = options.redirect;
                        }, 100);
                    } else {
                        // Show toast immediately if no redirect
                        toastr.success(data.message || 'Saved successfully');
                        AjaxForm.stopLoading(submitBtn);
                    }
                }

            } catch (e) {
                toastr.error('Network error');
                AjaxForm.stopLoading(submitBtn);
            }
        });
    },

    startLoading(btn) {
        if (btn) {
            btn.disabled = true;
            btn.dataset.originalText = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
        }
    },

    stopLoading(btn) {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = btn.dataset.originalText || 'Save';
        }
    },

    clearErrors(form) {
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        form.querySelectorAll('.invalid-feedback').forEach(el => el.innerText = '');
    },

    showErrors(form, errors) {
        Object.entries(errors).forEach(([field, messages]) => {
            const input = form.querySelector(`[name="${field}"], [name="${field}[]"]`);
            if (!input) return;

            input.classList.add('is-invalid');

            const wrapper = input.closest('.form-field');
            const feedback = wrapper?.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.innerText = messages[0];
            }

            // Select2 support
            if (input.classList.contains('select2')) {
                const select2Box = input.nextElementSibling?.querySelector('.select2-selection');
                select2Box?.classList.add('is-invalid');
            }
        });
    }
};

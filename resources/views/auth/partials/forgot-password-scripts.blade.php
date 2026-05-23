@if ($errors->has('forgot_email'))
    const forgotModal = document.getElementById('forgotPasswordModal');
    if (forgotModal) {
        bootstrap.Modal.getOrCreateInstance(forgotModal).show();
    }
@endif

const forgotPasswordForm = document.getElementById('forgotPasswordForm');
if (forgotPasswordForm) {
    let forgotSubmitting = false;

    forgotPasswordForm.addEventListener('submit', function(e) {
        if (forgotSubmitting) {
            e.preventDefault();
            return;
        }

        forgotSubmitting = true;

        const overlay = document.getElementById('forgotPasswordLoading');
        const submitBtn = document.getElementById('forgotPasswordSubmit');
        const btnLabel = submitBtn?.querySelector('.forgot-btn-label');
        const btnLoading = submitBtn?.querySelector('.forgot-btn-loading');
        const modalEl = document.getElementById('forgotPasswordModal');

        if (overlay) {
            overlay.style.display = 'flex';
            overlay.setAttribute('aria-hidden', 'false');
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            if (btnLabel) btnLabel.classList.add('d-none');
            if (btnLoading) btnLoading.classList.remove('d-none');
        }

        forgotPasswordForm.querySelectorAll('input').forEach((input) => {
            input.readOnly = true;
        });

        if (modalEl) {
            const closeBtn = modalEl.querySelector('.btn-close');
            if (closeBtn) closeBtn.disabled = true;
            modalEl.addEventListener('hide.bs.modal', (event) => {
                if (forgotSubmitting) event.preventDefault();
            });
        }
    });
}

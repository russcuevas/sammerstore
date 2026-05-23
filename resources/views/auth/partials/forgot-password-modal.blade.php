<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="forgotPasswordModalLabel">Forgot password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-2">
                <p class="text-secondary mb-4">{{ $description }}</p>
                <form action="{{ $forgotRoute }}" method="POST" id="forgotPasswordForm">
                    @csrf
                    <div class="mb-3">
                        <label for="forgot_email" class="form-label">Email address</label>
                        <input type="email" class="form-control @error('forgot_email') is-invalid @enderror"
                            id="forgot_email" name="forgot_email" value="{{ old('forgot_email') }}"
                            placeholder="Enter your email" required>
                        @error('forgot_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-brand mb-0" id="forgotPasswordSubmit">
                        <span class="forgot-btn-label">Send reset link</span>
                        <span class="forgot-btn-loading d-none">
                            <span class="spinner-border spinner-border-sm me-2" role="status"
                                aria-hidden="true"></span>
                            Sending...
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="loading-overlay" id="forgotPasswordLoading" aria-hidden="true">
    <div class="spinner-brand"></div>
    <div class="loading-text">Sending reset link...</div>
    <div class="loading-subtext">Please wait, do not close this page.</div>
</div>

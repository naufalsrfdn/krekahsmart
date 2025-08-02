<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-4">
        @csrf
        @method('put')

        {{-- Current Password --}}
        <div class="mb-3">
            <label for="current_password" class="form-label">{{ __('Current Password') }}</label>
            <div class="input-group">
                <input id="current_password" type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" name="current_password" autocomplete="current-password">
                <button class="btn btn-outline-secondary" type="button" id="toggleCurrentPassword">
                    <svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                </button>
                @error('current_password', 'updatePassword')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- New Password --}}
        <div class="mb-3">
            <label for="password" class="form-label">{{ __('New Password') }}</label>
            <div class="input-group">
                <input id="password" type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" name="password" autocomplete="new-password">
                <button class="btn btn-outline-secondary" type="button" id="toggleNewPassword">
                    <svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                </button>
                @error('password', 'updatePassword')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Confirm Password --}}
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
            <div class="input-group">
                <input id="password_confirmation" type="password" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" name="password_confirmation" autocomplete="new-password">
                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                    <svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                </button>
                @error('password_confirmation', 'updatePassword')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="d-flex align-items-center mt-4">
            <button type="submit" class="btn btn-custom-primary">{{ __('Save') }}</button>

            @if (session('status') === 'password-updated')
                <p class="text-sm text-success ms-3">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fungsi togglePasswordVisibility harus didefinisikan sekali dan dapat diakses global
            // Kita akan gunakan ID unik untuk setiap tombol toggle dan input
            function setupPasswordToggle(toggleBtnId, passwordInputId) {
                const toggleBtn = document.getElementById(toggleBtnId);
                const passwordInput = document.getElementById(passwordInputId);

                if (toggleBtn && passwordInput) {
                    toggleBtn.addEventListener('click', function() {
                        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                        passwordInput.setAttribute('type', type);

                        this.innerHTML = type === 'password'
                            ? '<svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>'
                            : '<svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M13.875 18.25a.75.75 0 01-1.06 0l-5.625-5.625a.75.75 0 010-1.06l5.625-5.625a.75.75 0 111.06 1.06L9.56 12l4.315 4.315a.75.75 0 010 1.06z" /></svg>';
                    });
                }
            }

            // Setup toggles for each password field
            setupPasswordToggle('toggleCurrentPassword', 'current_password');
            setupPasswordToggle('toggleNewPassword', 'password');
            setupPasswordToggle('toggleConfirmPassword', 'password_confirmation');
        });
    </script>
    @endpush
</section>
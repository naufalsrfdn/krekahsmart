<x-guest-layout>
    {{-- Card Header --}}
    <div class="card-header" style="background-color: #49AC9A; color: white; padding: 1rem 1.25rem;">
        <h4 class="mb-0">Login</h4>
    </div>

    <div class="card-body" style="background-color: white; padding: 1.25rem;">
        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Input No. KK --}}
            <div class="mb-3">
                <label for="no_kk" class="form-label">No. Kartu Keluarga</label>
                <input id="no_kk" class="form-control" type="text" name="no_kk" value="{{ old('no_kk') }}" required autofocus autocomplete="username" />
                @error('no_kk')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            {{-- Input Password dengan Toggle (Menggunakan input-group) --}}
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group"> {{-- Input Group Start --}}
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                        {{-- Ikon mata SVG yang sudah kita gunakan --}}
                        <svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div> {{-- Input Group End --}}
            </div>

            {{-- Remember Me --}}
            <div class="mb-3 form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                <label class="form-check-label" for="remember_me">
                    Remember me
                </label>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                @if (Route::has('password.request'))
                    <a class="text-decoration-none" href="{{ route('password.request') }}">Forgot Your Password?</a>
                @endif

                <button type="submit" class="btn btn-custom-primary">Login</button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        // Kita akan mengubah fungsi togglePasswordVisibility sedikit
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');

            if (togglePassword && password) {
                togglePassword.addEventListener('click', function() {
                    // toggle the type attribute
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);

                    // toggle the eye icon
                    this.innerHTML = type === 'password'
                        ? '<svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>'
                        : '<svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M13.875 18.25a.75.75 0 01-1.06 0l-5.625-5.625a.75.75 0 010-1.06l5.625-5.625a.75.75 0 111.06 1.06L9.56 12l4.315 4.315a.75.75 0 010 1.06z" /></svg>';
                });
            }
        });
    </script>
    @endpush
</x-guest-layout>
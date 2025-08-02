<x-guest-layout>
    {{-- Card Header --}}
    <div class="card-header" style="background-color: #49AC9A; color: white; padding: 1rem 1.25rem;">
        <h4 class="mb-0">Register</h4>
    </div>

    <div class="card-body" style="background-color: white; padding: 1.25rem;">
        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Name Input --}}
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input id="name" class="form-control" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" />
                @error('name')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            {{-- No. KK Input --}}
            <div class="mb-3">
                <label for="no_kk" class="form-label">No. Kartu Keluarga</label>
                <input id="no_kk" class="form-control" type="text" name="no_kk" value="{{ old('no_kk') }}" required autocomplete="username" />
                @error('no_kk')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password Input with Toggle (Menggunakan input-group) --}}
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                    <button class="btn btn-outline-secondary" type="button" id="togglePasswordReg"> {{-- ID berbeda untuk register --}}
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
                </div>
            </div>

            {{-- Confirm Password Input with Toggle (Menggunakan input-group) --}}
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <div class="input-group">
                    <input id="password_confirmation" type="password" class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation" required autocomplete="new-password">
                    <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirmReg"> {{-- ID berbeda untuk register confirm --}}
                        <svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                    @error('password_confirmation')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <a class="text-decoration-none" href="{{ route('login') }}">Already registered?</a>
                <button type="submit" class="btn btn-custom-primary">Register</button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Untuk Password di Register
            const togglePasswordReg = document.getElementById('togglePasswordReg');
            const passwordReg = document.getElementById('password');

            if (togglePasswordReg && passwordReg) {
                togglePasswordReg.addEventListener('click', function() {
                    const type = passwordReg.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordReg.setAttribute('type', type);
                    this.innerHTML = type === 'password'
                        ? '<svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>'
                        : '<svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M13.875 18.25a.75.75 0 01-1.06 0l-5.625-5.625a.75.75 0 010-1.06l5.625-5.625a.75.75 0 111.06 1.06L9.56 12l4.315 4.315a.75.75 0 010 1.06z" /></svg>';
                });
            }

            // Untuk Confirm Password di Register
            const togglePasswordConfirmReg = document.getElementById('togglePasswordConfirmReg');
            const passwordConfirmReg = document.getElementById('password_confirmation');

            if (togglePasswordConfirmReg && passwordConfirmReg) {
                togglePasswordConfirmReg.addEventListener('click', function() {
                    const type = passwordConfirmReg.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordConfirmReg.setAttribute('type', type);
                    this.innerHTML = type === 'password'
                        ? '<svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>'
                        : '<svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M13.875 18.25a.75.75 0 01-1.06 0l-5.625-5.625a.75.75 0 010-1.06l5.625-5.625a.75.75 0 111.06 1.06L9.56 12l4.315 4.315a.75.75 0 010 1.06z" /></svg>';
                });
            }
        });
    </script>
    @endpush
</x-guest-layout>
<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information.") }} {{-- Email address dihapus dari sini --}}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4"> {{-- Ubah mt-6 jadi mt-4 biar lebih rapat --}}
        @csrf
        @method('patch')

        {{-- Name Input --}}
        <div class="mb-3">
            <label for="name" class="form-label">{{ __('Name') }}</label>
            {{-- Pastikan tidak ada 'readonly' atau 'disabled' di sini --}}
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        {{-- No. KK Input --}}
        <div class="mb-3">
            <label for="no_kk" class="form-label">{{ __('No. Kartu Keluarga') }}</label>
            {{-- No. KK ini seharusnya readonly karena username --}}
            <input type="text" class="form-control" id="no_kk" name="no_kk" value="{{ old('no_kk', $user->no_kk) }}" required autocomplete="no_kk" readonly>
            <div class="form-text">No. Kartu Keluarga tidak dapat diubah.</div>
            @error('no_kk')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        {{-- Save Button --}}
        <div class="d-flex align-items-center gap-4 mt-4">
            <button type="submit" class="btn btn-custom-primary">{{ __('Save') }}</button>

            @if (session('status') === 'profile-updated')
                <p class="text-sm text-success ms-3">{{ __('Saved.') }}</p> {{-- Ubah ke kelas Bootstrap --}}
            @endif
        </div>
    </form>
</section>
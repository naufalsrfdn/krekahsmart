<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 offset-md-0">
                <div class="card">
                    <div class="card-header bg-sidebar-header-color text-white">
                        <h5 class="mb-0">Tambah Data Keluarga Baru</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.keluarga.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="no_kk" class="form-label">No. Kartu Keluarga</label>
                                <input type="text" class="form-control @error('no_kk') is-invalid @enderror" id="no_kk" name="no_kk" value="{{ old('no_kk') }}" required>
                                @error('no_kk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nama_kepala_keluarga" class="form-label">Nama Kepala Keluarga</label>
                                <input type="text" class="form-control @error('nama_kepala_keluarga') is-invalid @enderror" id="nama_kepala_keluarga" name="nama_kepala_keluarga" value="{{ old('nama_kepala_keluarga') }}" required>
                                @error('nama_kepala_keluarga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <input type="text" class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" value="{{ old('alamat') }}" required>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="rt" class="form-label">RT</label>
                                <select class="form-select @error('rt') is-invalid @enderror" id="rt" name="rt" required>
                                    <option value="">Pilih RT</option>
                                    @foreach ($rts as $rt)
                                        <option value="{{ $rt }}" {{ old('rt') == $rt ? 'selected' : '' }}>{{ $rt }}</option>
                                    @endforeach
                                </select>
                                @error('rt')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="no_telepon_wa" class="form-label">No. Telepon (WhatsApp)</label>
                                <input type="text" class="form-control @error('no_telepon_wa') is-invalid @enderror" id="no_telepon_wa" name="no_telepon_wa" value="{{ old('no_telepon_wa') }}">
                                @error('no_telepon_wa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr class="my-4">

                            <h6 class="mb-3">Pilih Pemilik Akun (User) untuk Keluarga Ini</h6>
                            <div class="mb-3">
                                <label class="form-label">Opsi User</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="user_option" id="user_option_existing" value="existing" {{ old('user_option') == 'existing' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="user_option_existing">Pilih User Existing</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="user_option" id="user_option_new" value="new" {{ old('user_option') == 'new' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="user_option_new">Buat User Baru</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="user_option" id="user_option_none" value="none" {{ old('user_option', 'none') == 'none' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="user_option_none">Tidak Ada Pemilik Akun</label>
                                </div>
                                @error('user_option')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Bagian untuk Pilih User Existing --}}
                            <div id="existing_user_fields" style="display: {{ old('user_option') == 'existing' ? 'block' : 'none' }};">
                                <div class="mb-3">
                                    <label for="search_user" class="form-label">Cari User (Nama / No. KK)</label>
                                    <input type="text" class="form-control" id="search_user" placeholder="Cari user yang belum memiliki keluarga...">
                                    <div id="search_user_results" class="list-group mt-2"></div>
                                    <input type="hidden" name="existing_user_id" id="selected_user_id" value="{{ old('existing_user_id') }}">
                                    @error('existing_user_id')
                                        <div class="text-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Bagian untuk Buat User Baru --}}
                            <div id="new_user_fields" style="display: {{ old('user_option') == 'new' ? 'block' : 'none' }};">
                                <div class="mb-3">
                                    <label for="new_user_name" class="form-label">Nama User Baru</label>
                                    <input type="text" class="form-control @error('new_user_name') is-invalid @enderror" id="new_user_name" name="new_user_name" value="{{ old('new_user_name') }}">
                                    @error('new_user_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="new_user_no_kk" class="form-label">No. KK User Baru (Username)</label>
                                    <input type="text" class="form-control @error('new_user_no_kk') is-invalid @enderror" id="new_user_no_kk" name="new_user_no_kk" value="{{ old('new_user_no_kk') }}">
                                    @error('new_user_no_kk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="new_user_password" class="form-label">Password User Baru</label>
                                    <input type="password" class="form-control @error('new_user_password') is-invalid @enderror" id="new_user_password" name="new_user_password">
                                    @error('new_user_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <button type="submit" class="btn btn-custom-primary">Simpan Data Keluarga</button>
                            <a href="{{ route('admin.keluarga.index') }}" class="btn btn-secondary ms-2">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const userOptionRadios = document.querySelectorAll('input[name="user_option"]');
            const existingUserFields = document.getElementById('existing_user_fields');
            const newUserFields = document.getElementById('new_user_fields');

            function toggleUserFields() {
                if (document.getElementById('user_option_existing').checked) {
                    existingUserFields.style.display = 'block';
                    newUserFields.style.display = 'none';
                } else if (document.getElementById('user_option_new').checked) {
                    existingUserFields.style.display = 'none';
                    newUserFields.style.display = 'block';
                } else { // none
                    existingUserFields.style.display = 'none';
                    newUserFields.style.display = 'none';
                }
            }

            userOptionRadios.forEach(radio => {
                radio.addEventListener('change', toggleUserFields);
            });

            // Initial call to set correct state on page load (for old('user_option'))
            toggleUserFields();

            // AJAX Search User
            const searchUserInput = document.getElementById('search_user');
            const searchUserResults = document.getElementById('search_user_results');
            const selectedUserIdInput = document.getElementById('selected_user_id');
            let searchTimeout = null;

            searchUserInput.addEventListener('keyup', function() {
                clearTimeout(searchTimeout);
                const query = this.value;
                if (query.length < 3) { // Minimum 3 karakter untuk pencarian
                    searchUserResults.innerHTML = '';
                    selectedUserIdInput.value = ''; // Clear selected ID if query is too short
                    return;
                }

                searchTimeout = setTimeout(function() {
                    fetch(`{{ route('admin.keluarga.search_user') }}?query=${query}`)
                        .then(response => response.json())
                        .then(data => {
                            searchUserResults.innerHTML = '';
                            if (data.length > 0) {
                                data.forEach(user => {
                                    const item = document.createElement('a');
                                    item.href = '#';
                                    item.classList.add('list-group-item', 'list-group-item-action');
                                    item.textContent = `${user.name} (No. KK: ${user.no_kk})`;
                                    item.setAttribute('data-user-id', user.id);
                                    item.addEventListener('click', function(e) {
                                        e.preventDefault();
                                        selectedUserIdInput.value = user.id;
                                        searchUserInput.value = `${user.name} (No. KK: ${user.no_kk})`;
                                        searchUserResults.innerHTML = ''; // Clear results after selection
                                    });
                                    searchUserResults.appendChild(item);
                                });
                            } else {
                                searchUserResults.innerHTML = '<div class="list-group-item">Tidak ada user ditemukan.</div>';
                            }
                        });
                }, 500); // Debounce time
            });

            // Clear selected user if search input is manually cleared
            searchUserInput.addEventListener('blur', function() {
                if (this.value === '') {
                    selectedUserIdInput.value = '';
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
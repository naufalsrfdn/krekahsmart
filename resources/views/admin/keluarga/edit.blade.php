<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 offset-md-0">
                <div class="card">
                    <div class="card-header bg-sidebar-header-color text-white">
                        <h5 class="mb-0">Ubah Data Keluarga: {{ $keluarga->no_kk }}</h5>
                    </div>
                    <div class="card-body">
                        {{-- Notifikasi --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.keluarga.update', $keluarga->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="no_kk" class="form-label">No. Kartu Keluarga</label>
                                <input type="text" class="form-control @error('no_kk') is-invalid @enderror" id="no_kk" name="no_kk" value="{{ old('no_kk', $keluarga->no_kk) }}" required>
                                @error('no_kk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nama_kepala_keluarga" class="form-label">Nama Kepala Keluarga</label>
                                <input type="text" class="form-control @error('nama_kepala_keluarga') is-invalid @enderror" id="nama_kepala_keluarga" name="nama_kepala_keluarga" value="{{ old('nama_kepala_keluarga', $keluarga->nama_kepala_keluarga) }}" required>
                                @error('nama_kepala_keluarga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <input type="text" class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" value="{{ old('alamat', $keluarga->alamat) }}" required>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="rt" class="form-label">RT</label>
                                <select class="form-select @error('rt') is-invalid @enderror" id="rt" name="rt" required>
                                    <option value="">Pilih RT</option>
                                    @foreach ($rts as $rt)
                                        <option value="{{ $rt }}" {{ old('rt', $keluarga->rt) == $rt ? 'selected' : '' }}>{{ $rt }}</option>
                                    @endforeach
                                </select>
                                @error('rt')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="no_telepon_wa" class="form-label">No. Telepon (WhatsApp)</label>
                                <input type="text" class="form-control @error('no_telepon_wa') is-invalid @enderror" id="no_telepon_wa" name="no_telepon_wa" value="{{ old('no_telepon_wa', $keluarga->no_telepon_wa) }}">
                                @error('no_telepon_wa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr class="my-4">

                            <h6 class="mb-3">Pemilik Akun (User) untuk Keluarga Ini</h6>
                            <div class="mb-3">
                                <label for="user_id" class="form-label">Pilih Pemilik Akun (User)</label>
                                <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id">
                                    <option value="">Tidak Ada Pemilik Akun</option>
                                    @foreach ($users as $user)
                                        {{-- User yang belum punya keluarga, atau user yang sudah punya keluarga ini --}}
                                        <option value="{{ $user->id }}"
                                            {{ old('user_id', $keluarga->user_id) == $user->id ? 'selected' : '' }}
                                            {{ ($user->keluarga && $user->keluarga->id != $keluarga->id) ? 'disabled' : '' }}>
                                            {{ $user->name }} (No. KK: {{ $user->no_kk }})
                                            {{ ($user->keluarga && $user->keluarga->id != $keluarga->id) ? ' (Sudah memiliki keluarga lain)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-custom-primary">Perbarui Data Keluarga</button>
                            <a href="{{ route('admin.keluarga.index') }}" class="btn btn-secondary ms-2">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
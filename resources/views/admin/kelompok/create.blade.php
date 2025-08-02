<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-sidebar-header-color text-white">
                        <h5 class="mb-0">Tambah Kelompok Baru</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.kelompok.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="nama_kelompok" class="form-label">Nama Kelompok</label>
                                <input type="text" class="form-control @error('nama_kelompok') is-invalid @enderror" id="nama_kelompok" name="nama_kelompok" value="{{ old('nama_kelompok') }}" required>
                                @error('nama_kelompok')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="jenis_kelompok" class="form-label">Jenis Kelompok</label>
                                <select class="form-select @error('jenis_kelompok') is-invalid @enderror" id="jenis_kelompok" name="jenis_kelompok">
                                    <option value="">Pilih Jenis Kelompok (Opsional)</option>
                                    @foreach ($jenis_kelompok_opts as $opt)
                                        <option value="{{ $opt }}" {{ old('jenis_kelompok') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                                @error('jenis_kelompok')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-custom-primary">Simpan Kelompok</button>
                            <a href="{{ route('admin.kelompok.index') }}" class="btn btn-secondary ms-2">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
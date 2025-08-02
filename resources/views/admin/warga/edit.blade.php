<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-sidebar-header-color text-white">
                        <h5 class="mb-0">Ubah Data Anggota Warga: {{ $warga->nama }}</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.warga.update', $warga->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="keluarga_id" class="form-label">Pilih Keluarga</label>
                                <input type="text" class="form-control" id="search_keluarga" placeholder="Cari No. KK atau Nama Kepala Keluarga..."
                                    value="{{ old('keluarga_id', $warga->keluarga ? $warga->keluarga->nama_kepala_keluarga . ' (No. KK: ' . $warga->keluarga->no_kk . ')' : '') }}">
                                <div id="search_keluarga_results" class="list-group mt-2"></div>
                                <input type="hidden" name="keluarga_id" id="selected_keluarga_id" value="{{ old('keluarga_id', $warga->keluarga_id) }}" required>
                                @error('keluarga_id')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nik" class="form-label">NIK</label>
                                <input type="text" class="form-control @error('nik') is-invalid @enderror" id="nik" name="nik" value="{{ old('nik', $warga->nik) }}" required>
                                @error('nik')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $warga->nama) }}" required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $warga->tempat_lahir) }}" required>
                                @error('tempat_lahir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $warga->tanggal_lahir ? Carbon\Carbon::parse($warga->tanggal_lahir)->format('Y-m-d') : '') }}" required>
                                @error('tanggal_lahir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select class="form-select @error('jenis_kelamin') is-invalid @enderror" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    @foreach ($jenis_kelamin_opts as $opt)
                                        <option value="{{ $opt }}" {{ old('jenis_kelamin', $warga->jenis_kelamin) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                                @error('jenis_kelamin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nama_ayah" class="form-label">Nama Ayah</label>
                                <input type="text" class="form-control @error('nama_ayah') is-invalid @enderror" id="nama_ayah" name="nama_ayah" value="{{ old('nama_ayah', $warga->nama_ayah) }}">
                                @error('nama_ayah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nama_ibu" class="form-label">Nama Ibu</label>
                                <input type="text" class="form-control @error('nama_ibu') is-invalid @enderror" id="nama_ibu" name="nama_ibu" value="{{ old('nama_ibu', $warga->nama_ibu) }}">
                                @error('nama_ibu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="pendidikan" class="form-label">Pendidikan Terakhir</label>
                                <select class="form-select @error('pendidikan') is-invalid @enderror" id="pendidikan" name="pendidikan" required>
                                    <option value="">Pilih Pendidikan</option>
                                    @foreach ($pendidikan_opts as $opt)
                                        <option value="{{ $opt }}" {{ old('pendidikan', $warga->pendidikan) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                                @error('pendidikan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="agama" class="form-label">Agama</label>
                                <select class="form-select @error('agama') is-invalid @enderror" id="agama" name="agama" required>
                                    <option value="">Pilih Agama</option>
                                    @foreach ($agama_opts as $opt)
                                        <option value="{{ $opt }}" {{ old('agama', $warga->agama) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                                @error('agama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="status_perkawinan" class="form-label">Status Perkawinan</label>
                                <select class="form-select @error('status_perkawinan') is-invalid @enderror" id="status_perkawinan" name="status_perkawinan" required>
                                    <option value="">Pilih Status Perkawinan</option>
                                    @foreach ($status_kawin_opts as $opt)
                                        <option value="{{ $opt }}" {{ old('status_perkawinan', $warga->status_perkawinan) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                                @error('status_perkawinan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="status_hubungan_keluarga" class="form-label">Status Hubungan Keluarga</label>
                                <select class="form-select @error('status_hubungan_keluarga') is-invalid @enderror" id="status_hubungan_keluarga" name="status_hubungan_keluarga" required>
                                    <option value="">Pilih Status Hubungan</option>
                                    @foreach ($statusHubunganKeluargaOptions as $opt)
                                        <option value="{{ $opt }}" {{ old('status_hubungan_keluarga', isset($warga) ? $warga->status_hubungan_keluarga : '') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                                @error('status_hubungan_keluarga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="pekerjaan" class="form-label">Pekerjaan</label>
                                <input type="text" class="form-control @error('pekerjaan') is-invalid @enderror" id="pekerjaan" name="pekerjaan" value="{{ old('pekerjaan', $warga->pekerjaan) }}">
                                @error('pekerjaan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-custom-primary">Perbarui Anggota Warga</button>
                            <a href="{{ route('admin.warga.index') }}" class="btn btn-secondary ms-2">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchKeluargaInput = document.getElementById('search_keluarga');
        const searchKeluargaResults = document.getElementById('search_keluarga_results');
        const selectedKeluargaId = document.getElementById('selected_keluarga_id'); // Hidden input
        let searchTimeout = null;

        if (searchKeluargaInput && searchKeluargaResults && selectedKeluargaId) {
            searchKeluargaInput.addEventListener('keyup', function() {
                clearTimeout(searchTimeout);
                const query = this.value;

                if (query.length < 3) {
                    searchKeluargaResults.innerHTML = '';
                    // selectedKeluargaId.value = ''; // Jangan clear jika ada old value dari model
                    return;
                }

                searchTimeout = setTimeout(function() {
                    fetch(`{{ route('admin.warga.search_keluarga') }}?query=${query}`)
                        .then(response => response.json())
                        .then(data => {
                            searchKeluargaResults.innerHTML = '';
                            if (data.length > 0) {
                                data.forEach(keluarga => {
                                    const item = document.createElement('a');
                                    item.href = '#';
                                    item.classList.add('list-group-item', 'list-group-item-action');
                                    item.textContent = `${keluarga.nama_kepala_keluarga} (No. KK: ${keluarga.no_kk})`;
                                    item.setAttribute('data-keluarga-id', keluarga.id);
                                    item.addEventListener('click', function(e) {
                                        e.preventDefault();
                                        selectedKeluargaId.value = keluarga.id;
                                        searchKeluargaInput.value = `${keluarga.nama_kepala_keluarga} (No. KK: ${keluarga.no_kk})`;
                                        searchKeluargaResults.innerHTML = '';
                                    });
                                    searchKeluargaResults.appendChild(item);
                                });
                            } else {
                                searchKeluargaResults.innerHTML = '<div class="list-group-item">Tidak ada keluarga ditemukan.</div>';
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching search results:', error);
                            searchKeluargaResults.innerHTML = '<div class="list-group-item text-danger">Terjadi kesalahan saat mencari.</div>';
                        });
                }, 500);
            });

            searchKeluargaInput.addEventListener('blur', function() {
                setTimeout(() => {
                    // Hanya clear jika input benar-benar kosong DAN tidak ada hasil yang dipilih
                    // Ini kompleks karena blur event bisa terjadi sebelum click
                    // Untuk simplicity, kita biarkan saja input tetap terisi jika ada old value atau dari model
                }, 100);
            });
        }
    });
</script>
@endpush
</x-app-layout>
<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-sidebar-header-color text-white">
                        <h5 class="mb-0">Unduh Data Aplikasi KrekahSmart</h5>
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

                        {{-- Export Data Keluarga --}}
                        <div class="card mb-4">
                            <div class="card-header bg-primary-blue-custom text-white">
                                <h6 class="mb-0">Export Data Keluarga</h6>
                            </div>
                            <div class="card-body">
                                <p class="card-text">Unduh seluruh data keluarga yang terdaftar di sistem.</p>
                                <a href="{{ route('admin.export.keluarga') }}" class="btn btn-custom-secondary"><i class="bi bi-download me-2"></i> Unduh Data Keluarga</a>
                                <hr class="my-3">
                                <p class="card-text">Unduh data keluarga per No. KK tertentu (dengan semua anggota keluarga di dalamnya).</p>
                                <form action="{{ route('admin.export.keluarga_by_nokk') }}" method="GET" class="align-items-center">
                                    <div class="mb-3">
                                        <label for="search_keluarga_export" class="form-label">Cari Keluarga (No. KK / Nama Kepala Keluarga)</label>
                                        <input type="text" class="form-control" id="search_keluarga_export" placeholder="Cari No. KK atau Nama Kepala Keluarga...">
                                        <div id="search_keluarga_export_results" class="list-group mt-2">
                                            {{-- Hasil pencarian akan dimuat di sini via AJAX --}}
                                        </div>
                                        <input type="hidden" name="no_kk" id="selected_nokk_export">
                                        @error('no_kk')
                                            <div class="text-danger mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-custom-secondary btn-sm"><i class="bi bi-download me-2"></i> Unduh Per No. KK</button>
                                </form>
                            </div>
                        </div>

                        {{-- Export Data Warga --}}
                        <div class="card mb-4">
                            <div class="card-header bg-sidebar-header-color text-white">
                                <h6 class="mb-0">Export Data Warga</h6>
                            </div>
                            <div class="card-body">
                                <p class="card-text">Unduh seluruh data warga yang terdaftar, diurutkan berdasarkan keluarga dan nama warga.</p>
                                <a href="{{ route('admin.export.warga') }}" class="btn btn-custom-secondary"><i class="bi bi-download me-2"></i> Unduh Semua Warga</a>
                                <hr class="my-3">
                                <p class="card-text">Unduh data warga berdasarkan RT tertentu.</p>
                                <form action="{{ route('admin.export.warga_per_rt') }}" method="GET" class="d-flex align-items-center">
                                    <select name="rt" class="form-select form-select-sm w-auto me-2" required>
                                        <option value="">Pilih RT</option>
                                        @foreach ($rts as $rt)
                                            <option value="{{ $rt }}">{{ $rt }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-custom-secondary btn-sm"><i class="bi bi-download me-2"></i> Unduh Warga per RT</button>
                                </form>
                            </div>
                        </div>

                        {{-- Export Data Kelompok --}}
                        <div class="card mb-4">
                            <div class="card-header bg-primary-blue-custom text-white">
                                <h6 class="mb-0">Export Data Kelompok</h6>
                            </div>
                            <div class="card-body">
                                <p class="card-text">Unduh seluruh data kelompok yang terdaftar, termasuk daftar anggota lengkap dengan jabatan dan tanggal bergabung.</p>
                                <a href="{{ route('admin.export.kelompok') }}" class="btn btn-custom-secondary"><i class="bi bi-download me-2"></i> Unduh Semua Kelompok</a>
                                <hr class="my-3">
                                <p class="card-text">Unduh data kelompok berdasarkan Nama Kelompok tertentu, termasuk daftar anggota lengkap.</p>
                                <form action="{{ route('admin.export.kelompok_by_name') }}" method="GET" class="d-flex align-items-center">
                                    <select name="nama_kelompok" class="form-select form-select-sm w-auto me-2" required>
                                        <option value="">Pilih Nama Kelompok</option>
                                        @foreach ($kelompoks as $kelompok_opt)
                                            <option value="{{ $kelompok_opt->nama_kelompok }}">{{ $kelompok_opt->nama_kelompok }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-custom-secondary btn-sm"><i class="bi bi-download me-2"></i> Unduh Kelompok per Nama</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // JavaScript untuk Pencarian Keluarga (Export Page)
            const searchKeluargaExportInput = document.getElementById('search_keluarga_export');
            const searchKeluargaExportResults = document.getElementById('search_keluarga_export_results');
            const selectedNoKKExportInput = document.getElementById('selected_nokk_export');
            let searchExportTimeout = null;

            if (searchKeluargaExportInput && searchKeluargaExportResults && selectedNoKKExportInput) {
                searchKeluargaExportInput.addEventListener('keyup', function() {
                    clearTimeout(searchExportTimeout);
                    const query = this.value;

                    if (query.length < 3) {
                        searchKeluargaExportResults.innerHTML = '';
                        selectedNoKKExportInput.value = '';
                        return;
                    }

                    searchExportTimeout = setTimeout(function() {
                        fetch(`{{ route('admin.export.search_keluarga_for_export') }}?query=${query}`)
                            .then(response => response.json())
                            .then(data => {
                                searchKeluargaExportResults.innerHTML = '';
                                if (data.length > 0) {
                                    data.forEach(keluarga => {
                                        const item = document.createElement('a');
                                        item.href = '#';
                                        item.classList.add('list-group-item', 'list-group-item-action');
                                        item.textContent = `${keluarga.nama_kepala_keluarga} (No. KK: ${keluarga.no_kk})`;
                                        item.setAttribute('data-nokk', keluarga.no_kk);
                                        item.addEventListener('click', function(e) {
                                            e.preventDefault();
                                            selectedNoKKExportInput.value = keluarga.no_kk;
                                            searchKeluargaExportInput.value = `${keluarga.nama_kepala_keluarga} (No. KK: ${keluarga.no_kk})`;
                                            searchKeluargaExportResults.innerHTML = '';
                                        });
                                        searchKeluargaExportResults.appendChild(item);
                                    });
                                } else {
                                    searchKeluargaExportResults.innerHTML = '<div class="list-group-item">Tidak ada keluarga ditemukan.</div>';
                                }
                            })
                            .catch(error => {
                                console.error('Error fetching search results:', error);
                                searchKeluargaExportResults.innerHTML = '<div class="list-group-item text-danger">Terjadi kesalahan saat mencari.</div>';
                            });
                    }, 500);
                });

                searchKeluargaExportInput.addEventListener('blur', function() {
                    setTimeout(() => {
                        if (this.value === '' && selectedNoKKExportInput.value !== '') {
                            selectedNoKKExportInput.value = '';
                        }
                    }, 100);
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
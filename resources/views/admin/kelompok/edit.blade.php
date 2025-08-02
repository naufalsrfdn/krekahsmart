<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-header bg-sidebar-header-color text-white">
                        <h5 class="mb-0">Ubah Kelompok: {{ $kelompok->nama_kelompok }}</h5>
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

                        <form method="POST" action="{{ route('admin.kelompok.update', $kelompok->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="nama_kelompok" class="form-label">Nama Kelompok</label>
                                <input type="text" class="form-control @error('nama_kelompok') is-invalid @enderror" id="nama_kelompok" name="nama_kelompok" value="{{ old('nama_kelompok', $kelompok->nama_kelompok) }}" required>
                                @error('nama_kelompok')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="jenis_kelompok" class="form-label">Jenis Kelompok</label>
                                <select class="form-select @error('jenis_kelompok') is-invalid @enderror" id="jenis_kelompok" name="jenis_kelompok">
                                    <option value="">Pilih Jenis Kelompok (Opsional)</option>
                                    @foreach ($jenis_kelompok_opts as $opt)
                                        <option value="{{ $opt }}" {{ old('jenis_kelompok', $kelompok->jenis_kelompok) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                                @error('jenis_kelompok')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $kelompok->deskripsi) }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-custom-primary">Perbarui Kelompok</button>
                            <a href="{{ route('admin.kelompok.index') }}" class="btn btn-secondary ms-2">Kembali ke Daftar Kelompok</a>
                        </form>
                    </div>
                </div>

                {{-- Manajemen Anggota Kelompok --}}
                <div class="card">
                    <div class="card-header bg-sidebar-header-color text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Anggota Kelompok</h5>
                        <button type="button" class="btn btn-custom-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                            Tambah Anggota
                        </button>
                    </div>
                    <div class="card-body">
                        @if ($kelompok->anggota->isEmpty())
                            <div class="alert alert-warning" role="alert">
                                Belum ada anggota dalam kelompok ini.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Nama Warga</th>
                                            <th>NIK</th>
                                            <th>Jabatan</th>
                                            <th>Tanggal Bergabung</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kelompok->anggota as $anggota)
                                        <tr>
                                            <td><a href="{{ route('admin.warga.show', $anggota->id) }}">{{ $anggota->nama }}</a></td>
                                            <td>{{ $anggota->nik }}</td>
                                            <td>
                                                {{-- Form Ubah Jabatan dan Tanggal Bergabung --}}
                                                <form action="{{ route('admin.kelompok.update_member', ['kelompok' => $kelompok->id, 'warga' => $anggota->id]) }}" method="POST" class="d-flex align-items-center">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="text" name="jabatan" class="form-control form-control-sm me-1" value="{{ old('jabatan', $anggota->pivot->jabatan) }}" placeholder="Jabatan">
                                                    <input type="date" name="tanggal_bergabung" class="form-control form-control-sm me-1" value="{{ old('tanggal_bergabung', $anggota->pivot->tanggal_bergabung) }}">
                                                    <button type="submit" class="btn btn-custom-secondary btn-sm" title="Perbarui Jabatan & Tanggal"><i class="bi bi-arrow-clockwise"></i></button>
                                                </form>
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($anggota->pivot->tanggal_bergabung)->format('d-m-Y') }}</td>
                                            <td>
                                                <form action="{{ route('admin.kelompok.remove_member', ['kelompok' => $kelompok->id, 'warga' => $anggota->id]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus {{ $anggota->nama }} dari kelompok ini?')">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addMemberModal" tabindex="-1" aria-labelledby="addMemberModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-sidebar-header-color text-white">
                    <h5 class="modal-title" id="addMemberModalLabel">Tambah Anggota ke Kelompok</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addMemberForm" method="POST" action="{{ route('admin.kelompok.add_member', $kelompok->id) }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="searchWarga" class="form-label">Cari Warga (Nama / NIK)</label>
                            <input type="text" class="form-control" id="searchWarga" placeholder="Cari warga...">
                            <div id="searchWargaResults" class="list-group mt-2">
                                {{-- Hasil pencarian akan dimuat di sini via AJAX --}}
                            </div>
                            <input type="hidden" name="warga_id" id="selectedWargaId">
                            @error('warga_id')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jabatan" class="form-label">Jabatan (Opsional)</label>
                            <input type="text" class="form-control" id="jabatan" name="jabatan" value="{{ old('jabatan') }}">
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_bergabung" class="form-label">Tanggal Bergabung (Opsional)</label>
                            <input type="date" class="form-control" id="tanggal_bergabung" name="tanggal_bergabung" value="{{ old('tanggal_bergabung', \Carbon\Carbon::now()->format('Y-m-d')) }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-custom-primary">Tambahkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchWargaInput = document.getElementById('searchWarga');
            const searchWargaResults = document.getElementById('searchWargaResults');
            const selectedWargaId = document.getElementById('selectedWargaId');
            let searchTimeout = null;

            searchWargaInput.addEventListener('keyup', function() {
                clearTimeout(searchTimeout);
                const query = this.value;
                if (query.length < 3) {
                    searchWargaResults.innerHTML = '';
                    selectedWargaId.value = '';
                    return;
                }

                searchTimeout = setTimeout(function() {
                    fetch(`{{ route('admin.kelompok.search_warga', $kelompok->id) }}?query=${query}`)
                        .then(response => response.json())
                        .then(data => {
                            searchWargaResults.innerHTML = '';
                            if (data.length > 0) {
                                data.forEach(warga => {
                                    const item = document.createElement('a');
                                    item.href = '#';
                                    item.classList.add('list-group-item', 'list-group-item-action');
                                    item.textContent = `${warga.nama} (NIK: ${warga.nik})`;
                                    item.setAttribute('data-warga-id', warga.id);
                                    item.addEventListener('click', function(e) {
                                        e.preventDefault();
                                        selectedWargaId.value = warga.id;
                                        searchWargaInput.value = `${warga.nama} (NIK: ${warga.nik})`;
                                        searchWargaResults.innerHTML = ''; // Clear results after selection
                                    });
                                    searchWargaResults.appendChild(item);
                                });
                            } else {
                                searchWargaResults.innerHTML = '<div class="list-group-item">Tidak ada warga ditemukan.</div>';
                            }
                        });
                }, 500); // Debounce time
            });

            // Clear input when modal is hidden
            const addMemberModal = document.getElementById('addMemberModal');
            addMemberModal.addEventListener('hidden.bs.modal', function() {
                searchWargaInput.value = '';
                searchWargaResults.innerHTML = '';
                selectedWargaId.value = '';
                document.getElementById('jabatan').value = '';
                document.getElementById('tanggal_bergabung').value = `{{ \Carbon\Carbon::now()->format('Y-m-d') }}`;
            });
        });
    </script>
    @endpush
</x-app-layout>
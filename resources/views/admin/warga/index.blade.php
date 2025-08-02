<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-sidebar-header-color text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Daftar Warga</h5>
                        <a href="{{ route('admin.warga.create') }}" class="btn btn-custom-primary btn-sm">Tambah Warga</a>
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

                        {{-- Form Pencarian dan Filter --}}
                        <form action="{{ route('admin.warga.index') }}" method="GET" class="mb-3">
                            <div class="row g-2">
                                <div class="col-md-8">
                                    <input type="text" name="search" class="form-control" placeholder="Cari NIK, Nama, Tempat Lahir, Pekerjaan, No. KK, Kepala Keluarga..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2">
                                    <select name="rt_filter" class="form-select">
                                        <option value="">Filter RT</option>
                                        @foreach ($rts_filter_opts as $rt)
                                            <option value="{{ $rt }}" {{ request('rt_filter') == $rt ? 'selected' : '' }}>RT {{ $rt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex">
                                    <button class="btn btn-outline-secondary w-100 me-1" type="submit">Cari/Filter</button>
                                    @if(request('search') || request('rt_filter'))
                                        <a href="{{ route('admin.warga.index') }}" class="btn btn-outline-danger w-100">Reset</a>
                                    @endif
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>NIK</th>
                                        <th>Nama</th>
                                        <th>Kepala Keluarga (No. KK)</th>
                                        <th>RT</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Tanggal Lahir</th>
                                        <th>Pekerjaan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($wargas as $warga)
                                    <tr>
                                        <td>{{ $warga->nik }}</td>
                                        <td>{{ $warga->nama }}</td>
                                        <td>{{ $warga->keluarga->nama_kepala_keluarga ?? '-' }} ({{ $warga->keluarga->no_kk ?? '-' }})</td>
                                        <td>{{ $warga->keluarga->rt ?? '-' }}</td>
                                        <td>{{ $warga->jenis_kelamin }}</td>
                                        <td>{{ \Carbon\Carbon::parse($warga->tanggal_lahir)->format('d-m-Y') }}</td>
                                        <td>{{ $warga->pekerjaan ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('admin.warga.show', $warga->id) }}" class="btn btn-info btn-sm me-1">Lihat</a> {{-- Tambah ini --}}
                                            <a href="{{ route('admin.warga.edit', $warga->id) }}" class="btn btn-custom-secondary btn-sm me-1">Ubah</a>
                                            <form action="{{ route('admin.warga.destroy', $warga->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus warga ini?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Tidak ada data warga.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center">
                            {{ $wargas->links('vendor.pagination.bootstrap-5') }} {{-- Paginasi --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
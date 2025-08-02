<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-sidebar-header-color text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Daftar Keluarga</h5>
                        <a href="{{ route('admin.keluarga.create') }}" class="btn btn-custom-primary btn-sm">Tambah Keluarga</a>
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

                        {{-- Form Pencarian --}}
                        <form action="{{ route('admin.keluarga.index') }}" method="GET" class="mb-3">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Cari No. KK, Nama Kepala, Alamat, RT, No. WA..." value="{{ request('search') }}">
                                <button class="btn btn-outline-secondary" type="submit">Cari</button>
                                @if(request('search'))
                                    <a href="{{ route('admin.keluarga.index') }}" class="btn btn-outline-danger">Reset</a>
                                @endif
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No. KK</th>
                                        <th>Kepala Keluarga</th>
                                        <th>Alamat</th>
                                        <th>RT</th>
                                        <th>No. WA</th>
                                        <th>Pemilik Akun</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($keluargas as $keluarga)
                                    <tr>
                                        <td>{{ $keluarga->no_kk }}</td>
                                        <td>{{ $keluarga->nama_kepala_keluarga }}</td>
                                        <td>{{ $keluarga->alamat }}</td>
                                        <td>{{ $keluarga->rt }}</td>
                                        <td>{{ $keluarga->no_telepon_wa ?? '-' }}</td>
                                        <td>{{ $keluarga->user->name ?? 'Tidak Ada' }} ({{ $keluarga->user->no_kk ?? '-' }})</td>
                                        <td>
                                            <a href="{{ route('admin.keluarga.show', $keluarga->id) }}" class="btn btn-info btn-sm me-1">Lihat</a> {{-- Tambah ini --}}
                                            <a href="{{ route('admin.keluarga.edit', $keluarga->id) }}" class="btn btn-custom-secondary btn-sm me-1">Ubah</a>
                                            <form action="{{ route('admin.keluarga.destroy', $keluarga->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data keluarga ini dan seluruh warganya?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data keluarga.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center">
                            {{ $keluargas->links('vendor.pagination.bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
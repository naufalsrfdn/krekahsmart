<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-sidebar-header-color text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Daftar Kelompok</h5>
                        <a href="{{ route('admin.kelompok.create') }}" class="btn btn-custom-primary btn-sm">Tambah Kelompok</a>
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
                        {{-- Tambahkan form pencarian di sini jika belum ada, dari AdminKelompokController@index --}}
                        {{-- Untuk saat ini, kita lewati dulu bagian ini agar fokus ke tombol Lihat --}}

                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama Kelompok</th>
                                        <th>Jenis Kelompok</th>
                                        <th>Jumlah Anggota</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($kelompoks as $kelompok)
                                    <tr>
                                        <td>{{ $kelompok->nama_kelompok }}</td>
                                        <td>{{ $kelompok->jenis_kelompok ?? '-' }}</td>
                                        <td>{{ $kelompok->anggota_count }}</td>
                                        <td>
                                            <a href="{{ route('admin.kelompok.show', $kelompok->id) }}" class="btn btn-info btn-sm me-1">Lihat</a> {{-- Tambah ini, sama dengan Edit karena edit sudah menampilkan detail --}}
                                            <a href="{{ route('admin.kelompok.edit', $kelompok->id) }}" class="btn btn-custom-secondary btn-sm me-1">Ubah</a>
                                            <form action="{{ route('admin.kelompok.destroy', $kelompok->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus kelompok ini?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Tidak ada data kelompok.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center">
                            {{ $kelompoks->links('vendor.pagination.bootstrap-5') }} {{-- Paginasi --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
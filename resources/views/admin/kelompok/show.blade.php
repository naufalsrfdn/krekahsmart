<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 offset-md-0">
                <div class="card mb-4">
                    <div class="card-header bg-sidebar-header-color text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detail Kelompok: {{ $kelompok->nama_kelompok }}</h5>
                        <div>
                            <a href="{{ route('admin.kelompok.edit', $kelompok->id) }}" class="btn btn-warning btn-sm me-2">Edit Kelompok</a>
                            <form action="{{ route('admin.kelompok.destroy', $kelompok->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus kelompok ini?')">Hapus Kelompok</button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Informasi Kelompok</h6>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item"><strong>Nama Kelompok:</strong> {{ $kelompok->nama_kelompok }}</li>
                            <li class="list-group-item"><strong>Jenis Kelompok:</strong> {{ $kelompok->jenis_kelompok ?? '-' }}</li>
                            <li class="list-group-item"><strong>Deskripsi:</strong> {{ $kelompok->deskripsi ?? '-' }}</li>
                            <li class="list-group-item"><strong>Dibuat Pada:</strong> {{ \Carbon\Carbon::parse($kelompok->created_at)->format('d F Y H:i') }}</li>
                            <li class="list-group-item"><strong>Terakhir Diperbarui:</strong> {{ \Carbon\Carbon::parse($kelompok->updated_at)->format('d F Y H:i') }}</li>
                        </ul>

                        <h6 class="card-subtitle mb-2 text-muted">Anggota Kelompok (Total: {{ $kelompok->anggota->count() }})</h6>
                        @if ($kelompok->anggota->isEmpty())
                            <div class="alert alert-warning" role="alert">
                                Belum ada anggota dalam kelompok ini.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>NIK</th>
                                            <th>Nama Warga</th>
                                            <th>Jabatan</th>
                                            <th>Tanggal Bergabung</th>
                                            <th>Lihat Warga</th> {{-- Tambah kolom Lihat Warga --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kelompok->anggota as $anggota)
                                        <tr>
                                            <td>{{ $anggota->nik }}</td>
                                            <td><a href="{{ route('admin.warga.show', $anggota->id) }}">{{ $anggota->nama }}</a></td>
                                            <td>{{ $anggota->pivot->jabatan ?? '-' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($anggota->pivot->tanggal_bergabung)->format('d-m-Y') }}</td>
                                            <td>
                                                <a href="{{ route('admin.warga.show', $anggota->id) }}" class="btn btn-info btn-sm">Lihat</a>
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
</x-app-layout>
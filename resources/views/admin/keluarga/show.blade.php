<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 offset-md-0"> {{-- Lebarkan kolom utama --}}
                <div class="card mb-4">
                    <div class="card-header bg-sidebar-header-color text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detail Data Keluarga: {{ $keluarga->no_kk }}</h5>
                        <div>
                            <a href="{{ route('admin.keluarga.edit', $keluarga->id) }}" class="btn btn-warning btn-sm me-2">Edit Keluarga</a>
                            <form action="{{ route('admin.keluarga.destroy', $keluarga->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data keluarga ini dan seluruh warganya?')">Hapus Keluarga</button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Informasi Keluarga</h6>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">No. Kartu Keluarga (KK):</div>
                                <div class="col-md-9 col-sm-8">{{ $keluarga->no_kk }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Nama Kepala Keluarga:</div>
                                <div class="col-md-9 col-sm-8">{{ $keluarga->nama_kepala_keluarga }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Alamat:</div>
                                <div class="col-md-9 col-sm-8">{{ $keluarga->alamat }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">RT:</div>
                                <div class="col-md-9 col-sm-8">{{ $keluarga->rt }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">No. Telepon (WhatsApp):</div>
                                <div class="col-md-9 col-sm-8">{{ $keluarga->no_telepon_wa ?? '-' }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">User Pemilik:</div>
                                <div class="col-md-9 col-sm-8">{{ $keluarga->user->name ?? 'Tidak Ada' }} (No. KK: {{ $keluarga->user->no_kk ?? '-' }})</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Dibuat Pada:</div>
                                <div class="col-md-9 col-sm-8">{{ \Carbon\Carbon::parse($keluarga->created_at)->format('d F Y H:i') }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Terakhir Diperbarui:</div>
                                <div class="col-md-9 col-sm-8">{{ \Carbon\Carbon::parse($keluarga->updated_at)->format('d F Y H:i') }}</div>
                            </li>
                        </ul>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="card-subtitle mb-0 text-muted">Anggota Keluarga</h6>
                            <a href="{{ route('admin.warga.create', ['keluarga_id' => $keluarga->id]) }}" class="btn btn-custom-primary btn-sm">Tambah Anggota Warga</a>
                        </div>

                        @if ($keluarga->warga->isEmpty())
                            <div class="alert alert-warning" role="alert">
                                Belum ada anggota warga yang terdaftar dalam keluarga ini.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>NIK</th>
                                            <th>Nama</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Tanggal Lahir</th>
                                            <th>Pekerjaan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($keluarga->warga as $warga)
                                        <tr>
                                            <td>{{ $warga->nik }}</td>
                                            <td><a href="{{ route('admin.warga.show', $warga->id) }}">{{ $warga->nama }}</a></td>
                                            <td>{{ $warga->jenis_kelamin }}</td>
                                            <td>{{ \Carbon\Carbon::parse($warga->tanggal_lahir)->format('d-m-Y') }}</td>
                                            <td>{{ $warga->pekerjaan ?? '-' }}</td>
                                            <td>
                                                <a href="{{ route('admin.warga.show', $warga->id) }}" class="btn btn-info btn-sm me-1">Lihat</a>
                                                <a href="{{ route('admin.warga.edit', $warga->id) }}" class="btn btn-custom-secondary btn-sm me-1">Ubah</a>
                                                <form action="{{ route('admin.warga.destroy', $warga->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus warga ini?')">Hapus</button>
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
</x-app-layout>
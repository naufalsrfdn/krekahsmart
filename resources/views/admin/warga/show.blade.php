<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 offset-md-0"> {{-- Lebarkan kolom utama --}}
                <div class="card mb-4">
                    <div class="card-header bg-sidebar-header-color text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detail Data Warga: {{ $warga->nama }}</h5>
                        <div>
                            <a href="{{ route('admin.warga.edit', $warga->id) }}" class="btn btn-warning btn-sm me-2">Edit Warga</a>
                            <form action="{{ route('admin.warga.destroy', $warga->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus warga ini?')">Hapus Warga</button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Informasi Pribadi Warga</h6>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item d-flex"> {{-- Tambah d-flex --}}
                                <div class="col-md-3 col-sm-4 fw-bold">NIK:</div> {{-- col untuk label --}}
                                <div class="col-md-9 col-sm-8">{{ $warga->nik }}</div> {{-- col untuk value --}}
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Nama Lengkap:</div>
                                <div class="col-md-9 col-sm-8">{{ $warga->nama }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Tempat/Tanggal Lahir:</div>
                                <div class="col-md-9 col-sm-8">{{ $warga->tempat_lahir }}, {{ \Carbon\Carbon::parse($warga->tanggal_lahir)->format('d F Y') }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Jenis Kelamin:</div>
                                <div class="col-md-9 col-sm-8">{{ $warga->jenis_kelamin }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Nama Ayah:</div>
                                <div class="col-md-9 col-sm-8">{{ $warga->nama_ayah ?? '-' }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Nama Ibu:</div>
                                <div class="col-md-9 col-sm-8">{{ $warga->nama_ibu ?? '-' }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Pendidikan Terakhir:</div>
                                <div class="col-md-9 col-sm-8">{{ $warga->pendidikan }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Agama:</div>
                                <div class="col-md-9 col-sm-8">{{ $warga->agama }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Status Perkawinan:</div>
                                <div class="col-md-9 col-sm-8">{{ $warga->status_perkawinan }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Status Hubungan Keluarga:</div>
                                <div class="col-md-9 col-sm-8">{{ $warga->status_hubungan_keluarga ?? '-' }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Pekerjaan:</div>
                                <div class="col-md-9 col-sm-8">{{ $warga->pekerjaan ?? '-' }}</div>
                            </li>
                        </ul>

                        <h6 class="card-subtitle mb-2 text-muted">Detail Keluarga Terkait</h6>
                        @if ($warga->keluarga)
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">No. Kartu Keluarga:</div>
                                <div class="col-md-9 col-sm-8"><a href="{{ route('admin.keluarga.show', $warga->keluarga->id) }}">{{ $warga->keluarga->no_kk }}</a></div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Nama Kepala Keluarga:</div>
                                <div class="col-md-9 col-sm-8">{{ $warga->keluarga->nama_kepala_keluarga }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Alamat:</div>
                                <div class="col-md-9 col-sm-8">{{ $warga->keluarga->alamat }}, RT {{ $warga->keluarga->rt }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-3 col-sm-4 fw-bold">Pemilik Akun Keluarga:</div>
                                <div class="col-md-9 col-sm-8">{{ $warga->keluarga->user->name ?? 'Tidak Ada' }} (No. KK: {{ $warga->keluarga->user->no_kk ?? '-' }})</div>
                            </li>
                        </ul>
                        @else
                            <div class="alert alert-warning" role="alert">
                                Warga ini tidak terhubung dengan data keluarga manapun.
                            </div>
                        @endif

                        <h6 class="card-subtitle mb-2 text-muted">Keikutsertaan dalam Kelompok</h6>
                        @if ($warga->kelompoks->isEmpty())
                            <div class="alert alert-info" role="alert">
                                Warga ini belum menjadi anggota kelompok manapun.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Nama Kelompok</th>
                                            <th>Jenis Kelompok</th>
                                            <th>Jabatan</th>
                                            <th>Tanggal Bergabung</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($warga->kelompoks as $kelompok)
                                        <tr>
                                            <td><a href="{{ route('admin.kelompok.show', $kelompok->id) }}">{{ $kelompok->nama_kelompok }}</a></td>
                                            <td>{{ $kelompok->jenis_kelompok ?? '-' }}</td>
                                            <td>{{ $kelompok->pivot->jabatan ?? '-' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($kelompok->pivot->tanggal_bergabung)->format('d-m-Y') }}</td>
                                            <td>
                                                <a href="{{ route('admin.kelompok.show', $kelompok->id) }}" class="btn btn-info btn-sm">Lihat Kelompok</a>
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
<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 offset-md-0">
                <div class="card">
                    <div class="card-header bg-sidebar-header-color text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Data Keluarga Anda</h5>
                        <div>
                            <a href="{{ route('user.keluarga.edit') }}" class="btn btn-custom-secondary btn-sm me-2">Ubah Data Keluarga</a>
                            <form action="{{ route('user.keluarga.destroy') }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data keluarga Anda? Ini akan menghapus semua data warga di bawah keluarga ini juga.')">Hapus Data Keluarga</button>
                            </form>
                        </div>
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
                        @if (session('info'))
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                {{ session('info') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <h6 class="card-subtitle mb-2 text-muted">Detail Keluarga</h6>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item d-flex"> {{-- Tambah d-flex --}}
                                <div class="col-md-4 col-sm-5 fw-bold">No. Kartu Keluarga:</div> {{-- col untuk label --}}
                                <div class="col-md-8 col-sm-7">{{ $keluarga->no_kk }}</div> {{-- col untuk value --}}
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-4 col-sm-5 fw-bold">Nama Kepala Keluarga:</div>
                                <div class="col-md-8 col-sm-7">{{ $keluarga->nama_kepala_keluarga }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-4 col-sm-5 fw-bold">Alamat:</div>
                                <div class="col-md-8 col-sm-7">{{ $keluarga->alamat }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-4 col-sm-5 fw-bold">RT:</div>
                                <div class="col-md-8 col-sm-7">{{ $keluarga->rt }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-4 col-sm-5 fw-bold">No. Telepon (WhatsApp):</div>
                                <div class="col-md-8 col-sm-7">{{ $keluarga->no_telepon_wa ?? '-' }}</div>
                            </li>
                            <li class="list-group-item d-flex">
                                <div class="col-md-4 col-sm-5 fw-bold">Pemilik Akun:</div>
                                <div class="col-md-8 col-sm-7">{{ $keluarga->user->name ?? 'Belum terhubung' }} (No. KK: {{ $keluarga->user->no_kk ?? '-' }})</div>
                            </li>
                        </ul>

                        {{-- Anggota Warga dalam Keluarga Ini --}}
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="card-subtitle mb-0 text-muted">Anggota Warga dalam Keluarga Ini</h6>
                            <a href="{{ route('user.warga.create') }}" class="btn btn-custom-primary btn-sm">Tambah Anggota Warga</a>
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
                                            <td>{{ $warga->nama }}</td>
                                            <td>{{ $warga->jenis_kelamin }}</td>
                                            <td>{{ \Carbon\Carbon::parse($warga->tanggal_lahir)->format('d-m-Y') }}</td>
                                            <td>{{ $warga->pekerjaan ?? '-' }}</td>
                                            <td>
                                                <a href="{{ route('user.warga.show', $warga->id) }}" class="btn btn-info btn-sm me-1">Lihat</a>
                                                <a href="{{ route('user.warga.edit', $warga->id) }}" class="btn btn-custom-secondary btn-sm me-1">Ubah</a>
                                                <form action="{{ route('user.warga.destroy', $warga->id) }}" method="POST" class="d-inline">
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
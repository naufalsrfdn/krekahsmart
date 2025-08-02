<x-app-layout>
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-sidebar-header-color text-white">
                        <h5 class="mb-0">Dashboard Keluarga Anda</h5>
                    </div>
                    <div class="card-body">
                        <p>Selamat datang, {{ Auth::user()->name }}!</p>
                        <hr>

                        <h6 class="card-subtitle mb-2 text-muted">Informasi Keluarga Anda:</h6>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item"><strong>No. Kartu Keluarga (KK):</strong> {{ $keluarga->no_kk }}</li>
                            <li class="list-group-item"><strong>Nama Kepala Keluarga:</strong> {{ $keluarga->nama_kepala_keluarga }}</li>
                            <li class="list-group-item"><strong>Alamat:</strong> {{ $keluarga->alamat }}, RT {{ $keluarga->rt }}</li>
                            <li class="list-group-item"><strong>No. Telepon (WhatsApp):</strong> {{ $keluarga->no_telepon_wa ?? '-' }}</li>
                        </ul>

                        <h6 class="card-subtitle mb-2 text-muted">Statistik Anggota Keluarga:</h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="card bg-accent-primary text-white text-center">
                                    <div class="card-body">
                                        <h5 class="card-title">Total Anggota</h5>
                                        <p class="card-text fs-2">{{ $totalAnggotaKeluarga }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card bg-accent-primary text-white text-center">
                                    <div class="card-body">
                                        <h5 class="card-title">Laki-laki</h5>
                                        <p class="card-text fs-2">{{ $totalLakiLaki }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card bg-accent-primary text-white text-center">
                                    <div class="card-body">
                                        <h5 class="card-title">Perempuan</h5>
                                        <p class="card-text fs-2">{{ $totalPerempuan }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-3">
                            <a href="{{ route('user.keluarga.show') }}" class="btn btn-info">Lihat Detail Keluarga Lengkap</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
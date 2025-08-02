<x-app-layout>
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-sidebar-header-color text-white">
                        <h5 class="mb-0">Dashboard Anda</h5>
                    </div>
                    <div class="card-body">
                        @if (Auth::user()->isAdmin())
                            <p>Selamat datang, {{ Auth::user()->name }}!</p>
                        @else
                            <p>Selamat datang, {{ Auth::user()->name }}!</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if (Auth::user()->isAdmin())
        <div class="row">
            {{-- Statistik Utama --}}
            <div class="col-md-3 mb-4">
                <div class="card bg-accent-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Keluarga</h5>
                        <p class="card-text fs-2">{{ $totalKeluarga }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card bg-accent-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Warga</h5>
                        <p class="card-text fs-2">{{ $totalWarga }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card bg-accent-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Kelompok</h5>
                        <p class="card-text fs-2">{{ $totalKelompok }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card bg-accent-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Anggota Kelompok</h5>
                        <p class="card-text fs-2">{{ $totalAnggotaKelompok }}</p>
                    </div>
                </div>
            </div>

            {{-- Distribusi Keluarga per RT --}}
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-sidebar-header-color text-white">
                        <h5 class="mb-0">Distribusi Keluarga per RT</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>RT</th>
                                    <th>Jumlah Keluarga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($keluargaPerRt as $data)
                                <tr>
                                    <td>{{ $data->rt }}</td>
                                    <td>{{ $data->total_keluarga }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="text-center">Tidak ada data keluarga per RT.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Distribusi Anggota per Kelompok --}}
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-sidebar-header-color text-white">
                        <h5 class="mb-0">Distribusi Anggota per Kelompok</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Nama Kelompok</th>
                                    <th>Jumlah Anggota</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($anggotaPerKelompok as $data)
                                <tr>
                                    <td>{{ $data->nama_kelompok }}</td>
                                    <td>{{ $data->anggota_count }}</td> {{-- Perhatikan anggota_count --}}
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="text-center">Tidak ada data kelompok.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
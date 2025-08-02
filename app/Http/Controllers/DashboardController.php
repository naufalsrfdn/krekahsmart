<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Keluarga;
use App\Models\User; // Pastikan model User diimpor
use App\Models\Warga;
use App\Models\Kelompok;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     * Redirects based on user role.
     *
     * @return \Illuminate\Http\Response|\Illuminate\View\View
     */
    public function index()
    {
        if (Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    }

    /**
     * Show the admin dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function adminDashboard()
    {
        // Ambil data statistik riil untuk admin
        $totalKeluarga = Keluarga::count();
        $totalWarga = Warga::count();
        $totalKelompok = Kelompok::count();
        $totalAnggotaKelompok = DB::table('anggota_kelompok')->count();

        // Data distribusi keluarga per RT
        $keluargaPerRt = Keluarga::select('rt', DB::raw('count(*) as total_keluarga'))
                                ->groupBy('rt')
                                ->orderBy('rt')
                                ->get();

        // Data distribusi anggota per kelompok
        $anggotaPerKelompok = Kelompok::withCount('anggota')->get();

        return view('dashboard', compact(
            'totalKeluarga',
            'totalWarga',
            'totalKelompok',
            'totalAnggotaKelompok',
            'keluargaPerRt',
            'anggotaPerKelompok'
        ));
    }
    /**
     * Show the regular user dashboard.
     * Checks if user has family data and displays summary.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function userDashboard()
    {
        $user = Auth::user();
        $keluarga = $user->keluarga()->with('warga')->first(); // Load family and its members

        if (!$keluarga) {
            // If user doesn't have family data, redirect to creation form
            return redirect()->route('user.keluarga.create')
                             ->with('info', 'Anda belum memiliki data keluarga. Silakan buat data keluarga Anda.');
        }

        // Calculate statistics for user's family
        $totalAnggotaKeluarga = $keluarga->warga->count();
        $totalLakiLaki = $keluarga->warga->where('jenis_kelamin', 'Laki-laki')->count();
        $totalPerempuan = $keluarga->warga->where('jenis_kelamin', 'Perempuan')->count();

        return view('user.dashboard_user', compact('keluarga', 'totalAnggotaKeluarga', 'totalLakiLaki', 'totalPerempuan'));
    }
}
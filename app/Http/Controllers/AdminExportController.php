<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KeluargaExport;
use App\Exports\WargaExport;
use App\Exports\WargaPerRtExport;
use App\Exports\KelompokExport;
use App\Exports\KelompokByNameExport;
use App\Exports\KeluargaByNoKKExport;
use App\Models\Kelompok;
use App\Models\Keluarga;
use Illuminate\Support\Str; // Tambahkan ini jika belum ada

class AdminExportController extends Controller
{
    /**
     * Show the export options page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $rts = ['001', '002', '003', '004', '005', '006', '007', '008'];
        $kelompoks = Kelompok::orderBy('nama_kelompok')->get();
        $keluargas_all = Keluarga::orderBy('nama_kepala_keluarga')->get(); // Tambahkan ini
        return view('admin.export.index', compact('rts', 'kelompoks', 'keluargas_all')); // Tambahkan 'keluargas_all'
    }

    /**
     * Export all Keluarga data.
     */
    public function exportKeluarga()
    {
        return Excel::download(new KeluargaExport, 'data_keluarga_krekahsmart.xlsx');
    }

    /**
     * Export all Warga data.
     */
    public function exportWarga()
    {
        return Excel::download(new WargaExport, 'data_warga_krekahsmart.xlsx');
    }

    /**
     * Export Warga data filtered by RT.
     */
    public function exportWargaPerRt(Request $request)
    {
        $rt = $request->query('rt');
        if (!$rt || !in_array($rt, ['001', '002', '003', '004', '005', '006', '007', '008'])) {
            return redirect()->back()->with('error', 'Filter RT tidak valid.');
        }
        return Excel::download(new WargaPerRtExport($rt), 'data_warga_rt_' . $rt . '_krekahsmart.xlsx');
    }

    /**
     * Export all Kelompok data (including members).
     */
    public function exportKelompok()
    {
        return Excel::download(new KelompokExport, 'data_kelompok_krekahsmart.xlsx');
    }

    /**
     * Export Kelompok data filtered by name.
     */
    public function exportKelompokByName(Request $request)
    {
        $namaKelompok = $request->query('nama_kelompok');
        if (!$namaKelompok) {
            return redirect()->back()->with('error', 'Nama kelompok untuk filter tidak boleh kosong.');
        }
        $kelompok = Kelompok::where('nama_kelompok', $namaKelompok)->first();
        if (!$kelompok) {
            return redirect()->back()->with('error', 'Kelompok tidak ditemukan.');
        }
        return Excel::download(new KelompokByNameExport($namaKelompok), 'data_kelompok_' . Str::slug($namaKelompok) . '_krekahsmart.xlsx');
    }
    /**
     * Export Keluarga data filtered by No. KK (custom format).
     */
    public function exportKeluargaByNoKK(Request $request)
    {
        $no_kk = $request->query('no_kk');
        if (!$no_kk) {
            return redirect()->back()->with('error', 'No. KK untuk filter tidak boleh kosong.');
        }
        $keluarga = Keluarga::where('no_kk', $no_kk)->first();
        if (!$keluarga) {
            return redirect()->back()->with('error', 'Keluarga tidak ditemukan.');
        }
        return Excel::download(new KeluargaByNoKKExport($no_kk), 'data_keluarga_' . \Str::slug($no_kk) . '_krekahsmart.xlsx');
    }
    /**
     * Search for keluarga to display in export forms. (AJAX endpoint)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchKeluargaForExport(Request $request)
    {
        $query = $request->input('query');
        $keluargas = Keluarga::where(function($q) use ($query) {
                            $q->where('no_kk', 'like', '%' . $query . '%')
                              ->orWhere('nama_kepala_keluarga', 'like', '%' . $query . '%');
                        })
                        ->limit(10) // Batasi hasil pencarian
                        ->get(['id', 'no_kk', 'nama_kepala_keluarga']); // Ambil hanya kolom yang dibutuhkan

        return response()->json($keluargas);
    }
}
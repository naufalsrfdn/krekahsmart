<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\Keluarga; // Untuk dropdown keluarga
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminWargaController extends Controller
{
   /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request) // <--- Pastikan metode ini ada
    {
        $query = Warga::with('keluarga'); // Eager load keluarga relation

        // Pencarian
        if ($request->has('search') && $request->search != '') {
            $searchTerm = '%' . $request->search . '%';
            $query->where('nik', 'like', $searchTerm)
                  ->orWhere('nama', 'like', $searchTerm)
                  ->orWhere('tempat_lahir', 'like', $searchTerm)
                  ->orWhere('pekerjaan', 'like', $searchTerm)
                  ->orWhereHas('keluarga', function ($q) use ($searchTerm) {
                      $q->where('no_kk', 'like', $searchTerm)
                        ->orWhere('nama_kepala_keluarga', 'like', $searchTerm);
                  });
        }

        // Filter RT
        if ($request->has('rt_filter') && $request->rt_filter != '') {
            $query->whereHas('keluarga', function ($q) use ($request) {
                $q->where('rt', $request->rt_filter);
            });
        }

        $wargas = $query->paginate(20);
        $rts_filter_opts = ['001', '002', '003', '004', '005', '006', '007', '008']; // Opsi filter RT

        return view('admin.warga.index', compact('wargas', 'rts_filter_opts'));
    }

    public function create()
    {
        $keluargas = Keluarga::orderBy('nama_kepala_keluarga')->get();
        $pendidikan_opts = ['Tidak Sekolah', 'SD', 'SMP/Sederajat', 'SMA/Sederajat', 'Diploma', 'S1/Sarjana', 'S2/Magister', 'S3/Doktor'];
        $agama_opts = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'];
        // PERBAIKI INI: Tambahkan semua opsi enum
        $status_kawin_opts = ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'];
        $jenis_kelamin_opts = ['Laki-laki', 'Perempuan'];
        $statusHubunganKeluargaOptions = ['Kepala Keluarga', 'Istri', 'Anak'];

        return view('admin.warga.create', compact('keluargas','statusHubunganKeluargaOptions', 'pendidikan_opts', 'agama_opts', 'status_kawin_opts', 'jenis_kelamin_opts'));
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Warga  $warga
     * @return \Illuminate\View\View
     */
    public function show(Warga $warga)
    {
        $warga->load('keluarga.user', 'kelompoks'); // Muat relasi keluarga (dan user), serta kelompoks
        return view('admin.warga.show', compact('warga')); // Nanti kita buat view ini
    }

    public function store(Request $request)
    {
        $request->validate([
            'keluarga_id' => 'required|exists:keluargas,id',
            'nik' => 'required|string|max:255|unique:wargas,nik',
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'nama_ayah' => 'nullable|string|max:255',
            'nama_ibu' => 'nullable|string|max:255',
            'pendidikan' => 'required|in:Tidak Sekolah,SD,SMP/Sederajat,SMA/Sederajat,Diploma,S1/Sarjana,S2/Magister,S3/Doktor',
            'agama' => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu,Lainnya',
            'status_perkawinan' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            'status_hubungan_keluarga' => 'required|in:Kepala Keluarga,Istri,Anak',
            'pekerjaan' => 'nullable|string|max:255',
        ]);

        Warga::create($request->all());

        // PERBAIKI INI: Ganti 'warga.index' menjadi 'admin.warga.index'
        return redirect()->route('admin.warga.index')
                         ->with('success', 'Data warga berhasil ditambahkan!');
    }

    public function edit(Warga $warga)
    {
        $keluargas = Keluarga::orderBy('nama_kepala_keluarga')->get();
        $pendidikan_opts = ['Tidak Sekolah', 'SD', 'SMP/Sederajat', 'SMA/Sederajat', 'Diploma', 'S1/Sarjana', 'S2/Magister', 'S3/Doktor'];
        $agama_opts = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'];
        // PERBAIKI INI: Tambahkan semua opsi enum
        $status_kawin_opts = ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'];
        $jenis_kelamin_opts = ['Laki-laki', 'Perempuan'];
        $statusHubunganKeluargaOptions = ['Kepala Keluarga', 'Istri', 'Anak'];

        return view('admin.warga.edit', compact('warga','statusHubunganKeluargaOptions', 'keluargas', 'pendidikan_opts', 'agama_opts', 'status_kawin_opts', 'jenis_kelamin_opts'));
    }

    public function update(Request $request, Warga $warga)
    {
        $request->validate([
            'keluarga_id' => 'required|exists:keluargas,id',
            'nik' => ['required', 'string', 'max:255', Rule::unique('wargas')->ignore($warga->id)],
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'nama_ayah' => 'nullable|string|max:255',
            'nama_ibu' => 'nullable|string|max:255',
            'pendidikan' => 'required|in:Tidak Sekolah,SD,SMP/Sederajat,SMA/Sederajat,Diploma,S1/Sarjana,S2/Magister,S3/Doktor',
            'agama' => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu,Lainnya',
            'status_perkawinan' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            'status_hubungan_keluarga' => 'required|in:Kepala Keluarga,Istri,Anak',
            'pekerjaan' => 'nullable|string|max:255',
        ]);

        $warga->update($request->all());

        return redirect()->route('admin.warga.index')
                         ->with('success', 'Data warga berhasil diperbarui!');
    }

    public function destroy(Warga $warga)
    {
        $warga->delete();
        // PERBAIKI INI: Ganti 'warga.index' menjadi 'admin.warga.index'
        return redirect()->route('admin.warga.index')
                         ->with('success', 'Data warga berhasil dihapus!');
    }

    // public function searchKeluarga(Request $request)
    // {
    //     $query = $request->input('query');
    //     $keluargas = Keluarga::where(function($q) use ($query) {
    //                         $q->where('no_kk', 'like', '%' . $query . '%')
    //                           ->orWhere('nama_kepala_keluarga', 'like', '%' . $query . '%');
    //                     })
    //                     ->limit(10) // Batasi hasil pencarian
    //                     ->get(['id', 'no_kk', 'nama_kepala_keluarga']); // Ambil hanya kolom yang dibutuhkan

    //     return response()->json($keluargas);
    // }//ASELI

    public function searchKeluarga(Request $request)
    {
    try {
        // Autentikasi + role check sederhana
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $query = $request->query('query');

        if (empty($query)) {
            return response()->json([]);
        }

        $keluargas = \App\Models\Keluarga::where('no_kk', 'like', "%{$query}%")
            ->orWhere('nama_kepala_keluarga', 'like', "%{$query}%")
            ->select('id', 'no_kk', 'nama_kepala_keluarga')
            ->limit(10)
            ->get();

        return response()->json($keluargas);
    } catch (\Exception $e) {
        \Log::error('Error in searchKeluarga: ' . $e->getMessage());
        return response()->json(['error' => 'Server error'], 500);
    }
    }

}
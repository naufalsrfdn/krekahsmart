<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Warga;
use App\Models\Keluarga; // Diperlukan untuk validasi
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class UserWargaController extends Controller
{
    // Metode 'index' dan 'show' tidak kita implementasikan karena list warga ada di keluarga.show

    /**
     * Show the form for creating a new warga record for the authenticated user's family.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function create()
    {
        $keluarga = Auth::user()->keluarga;

        if (!$keluarga) {
            return redirect()->route('user.keluarga.create')
                             ->with('error', 'Anda harus memiliki data keluarga terlebih dahulu sebelum menambahkan warga.');
        }

        $pendidikan_opts = ['Tidak Sekolah', 'SD', 'SMP/Sederajat', 'SMA/Sederajat', 'Diploma', 'S1/Sarjana', 'S2/Magister', 'S3/Doktor'];
        $agama_opts = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'];
        $status_kawin_opts = ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'];
        $jenis_kelamin_opts = ['Laki-laki', 'Perempuan'];
        $statusHubunganKeluargaOptions = ['Kepala Keluarga', 'Istri', 'Anak'];

        return view('user.warga.create', compact('keluarga', 'pendidikan_opts','statusHubunganKeluargaOptions', 'agama_opts', 'status_kawin_opts', 'jenis_kelamin_opts'));
    }

    /**
     * Store a newly created warga record in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $keluarga = Auth::user()->keluarga;

        if (!$keluarga) {
            return redirect()->route('user.keluarga.create')
                             ->with('error', 'Anda harus memiliki data keluarga terlebih dahulu.');
        }

        $request->validate([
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

        $keluarga->warga()->create($request->all());

        return redirect()->route('user.keluarga.show') // Kembali ke halaman detail keluarga
                         ->with('success', 'Anggota warga berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified warga.
     *
     * @param  \App\Models\Warga  $warga
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit(Warga $warga)
    {
        $user = Auth::user();
        // Pastikan warga ini dimiliki oleh keluarga user yang sedang login
        if ($warga->keluarga->user_id !== $user->id) {
            abort(403, 'Akses Ditolak. Warga ini bukan anggota keluarga Anda.');
        }

        $keluarga = $user->keluarga; // Pastikan keluarga user tersedia
        $pendidikan_opts = ['Tidak Sekolah', 'SD', 'SMP/Sederajat', 'SMA/Sederajat', 'Diploma', 'S1/Sarjana', 'S2/Magister', 'S3/Doktor'];
        $agama_opts = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'];
        $status_kawin_opts = ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'];
        $jenis_kelamin_opts = ['Laki-laki', 'Perempuan'];
        $statusHubunganKeluargaOptions = ['Kepala Keluarga', 'Istri', 'Anak'];

        return view('user.warga.edit', compact('warga', 'keluarga','statusHubunganKeluargaOptions', 'pendidikan_opts', 'agama_opts', 'status_kawin_opts', 'jenis_kelamin_opts'));
    }

    /**
     * Update the specified warga in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Warga  $warga
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Warga $warga)
    {
        $user = Auth::user();
        if ($warga->keluarga->user_id !== $user->id) {
            abort(403, 'Akses Ditolak. Warga ini bukan anggota keluarga Anda.');
        }

        $request->validate([
            'nik' => 'required|string|max:255|unique:wargas,nik,' . $warga->id, // Abaikan NIK warga saat ini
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

        return redirect()->route('user.keluarga.show')
                         ->with('success', 'Data warga berhasil diperbarui!');
    }

    /**
     * Remove the specified warga from storage.
     *
     * @param  \App\Models\Warga  $warga
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Warga $warga)
    {
        $user = Auth::user();
        if ($warga->keluarga->user_id !== $user->id) {
            abort(403, 'Akses Ditolak. Warga ini bukan anggota keluarga Anda.');
        }

        $warga->delete();

        return redirect()->route('user.keluarga.show')
                         ->with('success', 'Anggota warga berhasil dihapus.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Warga  $warga
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show(Warga $warga)
    {
        $user = Auth::user();
        // Pastikan warga ini dimiliki oleh keluarga user yang sedang login
        if ($warga->keluarga->user_id !== $user->id) {
            abort(403, 'Akses Ditolak. Warga ini bukan anggota keluarga Anda.');
        }

        // Muat relasi keluarga (dan user dari keluarga), serta kelompoks
        $warga->load('keluarga.user', 'kelompoks');

        return view('user.warga.show', compact('warga'));
    }
}
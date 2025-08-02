<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelompok;
use App\Models\Warga; // Untuk menambahkan anggota
use Illuminate\Support\Facades\Validator; // Untuk validasi AJAX
use Carbon\Carbon;

class AdminKelompokController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $kelompoks = Kelompok::withCount('anggota')->paginate(20); // Ambil kelompok dengan jumlah anggota
        return view('admin.kelompok.index', compact('kelompoks'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $jenis_kelompok_opts = ['Agama', 'Sosial', 'Pendidikan', 'Seni & Budaya', 'Olahraga', 'Kesehatan', 'Lainnya'];
        return view('admin.kelompok.create', compact('jenis_kelompok_opts'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelompok' => 'required|string|max:255|unique:kelompoks,nama_kelompok',
            'jenis_kelompok' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        Kelompok::create($request->all());

        return redirect()->route('admin.kelompok.index')
                         ->with('success', 'Kelompok berhasil ditambahkan!');
    }

    /**
     * Display the specified resource (Kelompok detail view).
     *
     * @param  \App\Models\Kelompok  $kelompok
     * @return \Illuminate\View\View
     */
    public function show(Kelompok $kelompok)
    {
        $kelompok->load('anggota.keluarga'); // Muat anggota dan keluarga dari anggota
        return view('admin.kelompok.show', compact('kelompok')); // Nanti kita buat view ini
    }

    /**
     * Show the form for editing the specified resource, including managing members.
     *
     * @param  \App\Models\Kelompok  $kelompok
     * @return \Illuminate\View\View
     */
    public function edit(Kelompok $kelompok)
    {
        $kelompok->load('anggota'); // Muat anggota kelompok
        $jenis_kelompok_opts = ['Agama', 'Sosial', 'Pendidikan', 'Seni & Budaya', 'Olahraga', 'Kesehatan', 'Lainnya'];
        return view('admin.kelompok.edit', compact('kelompok', 'jenis_kelompok_opts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Kelompok  $kelompok
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Kelompok $kelompok)
    {
        $request->validate([
            'nama_kelompok' => 'required|string|max:255|unique:kelompoks,nama_kelompok,' . $kelompok->id,
            'jenis_kelompok' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $kelompok->update($request->all());

        return redirect()->route('admin.kelompok.index')
                         ->with('success', 'Kelompok berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Kelompok  $kelompok
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Kelompok $kelompok)
    {
        $kelompok->delete();
        return redirect()->route('admin.kelompok.index')
                         ->with('success', 'Kelompok berhasil dihapus!');
    }

    // ======================================
    // Metode untuk Manajemen Anggota Kelompok
    // ======================================

    /**
     * Add a member to the specified group.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Kelompok  $kelompok
     * @return \Illuminate\Http\RedirectResponse
     */
    public function addMember(Request $request, Kelompok $kelompok)
    {
        $request->validate([
            'warga_id' => 'required|exists:wargas,id',
            'jabatan' => 'nullable|string|max:255',
            'tanggal_bergabung' => 'nullable|date',
        ]);

        // Cek apakah warga sudah anggota kelompok
        if ($kelompok->anggota()->where('warga_id', $request->warga_id)->exists()) {
            return back()->with('error', 'Warga ini sudah menjadi anggota kelompok.');
        }

        $kelompok->anggota()->attach($request->warga_id, [
            'jabatan' => $request->jabatan,
            'tanggal_bergabung' => $request->tanggal_bergabung
        ]);

        return back()->with('success', 'Anggota berhasil ditambahkan ke kelompok!');
    }

    /**
     * Update a member's details in the specified group.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Kelompok  $kelompok
     * @param  \App\Models\Warga  $warga
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateMember(Request $request, Kelompok $kelompok, Warga $warga)
    {
        $request->validate([
            'jabatan' => 'nullable|string|max:255',
            'tanggal_bergabung' => 'nullable|date',
        ]);

        $kelompok->anggota()->updateExistingPivot($warga->id, [
            'jabatan' => $request->jabatan,
            'tanggal_bergabung' => $request->tanggal_bergabung
        ]);

        return back()->with('success', 'Detail anggota berhasil diperbarui!');
    }

    /**
     * Remove a member from the specified group.
     *
     * @param  \App\Models\Kelompok  $kelompok
     * @param  \App\Models\Warga  $warga
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removeMember(Kelompok $kelompok, Warga $warga)
    {
        $kelompok->anggota()->detach($warga->id);
        return back()->with('success', 'Anggota berhasil dihapus dari kelompok!');
    }

    /**
     * Search for warga not in the current group for adding. (AJAX endpoint)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Kelompok  $kelompok
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchWarga(Request $request, Kelompok $kelompok)
    {
        $query = $request->input('query');

        $wargaInGroupIds = $kelompok->anggota->pluck('id'); // ID warga yang sudah ada di kelompok

        $wargas = Warga::where(function($q) use ($query) {
                    $q->where('nama', 'like', '%' . $query . '%')
                      ->orWhere('nik', 'like', '%' . $query . '%');
                })
                ->whereNotIn('id', $wargaInGroupIds) // Kecualikan warga yang sudah jadi anggota
                ->limit(10) // Batasi hasil
                ->get(['id', 'nama', 'nik']); // Ambil hanya kolom yang dibutuhkan

        return response()->json($wargas);
    }
}
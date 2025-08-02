<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Keluarga; // Impor model Keluarga
use App\Models\Warga; // Pastikan ini ada
use Illuminate\Validation\Rule;
use Carbon\Carbon;


class UserKeluargaController extends Controller
{
    /**
     * Show the form for creating a new family record for the authenticated user.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Pastikan user belum memiliki keluarga
        if (Auth::user()->keluarga) {
            return redirect()->route('user.keluarga.show')
                             ->with('info', 'Anda sudah memiliki data keluarga.');
        }

        // Opsi untuk dropdown RT
        $rts = ['001', '002', '003', '004', '005', '006', '007', '008'];

        return view('user.keluarga.create', compact('rts'));
    }

    /**
     * Store a newly created family record in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Pastikan user belum memiliki keluarga
        if (Auth::user()->keluarga) {
            return redirect()->route('user.keluarga.show')
                             ->with('error', 'Anda sudah memiliki data keluarga.');
        }

        $request->validate([
            'no_kk' => 'required|string|max:255|unique:keluargas,no_kk',
            'nama_kepala_keluarga' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'rt' => 'required|in:001,002,003,004,005,006,007,008', // Validasi RT
            'no_telepon_wa' => 'nullable|string|max:255',
        ]);

        Auth::user()->keluarga()->create($request->all());

        return redirect()->route('user.keluarga.show')
                         ->with('success', 'Data keluarga berhasil ditambahkan!');
    }

    /**
     * Display the specified family record for the authenticated user.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show() // <--- Pastikan hanya ADA SATU definisi ini
    {
        $user = Auth::user();
        // Muat relasi 'warga' saat mengambil data keluarga
        $keluarga = $user->keluarga()->with('warga')->first();

        if (!$keluarga) {
            return redirect()->route('user.keluarga.create')
                             ->with('info', 'Anda belum memiliki data keluarga. Silakan buat data keluarga Anda.');
        }

        return view('user.keluarga.show', compact('keluarga'));
    }

    /**
     * Show the form for editing the specified family record.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit()
    {
        $keluarga = Auth::user()->keluarga;

        if (!$keluarga) {
            return redirect()->route('user.keluarga.create')
                             ->with('error', 'Anda belum memiliki data keluarga untuk diubah.');
        }

        $rts = ['001', '002', '003', '004', '005', '006', '007', '008'];

        return view('user.keluarga.edit', compact('keluarga', 'rts'));
    }

    /**
     * Update the specified family record in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $keluarga = Auth::user()->keluarga;

        if (!$keluarga) {
            return redirect()->route('user.keluarga.create')
                             ->with('error', 'Anda belum memiliki data keluarga untuk diubah.');
        }

        $request->validate([
            'no_kk' => 'required|string|max:255|unique:keluargas,no_kk,' . $keluarga->id, // Abaikan no_kk saat ini
            'nama_kepala_keluarga' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'rt' => 'required|in:001,002,003,004,005,006,007,008',
            'no_telepon_wa' => 'nullable|string|max:255',
        ]);

        $keluarga->update($request->all());

        return redirect()->route('user.keluarga.show')
                         ->with('success', 'Data keluarga berhasil diperbarui!');
    }

    /**
     * Remove the specified family record from storage.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy()
    {
        $keluarga = Auth::user()->keluarga;

        if (!$keluarga) {
            return redirect()->route('user.keluarga.create')
                             ->with('error', 'Anda belum memiliki data keluarga untuk dihapus.');
        }

        $keluarga->delete();

        return redirect()->route('user.keluarga.create') // Setelah dihapus, user harus buat lagi
                         ->with('success', 'Data keluarga berhasil dihapus. Silakan buat yang baru.');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keluarga;
use App\Models\User; // Untuk manajemen user
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule; // Untuk Rule::unique

class AdminKeluargaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = Keluarga::with('user'); // Eager load user relation

        // Pencarian
        if ($request->has('search') && $request->search != '') {
            $searchTerm = '%' . $request->search . '%';
            $query->where('no_kk', 'like', $searchTerm)
                  ->orWhere('nama_kepala_keluarga', 'like', $searchTerm)
                  ->orWhere('alamat', 'like', $searchTerm)
                  ->orWhere('rt', 'like', $searchTerm)
                  ->orWhere('no_telepon_wa', 'like', $searchTerm);
        }

        $keluargas = $query->paginate(20);
        return view('admin.keluarga.index', compact('keluargas'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $rts = ['001', '002', '003', '004', '005', '006', '007', '008'];
        return view('admin.keluarga.create', compact('rts'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Keluarga  $keluarga
     * @return \Illuminate\View\View
     */
    public function show(Keluarga $keluarga)
    {
        $keluarga->load('user', 'warga'); // Muat relasi user dan warga
        return view('admin.keluarga.show', compact('keluarga')); // Nanti kita buat view ini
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
            'no_kk' => 'required|string|max:255|unique:keluargas,no_kk',
            'nama_kepala_keluarga' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'rt' => 'required|in:001,002,003,004,005,006,007,008',
            'no_telepon_wa' => 'nullable|string|max:255',
            'user_option' => 'required|in:existing,new,none', // existing, new, none (tidak ada user pemilik)
            'existing_user_id' => 'nullable|required_if:user_option,existing|exists:users,id',
            'new_user_no_kk' => 'nullable|required_if:user_option,new|string|max:255|unique:users,no_kk',
            'new_user_name' => 'nullable|required_if:user_option,new|string|max:255',
            'new_user_password' => 'nullable|required_if:user_option,new|string|min:8',
        ]);

        DB::transaction(function () use ($request) {
            $user_id = null;

            if ($request->user_option == 'existing') {
                $user_id = $request->existing_user_id;
                // Pastikan user yang dipilih belum punya keluarga
                if (User::find($user_id)->keluarga()->exists()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'existing_user_id' => 'User yang dipilih sudah memiliki data keluarga lain.',
                    ]);
                }
            } elseif ($request->user_option == 'new') {
                $newUser = User::create([
                    'no_kk' => $request->new_user_no_kk,
                    'name' => $request->new_user_name,
                    'password' => Hash::make($request->new_user_password),
                    'role' => 'user', // Default user baru adalah user biasa
                ]);
                $user_id = $newUser->id;
            }

            Keluarga::create([
                'no_kk' => $request->no_kk,
                'nama_kepala_keluarga' => $request->nama_kepala_keluarga,
                'alamat' => $request->alamat,
                'rt' => $request->rt,
                'no_telepon_wa' => $request->no_telepon_wa,
                'user_id' => $user_id,
            ]);
        });

        return redirect()->route('admin.keluarga.index')
                         ->with('success', 'Data keluarga berhasil ditambahkan!');
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Keluarga  $keluarga
     * @return \Illuminate\View\View
     */
    public function edit(Keluarga $keluarga)
    {
        $rts = ['001', '002', '003', '004', '005', '006', '007', '008'];
        $users = User::orderBy('name')->get(); // Ambil semua user untuk dropdown
        return view('admin.keluarga.edit', compact('keluarga', 'rts', 'users'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Keluarga  $keluarga
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Keluarga $keluarga)
    {
        $request->validate([
            'no_kk' => ['required', 'string', 'max:255', Rule::unique('keluargas')->ignore($keluarga->id)],
            'nama_kepala_keluarga' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'rt' => 'required|in:001,002,003,004,005,006,007,008',
            'no_telepon_wa' => 'nullable|string|max:255',
            'user_id' => [
                'nullable',
                'exists:users,id',
                // Pastikan user yang dipilih tidak punya keluarga lain, kecuali keluarga ini sendiri
                Rule::unique('keluargas')->ignore($keluarga->id, 'user_id'),
            ],
        ]);

        $keluarga->update($request->all());

        return redirect()->route('admin.keluarga.index')
                         ->with('success', 'Data keluarga berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Keluarga  $keluarga
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Keluarga $keluarga)
    {
        $keluarga->delete(); // Ini akan menghapus semua warga di bawah keluarga ini (cascade delete)

        return redirect()->route('admin.keluarga.index')
                         ->with('success', 'Data keluarga berhasil dihapus!');
    }

    /**
     * Search for users to assign to a family. (AJAX endpoint)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchUser(Request $request)
    {
        $query = $request->input('query');

        // Cari user yang belum terhubung dengan keluarga manapun
        $users = User::where(function($q) use ($query) {
                    $q->where('name', 'like', '%' . $query . '%')
                      ->orWhere('no_kk', 'like', '%' . $query . '%');
                })
                ->doesntHave('keluarga') // User belum punya keluarga
                ->limit(10)
                ->get(['id', 'name', 'no_kk']);

        return response()->json($users);
    }
}
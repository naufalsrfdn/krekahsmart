<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Warga extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'nama_ayah',
        'nama_ibu',
        'pendidikan',
        'agama',
        'status_perkawinan',
        'status_hubungan_keluarga',
        'pekerjaan',
        'keluarga_id'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function keluarga()
    {
        return $this->belongsTo(Keluarga::class);
    }

    public function kelompoks()
    {
        return $this->belongsToMany(Kelompok::class, 'anggota_kelompok')
                    ->withPivot('jabatan', 'tanggal_bergabung');
    }
}
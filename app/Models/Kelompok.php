<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelompok extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kelompok',
        'jenis_kelompok',
        'deskripsi'
    ];

    public function anggota()
    {
        return $this->belongsToMany(Warga::class, 'anggota_kelompok')
                    ->withPivot('jabatan', 'tanggal_bergabung');
    }
}
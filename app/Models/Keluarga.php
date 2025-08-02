<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keluarga extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'no_kk',
        'nama_kepala_keluarga',
        'alamat',
        'rt',
        'no_telepon_wa',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function warga()
    {
        return $this->hasMany(Warga::class);
    }
}
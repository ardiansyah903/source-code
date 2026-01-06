<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    // 🔥 IZINKAN FIELD YANG DI-INSERT
    protected $fillable = [
        'nama',
        'email',   // hapus jika kolom ini tidak ada
        'alamat'   // hapus jika kolom ini tidak ada
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // Jika nama tabel di database bukan 'menus', kamu bisa tentukan seperti ini:
    // protected $table = 'nama_tabel';

    // Jika ingin menentukan kolom yang bisa diisi:
    // protected $fillable = ['nama', 'harga', 'kategori'];
}

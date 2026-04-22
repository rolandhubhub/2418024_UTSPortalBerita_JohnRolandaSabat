<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class berita extends Model
{
    use HasFactory;

    // Sebutkan nama tabel jika tidak menggunakan standar jamak bahasa inggris (beritas)
    // protected $table = 'beritas'; 

    // Kolom apa saja yang boleh diisi oleh admin
    protected $fillable = [
        'judul',
        'kategori',
        'image',
        'isi_berita',
    ];
}


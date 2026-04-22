<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\berita; 
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Menampilkan halaman kategori dengan daftar data.
     */
    
    public function category_index() {
        $data_kategori = Category::all(); 
        return view('categories', compact('data_kategori')); 
    }

    /**
     * Fungsi untuk simpan kategori baru.
     */
    public function category_store(Request $request)
    {
        // Validasi input form (HTML form masih pakai name="kategori")
        $request->validate([
            'kategori' => 'required'
        ]);

        // Simpan ke database sesuai nama kolom di HeidiSQL
        Category::create([
            'namakategori' => $request->kategori, // Sesuaikan dengan kolom namakategori
            'Slug' => Str::slug($request->kategori)
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Fungsi untuk memperbarui data kategori.
     */
    public function category_update(Request $request, $id)
    {
        $request->validate([
            'kategori' => 'required'
        ]);

        $kategori = Category::findOrFail($id);
        $kategori->update([
            'namakategori' => $request->kategori, // Sesuaikan dengan kolom namakategori
            'Slug' => Str::slug($request->kategori)
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Fungsi untuk menghapus kategori.
     */
    public function category_delete($id)
    {
        $kategori = Category::findOrFail($id);
        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}
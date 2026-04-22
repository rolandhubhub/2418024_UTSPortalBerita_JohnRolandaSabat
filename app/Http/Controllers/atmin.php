<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\berita; // Panggil model berita
use App\Models\Category; // Panggil model Category

class atmin extends Controller
{
    /**
     * Menampilkan halaman tabel.
     */
   public function index()
    {
        $data_berita = berita::all();
        
        // Panggil data kategori dari database
        $data_kategori = \App\Models\Category::all(); 

        // Kirim dua variabel tersebut ke view welcome
        return view('welcome', compact('data_berita', 'data_kategori'));
    }

    public function landing()
{
    $data_berita = berita::all(); // Mengambil data berita untuk ditampilkan di depan
    return view('home', compact('data_berita')); 
}

    /**
     * Menampilkan halaman form.
     */
    public function create()
    {
        // Ambil semua data kategori dari database
    $data_kategori = \App\Models\Category::all(); 

    // Pastikan variabel 'data_kategori' ini dikirim ke view
    return view('create', compact('data_kategori'));
    }

    /**
     * Update data berita.
     */
    public function update(Request $request, $id)
    {
        $berita = berita::find($id);

    // Ambil data lama
    $dataToUpdate = [
        'judul' => $request->judul,
        'kategori' => $request->kategori,
        'isi_berita' => $request->isi_berita,
    ];

    // Jika ada gambar baru diupload
    if ($request->hasFile('image')) {
        // Hapus gambar lama (opsional tapi disarankan)
        if ($berita->image) {
            unlink(public_path('images/'.$berita->image));
        }

        // Upload gambar baru
        $imageName = time().'.'.$request->image->extension();  
        $request->image->move(public_path('images'), $imageName);
        
        // Tambahkan nama gambar baru ke data yang akan diupdate
        $dataToUpdate['image'] = $imageName;
    }

    $berita->update($dataToUpdate);

    return redirect('/welcome')->with('success', 'Data berita berhasil diupdate!');
}

    /**
     * Hapus data berita.
     */
    public function destroy($id)
    {
        $berita = berita::find($id);
        $berita->delete();

    // Kembalikan ke halaman dashboard dengan pesan sukses
    return redirect('/welcome')->with('success', 'Data berita berhasil dihapus permanen!');
}

public function store(Request $request)
{
    // 1. Validasi
    $request->validate([
        'judul' => 'required',
        'kategori' => 'required',
        'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        'isi_berita' => 'required',
    ]);

    // 2. Olah Gambar
    $imageName = time().'.'.$request->image->extension();  
    $request->image->move(public_path('images'), $imageName);

    // 3. Simpan ke Database
    berita::create([
        'judul' => $request->judul,
        'kategori' => $request->kategori,
        'image' => $imageName,
        'isi_berita' => $request->isi_berita,
    ]);

        return redirect('/welcome')->with('success', 'Berita berhasil ditambah!');
    }



}

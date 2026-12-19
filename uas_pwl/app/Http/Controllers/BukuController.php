<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // READ: daftar buku + nama kategori (JOIN)
    public function index()
    {
        $title = 'Data Buku';
        $slug = 'buku';
        $dataBuku = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->get();

        return view('buku.index', compact('title', 'slug', 'dataBuku'));
    }

    // Form tambah
    public function create()
    {
        $title = 'Tambah Data Buku';
        $slug = 'buku';
        $dataKategori = Kategori::all();

        return view('buku.create', compact('title', 'slug', 'dataKategori'));
    }

    // CREATE: simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'kd_buku' => 'required|max:5|unique:buku,kd_buku',
            'judul_buku' => 'required|max:200',
            'tahun_terbit' => 'required|digits:4',
            'kd_kategori' => 'required|exists:kategori,kd_kategori',
        ]);

        Buku::insert([
            'kd_buku' => $request->kd_buku,
            'judul_buku' => $request->judul_buku,
            'tahun_terbit' => $request->tahun_terbit,
            'kd_kategori' => $request->kd_kategori,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/buku')->with('success', 'Data buku berhasil ditambahkan.');
    }

    // Form edit (menampilkan nilai lama)
    public function edit($id)
    {
        $title = 'Perbarui Data Buku';
        $slug = 'buku';
        $dataBuku = Buku::findOrFail($id);
        $dataKategori = Kategori::all();

        return view('buku.update', compact('title', 'slug', 'dataBuku', 'dataKategori'));
    }

    // UPDATE: simpan perubahan
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_buku' => 'required|max:200',
            'tahun_terbit' => 'required|digits:4',
            'kd_kategori' => 'required|exists:kategori,kd_kategori',
        ]);

        Buku::where('kd_buku', $id)->update([
            'judul_buku' => $request->judul_buku,
            'tahun_terbit' => $request->tahun_terbit,
            'kd_kategori' => $request->kd_kategori,
            'updated_at' => now(),
        ]);

        return redirect('/buku')->with('success', 'Data buku berhasil diperbarui.');
    }

    // DELETE
    public function destroy($id)
    {
        Buku::findOrFail($id)->delete();

        return redirect('/buku')->with('success', 'Data buku berhasil dihapus.');
    }
}

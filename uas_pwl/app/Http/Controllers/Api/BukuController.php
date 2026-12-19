<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class BukuController extends Controller
{
    // GET /api/buku : tampil semua data
    public function index()
    {
        $buku = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
                    ->select('buku.*', 'kategori.nama_kategori')
                    ->orderBy('buku.created_at', 'DESC')
                    ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data Buku',
            'data'    => $buku,
        ], Response::HTTP_OK);
    }

    // POST /api/buku : tambah data
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kd_buku'      => ['required', 'max:5', 'unique:buku,kd_buku'],
            'judul_buku'   => ['required', 'max:200'],
            'tahun_terbit' => ['required', 'digits:4'],
            'kd_kategori'  => ['required', 'exists:kategori,kd_kategori'],
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $buku = Buku::create($request->only('kd_buku', 'judul_buku', 'tahun_terbit', 'kd_kategori'));

            return response()->json([
                'success' => true,
                'message' => 'Berhasil disimpan',
                'data'    => $buku,
            ], Response::HTTP_CREATED);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal ' . $e->errorInfo[2],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // PUT /api/buku/update/{id} : ubah data
    public function update(Request $request, $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'success' => false,
                'message' => 'Data buku tidak ditemukan.',
            ], Response::HTTP_NOT_FOUND);
        }

        $validator = Validator::make($request->all(), [
            'judul_buku'   => ['sometimes', 'required', 'max:200'],
            'tahun_terbit' => ['sometimes', 'required', 'digits:4'],
            'kd_kategori'  => ['sometimes', 'required', 'exists:kategori,kd_kategori'],
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $buku->update($request->only('judul_buku', 'tahun_terbit', 'kd_kategori'));

        return response()->json([
            'success' => true,
            'message' => 'Data buku telah diubah.',
            'data'    => $buku->fresh(),
        ], Response::HTTP_OK);
    }

    // DELETE /api/buku/destroy/{id} : hapus data
    public function destroy($id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'success' => false,
                'message' => 'Data buku tidak ditemukan.',
            ], Response::HTTP_NOT_FOUND);
        }

        $buku->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil dihapus.',
        ], Response::HTTP_OK);
    }
}

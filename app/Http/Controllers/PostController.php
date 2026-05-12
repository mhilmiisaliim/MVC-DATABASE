<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    // menampilkan semua data
    public function index()
    {
        return "Ini halaman index post";
    }

    // form tambah data
    public function create()
    {
        return "Form tambah post";
    }

    // simpan data
    public function store(Request $request)
    {
        return "Data berhasil disimpan";
    }

    // tampil detail data
    public function show($id)
    {
        return "Menampilkan post dengan ID: " . $id;
    }

    // form edit data
    public function edit($id)
    {
        return "Form edit post ID: " . $id;
    }

    // update data
    public function update(Request $request, $id)
    {
        return "Post ID " . $id . " berhasil diupdate";
    }

    // hapus data
    public function destroy($id)
    {
        return "Post ID " . $id . " berhasil dihapus";
    }
}
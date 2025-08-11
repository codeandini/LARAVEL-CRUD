<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function show($id)
    {
        // Contoh data dummy, bisa diganti dengan model nanti
        $posts = [
            1 => ['judul' => 'Post Pertama', 'konten' => 'Ini adalah isi dari post pertama.'],
            2 => ['judul' => 'Post Kedua', 'konten' => 'Ini adalah isi dari post kedua.'],
        ];

        // Cek apakah ID-nya ada
        if (!isset($posts[$id])) {
            abort(404, 'Post tidak ditemukan');
        }

        // Kirim ke view
        return view('posts.show', ['post' => $posts[$id]]);
    }
}

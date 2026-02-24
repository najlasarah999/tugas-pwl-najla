<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $data_buku = ["Laskar Pelangi", "Bumi Manusia", "Filosofi Kopi", "Negeri 5 Menara"];
        return view('perpus_index', compact('data_buku'));
    }

    public function show($id)
    {
        // Menentukan deskripsi berdasarkan ID (101, 102, dst)
        $deskripsi = [
            101 => "Kisah perjuangan 10 anak di Belitung untuk mendapatkan pendidikan yang layak.",
            102 => "Kisah cinta antara Minke dan Annelies di tengah pergolakan sosial masa kolonial.",
            103 => "Kumpulan cerita pendek yang mendalam tentang pencarian jiwa melalui aroma kopi.",
            104 => "Kisah enam santri dari berbagai daerah yang bermimpi menaklukkan dunia."
        ];

        $judul = [
            101 => "Laskar Pelangi",
            102 => "Bumi Manusia",
            103 => "Filosofi Kopi",
            104 => "Negeri 5 Menara"
        ];

        // Cek apakah ID ada dalam daftar
        if (array_key_exists($id, $deskripsi)) {
            return "<h1>Detail Buku: " . $judul[$id] . "</h1>" .
                   "<p><b>Kode Buku:</b> " . $id . "</p>" .
                   "<p><b>Deskripsi:</b> " . $deskripsi[$id] . "</p>" .
                   "<hr><a href='/koleksi'> Kembali ke Daftar</a>";
        }

        return "Maaf, deskripsi buku dengan kode $id tidak ditemukan. <a href='/koleksi'>Kembali</a>";
    }
}
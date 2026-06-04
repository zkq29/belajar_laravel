<?php

use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', function () {
    $fitur = [
        ['icon' => '🚀', 'judul' => 'MVC Architecture', 'desc' => 'Struktur kode rapi dan terorganisir'],
        ['icon' => '🗄️', 'judul' => 'Eloquent ORM', 'desc' => 'Akses database elegan'],
        ['icon' => '🎨', 'judul' => 'Blade Template', 'desc' => 'Template engine fleksibel'],
        ['icon' => '🔐', 'judul' => 'Security', 'desc' => 'Fitur keamanan bawaan'],
        ['icon' => '⚡', 'judul' => 'Artisan CLI', 'desc' => 'Command line tool produktif'],
        ['icon' => '📦', 'judul' => 'Package Ecosystem', 'desc' => 'Ribuan paket Composer'],
    ];

    return view('pages.home', compact('fitur'));
})->name('home');

// Tentang
Route::get('/tentang', function () {
    $tim = [
        ['nama' => 'Dina Budhi Utami, M.T.', 'peran' => 'Dosen Pengampu', 'foto' => null],
        ['nama' => 'Firayza', 'peran' => 'Asisten Lab', 'foto' => null],
        ['nama' => 'Fahmy', 'peran' => 'Asisten Lab', 'foto' => null],
    ];

    return view('pages.tentang', compact('tim'));
})->name('tentang');

// Kontak
Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');

// Portofolio
Route::get('/portofolio', function () {
    $projects = [
        ['judul'=>'Website Sekolah','gambar'=>'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=900&q=80','kategori'=>'Web Design','deskripsi'=>'Website modern responsif untuk sekolah'],
        ['judul'=>'Aplikasi Kasir UMKM','gambar'=>'https://images.unsplash.com/photo-1556740749-887f6717d7e4?auto=format&fit=crop&w=900&q=80','kategori'=>'Laravel App','deskripsi'=>'Sistem kasir untuk transaksi dan laporan harian'],
        ['judul'=>'Landing Page Produk Digital','gambar'=>'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=80','kategori'=>'UI/UX','deskripsi'=>'Landing page promosi produk dengan desain bersih'],
        ['judul'=>'Dashboard Admin Akademik','gambar'=>'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80','kategori'=>'Dashboard','deskripsi'=>'Dashboard admin untuk data mahasiswa dan jadwal'],
    ];

    return view('pages.portofolio', compact('projects'));
})->name('portofolio');

// Blog
Route::get('/blog', function () {
    $artikels = [
        ['judul'=>'5 Alasan Laravel Cocok untuk Pemula','kategori'=>'Laravel','tanggal'=>'12 Mei 2026','penulis'=>'Admin','isi'=>'Laravel memiliki struktur folder rapi dan dokumentasi lengkap, cocok untuk pemula.'],
        ['judul'=>'Tips Membuat Tampilan Website Lebih Menarik','kategori'=>'Web Design','tanggal'=>'15 Mei 2026','penulis'=>'Admin','isi'=>'Gunakan kombinasi warna, spasi cukup, tipografi nyaman dibaca, layout bersih.'],
        ['judul'=>'Mengenal Blade Template di Laravel','kategori'=>'Blade','tanggal'=>'18 Mei 2026','penulis'=>'Admin','isi'=>'Blade memudahkan pembuatan tampilan dinamis dengan sintaks sederhana.'],
        ['judul'=>'Navbar Responsive dengan Bootstrap','kategori'=>'Bootstrap','tanggal'=>'20 Mei 2026','penulis'=>'Admin','isi'=>'Navbar responsive membantu website tetap nyaman di desktop maupun mobile.'],
    ];

    return view('pages.blog', compact('artikels'));
})->name('blog');

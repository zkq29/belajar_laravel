# 🔴 Belajar Laravel – Multi-Halaman & Dark Mode

![Laravel](https://img.shields.io/badge/Laravel-13-red?style=for-the-badge&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2-blue?style=for-the-badge&logo=php)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-purple?style=for-the-badge&logo=bootstrap)
![License](https://img.shields.io/badge/License-MIT-lightgrey?style=for-the-badge)

---

## 📌 Deskripsi

Website latihan berbasis **Laravel 13** dengan:

- Multi-halaman: Beranda, Tentang, Portofolio, Blog, Kontak
- Blade Component reusable: Alert, Card, Badge, Button, Breadcrumb
- Dark mode toggle yang menyimpan preferensi di `localStorage`
- Responsive menggunakan Bootstrap 5
- Smooth transition saat berpindah mode

Website ini dirancang sebagai latihan praktikum dan dasar pengembangan aplikasi Laravel yang lebih kompleks.

---

## 🌐 Demo Halaman

> Placeholder screenshot (ganti dengan screenshot asli saat ada)

### Beranda – Light Mode

![Beranda Light](https://via.placeholder.com/800x400?text=Beranda+Light+Mode)

### Beranda – Dark Mode

![Beranda Dark](https://via.placeholder.com/800x400?text=Beranda+Dark+Mode)

### Portofolio

![Portofolio](https://via.placeholder.com/800x400?text=Portofolio)

### Blog

![Blog](https://via.placeholder.com/800x400?text=Blog)

---

## 🚀 Halaman & Link Shortcut

- [Beranda](http://localhost:8000/)
- [Tentang](http://localhost:8000/tentang)
- [Portofolio](http://localhost:8000/portofolio)
- [Blog](http://localhost:8000/blog)
- [Kontak](http://localhost:8000/kontak)

---

## ⚙️ Struktur Project

```text
resources/views/
├── layouts/app.blade.php        # Layout utama + dark mode toggle
├── pages/
│   ├── home.blade.php
│   ├── tentang.blade.php
│   ├── portofolio.blade.php
│   ├── blog.blade.php
│   └── kontak.blade.php
└── components/
    ├── alert.blade.php
    ├── card.blade.php
    ├── badge.blade.php
    ├── button.blade.php
    └── breadcrumb.blade.php

🛠 Cara Menjalankan Project
Install dependencies:
composer install
npm install

Salin file environment dan generate key:
cp .env.example .env
php artisan key:generate

Jalankan server Laravel:
php artisan serve
npm run dev

Akses project di browser:
http://localhost:8000
💡 Blade Component
Alert

<x-alert type="success">
    Data berhasil disimpan!
</x-alert>
Card

<x-card title="Judul Card">
    Isi card...
    <x-slot:footer>
        <x-button variant="outline-primary">Detail</x-button>
    </x-slot:footer>
</x-card>
Badge

<x-badge color="primary">Laravel</x-badge>
Button
<x-button variant="secondary">Batal</x-button>
Breadcrumb

<x-breadcrumb :items="[
    ['label'=>'Beranda','url'=>route('home')],
    ['label'=>'Blog']
]" />

🌙 Dark Mode Toggle
Tombol toggle di navbar
Tema tersimpan di localStorage
Semua halaman otomatis mengikuti mode yang dipilih
Smooth transition dengan CSS

📌 Catatan
Data portofolio dan blog masih dummy
Form kontak hanya tampilan (belum berfungsi)
Belum ada autentikasi dan database integration
```

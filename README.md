# Belajar Laravel 13 - Modul Praktikum

Website pembelajaran Laravel 13 yang menerapkan konsep Routing, Blade Template Engine, Blade Component, Bootstrap, dan Dark Mode.

---

## 🎯 Fitur Utama

✅ Website Multi Halaman

- Beranda
- Tentang
- Portofolio
- Blog
- Kontak

✅ Blade Components Reusable

- Alert Component
- Card Component
- Badge Component
- Button Component
- Breadcrumb Component

✅ Bootstrap 5 Styling

✅ Responsive Design

✅ Vite Build Tool

✅ Dark Mode Toggle

✅ Latihan Blade Laravel

✅ Profil Mahasiswa Dinamis

---

## 🌙 Dark Mode Feature

Website mendukung Dark Mode yang dapat diaktifkan melalui tombol pada navbar.

### Fitur Dark Mode

- Toggle Theme (🌙 / ☀️)
- Penyimpanan preferensi menggunakan Local Storage
- Responsive terhadap System Theme
- Smooth Transition Effect
- Rotation Animation pada Icon

---

## 📂 Halaman Website

### 🏠 Beranda

Menampilkan informasi fitur utama Laravel:

- MVC Architecture
- Eloquent ORM
- Blade Template
- Security
- Artisan CLI
- Package Ecosystem

---

### 👨‍🏫 Tentang

Menampilkan informasi tim pengajar:

- Dina Budhi Utami, M.T.
- Firayza
- Fahmy

---

### 💼 Portofolio

Menampilkan beberapa project:

- Website Sekolah
- Aplikasi Kasir UMKM
- Landing Page Produk Digital
- Dashboard Admin Akademik

---

### 📝 Blog

Artikel yang tersedia:

- 5 Alasan Laravel Cocok untuk Pemula
- Tips Membuat Tampilan Website Lebih Menarik
- Mengenal Blade Template di Laravel
- Navbar Responsive dengan Bootstrap

---

### 📞 Kontak

Halaman informasi kontak dan komunikasi.

---

## 📦 Blade Components

Project ini menggunakan beberapa Blade Component reusable.

### Alert Component

Lokasi:

```text
resources/views/components/alert.blade.php
```

Fungsi:

- Success Alert
- Danger Alert
- Warning Alert
- Info Alert

Contoh:

```blade
<x-alert type="success" message="Operasi berhasil!" />
```

---

### Card Component

Lokasi:

```text
resources/views/components/card.blade.php
```

Contoh:

```blade
<x-card title="Judul Card">
    Konten Card
</x-card>
```

---

### Badge Component

Lokasi:

```text
resources/views/components/badge.blade.php
```

Contoh:

```blade
<x-badge color="success">
    Aktif
</x-badge>
```

---

### Button Component

Lokasi:

```text
resources/views/components/button.blade.php
```

Contoh:

```blade
<x-button
    variant="primary"
    text="Simpan"
/>
```

---

### Breadcrumb Component

Lokasi:

```text
resources/views/components/breadcrumb.blade.php
```

Contoh:

```blade
<x-breadcrumb :items="$breadcrumbs" />
```

---

## 📚 Latihan Blade

File:

```text
resources/views/blade-latihan.blade.php
```

Materi yang dipelajari:

### Menampilkan Data

```blade
{{ $nama }}
```

### Fungsi PHP di Blade

```blade
{{ strtoupper($nama) }}
```

### Percabangan

```blade
@if()
@elseif()
@else()
@endif
```

### Switch

```blade
@switch()
@case()
@default()
@endswitch
```

### Perulangan

```blade
@foreach()
@endforeach
```

---

## 🎓 Profil Mahasiswa

File:

```text
resources/views/profil-mahasiswa.blade.php
```

Menampilkan data:

- Nama
- NIM
- Jurusan
- Semester
- IPK

menggunakan data yang dikirim dari Route Laravel.

---

## 📁 Struktur Project

```text
app/
└── View/
    └── Components/
        └── Alert.php

resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── components/
    │   ├── alert.blade.php
    │   ├── badge.blade.php
    │   ├── breadcrumb.blade.php
    │   ├── button.blade.php
    │   └── card.blade.php
    ├── pages/
    │   ├── home.blade.php
    │   ├── tentang.blade.php
    │   ├── portofolio.blade.php
    │   ├── blog.blade.php
    │   └── kontak.blade.php
    ├── blade-latihan.blade.php
    └── profil-mahasiswa.blade.php

routes/
└── web.php
```

---

## 🚀 Instalasi

Install dependency:

```bash
composer install
npm install
```

Generate key:

```bash
php artisan key:generate
```

Jalankan server:

```bash
php artisan serve
```

Build asset:

```bash
npm run build
```

atau

```bash
npm run dev
```

---

## 🛠 Teknologi yang Digunakan

- PHP 8+
- Laravel 13
- Blade Template Engine
- Bootstrap 5
- Vite
- JavaScript
- HTML5
- CSS3

---

## 👨‍💻 Pengembang

Zakqi Ramadhan

Program Studi Teknik Informatika

---

## 📄 Lisensi

Project ini dibuat untuk keperluan pembelajaran dan praktikum Laravel.

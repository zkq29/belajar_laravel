@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="hero-box">
        <h1 class="display-5 hero-title">Selamat Datang di Belajar Laravel</h1>
        <p class="hero-subtitle">
            Website sederhana multi-halaman menggunakan Laravel & Blade Template.
        </p>
    </div>

    <div class="row g-4">
        @foreach($fitur as $item)
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">{{ $item['icon'] }}</div>
                    <h5 class="fw-bold">{{ $item['judul'] }}</h5>
                    <p class="mb-0">{{ $item['desc'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endsection

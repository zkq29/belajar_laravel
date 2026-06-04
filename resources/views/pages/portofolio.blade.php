@extends('layouts.app')
@section('title','Portofolio')

@section('content')
<div class="text-center mb-5">
    <h1 class="fw-bold">Portofolio Kami</h1>
    <p class="text-muted">Proyek latihan web dan aplikasi berbasis Laravel.</p>
</div>

<div class="row g-4">
    @foreach($projects as $project)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border feature-card">
                <img src="{{ $project['gambar'] }}" class="card-img-top" alt="{{ $project['judul'] }}" style="height:220px;object-fit:cover;">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-primary mb-2">{{ $project['kategori'] }}</span>
                    <h5 class="card-title fw-bold">{{ $project['judul'] }}</h5>
                    <p class="card-text text-body">{{ $project['deskripsi'] }}</p>
                    <div class="mt-auto">
                        <a href="#" class="btn btn-outline-dark btn-sm">Lihat Detail</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

@extends('layouts.app')
@section('title','Blog')

@section('content')
<div class="text-center mb-5">
    <h1 class="fw-bold">Blog & Artikel</h1>
    <p class="text-muted">Artikel seputar Laravel, Web Design, dan UI/UX.</p>
</div>

<div class="row g-4">
    @foreach ($artikels as $artikel)
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border feature-card">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-success mb-2">{{ $artikel['kategori'] }}</span>
                    <h4 class="card-title fw-bold">{{ $artikel['judul'] }}</h4>
                    <p class="text-muted mb-2"><small>Ditulis oleh {{ $artikel['penulis'] }} • {{ $artikel['tanggal'] }}</small></p>
                    <p class="card-text text-body">{{ $artikel['isi'] }}</p>
                    <div class="mt-auto">
                        <a href="#" class="btn btn-outline-primary btn-sm">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

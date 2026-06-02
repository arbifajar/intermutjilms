@extends('index')
@section('title', 'Avatar Manager')

@section('css')
<style>
    /* CSS Kustom untuk Efek Hover Gambar */
    .avatar-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .avatar-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    
    .avatar-image-wrapper {
        position: relative;
        height: 200px; /* Tinggi area gambar fix */
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa; /* bg-light */
    }

    .img-idle, .img-talking {
        max-height: 180px;
        width: auto;
        transition: opacity 0.3s ease-in-out;
    }

    /* Logic ganti gambar saat hover */
    .img-talking {
        position: absolute;
        opacity: 0; /* Sembunyikan gambar bicara secara default */
    }

    .avatar-card:hover .img-idle {
        opacity: 0;
    }
    
    .avatar-card:hover .img-talking {
        opacity: 1;
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-0">Avatar Collection</h1>
            <p class="text-muted small mb-0">Manage AI personas and animations</p>
        </div>
        <a href="{{ route('avatar.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i>Add New Avatar
        </a>
    </div>

    {{-- Alert Notification --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Grid Layout Bootstrap --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        @foreach($avatars as $avatar)
        <div class="col">
            <div class="card h-100 shadow-sm border-0 avatar-card">
                
                {{-- Bagian Gambar dengan Badge Gender --}}
                <div class="avatar-image-wrapper border-bottom">
                    {{-- Badge Gender (Pojok Kanan Atas) --}}
                    @if($avatar->gender == 'male')
                        <span class="badge bg-primary-subtle text-primary position-absolute top-0 end-0 m-2">
                            <i class="fa fa-mars me-1"></i>Male
                        </span>
                    @else
                        <span class="badge bg-danger-subtle text-danger position-absolute top-0 end-0 m-2">
                            <i class="fa fa-venus me-1"></i>Female
                        </span>
                    @endif

                    {{-- Gambar Idle (Tampil Awal) --}}
                    <img src="{{ asset('storage/' . $avatar->path_idle) }}" class="img-idle" alt="{{ $avatar->name }} Idle">
                    
                    {{-- Gambar Talking (Tampil saat Hover) --}}
                    <img src="{{ asset('storage/' . $avatar->path_talking) }}" class="img-talking" alt="{{ $avatar->name }} Talking">
                </div>

                {{-- Card Body --}}
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-dark mb-1">{{ $avatar->name }}</h5>
                    <p class="card-text text-muted small text-truncate mb-3" title="{{ $avatar->description }}">
                        {{ $avatar->description ?? 'No description provided.' }}
                    </p>
                    
                    <div class="mt-auto d-flex justify-content-between align-items-center border-top pt-3">
                        {{-- Tombol Edit --}}
                        <a href="{{ route('avatar.edit', $avatar->id) }}" class="text-decoration-none fw-semibold text-primary">
                            <i class="fa fa-pen-to-square me-1"></i>Edit
                        </a>

                        {{-- Tombol Delete --}}
                        <form action="{{ route('avatar.destroy', $avatar->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this avatar? This might affect existing scenarios.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link text-danger p-0 text-decoration-none fw-semibold" style="font-size: 0.9rem;">
                                <i class="fa fa-trash-can me-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $avatars->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
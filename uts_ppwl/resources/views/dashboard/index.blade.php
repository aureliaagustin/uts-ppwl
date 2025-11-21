@extends('layouts.app')

@section('title', 'Dashboard UTS PPWL')

@section('content')
<div class="mb-4">
    <h3 class="fw-semibold mb-1">Selamat datang, {{ auth()->user()->name }} 👋</h3>
    <p class="text-muted mb-0">
        Ini adalah halaman Dashboard UTS Pemrograman Web Lanjut. 
        Gunakan menu di samping untuk mengelola <strong>Kategori</strong> dan <strong>Produk</strong>.
    </p>
</div>

{{-- STATISTIC CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Kategori</p>
                        <h3 class="mb-0">
                            {{ \App\Models\Category::count() }}
                        </h3>
                    </div>
                    <span class="badge bg-primary rounded-pill px-3 py-2">
                        Category
                    </span>
                </div>
                <a href="{{ route('categories.index') }}" class="small mt-3 d-inline-block text-decoration-none">
                    Lihat semua kategori →
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Produk</p>
                        <h3 class="mb-0">
                            {{ \App\Models\Product::count() }}
                        </h3>
                    </div>
                    <span class="badge bg-success rounded-pill px-3 py-2">
                        Product
                    </span>
                </div>
                <a href="{{ route('products.index') }}" class="small mt-3 d-inline-block text-decoration-none">
                    Lihat semua produk →
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Informasi Akun</p>
                <h5 class="mb-1">{{ auth()->user()->name }}</h5>
                <p class="mb-0 text-muted">{{ auth()->user()->email }}</p>
                <span class="badge bg-secondary mt-3">Mahasiswa UTS PPWL</span>
            </div>
        </div>
    </div>
</div>

{{-- RECENT DATA --}}
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Kategori Terbaru</h6>
                <a href="{{ route('categories.index') }}" class="small text-decoration-none">
                    Kelola kategori
                </a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @php
                        $latestCategories = \App\Models\Category::latest()->take(5)->get();
                    @endphp

                    @forelse($latestCategories as $cat)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $cat->nama }}</span>
                            <span class="text-muted small">
                                {{ $cat->created_at->format('d M Y') }}
                            </span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted small">
                            Belum ada data kategori.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Produk Terbaru</h6>
                <a href="{{ route('products.index') }}" class="small text-decoration-none">
                    Kelola produk
                </a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @php
                        $latestProducts = \App\Models\Product::with('category')->latest()->take(5)->get();
                    @endphp

                    @forelse($latestProducts as $prod)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>{{ $prod->nama_produk }}</strong>
                                    <div class="small text-muted">
                                        Kategori: {{ $prod->category->nama ?? '-' }}
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="small text-muted">Harga</div>
                                    <strong>Rp {{ number_format($prod->harga, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-muted small">
                            Belum ada data produk.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

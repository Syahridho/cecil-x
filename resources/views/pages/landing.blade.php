@extends('layout.main')

@section('content')
    <main id="main" class="main main-landing">
        <!-- Hero Section - Original Design -->
        <div class="position-relative overflow-hidden p-5 p-md-5 text-white bg-light bimage" 
             style="background-image:url({{ asset('img/lading2.jpg') }}); 
                    background-repeat: no-repeat; 
                    position:relative;
                    background-size:cover;">
            <div class="p-lg-3 my-5 judul">
                <h1 class="display-5 fw-bold">Lelang</h1>
                <blockquote class="blockquote">
                    <p class="lead fw-normal mt-3">Situs Lelang Waktu Nyata untuk Semua Orang.</p>
                </blockquote>
                <a class="btn btn-sm text-white" href="{{ url('/gallery') }}" style="background-color: #1e293b ;border-radius: 20px">Mulai Lelang</a>
                <figure class="text-end">
                    <blockquote class="blockquote">
                        <p>Semua bisa bergabung.</p>
                    </blockquote>
                    <figcaption class="blockquote-footer">
                        <cite title="Source Title" style="color:#ffffff">Lelang, Cesil </cite>
                    </figcaption>
                </figure>
            </div>
            <div class="product-device shadow-sm d-none d-md-block"></div>
            <div class="product-device product-device-2 shadow-sm d-none d-md-block"></div>
        </div>

        <!-- Featured Products Section -->
        <div class="py-4 bg-light">
            <div class="container">
                <!-- Section Header -->
                <div class="text-center mb-4">
                    <h2 class="fw-bold mb-2 mt-5" style="color: #1e293b; font-size: 1.75rem;">
                        Produk Unggulan
                    </h2>
                    <p class="text-muted" style="font-size: 0.9rem;">Temukan barang impian Anda dengan harga terbaik</p>
                </div>

                <!-- Products Grid -->
                <div class="row g-3 justify-content-center">
                    @foreach ($products as $product)
                        <div class="col-md-6 col-lg-4">
                            <div class="card border-0 shadow-sm h-100 d-flex flex-column" 
                                 style="border-radius: 12px; overflow: hidden; transition: all 0.3s ease;">
                                
                                <!-- Image Section -->
                                <div class="position-relative" style="height: 200px; overflow: hidden; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <img src="{{ url('img/barang/'.$product->foto) }}" 
                                         class="w-100 h-100 object-fit-cover" 
                                         alt="{{ $product->nama_barang }}"
                                         style="transition: transform 0.3s ease;">
                                    
                                    <!-- Badge Overlay -->
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-success px-2 py-1" style="border-radius: 8px; font-size: 0.7rem;">
                                            <i class="bi bi-fire"></i> Hot
                                        </span>
                                    </div>
                                </div>

                                <!-- Content Section -->
                                <div class="card-body p-3 d-flex flex-column flex-grow-1">
                                    <h6 class="card-title fw-bold mb-2" style="color: #1e293b; font-size: 1rem;">
                                        {{ $product->nama_barang }}
                                    </h6>
                                    
                                    <p class="card-text text-muted mb-2 flex-grow-1" style="font-size: 0.8rem; line-height: 1.5;">
                                        {{ Str::limit($product->deskripsi_barang, 60) }}
                                    </p>
                                    
                                    <!-- Price Section -->
                                    <div class="mb-2 p-2 rounded" style="background-color: #f8fafc;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <small class="text-muted d-block" style="font-size: 0.65rem;">Harga Saat Ini</small>
                                                <strong class="d-block" style="color: #059669; font-size: 0.95rem;">
                                                    Rp {{ number_format($product->penawaran_harga ?? $product->harga_awal, 0, ',', '.') }}
                                                </strong>
                                            </div>
                                            <div>
                                                @if($product->penawaran_harga)
                                                <span class="badge bg-success" style="font-size: 0.65rem;">
                                                    <i class="bi bi-arrow-up"></i> Ditawar
                                                </span>
                                                @else
                                                <span class="badge bg-info" style="font-size: 0.65rem;">
                                                    <i class="bi bi-tag"></i> Baru
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Button -->
                                    <div class="d-grid mt-auto">
                                        @if (Auth::check())
                                            <a href="{{ url('gallery/'.$product->id) }}" 
                                               class="btn btn-sm text-white" 
                                               style="background-color: #1e293b; border-radius: 8px; padding: 0.5rem; transition: all 0.3s ease; font-size: 0.85rem;">
                                                <i class="bi bi-hammer me-1"></i>Ikut Lelang
                                            </a>
                                        @else
                                            <a href="{{ url('/login') }}" 
                                               class="btn btn-sm btn-outline-dark" 
                                               style="border-radius: 8px; border-width: 1.5px; padding: 0.5rem; transition: all 0.3s ease; font-size: 0.85rem;">
                                                <i class="bi bi-box-arrow-in-right me-1"></i>Login untuk Lelang
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Empty State -->
                @if ($products->isEmpty())
                    <div class="text-center py-4">
                        <div class="mb-3">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #cbd5e1;"></i>
                        </div>
                        <h5 class="text-muted mb-2">Belum Ada Produk Lelang</h5>
                        <p class="text-muted" style="font-size: 0.9rem;">Saat ini belum ada produk lelang yang sedang dibuka. Silakan cek kembali nanti! 😊</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Features Section -->
        <div class="py-4 bg-white">
            <div class="container">
                <div class="row g-3 text-center">
                    <div class="col-md-4">
                        <div class="p-3">
                            <div class="mb-2">
                                <i class="bi bi-shield-check" style="font-size: 2.5rem; color: #667eea;"></i>
                            </div>
                            <h6 class="fw-bold mb-1">Aman & Terpercaya</h6>
                            <p class="text-muted mb-0" style="font-size: 0.8rem;">Sistem keamanan terjamin untuk setiap transaksi lelang</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <div class="mb-2">
                                <i class="bi bi-lightning-charge" style="font-size: 2.5rem; color: #764ba2;"></i>
                            </div>
                            <h6 class="fw-bold mb-1">Real-time Bidding</h6>
                            <p class="text-muted mb-0" style="font-size: 0.8rem;">Penawaran langsung dengan update harga secara real-time</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <div class="mb-2">
                                <i class="bi bi-people" style="font-size: 2.5rem; color: #667eea;"></i>
                            </div>
                            <h6 class="fw-bold mb-1">Untuk Semua</h6>
                            <p class="text-muted mb-0" style="font-size: 0.8rem;">Platform terbuka untuk siapa saja yang ingin berpartisipasi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <style>
        /* Card Hover Effects */
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12) !important;
        }

        .card:hover img {
            transform: scale(1.05);
        }

        /* Button Hover */
        .card .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(30, 41, 59, 0.25);
        }

        .btn-outline-dark:hover {
            background-color: #1e293b !important;
            color: white !important;
            border-color: #1e293b !important;
        }

        /* Smooth Transitions */
        .card, .btn, img {
            transition: all 0.3s ease;
        }

        /* Container Max Width */
        .container {
            max-width: 1140px;
        }
    </style>
@endsection
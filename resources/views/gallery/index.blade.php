@extends('layout.main')
@section('content')
    <main id="main" class="main">
        <!-- Header Section with Gradient -->
        <div class="pagetitle mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-bold mb-2" style="color: #1e293b;">Gallery Lelang</h1>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Home</a></li>
                            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Lelang</a></li>
                            <li class="breadcrumb-item active">Gallery Lelang</li>
                        </ol>
                    </nav>
                </div>
                <div class="badge bg-light text-dark px-3 py-2 rounded-pill">
                    <i class="bi bi-collection"></i> {{ count($lelang) }} Item Tersedia
                </div>
            </div>
        </div>

        <section class="section">
            <div class="container">
                <div class="row g-3 justify-content-center">
                @foreach ($lelang as $item)
                    <div class="col-lg-6 col-xl-4">
                        <!-- Card dengan hover effect -->
                        <div class="card border-0 shadow-sm h-100 d-flex flex-column position-relative overflow-hidden" 
                             style="transition: all 0.3s ease; border-radius: 12px;">
                            
                            <!-- Status Badge -->
                            <div class="position-absolute top-0 end-0 m-2" style="z-index: 10;">
                                <span class="badge bg-success px-2 py-1" style="font-size: 0.75rem; border-radius: 8px;">
                                    <i class="bi bi-clock-history"></i> Aktif
                                </span>
                            </div>

                            <!-- Image Section dengan Overlay -->
                            <div class="position-relative">
                                <div class="image-wrapper" style="height: 200px; overflow: hidden; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <img src="{{ url('img/barang/'.$item->foto) }}" 
                                         class="w-100 h-100 object-fit-cover" 
                                         alt="Foto Barang"
                                         style="transition: transform 0.3s ease;">
                                </div>
                                
                                <!-- Price Tag Overlay -->
                                <div class="position-absolute bottom-0 start-0 m-2">
                                    <div class="bg-white px-2 py-1 shadow-sm" style="border-radius: 8px;">
                                        <small class="text-muted d-block" style="font-size: 0.65rem;">Harga Saat Ini</small>
                                        <strong class="text-success" style="font-size: 0.9rem;">
                                            Rp {{ number_format($item->penawaran_harga ?? $item->harga_awal, 0, ',', '.') }}
                                        </strong>
                                    </div>
                                </div>
                            </div>

                            <!-- Content Section -->
                            <div class="card-body p-3 d-flex flex-column flex-grow-1">
                                <h6 class="card-title fw-bold mb-2" style="color: #1e293b;">
                                    {{ $item->nama_barang }}
                                </h6>
                                
                                <!-- Info Grid -->
                                <div class="mb-2 flex-grow-1">
                                    <div class="d-flex align-items-center text-muted mb-1">
                                        <i class="bi bi-calendar-event me-2" style="font-size: 0.85rem;"></i>
                                        <small style="font-size: 0.8rem;">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, H:i') }}</small>
                                    </div>
                                    @if($item->penawaran_harga)
                                    <div class="d-flex align-items-center text-success">
                                        <i class="bi bi-graph-up-arrow me-2" style="font-size: 0.85rem;"></i>
                                        <small class="fw-semibold" style="font-size: 0.8rem;">Sudah ada penawaran</small>
                                    </div>
                                    @endif
                                </div>

                                <!-- Action Button -->
                                <div class="d-grid mt-auto">
                                    @if (Auth::check())
                                        <a href="{{ url('gallery/'.$item->id) }}" 
                                           class="btn btn-sm text-white" 
                                           style="background-color: #1e293b; border-radius: 8px; padding: 0.5rem; transition: all 0.3s ease;">
                                            <i class="bi bi-hammer me-1"></i>Ikut Lelang
                                        </a>
                                    @else
                                        <a href="{{ url('/login') }}" 
                                           class="btn btn-sm btn-outline-dark" 
                                           style="border-radius: 8px; border-width: 2px; padding: 0.5rem; transition: all 0.3s ease;">
                                            <i class="bi bi-box-arrow-in-right me-1"></i>Login untuk Lelang
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            </div>

            <!-- Empty State -->
            @if(count($lelang) == 0)
                <div class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 4rem; color: #cbd5e1;"></i>
                    <h5 class="text-muted mt-3">Belum ada lelang tersedia</h5>
                    <p class="text-muted">Silakan cek kembali nanti</p>
                </div>
            @endif
        </section>
    </main>

    <style>
        /* Container Styling */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Hover Effects */
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12) !important;
        }

        .card:hover .image-wrapper img {
            transform: scale(1.05);
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(30, 41, 59, 0.25);
        }

        .btn-outline-dark:hover {
            background-color: #1e293b !important;
            color: white !important;
            border-color: #1e293b !important;
        }

        /* Smooth transitions */
        .card, .btn, .image-wrapper img {
            transition: all 0.3s ease;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Breadcrumb styling */
        .breadcrumb-item + .breadcrumb-item::before {
            content: "›";
            font-size: 1.2rem;
        }

        .breadcrumb-item a {
            color: #64748b;
        }

        .breadcrumb-item a:hover {
            color: #1e293b;
        }

        /* Badge animation */
        .badge {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.8;
            }
        }
    </style>
@endsection
@extends('layout.main')

@section('content')
    <main id="main" class="main">
        <!-- Page Title -->
        <div class="pagetitle mb-4">
            <h1 class="fw-bold" style="color: #1e293b;">Profile</h1>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active">Profile</li>
                </ol>
            </nav>
        </div>

        <section class="section profile">
            <div class="row g-4">
                <!-- Profile Card -->
                <div class="col-xl-4">
                    <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
                        <!-- Header with Solid Color -->
                        <div class="position-relative" style="height: 120px; background-color: #1e293b;">
                            <div class="position-absolute bottom-0 start-50 translate-middle-x" style="margin-bottom: -50px;">
                                @if (Auth::user()->level === 'Administrator')
                                    <img src="img/avatar-admin.png" alt="Profile" class="rounded-circle border border-4 border-white shadow" style="width: 100px; height: 100px; object-fit: cover;">
                                @elseif (Auth::user()->level === 'Petugas')
                                    <img src="img/avatar-petugas.png" alt="Profile" class="rounded-circle border border-4 border-white shadow" style="width: 100px; height: 100px; object-fit: cover;">
                                @elseif (Auth::user()->level === 'Masyarakat')
                                    <img src="img/avatar-masyarakat.png" alt="Profile" class="rounded-circle border border-4 border-white shadow" style="width: 100px; height: 100px; object-fit: cover;">
                                @endif
                            </div>
                        </div>
                        
                        <div class="card-body text-center pt-5 pb-4 mt-3">
                            <h4 class="fw-bold mb-1" style="color: #1e293b;">{{ Auth::user()->nama }}</h4>
                            <span class="badge px-3 py-2" 
                                  style="background-color: #1e293b; 
                                         border-radius: 20px; 
                                         font-size: 0.8rem;
                                         color: white;">
                                {{ Auth::user()->level }}
                            </span>
                            
                            <!-- Stats -->
                            <div class="row mt-4 pt-3 border-top">
                                <div class="col-6">
                                    <div class="p-2">
                                        <h5 class="fw-bold mb-0" style="color: #1e293b;">{{ Auth::user()->id }}</h5>
                                        <small class="text-muted">User ID</small>
                                    </div>
                                </div>
                                <div class="col-6 border-start">
                                    <div class="p-2">
                                        <h5 class="fw-bold mb-0" style="color: #1e293b;">
                                            @if(Auth::user()->level === 'Masyarakat')
                                                {{ count($history ?? []) }}
                                            @else
                                                -
                                            @endif
                                        </h5>
                                        <small class="text-muted">Lelang</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Details -->
                <div class="col-xl-8">
                    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                        <div class="card-body p-4">
                            <!-- Tabs -->
                            <ul class="nav nav-pills mb-4" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" 
                                            data-bs-toggle="tab" 
                                            data-bs-target="#profile-overview"
                                            style="border-radius: 10px; padding: 0.5rem 1.25rem;">
                                        <i class="bi bi-person-circle me-2"></i>Overview
                                    </button>
                                </li>
                                @if (Auth::user()->level === 'Administrator' || Auth::user()->level === 'Petugas')
                                    <li class="nav-item ms-2" role="presentation">
                                        <button class="nav-link" 
                                                data-bs-toggle="tab" 
                                                data-bs-target="#profile-menu"
                                                style="border-radius: 10px; padding: 0.5rem 1.25rem;">
                                            <i class="bi bi-grid me-2"></i>Menu
                                        </button>
                                    </li>
                                @endif
                                @if (Auth::user()->level === 'Masyarakat')
                                    <li class="nav-item ms-2" role="presentation">
                                        <button class="nav-link" 
                                                data-bs-toggle="tab" 
                                                data-bs-target="#profile-history"
                                                style="border-radius: 10px; padding: 0.5rem 1.25rem;">
                                            <i class="bi bi-clock-history me-2"></i>Histori
                                        </button>
                                    </li>
                                    @if ($telepon === null)
                                        <li class="nav-item ms-2" role="presentation"> 
                                            <button class="nav-link" 
                                                    data-bs-toggle="tab" 
                                                    data-bs-target="#profile-telepon"
                                                    style="border-radius: 10px; padding: 0.5rem 1.25rem;">
                                                <i class="bi bi-telephone me-2"></i>Telepon
                                            </button>
                                        </li>
                                    @endif
                                @endif
                            </ul>

                            <!-- Tab Content -->
                            <div class="tab-content">
                                <!-- Overview Tab -->
                                <div class="tab-pane fade show active" id="profile-overview">
                                    <h5 class="fw-bold mb-4" style="color: #1e293b;">
                                        <i class="bi bi-info-circle me-2" style="color: #1e293b;"></i>Profile Details
                                    </h5>
                                    
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <div class="p-3 rounded" style="background-color: #f8fafc;">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <small class="text-muted d-flex align-items-center">
                                                            <i class="bi bi-hash me-2"></i>ID
                                                        </small>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <strong>{{ Auth::user()->id }}</strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12">
                                            <div class="p-3 rounded" style="background-color: #f8fafc;">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <small class="text-muted d-flex align-items-center">
                                                            <i class="bi bi-person me-2"></i>Nama Lengkap
                                                        </small>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <strong>{{ Auth::user()->nama }}</strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12">
                                            <div class="p-3 rounded" style="background-color: #f8fafc;">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <small class="text-muted d-flex align-items-center">
                                                            <i class="bi bi-at me-2"></i>Username
                                                        </small>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <strong>{{ Auth::user()->username }}</strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        @if (Auth::user()->level === 'Masyarakat')
                                            <div class="col-12">
                                                <div class="p-3 rounded" style="background-color: #f8fafc;">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <small class="text-muted d-flex align-items-center">
                                                                <i class="bi bi-telephone me-2"></i>Telepon
                                                            </small>
                                                        </div>
                                                        <div class="col-md-8">
                                                            @if ($telepon === null)
                                                                <span class="badge bg-warning text-dark">Belum ditambahkan</span>
                                                            @else
                                                                <strong>{{ $telepon->telepon }}</strong>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        
                                        <div class="col-12">
                                            <div class="p-3 rounded" style="background-color: #f8fafc;">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <small class="text-muted d-flex align-items-center">
                                                            <i class="bi bi-shield-check me-2"></i>Level
                                                        </small>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <span class="badge px-3 py-2" 
                                                              style="background-color: #1e293b; 
                                                                     border-radius: 20px;
                                                                     color: white;">
                                                            {{ Auth::user()->level }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Menu Tab -->
                                <div class="tab-pane fade" id="profile-menu">
                                    <h5 class="fw-bold mb-2" style="color: #1e293b;">Menu Anda</h5>
                                    <p class="text-muted mb-4">Pilih menu untuk mengelola Lelang</p>
                                    
                                    <div class="row g-3">
                                        @if (Auth::user()->level === 'Administrator' || Auth::user()->level === 'Petugas')
                                            <div class="col-md-6 col-lg-4">
                                                <a href="{{ url('/masyarakat') }}" class="text-decoration-none">
                                                    <div class="card border-0 h-100 shadow-sm menu-card" style="border-radius: 12px; transition: all 0.3s ease;">
                                                        <div class="card-body text-center p-4">
                                                            <div class="mb-3">
                                                                <i class="bi bi-people" style="font-size: 2.5rem; color: #1e293b;"></i>
                                                            </div>
                                                            <h6 class="fw-bold mb-2" style="color: #1e293b;">Data Masyarakat</h6>
                                                            <p class="text-muted mb-0" style="font-size: 0.85rem;">
                                                                @if (Auth::user()->level === 'Administrator')
                                                                    Kelola data masyarakat
                                                                @else
                                                                    Lihat data masyarakat
                                                                @endif
                                                            </p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            
                                            @if (Auth::user()->level === 'Administrator')
                                                <div class="col-md-6 col-lg-4">
                                                    <a href="{{ url('/petugas') }}" class="text-decoration-none">
                                                        <div class="card border-0 h-100 shadow-sm menu-card" style="border-radius: 12px; transition: all 0.3s ease;">
                                                            <div class="card-body text-center p-4">
                                                                <div class="mb-3">
                                                                    <i class="bi bi-person-badge" style="font-size: 2.5rem; color: #1e293b;"></i>
                                                                </div>
                                                                <h6 class="fw-bold mb-2" style="color: #1e293b;">Data Petugas</h6>
                                                                <p class="text-muted mb-0" style="font-size: 0.85rem;">Kelola data petugas</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            @endif
                                            
                                            <div class="col-md-6 col-lg-4">
                                                <a href="{{ url('/barang') }}" class="text-decoration-none">
                                                    <div class="card border-0 h-100 shadow-sm menu-card" style="border-radius: 12px; transition: all 0.3s ease;">
                                                        <div class="card-body text-center p-4">
                                                            <div class="mb-3">
                                                                <i class="bi bi-boxes" style="font-size: 2.5rem; color: #1e293b;"></i>
                                                            </div>
                                                            <h6 class="fw-bold mb-2" style="color: #1e293b;">Data Barang</h6>
                                                            <p class="text-muted mb-0" style="font-size: 0.85rem;">Kelola data barang</p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            
                                            @if (Auth::user()->level === 'Petugas')
                                                <div class="col-md-6 col-lg-4">
                                                    <a href="{{ url('/lelang') }}" class="text-decoration-none">
                                                        <div class="card border-0 h-100 shadow-sm menu-card" style="border-radius: 12px; transition: all 0.3s ease;">
                                                            <div class="card-body text-center p-4">
                                                                <div class="mb-3">
                                                                    <i class="bi bi-bar-chart" style="font-size: 2.5rem; color: #1e293b;"></i>
                                                                </div>
                                                                <h6 class="fw-bold mb-2" style="color: #1e293b;">Aktivasi Lelang</h6>
                                                                <p class="text-muted mb-0" style="font-size: 0.85rem;">Kelola & aktivasi lelang</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            @endif
                                            
                                            <div class="col-md-6 col-lg-4">
                                                <a href="{{ url('/laporan') }}" class="text-decoration-none">
                                                    <div class="card border-0 h-100 shadow-sm menu-card" style="border-radius: 12px; transition: all 0.3s ease;">
                                                        <div class="card-body text-center p-4">
                                                            <div class="mb-3">
                                                                <i class="bi bi-clipboard-data" style="font-size: 2.5rem; color: #1e293b;"></i>
                                                            </div>
                                                            <h6 class="fw-bold mb-2" style="color: #1e293b;">Laporan Lelang</h6>
                                                            <p class="text-muted mb-0" style="font-size: 0.85rem;">Lihat & print laporan</p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- History Tab -->
                                <div class="tab-pane fade" id="profile-history">
                                    <h5 class="fw-bold mb-2" style="color: #1e293b;">Histori Lelang</h5>
                                    <p class="text-muted mb-4">
                                        Berikut adalah history lelang Anda. 
                                        <a href="{{ url('/gallery') }}" class="text-decoration-none" style="color: #1e293b;">Ikuti lelang lainnya</a>
                                    </p>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead style="background-color: #f8fafc;">
                                                <tr>
                                                    <th scope="col" class="fw-semibold">#</th>
                                                    <th scope="col" class="fw-semibold">Nama Barang</th>
                                                    <th scope="col" class="fw-semibold">Harga Awal</th>
                                                    <th scope="col" class="fw-semibold">Harga Tertinggi</th>
                                                    <th scope="col" class="fw-semibold">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($history as $item)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td class="fw-semibold">{{ $item->nama_barang }}</td>
                                                        <td>Rp {{ number_format($item->harga_awal, 0, ',', '.') }}</td>
                                                        <td><strong style="color: #059669;">Rp {{ number_format($item->penawaran_harga, 0, ',', '.') }}</strong></td>
                                                        <td>
                                                            @if ($item->penawaran_harga === $item->harga_akhir)
                                                                <button type="button" 
                                                                        class="btn btn-sm text-white" 
                                                                        style="background-color: #1e293b; 
                                                                               border-radius: 20px; 
                                                                               padding: 0.4rem 1rem;"
                                                                        data-bs-toggle="modal" 
                                                                        data-bs-target="#modalCheckout">
                                                                    <i class="bi bi-check-circle me-1"></i>Checkout
                                                                </button>
                                                            @else
                                                                <span class="badge bg-secondary">Tidak Menang</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Checkout Modal -->
                                    <div class="modal fade" id="modalCheckout" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content" style="border-radius: 16px; border: none;">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold" style="color: #1e293b;">
                                                        <i class="bi bi-bag-check me-2" style="color: #1e293b;"></i>Checkout Lelang
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <p class="text-muted mb-3">Hubungi admin untuk melanjutkan proses checkout</p>
                                                    <div class="d-grid gap-2">
                                                        <a href="https://wa.me/+6282113821367" 
                                                           target="_blank" 
                                                           class="btn btn-lg d-flex align-items-center justify-content-center"
                                                           style="background-color: #25D366; 
                                                                  color: white; 
                                                                  border-radius: 12px; 
                                                                  padding: 0.875rem;">
                                                            <i class="bi bi-whatsapp me-2" style="font-size: 1.5rem;"></i>
                                                            <div class="text-start">
                                                                <div class="fw-bold">Admin</div>
                                                                <small style="opacity: 0.9;">+62 821 1382 1367</small>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Telepon Tab -->
                                <div class="tab-pane fade" id="profile-telepon">
                                    <h5 class="fw-bold mb-2" style="color: #1e293b;">Tambah Nomor Telepon</h5>
                                    <p class="text-muted mb-4">Masukkan nomor telepon untuk melakukan validasi akun</p>
                                    
                                    <div class="card border-0" style="background-color: #f8fafc; border-radius: 12px;">
                                        <div class="card-body p-4">
                                            <form action="{{ url('/telepon') }}" method="post">
                                                @csrf
                                                <input name="id_user" type="hidden" value="{{ Auth::user()->id }}">
                                                
                                                <div class="mb-4">
                                                    <label for="telepon" class="form-label fw-semibold">
                                                        <i class="bi bi-telephone me-2" style="color: #1e293b;"></i>Nomor Telepon
                                                    </label>
                                                    <input name="telepon" 
                                                           type="tel" 
                                                           class="form-control form-control-lg" 
                                                           id="telepon"
                                                           placeholder="Contoh: 08123456789"
                                                           style="border-radius: 12px; border: 2px solid #e2e8f0;"
                                                           required>
                                                    <small class="text-muted">Pastikan nomor yang Anda masukkan aktif</small>
                                                </div>
                                                
                                                <button type="submit" 
                                                        class="btn btn-lg w-100 text-white" 
                                                        style="background-color: #1e293b; 
                                                               border-radius: 12px; 
                                                               padding: 0.75rem;">
                                                    <i class="bi bi-check-circle me-2"></i>Submit Nomor Telepon
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <style>
        /* Nav Pills Styling */
        .nav-pills .nav-link {
            color: #64748b;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .nav-pills .nav-link:hover {
            background-color: #f1f5f9;
            color: #1e293b;
        }
        
        .nav-pills .nav-link.active {
            background-color: #1e293b;
            color: white;
        }

        /* Menu Card Hover Effect */
        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12) !important;
        }

        .menu-card i {
            transition: transform 0.3s ease;
        }

        .menu-card:hover i {
            transform: scale(1.1);
        }

        /* Table Styling */
        .table-hover tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Breadcrumb */
        .breadcrumb-item + .breadcrumb-item::before {
            content: "›";
            font-size: 1.2rem;
        }

        .breadcrumb-item a {
            color: #64748b;
            transition: color 0.3s ease;
        }

        .breadcrumb-item a:hover {
            color: #1e293b;
        }

        /* Smooth Transitions */
        .card, .btn, a {
            transition: all 0.3s ease;
        }
    </style>
@endsection
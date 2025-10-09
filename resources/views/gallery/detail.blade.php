@extends('layout.main')

@section('content')
    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Detail Lelang</h1>
            <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item">Lelang</li>
                <li class="breadcrumb-item"><a href="{{ url('/gallery') }}">Gallery Lelang</a></li>
                <li class="breadcrumb-item active">Detail Lelang</li>
            </ol>
            </nav>
        </div>
        
        @if (session('success'))
            {{-- Tambahkan notifikasi toast/alert jika Anda menggunakan library seperti SweetAlert --}}
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <section class="section profile">
            <div class="row">
                <div class="col-xl-4">
                    <div class="card">
                        <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                            <img src="{{ url('img/barang/'.$lelang->foto) }}" alt="" style="max-width: 200px; max-height: 200px">
                            <h2>{{ $lelang->nama_barang }}</h2>
                            <span class="badge bg-{{ $lelang->status === 'Dibuka' ? 'success' : 'secondary' }} mt-2">{{ $lelang->status }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8">
                    <div class="card">
                        <div class="card-body pt-3">
                            <ul class="nav nav-tabs nav-tabs-bordered">
                                <li class="nav-item"> <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Overview</button></li>
                                @if ($lelang->status === 'Dibuka' && Auth::check())
                                    <li class="nav-item"> <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-bid">Tawar</button></li>
                                @endif
                            </ul>
                            <div class="tab-content pt-2">
                                {{-- TAB OVERVIEW --}}
                                <div class="tab-pane fade show active profile-overview" id="profile-overview">
                                    <h5 class="card-title">Detail Barang</h5>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-5 label">ID Lelang</div>
                                        <div class="col-lg-8 col-md-7">{{ $lelang->id }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-5 label">Nama Barang</div>
                                        <div class="col-lg-8 col-md-7">{{ $lelang->nama_barang }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-5 label">Harga Awal</div>
                                        <div class="col-lg-8 col-md-7">Rp {{ number_format($lelang->harga_awal, 0, ',', '.') }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-5 label">Tanggal Mulai</div>
                                        <div class="col-lg-8 col-md-7">{{ \Carbon\Carbon::parse($lelang->created_at)->format('d M Y H:i') }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-5 label">Harga Saat Ini</div>
                                        <div class="col-lg-8 col-md-7 text-success fw-bold">
                                            @if ($lelang->harga_tawar_tertinggi === null)
                                                Rp {{ number_format($lelang->harga_awal, 0, ',', '.') }}
                                            @else
                                                Rp {{ number_format($lelang->harga_tawar_tertinggi, 0, ',', '.') }}
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-5 label">Deskripsi Barang</div>
                                        <div class="col-lg-8 col-md-7">{{ $lelang->deskripsi_barang }}</div>
                                    </div>
                                    
                                    {{-- TABLE RIWAYAT PENAWARAN --}}
                                    <h5 class="card-title mt-4">Riwayat Penawaran</h5>
                                    
                                    @if ($tawaran->isEmpty())
                                        <div class="alert alert-info" role="alert">
                                            Belum ada penawaran untuk lelang ini. Jadilah penawar pertama!
                                        </div>
                                    @else
                                        <table class="table table-sm table-striped">
                                            <thead>
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">Nama Penawar</th>
                                                    <th scope="col">Harga Penawaran</th>
                                                    <th scope="col">Waktu Penawaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($tawaran as $index => $bid)
                                                    <tr class="{{ $index === 0 ? 'fw-bold table-success' : '' }}">
                                                        <th scope="row">{{ $index + 1 }}</th>
                                                        <td>{{ $bid->nama }}</td>
                                                        <td>Rp {{ number_format($bid->penawaran_harga, 0, ',', '.') }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($bid->created_at)->format('d/m/Y H:i') }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                </div>

                                {{-- TAB PENAWARAN (Hanya terlihat jika status Dibuka dan user login) --}}
                                <div class="tab-pane fade profile-menu" id="profile-bid">
                                    <h5 class="card-title">Form Penawaran</h5>
                                    <p>Harga tawar tertinggi saat ini adalah **Rp {{ number_format($lelang->harga_tawar_tertinggi ?? $lelang->harga_awal, 0, ',', '.') }}**</p>

                                    <form action="{{ url('/gallery') }}" method="post">
                                        @csrf
                                        
                                        {{-- ID Lelang: Menggunakan ID lelang yang benar --}}
                                        <input name="id_lelang" type="hidden" value="{{ $lelang->id }}">
                                        
                                        {{-- ID Barang: Menggunakan ID barang dari tabel lelang --}}
                                        <input name="id_barang" type="hidden" value="{{ $lelang->id_barang }}">
                                        
                                        {{-- ID Masyarakat: Menggunakan ID masyarakat dari Auth::user() --}}
                                        {{-- Note: Pastikan Auth::user() memiliki kolom 'id_masyarakat' atau 'id' masyarakat yang benar --}}
                                        {{-- Jika user model Anda adalah 'users' dan Anda perlu id masyarakat, Anda mungkin perlu menyesuaikan ini --}}
                                        {{-- ASUMSI: Auth::user()->id mengacu pada ID di tabel USERS (FK di masyarakat) --}}
                                        <input name="id_masyarakat" type="hidden" value="{{ Auth::user()->id }}"> 
                                        
                                        <div class="row mb-3">
                                            <label for="penawaran_harga" class="col-md-4 col-lg-3 col-form-label">Harga Anda</label>
                                            <div class="col-md-8 col-lg-9"> 
                                                <input name="penawaran_harga" type="number" class="form-control" id="penawaran_harga" required>
                                                @error('penawaran_harga')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-sm text-white" style="background-color: #1e293b; border-radius: 15px">Tawar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
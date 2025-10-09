@extends('layout.main')

@section('content')
    <main id="main" class="main">
        <div class="pagetitle">
            <h1>About</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active">About</li>
                </ol>
            </nav>
        </div>
        <section class="section">
            <div class="row align-items-top">
                <div class="col-lg-12">
                    <div class="card mb-3">
                        <div class="row g-0 mx-3 my-3">
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h4 style="color: #1e293b" class="mt-5">Lelang</h4>
                                    <h6>Situs Lelang Waktu Nyata untuk Semua Orang.</h6>
                                    <p class="card-text mt-4">Lelang merupakan website lelang online yang ideal bagi
                                        semua orang untuk menemukan barang-barang
                                        impian mereka dengan mudah, aman, dan efisien.
                                    </p>
                                    <p class="card-text">Dibuat oleh Cesil</p>
                                </div>
                            </div>
                        </div>
                    </div>
              
                </div>
            </div>
        </section>
    </main>
@endsection

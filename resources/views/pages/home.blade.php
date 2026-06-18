@extends('layouts.app')
@section('title', 'Home')
@section('content')
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-8 mb-4 text-center">
                <img src="{{ asset('photo.jpeg') }}" alt="Profile Image" class="rounded-circle mb-4" width="200" height="200">
                <h3 class="mt-3 fw-bold text-dark">Halo, Saya Eldorado Sinaga</h3>
                <p class="lead text-secondary">Saya seorang developer yang bersemangat dan senang belajar teknologi baru.</p>
                 <p class="lead">
                Selamat datang di web profile saya! Di sini Anda dapat menemukan informasi
                tentang proyek-proyek yang telah saya kerjakan, pengalaman kerja saya,
                dan cara untuk menghubungi saya.
                </p>
                 <hr>
                 <p>Selamat Datang di halaman web profile saya</p>
            </div>
        </div>
        <div class="row mt-5 text-center">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Pengalaman</h5>
                        <p class="card-text">2 tahun pengalaman</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Project</h5>
                        <p class="card-text">20 Project Selesai</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Klien</h5>
                        <p class="card-text">50+ klien puas</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
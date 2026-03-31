@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- 🔥 HERO SECTION -->
<div class="p-5 mb-4 bg-primary text-white rounded-4 shadow">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">{{ $judul }}</h1>
        <p class="col-md-8 fs-5">
            Pesan makanan kantin tanpa antri. Cepat, praktis, dan efisien.
        </p>
        <button class="btn btn-light btn-lg">Pesan Sekarang</button>
    </div>
</div>

<!-- 🔥 CAROUSEL -->
<div id="carouselExample" class="carousel slide mb-5">
  <div class="carousel-inner rounded-4 shadow">
    <div class="carousel-item active">
      <img src="https://plus.unsplash.com/premium_photo-1673108852141-e8c3c22a4a22?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1603133872878-684f208fb84b?q=80&w=1025&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="https://source.unsplash.com/800x300/?meal" class="d-block w-100">
    </div>
  </div>
</div>

<!-- 🔥 FITUR -->
<div class="row text-center mb-5">
    <h2 class="mb-4 fw-bold">Fitur Utama</h2>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <h5>Preorder</h5>
            <p>Pesan makanan sebelum datang ke kantin.</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <h5>Pembayaran Mudah</h5>
            <p>Dukung berbagai metode pembayaran.</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <h5>Tanpa Antri</h5>
            <p>Ambil makanan tanpa perlu menunggu lama.</p>
        </div>
    </div>
</div>

<!-- 🔥 MENU -->
<h2 class="mb-4 fw-bold text-center">Menu Favorit</h2>

<div class="row">
    @foreach ($menu as $item)
    <div class="col-md-4">
        <div class="card mb-4 shadow border-0 rounded-4 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1603133872878-684f208fb84b?q=80&w=1025&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="card-img-top">
            <div class="card-body">
                <h5 class="card-title">{{ $item['nama'] }}</h5>
                <p class="card-text text-success fw-bold">Rp {{ $item['harga'] }}</p>
                <button class="btn btn-primary w-100">Pesan</button>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- 🔥 CTA -->
<div class="text-center mt-5 p-5 bg-light rounded-4 shadow-sm">
    <h3 class="fw-bold">Siap Pesan Makanan?</h3>
    <p>Gunakan sistem preorder sekarang dan hemat waktu kamu!</p>
    <button class="btn btn-primary btn-lg">Mulai Sekarang</button>
</div>

@endsection
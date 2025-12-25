@extends('layouts.frontend.master')

@section('title', $item->nama_barang . ' — GIDESA Desa Giriwangi')
@section('content')

    <!--====== Page Title start ======-->
    <section class="page-title-area">
        <div class="container">
            <h2 class="title">{{ $item->nama_barang }}</h2>
            <ul class="breadcrumb-nav">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li><a href="{{ url('/merchandise') }}">Merchandise</a></li>
                <li class="active">{{ $item->nama_barang }}</li>
            </ul>
        </div>
    </section>
    <!--====== Page Title End ======-->

    <!--====== Shop Part Start  ======-->
    <section class="product-details-area soft-blue-bg section-gap">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-10">
                    <div class="product-gallery-wrap mb-md-gap-50">
                        <div class="product-main-slider">
                            <div class="image">
                                <img src="{{ url('storage/images/' . $item->gambar_barang) }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="product-summery">
                        <span class="cat">UMKM Desa Giriwangi</span>
                        <h4 class="title">{{ $item->nama_barang }}</h4>
                        <p class="price">{{ $item->harga_barang }}</p>

                        <div class="product-meta">
                            <ul>
                                <li><span>Diupload pada:</span> {{ $item->created_at }}</li>
                                <li><span>Nomor telepon 1:</span> {{ $item->nomor_telepon_1 }}</li>
                                <li><span>Nomor telepon 2:</span> {{ $item->nomor_telepon_2 }}</li>
                            </ul>
                        </div>
                        <p class="short-desc">{!! htmlspecialchars_decode($item->deskripsi_barang) !!}</p>
                        <a href="https://api.whatsapp.com/send/?phone={{ $item->nomor_telepon_1 }}&text=Halo saya ingin membeli barang {{ $item->nama_barang }} apakah masih tersedia?"
                            class="cart-form">
                            <button class="main-btn" type="submit">Beli sekarang</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== Shop Part End ======-->

    <!--====== Back to top start ======-->
    <div class="back-to-top">
        <a href="#"> <i class="fas fa-arrow-up"></i> </a>
    </div>
    <!--====== Back to top start ======-->

@endsection

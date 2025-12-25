@extends('layouts.frontend.master')

@section('title', 'UMKM — GIDESA Desa Giriwangi')
@section('content')

    <!--====== Page Title start ======-->
    <section class="page-title-area">
        <div class="container">
            <h2 class="title">UMKM</h2>
            <ul class="breadcrumb-nav">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li class="active">UMKM</li>
            </ul>
        </div>
    </section>
    <!--====== Page Title End ======-->

    <!--====== Shop Part Start  ======-->
    <section class="product-area soft-blue-bg section-gap">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-9">
                    <div class="shop-top-bar">
                        <div class="row align-items-center justify-content-between">
                            <div class="col-12 col-md-auto order-md-2">
                                <div class="shop-search-form">
                                    <form action="#">
                                        <div class="input-box">
                                            <input type="text" placeholder="Cari merchandise ..">
                                            <button><i class="fal fa-search"></i></button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-12 col-md-auto order-md-1">
                                <p class="shop-notice">Total {{ DB::table('merchandises')->count() }} data UMKM yang
                                    tersedia</p>
                            </div>
                        </div>
                    </div>
                    <div class="row entry-products">
                        @foreach ($merchandises as $merch)
                            <div class="col-lg-4 col-md-6">
                                <div class="product-item mt-30">
                                    <div class="product-thumb">
                                        <img src="{{ url('storage/images/' . $merch->gambar_barang) }}" alt="Image">
                                        <div class="product-overlay">
                                            <ul>
                                                <li><a
                                                        href="https://api.whatsapp.com/send/?phone={{ $merch->nomor_telepon_1 }}&text=Halo saya ingin membeli barang {{ $merch->nama_barang }} apakah masih tersedia?"><i
                                                            class="fal fa-shopping-cart"></i></a></li>
                                                <li><a href="{{ route('umkm.show', $merch->id) }}"><i
                                                            class="fal fa-eye"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="product-content">
                                        <h5 class="title"><a
                                                href="{{ route('umkm.show', $merch->id) }}">{{ $merch->nama_barang }}</a>
                                        </h5>
                                        <p class="price">{{ $merch->harga_barang }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="row">
                        <div class="col mt-5">
                            {{ $merchandises->links() }}
                        </div>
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

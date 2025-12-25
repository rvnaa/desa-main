@extends('layouts.frontend.master')

@section('title', 'Detail Anggota — Desa Giriwangi')
@section('content')

<!--====== Page Title start ======-->
<section class="page-title-area">
    <div class="container">
        <h2 class="title">{{$item->nama}}</h2>
        <ul class="breadcrumb-nav">
            <li><a href="index.html">Beranda</a></li>
            <li><a href="index.html">Ambalan</a></li>
            <li class="active">Detail Anggota</li>
        </ul>
    </div>
</section>
<!--====== Page Title End ======-->

<!--====== Team Start  ======-->
<section class="team-area section-gap">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-6 col-md-10">
                <div class="team-details-thumb mb-md-gap-50">
                    <img src="{{url('storage/images/'. $item->foto)}}" alt="">
                </div>
            </div>
            <div class="col-lg-6 col-md-10">
                <div class="team-details-content">
                    <h4 class="title">{{$item->nama}}</h4>
                    <span>Gender : {{$item->gender}}</span>
                    <p class="pb-15">Data diri dan perkenalan,</p>
                    <p>{{$item->nama}} adalah seorang anggota pramuka SMAN 1 Ciamis
                        dengan ambalan {{$item->ambalan}}
                        bernomor anggota {{$item->nomor_tanda_anggota}} angkatan ke {{$item->angkatan}} dan masuk pada
                        tahun {{$item->tahun_masuk}} mempunyai nomor telepon {{$item->handphone}} serta beralamat di
                        daerah {{$item->alamat}} ​</p>
                    <ul>
                        <li><a href="{{url('https://www.facebook.com/' . $item->facebook )}}"><i
                                    class="fab fa-facebook-f"></i></a></li>
                        <li><a href="{{url('https://www.twitter.com/' . $item->twitter )}}"><i
                                    class="fab fa-twitter"></i></a></li>
                        <li><a href="{{url('https://www.instagram.com/' . $item->instagram )}}"><i
                                    class="fab fa-instagram"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== Team End ======-->

@endsection
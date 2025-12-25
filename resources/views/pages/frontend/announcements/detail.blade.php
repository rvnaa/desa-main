@extends('layouts.frontend.master')

@section('title', $item->judul . ' — GIDESA Desa Imbanagara')
@section('content')

<!--====== Page Title start ======-->
<section class="page-title-area">
    <div class="container">
        <h2 class="title"> {{$item->judul}}</h2>
        <ul class="breadcrumb-nav">
            <li><a href="{{('/')}}">Beranda</a></li>
            <li><a href="{{('/pengumuman')}}">Pengumuman</a></li>
            <li class="active">{{$item->judul}}</li>
        </ul>
    </div>
</section>
<!--====== Page Title End ======-->

<!--====== Blog Area Start  ======-->
<section class="blog-area section-gap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="blog-dteails-content">
                    <a href="#" class="cat">{{$item->kategori}}</a>
                    <figure class="my-3">
                        <img src="{{url('storage/images/'. $item->thumbnail)}}" alt="Image">
                    </figure>
                    <h3 class="title">
                        {{$item->judul}}
                    </h3>
                    <ul class="post-meta">
                        <li><a href="#"><i class="fal fa-calendar-alt"></i>{{$item->tanggal}}</a></li>
                    </ul>
                    <p>
                        {!!htmlspecialchars_decode($item->content)!!}
                    </p>
                </div>
            </div>
        </div>
</section>
<!--====== Blog Area End ======-->

<!--====== Back to top start ======-->
<div class="back-to-top">
    <a href="#"> <i class="fas fa-arrow-up"></i> </a>
</div>
<!--====== Back to top start ======-->

@endsection

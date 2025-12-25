@extends('layouts.frontend.master')

@section('title', 'Pengumuman — GIDESA Desa Giriwangi')
@section('content')

<!--====== Page Title start ======-->
<section class="page-title-area">
    <div class="container">
        <h2 class="title">Pengumuman</h2>
        <ul class="breadcrumb-nav">
            <li><a href="{{url('/')}}">Beranda</a></li>
            <li class="active">Pengumuman</li>
        </ul>
    </div>
</section>
<!--====== Page Title End ======-->

<!--====== Blog Area Start  ======-->
<section class="blog-area section-gap">
    <div class="container">
        <div class="row justify-content-center">
            @foreach ($articles as $artcls)
            <div class="col-lg-12">
                <div class="blog-standard">
                    <div class="single-blog-standard mb-30">
                        <div class="blog-standard-thumb">
                            <img src="{{url('storage/images/'. $artcls->thumbnail)}}" alt="blog">
                        </div>
                        <div class="blog-standard-content">
                            <a href="#" class="cat">{{($artcls->kategori)}}</a>
                            <h2 class="title">{{($artcls->judul)}}
                            </h2>
                            <ul class="post-meta">
                                <li><i class="fal fa-calendar-alt"></i>{{($artcls->tanggal)}}</li>
                            </ul>
                            <p>{{substr(strip_tags(htmlspecialchars_decode($artcls->content)),0,280)}}</p>
                            <div class="blog-standard-footer">
                                <div class="footer-left">
                                    <img src="https://ui-avatars.com/api/?background=4466f2&color=fff&name={{$artcls->author}}"
                                        width="36" class="rounded">
                                    <a href="#"><span>Oleh:</span> {{($artcls->author)}}</a>
                                </div>
                                <div class="footer-right">
                                    <a href="{{route('pengumuman.show', $artcls->id) }}"><i
                                            class="fal fa-arrow-right"></i>Baca Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col mt-5">
                {{$articles->links()}}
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

@extends('layouts.frontend.master')

@section('title', 'Galeri & Dokumentasi — GIDESA Desa Giriwangi')
@section('content')


<!--====== Page Title start ======-->
<section class="page-title-area">
    <div class="container">
        <h2 class="title">Galeri & Dokumentasi</h2>
        <ul class="breadcrumb-nav">
            <li><a href="{{url('/')}}l">Beranda</a></li>
            <li class="active">Galeri</li>
        </ul>
    </div>
</section>
<!--====== Page Title End ======-->

<!--====== Service Section Start ======-->
<section class="service-section-two section-gap-top pb-90">
    <div class="container">
        <div class="row service-items justify-content-center">
            @foreach ($galleries as $glrs)
            <div class="col-lg-4 col-md-6 col-sm-8">
                <div class="service-item-eight mb-30">
                    <div class="service-img">
                        <img src="{{url('storage/images/'. $glrs->foto)}}" alt="Image">
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col mt-5">
                {{$galleries->links()}}
            </div>
        </div>
    </div>
</section>
<!--====== Service Section End ======-->

@endsection

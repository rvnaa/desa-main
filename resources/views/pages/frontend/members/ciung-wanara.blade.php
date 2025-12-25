@extends('layouts.frontend.master')

@section('title', 'Ciung Wanara — Desa Giriwangi')
@section('content')

<style>
    .search {
        position: relative;
        box-shadow: 0 0 40px rgba(51, 51, 51, .1)
    }

    .search input {
        height: 60px;
        text-indent: 25px;
        border: 2px solid #d6d4d4
    }

    .search input:focus {
        box-shadow: none;
        border: 2px solid blue
    }

    .search .fa-search {
        position: absolute;
        top: 20px;
        left: 16px
    }

    .search button {
        position: absolute;
        top: 5px;
        right: 5px;
        height: 50px;
        width: 110px;
        background: blue
    }
</style>

<!--====== Page Title start ======-->
<section class="page-title-area">
    <div class="container">
        <h2 class="title">Ciung Wanara</h2>
        <ul class="breadcrumb-nav">
            <li><a href="{{url('/')}}">Beranda</a></li>
            <li class="active">Ciung Wanara</li>
        </ul>
    </div>
</section>
<!--====== Page Title End ======-->

<!--====== Team Start  ======-->
<section class="team-area team-section-extra-padding soft-blue-bg">
    <div class="container">
        <div class="row height d-flex justify-content-center align-items-center">
            <div class="col-md-12">
                <form method="GET" action="{{url('ambalan/ciung-wanara')}}">
                    <div class="search"> <i class="fa fa-search"></i>
                        <input type="text" class="form-control" name="keyword" value="{{$keyword}}"
                            placeholder="Cari anggota di ambalan Ciung Wanara berdasarkan nama">
                        <button type="submit" class="btn btn-primary">Cari</button>
                </form>
            </div>
        </div>
    </div>
    <div class="row mt-5 team-members">
        @foreach ($members as $mbrs)
        <div class="col-lg-4 col-md-6">
            <div class="team-member-three mb-30">
                <div class="member-inner">
                    <img src="{{url('storage/images/'. $mbrs->foto)}}" alt="Member-Photo">
                    <div class="team-content">
                        <h5 class="name"><a href="{{route('detail-anggota.show', $mbrs->id)}}">{{$mbrs->nama}}</a>
                        </h5>
                        <span class="position">{{$mbrs->ambalan}}</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="row">
        <div class="col mt-5">
            {{$members->links()}}
        </div>
    </div>
    </div>
</section>
<!--====== Team End ======-->

<!--====== Back to top start ======-->
<div class="back-to-top">
    <a href="#"> <i class="fas fa-arrow-up"></i> </a>
</div>
<!--====== Back to top start ======-->

@endsection
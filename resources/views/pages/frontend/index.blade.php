@extends('layouts.frontend.master')

@section('title', 'Selamat Datang di Website Official Desa Giriwangi Tasikmalaya — GIDESA Desa Giriwangi')
@section('content')

    <!--====== Banner Slider Start ======-->
    <section class="banner-slider banner-slider-three banner-slider-active">
        <div class="single-banner" style="background-image: url({{ url('omnivus/assets/img/banner/giriwangi.jpg') }})">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-10">
                        <div class="banner-text">
                            <div class="banner-content">
                                <span data-animation="fadeInUp" data-delay="0.3s" class="title-tag">
                                    GIDESA — PRESENTS
                                </span>
                                <h1 data-animation="fadeInLeft" data-delay="0.6s" class="title">
                                    Website Official Desa Giriwangi Tasikmalaya
                                </h1>
                                <p data-animation="fadeInLeft" data-delay=".9s">
                                    Desa Giriwangi hadir dalam website untuk membagikan informasi terkait Desa Giriwangi
                                    serta memudahkan masyarakat dalam mengakses informasi.
                                </p>
                                <a data-animation="fadeInUp" data-delay="1.1s"
                                    class="main-btn rounded-btn icon-right small-size" href="{{ url('/tentang') }}">
                                    Selengkapnya <i class="fal fa-long-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="single-banner" style="background-image: url({{ url('omnivus/assets/img/banner/giriwangi5.jpg') }})">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-10">
                        <div class="banner-text">
                            <div class="banner-content">
                                <span data-animation="fadeInUp" data-delay="0.3s" class="title-tag">
                                    GIDESA — PRESENTS
                                </span>
                                <h1 data-animation="fadeInLeft" data-delay="0.6s" class="title">
                                    Dapatkan Informasi Terbaru Terkait Desa Giriwangi
                                </h1>
                                <p data-animation="fadeInLeft" data-delay=".9s">
                                    Artikel, Pengumuman, Perlombaan, UMKM dan layanan kontak serta aduan kini dapat anda
                                    akses dimana saja dan kapan saja.
                                </p>
                                <a data-animation="fadeInUp" data-delay="1.1s"
                                    class="main-btn rounded-btn icon-right small-size" href="{{ url('/tentang') }}">
                                    Selengkapnya <i class="fal fa-long-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== Banner Slider End ======-->

    <!--====== About Section Start ======-->
    <section class="about-section section-gap about-with-shape">
        <div class="container">
            <div class="about-text-block">
                <div class="row justify-content-between align-items-center">
                    <div class="col-lg-5">
                        <div class="section-title mb-md-gap-30 wow fadeInLeft" data-wow-delay="0.3s">
                            <span class="title-tag">Pengenalan Sekilas</span>
                            <h2 class="title">Tentang Desa Giriwangi</h2>
                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                        <p>
                            Giriwangi adalah desa di Kecamatan Gunung Tanjung, Kabupaten Tasikmalaya, Provinsi Jawa Barat, Indonesia.
                            Alamat Kantor Kepala Desa Giriwangi terletak di Jalan Eyang Hajar Aswad Nomor 1, Kampung Poponcol, Desa
                            Giriwangi, Kecamatan Tasikmalaya, Kabupaten Tasikmalaya, Jawa Barat, Indonesia.
                        </p>
                    </div>
                </div>
            </div>
    </section>
    <!--====== About Section End ======-->

    <!--====== Video Cta Start ======-->
    <section class="video-cta" style="background-image: url({{ url('omnivus/assets/img/banner/giriwangi5.jpg') }})">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-xl-8 col-lg-9 wow fadeInLeft" data-wow-delay="0.3s">
                    <div class="video-cta-content">
                        <h3 class="title">Lebih Dekat dengan Desa Giriwangi</h3>
                        <p>Tonton video berikut untuk lebih mengenal lebih dalam terkait daerah Desa Giriwangi bagi anda
                            yang tertarik!</p>
                    </div>
                </div>
                <div class="col-auto wow fadeInRight" data-wow-delay="0.3s">
                    <div class="video-cta-play">
                        <a class="video-popup" href="https://www.youtube.com/watch?v=yPkzYy-Qbdc"><i
                                class="fas fa-play"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== Video Cta End ======-->

    <!--====== Why Choose Start ======-->
    <section class="why-choose-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="section-title white-color mb-30 text-center">
                        <span class="title-tag">Berisi Apa Website Ini?</span>
                        <h2 class="title">Website bagi masyarakat mendapatkan informasi terbaru</h2>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6 col-sm-9 wow fadeInLeft" data-wow-delay="0.3s">
                    <div class="single-choose text-center mt-30">
                        <div class="icon-box">
                            <span class="rotate-dot"></span>
                            <i class="fal fa-newspaper"></i>
                        </div>
                        <h4 class="title">Berita</h4>
                        <p>
                            Dapatkan informasi dan pengumuman terbaru terkait Desa Giriwangi di website ini dengan
                            mengunjungi halaman artikel ataupun pengumuman yang diperbaharui secara berkala.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-9 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="single-choose text-center mt-30">
                        <div class="icon-box">
                            <span class="rotate-dot"></span>
                            <i class="fal fa-image"></i>
                        </div>
                        <h4 class="title">Galeri</h4>
                        <p>
                            Jelajahi berbagai dokumentasi dari suasana dan keadaan yang terdapat di Desa Giriwangi. 
                            Berbagai dokumentasi berupa poto dari kegiatan-kegiatan yang di lakukan di Desa Giriwangi.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-9 wow fadeInRight" data-wow-delay="0.6s">
                    <div class="single-choose text-center mt-30">
                        <div class="icon-box">
                            <span class="rotate-dot"></span>
                            <i class="fal fa-store"></i>
                        </div>
                        <h4 class="title">UMKM</h4>
                        <p>
                            Jelajahi berbagai macam UMKM yang berasal dari Desa Giriwangi dan dapatkan informasi terkait
                            UMKM tersebut dengan mengunjungi halaman UMKM.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="choose-dot">
            <img src="{{ url('omnivus/assets/img/shape/choose-dot.png') }}" alt="">
        </div>
        <div class="choose-shape">
            <img src="{{ url('omnivus/assets/img/shape/choose-shape.png') }}" alt="">
        </div>
    </section>
    <!--====== Why Choose End ======-->

    <!--====== Latest News Start ======-->
    <section class="latest-news section-gap">
        <div class="container">
            <div class="section-title text-center mb-30 wow fadeInUp" data-wow-delay="0.3s">
                <span class="title-tag">BERITA TERKINI</span>
                <h2 class="title"> Baca Kabar Terkini <br> dari Berita </h2>
            </div>
            <div class="row justify-content-center">
                @forelse ($articles as $artcls)
                    <div class="col-lg-4 col-md-6 col-sm-8 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="latest-news-box mt-30">
                            <div class="post-thumb">
                                <img style=" width: 100%;
                                height: 320px;
                                object-fit: cover;"
                                    src="{{ url('storage/images/' . $artcls->thumbnail) }}" alt="Image">
                            </div>
                            <div class="post-content">
                                <ul class="post-meta">
                                    <li><a href="#">{{ $artcls->author }} -</a></li>
                                    <li><a href="#">{{ $artcls->tanggal }}</a></li>
                                </ul>
                                <h4 class="title">
                                    <a href="#">{{ $artcls->judul }}</a>
                                </h4>
                                <a href="{{ route('berita.show', $artcls->id) }}" class="read-more-btn">Baca
                                    Selengkapnya <i class="fal fa-long-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-lg-12 text-center mx-auto mt-3">
                        <h1 class="mb-2">Tidak ada artikel yang ada disini</h1>
                        <p class="mb-4">Kami sedang menyiapkan artikel atau berita bagi anda.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    <!--====== Latest News End ======-->

    <!--====== Back to top start ======-->
    <div class="back-to-top">
        <a href="#"> <i class="fas fa-arrow-up"></i> </a>
    </div>
    <!--====== Back to top start ======-->

@endsection

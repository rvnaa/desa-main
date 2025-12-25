@extends('layouts.frontend.master')

@section('title', 'Kontak — GIDESA Desa Giriwangi')
@section('content')

    <!--====== Page Title start ======-->
    <section class="page-title-area">
        <div class="container">
            <h2 class="title">Kontak & Aduan</h2>
            <ul class="breadcrumb-nav">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li class="active">Kontak & Aduan</li>
            </ul>
        </div>
    </section>
    <!--====== Page Title End ======-->

    <!--====== Contact Information Start ======-->
    <section class="contact-info-section section-gap">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="contact-info-items mb-md-gap-50">
                        <div class="contact-info-item text-center">
                            <i class="fal fa-phone"></i>
                            <h5 class="title">Nomor Telepon</h5>
                            <p>085156162840</p>
                        </div>
                        <div class="contact-info-item text-center">
                            <i class="fal fa-envelope"></i>
                            <h5 class="title">Alamat Email</h5>
                            <p>giriwangidesa@gmail.com</p>
                        </div>
                        <div class="contact-info-item text-center">
                            <i class="fal fa-map"></i>
                            <h5 class="title">Alamat Kantor Desa</h5>
                            <p>JL. Eyang Hajar Aswad  Nomor 1</p>
                        </div>
                        <div class="contact-info-item text-center">
                            <i class="fal fa-globe"></i>
                            <h5 class="title">Sosial Media</h5>
                            <p>instagram.com/Giriwangi</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-map-three">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2254.670641539288!2d108.2958021328706!3d-7.424762523653058!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e65f64fec984053%3A0xa2bd9e8d3ba08ca0!2sKantor%20Kepala%20Desa%20Giriwangi!5e0!3m2!1sid!2sid!4v1703389411167!5m2!1sid!2sid"
                            width="600" height="450" style="border:0;" allowfullscreen=""></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== Contact Information End ======-->

    <!--====== Contact Form Start ======-->
    <section class="contact-map-section section-gap soft-blue-bg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-9">
                    <div class="section-title text-left mb-45">
                        <span>Hubungi Kami</span>
                        <h2 class="title">Ada pesan atau aduan?</h2>
                    </div>

                    <div class="form-area">
                        <form id="contact-form" action="assets/contact.php" method="post">
                            <div class="input-group">
                                <input type="text" name="name" placeholder="Masukkan nama anda">
                                <div class="icon"><i class="fal fa-user"></i></div>
                            </div>
                            <div class="input-group mt-20">
                                <input type="email" name="email" placeholder="Masukkan email anda">
                                <div class="icon"><i class="fal fa-envelope"></i></div>
                            </div>
                            <div class="input-group textarea-group mt-20">
                                <textarea name="message" id="#" cols="30" rows="10" placeholder="Tulis pesan anda"></textarea>
                                <div class="icon"><i class="fal fa-edit"></i></div>
                            </div>
                            <div class="input-group mt-20">
                                <button class="main-btn" type="submit">Kirim sekarang</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6 col-md-9">
                    <div class="contact-video mt-md-gap-50">
                        <img src="{{ url('omnivus/assets/img/banner/desa-5.jpg') }}" style="width: 75%" alt="video play">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== Contact Form End ======-->

@endsection

@extends('layouts.frontend.master')

@section('title', 'Struktur Organisasi • GIDESA Desa Giriwangi')
@section('content')

    <!--====== Page Title start ======-->
    <section class="page-title-area">
        <div class="container">
            <h2 class="title">Susunan Organisasi dan Tata Kerja Pemerintahan • Desa Giriwangi</h2>
            <ul class="breadcrumb-nav">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li class="active">Susunan Organisasi dan Tata Kerja Pemerintahan • Desa Giriwangi </li>
            </ul>
        </div>
    </section>
    <!--====== Page Title End ======-->

    <!--====== Team Start  ======-->
    <section class="team-area team-section-extra-padding soft-blue-bg">
        <div class="container">
            <div class="row team-members">
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/default.jpeg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Marpu, S.IP.,M.I.P.</a></h5>
                                <span class="position">Kepala Desa</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/Dian Sopyan.jpg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Dian Sopyan, SP.</a></h5>
                                <span class="position">Sekretasis Desa</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>                      
            <div class="row team-members">
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/default.jpg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Pepi Pebriani</a></h5>
                                <span class="position">Kaur Tata Usaha dan Umum</span>
                            </div>
                        </div>
                    </div>
                </div> 
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/Dede.jpg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Dede Rositah</a></h5>
                                <span class="position">Kaur Keuangan</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/default.jpg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Milda Suhendar</a></h5>
                                <span class="position">Kaur Perencanaan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row team-members">
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/Bangbang.jpg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Bangbang Hermawan</a></h5>
                                <span class="position">Kasi Pemerintahan</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/Ali.jpg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Ali Hasanudin</a></h5>
                                <span class="position">Kasi Kesra</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/Asep.jpg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Asep Munawar</a></h5>
                                <span class="position">Kasi Pelayanan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row team-members">
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/Dudi.jpg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Dudi Herlan</a></h5>
                                <span class="position">Kadus Poponcol</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/default.jpg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Mumu Muhayat</a></h5>
                                <span class="position">Kadus Gununggadung</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/Bahrul.jpg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Bahrul Ulum</a></h5>
                                <span class="position">Kadus Sukajaya </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/Tati.jpg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Tati Setiawati</a></h5>
                                <span class="position">Kadus Wangunsari</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/default.jpg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Asep Farid</a></h5>
                                <span class="position">Kadus Cikembang</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/default.jpg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Ina Lia Rohmah</a></h5>
                                <span class="position">Kadus Cipanangkes</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="team-member-three mb-30">
                        <div class="member-inner">
                            <img src="{{ url('omnivus/assets/img/struktur/Arni.jpg') }}" alt="Member-Photo">
                            <div class="team-content">
                                <h5 class="name"><a href="#">Arni Sulastri</a></h5>
                                <span class="position"> Kadus Bihbul</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>  
        </div>
    </section>
    <!--====== Team End ======-->

@endsection

<!--====== Header Part Start ======-->
<header class="header-one header-full-width sticky-header">
    <div class="header-topbar d-none d-sm-block">
        <div class="container-fluid">
            <div class="row align-items-center justify-content-between">
                <div class="col-sm-auto col-12">
                    <ul class="contact-info text-center">
                        <li><a href="mailto:giriwangidesa@gmail.com"><i
                                    class="fal fa-envelope"></i>giriwangidesa@gmail.com</a>
                        </li>
                        <li><a href="tel:+6281334472308"><i class="fal fa-phone"></i> 0851-5616-2840</a></li>
                    </ul>
                </div>
                <div class="col-sm-auto col-12">
                    <div class="social-icon text-center">
                        <ul>
                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="#">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-navigation">
        <div class="container-fluid">
            <div class="header-right d-flex align-items-center justify-content-center">
                <div class="site-nav-menu">
                    <ul class="primary-menu">
                        <li>
                            <a class="nav-link" href="{{ url('/') }}">Beranda</a>
                        </li>
                        <li>
                            <a class="nav-link" href="{{ url('tentang') }}">Tentang</a>
                        </li>
                        <li>
                            <a href="{{ url('/struktur-organisasi') }}">Struktur Organisasi</a>

                        </li>
                        <li>
                            <a href="#">Artikel</a>
                            <ul class="submenu">
                                <li><a href="{{ url('berita') }}">Berita</a></li>
                                <li><a href="{{ url('pengumuman') }}">Pengumuman</a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="{{ url('galeri') }}">Galeri & Dokumentasi</a>
                        </li>
                        <li>
                            <a href="{{ url('umkm') }}">UMKM</a>
                        </li>
                        <li>
                            <a href="{{ url('kontak') }}">Kontak & Aduan</a>
                        </li>
                    </ul>
                    <a href="#" class="nav-close"><i class="fal fa-times"></i></a>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="header-extra d-flex align-items-end flex-column me-5">
                <div class="nav-toggler">
                    <span></span><span></span><span></span>
                </div>
            </div>
        </div>
    </div>
</header>
<!--====== Header Part End ======-->

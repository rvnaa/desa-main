<div class="sidebar-wrapper">
    <div class="logo-icon-wrapper"><a href="{{ route('dashboard') }}"><img class="img-fluid"
                src="../assets/images/logo/logo-icon.png" alt=""></a></div>
    <nav class="sidebar-main">
        <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
        <div id="sidebar-menu">
            <ul class="sidebar-links custom-scrollbar">
                <li class="back-btn"><a href="index.html"><img class="img-fluid"
                            src="../assets/images/logo/logo-icon.png" alt=""></a>
                    <div class="mobile-back text-right"><span>Back</span><i class="fa fa-angle-right pl-2"
                            aria-hidden="true"></i></div>
                </li>
                <li class="sidebar-main-title">
                    <div>
                        <h6 class="lan-1">Utama</h6>
                        <p class="lan-2">Dashboard & statistik</p>
                    </div>
                </li>
                <li class="sidebar-list"><a class="sidebar-link sidebar-title link-nav"
                        href="{{ route('dashboard') }}"><i data-feather="home"> </i><span>Dashboard</span></a></li>
                <li class="sidebar-main-title">
                    <div>
                        <h6 class="lan-8">Pengelolaan Data</h6>
                        <p class="lan-9">Kelola semua data disini</p>
                    </div>
                </li>
                {{-- pengelolaan data artikel --}}
                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="#"><i data-feather="edit"></i><span>Artikel
                        </span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('articles.index') }}">Data artikel</a></li>
                        <li><a href="{{ route('articles.create') }}">Tambah data artikel</a></li>
                    </ul>
                </li>
                {{-- pengelolaan data galeri --}}
                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="#"><i data-feather="image"></i><span>Galeri
                        </span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('galleries.index') }}">Data galeri</a></li>
                        <li><a href="{{ route('galleries.create') }}">Tambah data galeri</a></li>
                    </ul>
                </li>
                {{-- pengelolaan data UMKM --}}
                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="#"><i data-feather="shopping-bag"></i><span>UMKM
                        </span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('merchandises.index') }}">Data UMKM</a></li>
                        <li><a href="{{ route('merchandises.create') }}">Tambah data UMKM</a></li>
                    </ul>
                </li>
                {{-- pengelolaan data pengumuman --}}
                <li class="sidebar-list">
                    <a class="sidebar-link sidebar-title" href="#"><i
                            data-feather="alert-circle"></i><span>Pengumuman
                        </span></a>
                    <ul class="sidebar-submenu">
                        <li><a href="{{ route('announcements.index') }}">Data pengumuman</a></li>
                        <li><a href="{{ route('announcements.create') }}">Tambah data pengumuman</a></li>
                    </ul>
                </li>
            </ul>
        </div>
        <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
    </nav>
</div>

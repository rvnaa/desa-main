@extends('layouts.frontend.master')

@section('title', 'Tentang — GIDESA Desa Giriwangi')
@section('content')
<style>
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
      font-family: 'Arial', sans-serif;
      color: #333;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: left;
    }

    th {
      background-color: #f2f2f2;
      color: #555;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tr:hover {
      background-color: #f1f1f1;
    }
  </style>

    <!--====== Page Title start ======-->
    <section class="page-title-area">
        <div class="container">
            <h2 class="title">Tentang Kami</h2>
            <ul class="breadcrumb-nav">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li class="active">Tentang</li>
            </ul>
        </div>
    </section>
    <!--====== Page Title End ======-->

    <!--====== Experience Area Start ======-->
    <section class="experience-section section-gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-md-8 wow fadeInLeft" data-wow-delay="0.3s">
                    <div class="section-title with-right-border mb-md-gap-30">
                        <span class="title-tag">Tentang Desa Giriwangi</span>
                        <h2 class="title">Desa yang berada di Kabupaten Tasikmalaya </h2>
                    </div>
                </div>
                <div class="col-lg-6 offset-lg-1 wow fadeInRight" data-wow-delay="0.3s">
                    <div class="experience-text">
                        <p class="fs-16 text-color-2">Giriwangi adalah desa di Kecamatan Gunung Tanjung, Kabupaten Tasikmalaya, Provinsi
                            Jawa Barat, Indonesia. Alamat Kantor Kepala Desa Giriwangi terletak di Jalan Eyang Hajar Aswad 
                            Nomor 1, Kampung Poponcol, Desa Giriwangi, Kecamatan Gunung Tanjung, Kabupaten Tasikmalaya, Jawa Barat, Indonesia.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== Experience Area End ======-->

    <!--====== Sejarah Start ======-->
    <section class="section-gap soft-blue-bg">
        <div class="container"> 
                <div class="col-lg-10 col-md-10">
                    <div class="feature-text-block">
                        <div class="section-title with-right-border mb-20">
                            <span class="title-tag"></span>
                            <h2 class="title">Mengenal desa yang berada di Kabupaten Tasikmalaya</h2>
                        </div>
                            <p>
                                Desa Giriwangi awalnya 
                                merupakan dua Dusun yang digabungkan yang terdiri dari antara Dusun 
                                Gunung Gadung dan Dusun Cikembang Desanya yaitu Desa Cinunjang.
                            </p>      
                        <br>
                            <p>
                                Seiring dengan perkembangan jaman dan bertambahnya penduduk, 
                                maka pada Tahun 1984 terjadi Pemerkaran Wilayah dan Dusun Gunung 
                                Gadung dan Dusun Cikembang pun digabungkan untuk dijadikan sebuah Desa 
                                yang sekarang dinamakan Desa Giriwangi. Sedangkan nama Giriwangi 
                                berasal dari dua suku kata yaitu Giri dan Wangi. Giri artinya Gunung dan 
                                Wangi artinya Harum, dan Giriwangi artinya Gunung yang Harum/Wangi.
                            </p>
                        <br>
                            <p>
                                Pendiri Desa Giriwangi adalah para pejabat Desa yang berasal 
                                dari Dusun Gunung Gadung dan Dusun Cikembang serta tokoh-tokoh 
                                Masyarakat pada masa itu, diataranya:
                                <br>
                                - Bapak Awaludin Malik (Alm)
                                <br>
                                - Bapak Adi Burhan (Alm)
                                <br>
                                - Bapak Yakub (Alm)
                                <br>
                                - Bapak Samsu (Alm) Kepala Dusun Gunung Gadung
                                <br>
                                - Bapak Oni (Alm) Kepala Dusun Cikembang
                                <br>
                                - Bapak H.Dayat
                            </p>
                    </div>
                </div>   
        </div>
    </section>

    <!--====== Sejarah End ======-->

    <!--====== Pembagian Wilayah Desa Start ======-->
    <section class="section-gap soft-blue-bg">
        <div class="container"> 
                <div class="col-lg-10 col-md-10">
                    <div class="feature-text-block">
                        <div class="section-title with-right-border mb-20">
                            <span class="title-tag">Pembagian Wilayah Desa Giriwangi</span>
                            <h2 class="title">Pembagian Wilayah Desa Giriwangi</h2>
                        </div>
                            <p>
                                Luas wilayah Desa Giriwangi dengan luas wilayah  664 ha. Desa GIRIWANGI terdiri dari Tujuh dusun yaitu: Dusun Poponcol, Dusun Gununggadung, Dusun Sukajaya, Dusun Wangunsari, Dusun Cikembang, Dusun Cipanangkes, dan Dusun Bihbul. Perangkat Desa menurut jenis jabatannya di Desa Giriwangi terdiri dari 1 Kepala Desa, 1 Sekretaris Desa, Kaur Keuangan, Kaur Tata Usaha dan Umum, Kaur Perencanaan, Kasi Pelayanan, Kasi Pemerintahan, Kasi Kesejahteraan dan 7 Kepala Dusun. Desa Giriwangi terdiri dari 7 Rukun Warga (RW) dan 20 Rukun Tangga (RT).                                
                            </p>      
                    </div>
                </div>   
        </div>
    </section>

    <!--====== Pembagian Wilayah Desa End ======-->

    <!--====== Demografi Start ======-->
        <section class="section-gap soft-blue-bg">
            <div class="container">          
                    <div class="col-lg-10 col-md-10">
                        <div class="feature-text-block">
                            <div class="section-title with-right-border mb-20">
                                <span class="title-tag">Data Wilayah Desa Giriwangi</span>
                                <h2 class="title">Demografi Desa Giriwangi</h2>
                            </div>
                            <p class="big-text mb-20"> Batas-batas wilayah Desa Giriwangi</p>
                            <table border="1">
                                    <tbody>
                                        <tr>
                                            <th>Sebelah Utara</th>
                                            <td>Berbatasan dengan Desa Gunungtanjung</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>Sebelah Selatan</th>
                                            <td>Berbatasan dengan Desa Malatisuka</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>Sebelah Timur</th>
                                            <td>Berbatasan dengan Desa Jatijaya</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>Sebelah Barat</th>
                                            <td>Berbatasan dengan Desa Cinunjang</td>
                                        </tr>
                                    </tbody>
                                </table>
                            <p>Desa Giriwangi terdiri dari 7 dusun diantaranya Dusun Poponcol; Dusun 
                                Gununggadung; Dusun Sukajaya; Dusun Wangunsari; Dusun Cikembang; 
                                Dusun cipanangkes; dan Dusun Bihbul dengan jumlah penduduk 3.606 Jiwa 
                                atau 1739 KK, dengan perincian sebagaimana tabel berikut;
                            </p>
                        </div>
                    </div>
            </div>
        </section>
    
    <!--====== Demografi End ======-->

    <!--====== Penduduk Start ======-->
        <section class="section-gap soft-blue-bg">
            <div class="container">          
                    <div class="col-lg-10 col-md-10">
                        <div class="feature-text-block">
                            <div class="section-title with-right-border mb-20">
                                <span class="title-tag">Data Penduduk Desa Giriwangi</span>
                                <h2 class="title">Penduduk Desa Giriwangi</h2>
                            </div>
                                <table border="1">
                                    <thead>
                                        <tr>
                                            <th>Penduduk</th>
                                            <th>Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td> Laki-laki</td>
                                            <td>1.845</td>
                                        </tr>
                                        <tr>
                                            <td>Perempuan</td>
                                            <td>1761</td>
                                        </tr>
                                        <tr>
                                            <td>Kepala Keluarga</td>
                                            <td>1.739</td>
                                        </tr>
                                    </tbody>
                                </table>  
                            <br>
                            <p class="big-text mb-20">Jumlah Penduduk Menurut Golongan Umur</p>                                                  
                            <table border="1">
                                <thead>
                                    <tr>
                                        <th>Umur(Tahun)</th>
                                        <th>Jumlah(Jiwa)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td> 0 Bln – 12 Bln </td>
                                        <td>93</td>
                                    </tr>
                                    <tr>
                                        <td>12 Bln – 5 Thn</td>
                                        <td>324</td>
                                    </tr>
                                    <tr>
                                        <td>5 Thn – 10 Thn</td>
                                        <td>650</td>
                                    </tr>
                                    <tr>
                                        <td> 10 Thn – 25 Thn</td>
                                        <td>1.108</td>
                                    </tr>
                                    <tr>
                                        <td> 25 Thn – 60 Thn</td>
                                        <td>1.292</td>
                                    </tr>
                                    <tr>
                                        <td> 60 Thn tahun keatas</td>
                                        <td>139</td>
                                    </tr>
                                </tbody>
                            </table>
                            <br> 
                            <p class="big-text mb-20">Jumlah Penduduk Menurut Agama</p>
                            <table border="1">
                                    <tbody>
                                        <tr>
                                            <th>Islam</th>
                                            <td>3.606 orang</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>Kristen</th>
                                            <td>0 orang</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>Katholik</th>
                                            <td>0 orang</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>Hindu</th>
                                            <td>0 orang</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>Budha</th>
                                            <td>0 orang</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <br>
                            <p class="big-text mb-20">Jumlah Penduduk Menurut Tingkat Pendidikan</p>
                            <table border="1">
                                <thead>
                                    <tr>
                                        <th>Tingkat Pendidikan</th>
                                        <th>Jumlah(Orang)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Tidak Tamat SD/Sederajat </td>
                                        <td>453</td>
                                    </tr>
                                    <tr>
                                        <td>Tamat SD / sederajat</td>
                                        <td>1.895</td>
                                    </tr>
                                    <tr>
                                        <td>Tamat SLTP / sederajat</td>
                                        <td>875</td>
                                    </tr>
                                    <tr>
                                        <td> Tamat SLTA / sederajat</td>
                                        <td>155</td>
                                    </tr>
                                    <tr>
                                        <td> Tamat D1, D2, D3</td>
                                        <td>4</td>
                                    </tr>
                                    <tr>
                                        <td> Sarjana / S-1</td>
                                        <td>16</td>
                                    </tr>
                                </tbody>
                            </table>
                            <br>
                            <p class="big-text mb-20">Jumlah Penduduk Menurut Mata Pencaharian</p>
                            <p>
                                Mata pencaharian penduduk di Desa Giriwangi sebagian besar masih 
                                berada di sektor pertanian. Hal ini menunjukkan bahwa sektor pertanian 
                                memegang peranan penting dalam bidang ekonomi masyarakat.
                            </p>
                            <table border="1">
                                <thead>
                                    <tr>
                                        <th>Tani</th>
                                        <th>Dagang </th>
                                        <th>Buruh Tani</th>
                                        <th> PNS/TNI/Polri </th>
                                        <th>Swasta</th>
                                        <th>Lain-lain</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>589</td>
                                        <td>81</td>
                                        <td>371</td>
                                        <td>15</td>
                                        <td>117</td>
                                        <td>2.088</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
            </div>
        </section>
    
    <!--====== Penduduk End ======-->

    <!--====== Prasarana dan Sarana Start ======-->
    <section class="section-gap soft-blue-bg">
        <div class="container"> 
                <div class="col-lg-10 col-md-10">
                    <div class="feature-text-block">
                        <div class="section-title with-right-border mb-20">
                            <span class="title-tag">Sarana dan Prasarana Desa Giriwangi</span>
                            <h2 class="title">Sarana dan Prasarana di Desa Giriwangi</h2>
                        </div>
                        <p class="big-text mb-20">Kesehatan</p>
                            <table border="1">
                                    <tbody>
                                        <tr>
                                            <th>Posyandu</th>
                                            <td>7 unit</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>Lansia</th>
                                            <td>0 unit</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>Posbindu</th>
                                            <td>0 unit</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>Polindes</th>
                                            <td>0 unit</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>Bidan Desa</th>
                                            <td>1 orang</td>
                                        </tr>
                                    </tbody>
                                </table>
                        <br>
                        <p class="big-text mb-20">Pendidikan</p>
                        <table border="1">
                        <tbody>
                        <tr>
                        <th>Taman Kanak – kanak / TK</th>
                        <td>0 unit</td>
                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>SD / MI</th>
                                            <td>2 unit</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>SLTP / MTs</th>
                                            <td>0 unit</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>SLTA / MA</th>
                                            <td>0 unit</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>TPA / TPQ</th>
                                            <td>7 unit</td>
                                        </tr>
                                    </tbody>
                                </table>
                        <br>
                        <p class="big-text mb-20">Prasarana Umum  Lainnya</p>
                        <table border="1">
                                    <tbody>
                                        <tr>
                                            <th>Tempat ibadah</th>
                                            <td>24 unit</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>Lapangan Olahraga</th>
                                            <td>0 unit</td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <th>Gedung Serba Guna</th>
                                            <td>1 unit</td>
                                        </tr>
                                    </tbody>
                                </table>
                    </div>
                </div>   
        </div>
    </section>

    <!--====== Prasarana dan Sarana End ======-->

@endsection

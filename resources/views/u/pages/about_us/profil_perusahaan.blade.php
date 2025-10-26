
@extends('u.layouts.master')


@section('content')

<section>
    <div class="">
        <div class="header-section" style="background-image: url('{{asset('website/assets/images/source/profil-perusahaan-header.png')}}') !important;">
            <div class="header-title text-center">
                <h2>Tentang Kami</h2>
                <h1 class="mb-2 text-warning">Profil Perusahaan</h1>
            </div>
        </div>
    </div>
</section>

<section  class="py-5">
    <div class="container">
      <div class="row d-flex justify-content-center">
        <div class="col-12 col-md-4">
            <div class="d-flex flex-column flex-md-row align-items-center h-100 p-4 mb-4">
                <img src="{{asset('website/assets/images/logo/logo.png')}}" class="img-fluid">
            </div>
        </div>
        <div class="col-12 col-md-8">
            <div class="wrapper-warning-light">
                <p>
                    Lontara Digitech adalah lembaga publikasi yang berada di bawah naungan PT. Lontara Digitech Indonesia, berkedudukan di Kota Makassar. Lontara Digitech didirikan pada 13 Juni 2023 dan telah terdaftar secara resmi sebagai badan hukum berdasarkan Sertifikat Pendaftaran Pendirian dengan nomor: AHU-041582.AH.01.30.Tahun 2023.
                </p>
                <p>
                    Lontara Digitech berdedikasi untuk menghadirkan produk dan layanan berkualitas tinggi yang mencakup penerbitan buku dan jurnal ilmiah, pengembangan perangkat lunak, serta pelatihan profesional. Dengan visi untuk menjadikan ilmu pengetahuan sebagai kekuatan yang menginspirasi masa depan, perusahaan ini berkomitmen untuk mendukung keunggulan akademik dan inovasi teknologi. Lontara Digitech bertujuan mendorong perkembangan ilmu pengetahuan, membuka pintu bagi penemuan baru, dan menjadi mitra terpercaya bagi akademisi, peneliti, serta masyarakat umum.
                </p>
                <p>
                    Sejak awal pendiriannya, Lontara Digitech berfokus pada kontribusi nyata dalam pengembangan literasi akademik, baik di tingkat nasional maupun internasional. Dengan menggabungkan teknologi modern dan standar penerbitan yang ketat, Lontara Digitech telah menjadi mitra terpercaya bagi para akademisi, peneliti, dan penulis yang ingin menyebarluaskan gagasan dan hasil penelitian mereka kepada khalayak luas.
                    Bergabunglah bersama Lontara Digitech dalam perjalanan menuju pencerahan dan kemajuan, karena di sini, ilmu pengetahuan adalah pijakan utama untuk membangun masa depan yang lebih baik.
                </p>
            </div>
        </div>
      </div>
    </div>
</section>

<section class="py-5 bg-primary text-white">
    <div class="container about-us">
      <div class="row row justify-content-center align-items-center">
          <div class="col-md-6 mb-4 wow animate__animated animate__fadeInLeft">
            <img src="{{asset('website/assets/images/source/event1.png')}}">
          </div>
          <div class="col-md-6 mb-4 wow animate__animated animate__fadeInRight">
            <h2 class="mb-4  text-center"><span class="text-warning">Visi</span> Kami</h2>
            <p class="lead">
                Menjadi lembaga publikasi dan teknologi terdepan di Indonesia yang berbasis pengetahuan, inovasi, dan berdaya saing global dalam mendukung kemajuan ilmu pengetahuan serta pembangunan masyarakat berbasis teknologi.
            </p>
          </div>
      </div>
    </div>
</section>
<section class="py-5 bg-primary-light text-primary">
    <div class="container about-us">
      <div class="row row justify-content-center align-items-center">
        <div class="col-md-6 mb-4 wow animate__animated animate__fadeInRight p-4">
            <h2 class="mb-4  text-center"><span class="text-warning">Misi</span> Kami</h2>
            <ol class="list-circle-warning">
                <li>Menjadi penyedia layanan penerbitan buku dan jurnal ilmiah terbaik di Indonesia, berstandar internasional pada tahun 2028.</li>
                <li>Mendukung pengembangan ilmu pengetahuan dengan menyediakan platform teknologi inovatif untuk publikasi dan distribusi karya ilmiah.</li>
                <li>Menjadi mitra utama perguruan tinggi dan lembaga penelitian di Indonesia dalam penerbitan, publikasi, dan pengembangan teknologi berbasis riset.</li>
                <li>Menciptakan solusi teknologi yang mendukung transformasi digital di bidang literasi dan pendidikan.</li>
                <li>Membangun ekosistem kerja yang profesional, inovatif, adaptif, dan berdaya saing global dalam menjawab kebutuhan industri publikasi dan teknologi.</li>
                <li>Mendorong kolaborasi dengan akademisi, peneliti, dan pelaku industri untuk menciptakan dampak positif bagi masyarakat.</li>
                <li>Berkomitmen pada transparansi, keberlanjutan, dan keadilan dalam seluruh aspek operasional bisnis.</li>
            </ol>
        </div>
        <div class="col-md-6 mb-4 wow animate__animated animate__fadeInLeft">
        <img src="{{asset('website/assets/images/source/event2.png')}}">
        </div>
      </div>
    </div>
</section>
<section class="py-5 text-primary">
    <div class="container about-us">
        <div class="section-title text-center">
            <h2 class="mb-2 ">Legalitas</h2>
        </div>
        <div class="row d-flex justify-content-center align-items-center">
            <div class="col-md-8 mb-4 wow animate__animated animate__fadeInRight p-4">
                <img src="{{asset('website/assets/images/source/legalitas.png')}}" class="border">
            </div>
        </div>
    </div>
</section>


@endsection
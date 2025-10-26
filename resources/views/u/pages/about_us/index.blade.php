
@extends('u.layouts.master')


@section('content')

<section>
    <div class="">
        <div class="header-section" style="background-image: url('{{asset('website/assets/images/slider/pexels-bradleyhook-123335.webp')}}') !important;">
            <div class="header-title text-center">
                <h2>Profil SMK Negeri 5 Barru</h2>
            </div>
        </div>
    </div>
</section>

<section  class="py-5">
    <div class="container">
      <div class="row d-flex justify-content-center">
        <div class="col-md-12 mb-5">
            <div class="people-box mb-4-main row d-flex justify-content-center">
                <div class="col-md-4 mb-4 mb-md-0">
                    <img src="{{asset('website/assets/images/source/old-man-wearing-business-costume-min.png')}}" class="img-fluid">

                    <div class="text-center mt-3">
                        <h5 class="text-primary fw-bold">Faisyal Yunus</h5>
                        <h6 class="fw-light">Kepala Sekolah</h6>
                    </div>
                </div>
                <div class="col-md-8">

                    <h2 class="mb-2 text-start">Sambutan Kepala Sekolah</h2>
                    <div class="text-start">
                            <p>Assalamu’alaikum warahmatullahi wabarakatuh,</p>
                            <p>Salam sejahtera untuk kita semua.</p>

                            <p>Puji syukur kita panjatkan ke hadirat Allah SWT, Tuhan Yang Maha Esa, atas rahmat dan karunia-Nya sehingga kita semua diberi kesehatan, semangat, dan kesempatan untuk terus belajar, berkarya, dan berinovasi.</p>

                            <p>Selamat datang di website resmi <strong>SMA Negeri 5 Barru</strong>. Website ini kami hadirkan sebagai media informasi, komunikasi, dan publikasi bagi seluruh warga sekolah maupun masyarakat luas. Melalui laman ini, kami berharap dapat menyampaikan berbagai informasi penting terkait kegiatan, prestasi, layanan, serta perkembangan sekolah secara terbuka dan mudah diakses.</p>

                            <p>Sebagai Kepala Sekolah, saya berkomitmen untuk terus mendorong terciptanya lingkungan belajar yang aman, nyaman, inklusif, dan inspiratif. Kami percaya bahwa setiap anak memiliki potensi yang luar biasa, dan tugas utama kita bersama adalah mengembangkan potensi tersebut secara optimal, baik dalam aspek akademik maupun karakter.</p>

                            <p>Kami juga sangat menyadari pentingnya peran serta orang tua dan masyarakat dalam mendukung keberhasilan pendidikan. Oleh karena itu, kami membuka diri untuk menjalin sinergi dan kolaborasi dalam berbagai bentuk demi kemajuan dan kebaikan bersama.</p>

                            <p>Akhir kata, semoga website ini dapat menjadi jendela informasi dan inspirasi bagi kita semua. Terima kasih atas kunjungan Anda, dan mari kita bersama-sama menciptakan generasi yang cerdas, berkarakter, dan berdaya saing.</p>

                            <p>Wassalamu’alaikum warahmatullahi wabarakatuh.</p>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
</section>

<section class="py-5 bg-secondary text-white">
    <div class="container about-us">
      <div class="row row justify-content-center align-items-center">
          <div class="col-md-6 mb-4 wow animate__animated animate__fadeInRight">
            <h2 class="mb-4  text-center fw-bold"><span class="text-mutesd">Visi</span> Kami</h2>
            <p class="lead">
               Membentuk pembelajar yang akhlakul karimah, berilmu, beretika, berwawasan lingkungan untuk menuju pentas dunia.
            </p>
          </div>
      </div>
    </div>
</section>
<section class="py-5 bg-light text-primary">
    <div class="container about-us">
      <div class="row row justify-content-center align-items-center">
        <div class="col-md-6 mb-4 wow animate__animated animate__fadeInRight p-4">
            <h2 class="mb-4  text-center fw-bold"><span class="text-mutesd">Misi</span> Kami</h2>
            <ol class="list-circle-warning">
                <li>Mewujudkan pendidikan dengan keteladanan.</li>
                <li>Mengembangkan budaya belajar dengan didasari pada kecintaan terhadap ilmu pengetahuan</li>
                <li>Meningkatkan fasilitas sekolah menuju sekolah bersih, sehat dan berwawasan lingkungan</li>
            </ol>
        </div>
      </div>
    </div>
</section>
<section class="py-5 bg-light text-primary">
  <div class="container about-us">
    <div class="row justify-content-center align-items-stretch flex-column flex-md-row">
      <div class="col-md-4 mb-3 mb-md-0">
        <div class="card shadow h-100">
          <div class="card-header bg-primary text-white fw-bold text-center  p-3">
            Tujuan Sekolah Pada Tahun 2020 Diharapkan:
          </div>
          <div class="card-body">
            <ol class="mb-0">
              <li>
                100% Seluruh Guru/Staf memberikan pelayanan, keteladanan kepada para pengguna jasa dengan pendekatan agama, etika, dan budaya
              </li>
              <li>
                100% Siswa melakukan syariat agama, etika dan budaya baik di Sekolah maupun diluar
              </li>
              <li>
                90% Fasilitas sekolah mendekati Standar Nasional Pendidikan (SNP)
              </li>
              <li>
                80% Siswa berprestasi baik ditingkat regional, nasional maupun Global
              </li>
            </ol>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow h-100">
          <div class="card-header bg-primary text-white fw-bold text-center p-3">
            Strategi Pencapaian
          </div>
          <div class="card-body d-flex">
            <p class="mb-0">
              Tiada kekayaan yang paling utama daripada kekayaan jiwa, tiada kepapaan yang paling menyedihkan daripada kebodohan, dan tiada warisan yang paling baik daripada pendidikan.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>




@endsection
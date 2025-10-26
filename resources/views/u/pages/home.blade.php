
@extends('u.layouts.master')

@section('content')

<!-- Hero Section -->
<section class="hero-section">
    <div class="swiper heroSwiper h-100">
      <div class="swiper-wrapper h-100">
          <!-- Slide 1 -->
          <div class="swiper-slide bg-dark text-white d-flex align-items-center justify-content-start px-5 swiper-no-swiping" style="background-image: url('{{asset('website/assets/images/source/IMG-20221107-WA0051-700x530.jpg')}}') !important;">
            <div class="container">
              <div class="content">
                <h5 class="lh-sm fs-4 wow animate__animated animate__fadeInDown animate__delay-1s mb-2">
                  Selamat Datang Di</h5>
                  <h1 class="fw-bolder">Portal Resmi Dinas Sosial Kabupaten Gowa</h1>
                  <p>Dinas Sosial Kabupaten Gowa berkomitmen untuk meningkatkan kesejahteraan masyarakat melalui berbagai program bantuan sosial, layanan kesejahteraan, dan pemberdayaan komunitas.</p>
              </div>
            </div>
          </div>
          <div class="swiper-slide bg-dark text-white d-flex align-items-center justify-content-start px-5 swiper-no-swiping" style="background-image: url('{{asset('website/assets/images/source/IMG-20200422-WA0006.jpg')}}') !important;">
            <div class="container">
              <div class="content">
                  <h1 class="fw-bolder">Bersama Mewujudkan Masyarakat Sejahtera</h1>
                  <p>Kami hadir untuk melayani, memberdayakan, dan mendampingi setiap lapisan masyarakat melalui berbagai program bantuan sosial.</p>
              </div>
            </div>
          </div>
      </div>

      {{-- <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div> --}}

    <!-- Dots (pagination) -->
      <div class="swiper-pagination"></div>
    </div>

    <div class="scroll-down-wrapper">
        <button class="scroll-down-btn" id="scrollDownBtn" aria-label="Scroll to next section">
            <i class="bi bi-chevron-down"></i>
        </button>
        <span class="scroll-text">Scroll Ke Bawah</span>
    </div>
</section>


<section class="py-5 p-3 bg-white">
  <div class="container">

      <div class="d-flex justify-content-between align-items-center mb-4">
          <h4 class="fw-semibold">Berita Terbaru</h4>
          <a href="{{route('writing','berita')}}" class="btn btn-link text-secondary px-3">Lihat Semua <i class="bi bi-arrow-right"></i></a>
      </div>

      <div class="row align-items-center justify-content-center mb-4">
            <div class="col-12">
                <div class="swiper newsSwiper pb-5">
                <div class="swiper-wrapper">

                    @foreach (writingList('berita',6) as $dt)
                    <div class="swiper-slide">
                        <a href="{{route('writing.detail', $dt->slug)}}" class="text-decoration-none">
                            <div class="blog-box">
                                @if(!empty($dt->file_gambar))
                                <img src="{{asset('images/writing/thumb/'.$dt->file_gambar)}}" class="img-fluid mb-0 w-100" alt="{{$dt->title}}">
                                @else
                                <img class="blank-image" src="{{asset('website/assets/images/image-blank.svg')}}" class="img-fluid mb-0" alt="{{$dt->title}}">
                                @endif
                                <div class="blog-description">
                                    <div class="label">
                                        @foreach ($dt->kategories as $k)
                                        <span class="label-list">{{$k->kategori}}</span>
                                        @endforeach
                                    </div>
                                    <h5>{{$dt->title}}</h5>
                                    <p class="text-secondary">
                                        <span><i class="bi bi-clock"></i> {{tgl_indo(DatetimeToDate($dt->published_at))}}</span>
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>

                <!-- Navigasi -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                
                <div class="swiper-pagination"></div>
                </div>
            </div>
      </div>
  </div>
</section>

<style>
 .swiperBanner {
  width: 100%;
  padding: 40px 0; /* beri ruang atas bawah */
}

.swiperBanner .swiper-slide {
  width: 1100; /* biar Swiper yang atur lebar sesuai slidesPerView */
  max-width: 1100px;
  background-position: center;
  background-size: cover;
  height: auto;
  opacity: 0.5; /* semua slide lebih redup */
  transition: opacity 0.4s ease, transform 0.4s ease;
}

.swiperBanner .swiper-slide-active {
  opacity: 1 !important; /* slide aktif penuh */
  transform: scale(1.05); /* biar menonjol */
  z-index: 2;
}

.swiperBanner .swiper-slide img {
  width: 100%; /* jangan fix 1100px */
  max-height: 350px;
  object-fit: cover;
  display: block;
  border-radius: 12px;
}


    
</style>
<section class="py-0">
  <div class="container-fluid p-0">
    <div class="swiper swiperBanner">
      <div class="swiper-wrapper">
        @foreach ($banners as $banner)
          <div class="swiper-slide">
            <img class="" src="{{asset('images/banner/'.$banner->file_gambar)}}" />
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<section class="py-5 p-3 " style="background : rgb(0 0 0) !important">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-semibold text-white">Video Terbaru</h4>
            <a href="#" class="btn btn-link text-secondary px-3">Lihat Semua <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="row align-items-center justify-content-center mb-4">
            <div class="col-12">
                <div class="swiper videoSwiper pb-5">
                    <div class="swiper-wrapper">
                        @foreach ($youtubeVideos as $video)
                        <div class="swiper-slide">
                            <div class="video-card shadow-sm rounded-4 overflow-hidden h-100 " style="background : rgb(0 0 0) !important">
                                <a href="#" class="video-thumbnail d-block position-relative" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-id="{{ $video->youtube_id }}">
                                    <img src="https://img.youtube.com/vi/{{ $video->youtube_id }}/hqdefault.jpg" class="img-fluid w-100" alt="{{ $video->judul }}">
                                    <div class="play-button-overlay d-flex justify-content-center align-items-center">
                                        <i class="bi bi-play-circle-fill text-danger" style="font-size: 3rem;"></i>
                                    </div>
                                </a>
                                <div class="p-3">
                                    <h6 class="fw-semibold mb-1 text-white">{{ $video->judul }}</h6>
                                    {{-- <p class="text-muted small mb-0"><i class="bi bi-clock me-1"></i>{{ tgl_indo($video->published_at) }}</p> --}}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Swiper Navigasi -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>

    </div>

    <!-- Modal Video -->
    <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content bg-dark border-0">
                <div class="modal-body p-0">
                    <div class="ratio ratio-16x9">
                        <iframe id="youtubePlayer" src="" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                    </div>
                </div>
                <div class="modal-footer border-0 justify-content-end">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</section>




<section class="py-5 bg-light">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="fw-semibold mb-0">Link Terkait</h4>
    </div>

    <div class="swiper linkSwiper">
      <div class="swiper-wrapper">
        @foreach($linkTerkait as $link)
        <div class="swiper-slide">
          <a href="{{ $link->link }}" target="_blank" class="text-decoration-none w-100">
            <div class="card border-0 shadow-sm text-center p-3 rounded-3 hover-scale h-100">
              <img src="{{ asset('images/link/'.$link->file_gambar) }}" class="mx-auto mb-2" height="40" alt="{{ $link->nama }}">
              <div class="small text-dark fw-semibold">{{ $link->nama }}</div>
              @if(!empty($link->deskripsi))
              <div class="text-muted small mt-1">{{ $link->deskripsi }}</div>
              @endif
            </div>
          </a>
        </div>
        @endforeach
      </div>

      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
      <div class="swiper-pagination d-md-none"></div>
    </div>
  </div>
</section>









<script type="text/javascript" src="{{asset('website/assets/pages/home.js')}}?v={{identity()['assets_version']}}"></script>


@endsection
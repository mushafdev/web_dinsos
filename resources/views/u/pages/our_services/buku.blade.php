
@extends('u.layouts.master')


@section('content')
<section>
    <div class="">
        <div class="header-section-hero" style="background-image: url('{{asset('website/assets/images/source/event1.png')}}') !important;">
            <div class="header-title text-center d-flex flex-column justify-content-center align-items-center">
                <h5>Layanan Kami /<span class="text-warning"> Buku</span></h5>
                <h1>Publisher Buku</h1>
                <a href="#check" class="btn btn-warning rounded-pill px-5 py-2 fs-4 mt-3 fit-content">Check penawaran kami</a>
                <i class="bi bi-chevron-down fs-1 fw-bolder"></i>
            </div>
        </div>
    </div>
</section>

<section  class="py-5" id="check">
    <div class="container">
      <div class="row d-flex justify-content-center">
            <div class="col-md-8 mb-5">
                <h3 class="fw-semibold">Publishing Made Easy !</h3>
                <h1 class="display-1 fw-semibold">
                    Start Publishing Today & Promote at the Next <span class="text-info">World Book Fair</span>
                </h1>
            </div>
            <div class="col-md-4 text-center">
              <img src="{{asset('website/assets/images/slider/jurnal/journalThumbnail_en.jpg')}}" class="img-fluid" style="border-radius: 30px;box-shadow: 34px -27px 0px 11px;width: 300px;">
            </div>
      </div>
    </div>
</section>

<!-- Info Buku-->
<section id="info-buku" class="py-5">
    <div class="container">
      <div class="section-title text-center">
        <h2 class="mb-2 ">Buku <span class="text-warning">Kami</span></h2>
      </div>
      <div class="row g-4 justify-content-center">
        @foreach ($books as $dt )
        <div class="col-6 col-md-3">
          <div class="blog2colomn-box">
            @if(!empty($dt->file_gambar))
              <img src="{{asset('images/book/thumb/'.$dt->file_gambar)}}"  class="img-fluid mb-0 w-100" alt="{{$dt->nama}}" style="max-height: 300px;object-fit: cover;">
            @else
              <img class="blank-image" src="{{asset('website/assets/images/image-blank.svg')}}"  class="img-fluid mb-0" alt="{{$dt->nama}}" style="max-height: 300px;object-fit: cover;">
              {{-- <div class="me-3"></div> --}}
            @endif
            <div class="blog2colomn-description pt-3">
              <div class="label mb-0">
                  <span  class="label-list">{{$dt->genre}}</span>
              </div>
              <h6>{{$dt->nama}}</h6>
              
              <p class="fw-semibold text-success">Rp. {{number_format($dt->harga, 0, ',', '.');}}</p>
              {{-- <p class="mb-2">SINGLE BLOG HOME – SINGLE BLOG Business Target and Goals By Hendrik Morella May 29,2023 Skill Aenean vel elit scelerisque mauris pellentesque…</p> --}}

              <a href="{{route('product.detail', ['jenis' => 'book', 'slug' => $dt->slug])}}" class="btn btn-primary rounded-pill px-3 mt-3">Baca Lebih Lanjut</a>
            </div>
          </div>
        </div>
        @endforeach
        
      </div>
    </div>
  </section>

<section  class="py-5">
    <div class="container">
      <div class="row d-flex justify-content-center text-white" style="background: #4689B4;border-radius: 30px;padding:30px;">
            <h2 class="fw-semibold">All you need to know</h2>
            <div class="col-md-6 mb-5">
                <h3 class="mb-4">Written in English?</h3>
                <p>e only accept submissions written in English language.</p>
                <p>We are only able to consider one submission at a time during the editorial process.</p>
                <p>TIP: Always use a font that is legible and easy to read. Garamond or Times New Roman are preferred, whereas fonts such as Comic Sans and Broadway are not encouraged.</p>
            </div>
            <div class="col-md-6 text-center">
              <img src="{{asset('website/assets/images/source/rb_93633 1.png')}}" class="img-fluid" style="">
            </div>
      </div>
    </div>
</section>



@endsection
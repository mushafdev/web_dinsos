
@extends('u.layouts.master')


@section('content')
<section>
    <div class="">
        <div class="header-section-hero" style="background-image: url('{{asset('website/assets/images/source/event1.png')}}') !important;">
            <div class="header-title text-center d-flex flex-column justify-content-center align-items-center">
                <h5>Kolaborator /<span class="text-warning"> Lembaga</span></h5>
                <h1>Mitra Lembaga</h1>
                <a href="#check" class="btn btn-warning rounded-pill px-5 py-2 fs-4 mt-3 fit-content">Lihat Mitra kami</a>
                <i class="bi bi-chevron-down fs-1 fw-bolder"></i>
            </div>
        </div>
    </div>
</section>

<section  class="py-5" id="check">
    <div class="container">
      <div class="row d-flex justify-content-center">
            <div class="col-md-12 mb-5">
                <h3 class="display-4 fw-semibold">
                    Kami membawa Visi <span class="text-info">Kolaborasi</span>
                </h3>
                <p>Kami percaya bahwa melalui kolaborasi tercipta sebuah ekosistem pendidikan yang inklusif dan berkelanjutan, meningkatkan akses yang lebih luas, serta menciptakan peluang meningkatnya kualitas pendidikan di Indonesia.</p>
            </div>
      </div>

      <div class="row d-flex justify-content-center">
        @foreach ($data as $dt )
        <div class="col-md-4 mb-4">
            <div class="blog-box">
              @if(!empty($dt->file_gambar))
                <img src="{{asset('images/kolaborator/medium/'.$dt->file_gambar)}}" class="img-fluid mb-0" alt="{{$dt->nama}}" style="height: 300px;width: 100%;object-fit: cover;">
              @else
                <img class="" src="{{asset('website/assets/images/university.png')}}" class="img-fluid mb-0" style="height: 300px;width: 100%;object-fit: cover;">
              @endif
                <div class="blog-description">
                  <h4>{{$dt->nama}}</h4>
                  <a href="{{$dt->link}}" target="_blank" class="btn btn-primary rounded-pill px-3">View Site</a>
                
                </div>
              </div>
        </div>
        @endforeach
       
      </div>
    </div>
</section>



@endsection

@extends('u.layouts.master')


@section('content')

<section>
    <div class="">
        <div class="header-section-hero" style="background-image: url('{{asset('website/assets/images/source/event1.png')}}') !important;">
            <div class="header-title text-center d-flex flex-column justify-content-center align-items-center">
                <h5>Layanan Kami /<span class="text-warning"> Pembuatan Aplikasi</span></h5>
                <h1>Pembuatan Aplikasi</h1>
                <i class="bi bi-chevron-down fs-1 fw-bolder"></i>
            </div>
        </div>
    </div>
</section>

<section  class="py-5" id="check">
    <div class="container">

      <div class="row d-flex justify-content-center">
        @foreach (writingList('aplikasi',15) as $dt )
          <div class="col-12 col-md-4 mb-4">
            <div class="blog-box">
                @if(!empty($dt->file_gambar))
                  <img src="{{asset('images/writing/thumb/'.$dt->file_gambar)}}"  class="img-fluid mb-0 w-100" alt="{{$dt->title}}">
                @else
                  <img class="blank-image" src="{{asset('website/assets/images/image-blank.svg')}}"  class="img-fluid mb-0 w-100" alt="{{$dt->title}}">
                  {{-- <div class="me-3"></div> --}}
                @endif
                <div class="blog-description">
                  <h5>{{$dt->title}}</h5>
    
                  <a href="{{route('writing.detail',$dt->slug)}}" class="btn btn-primary rounded-pill px-3">Baca Lebih Lanjut</a>
                </div>
              </div>
          </div>
        @endforeach
      </div>
    </div>
</section>



@endsection
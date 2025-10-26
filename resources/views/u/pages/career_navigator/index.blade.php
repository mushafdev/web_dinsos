
@extends('u.layouts.master')


@section('content')
<style>
  body {
    background-color: #fefaf4;
    font-family: 'Segoe UI', sans-serif;
  }
  .btn-career {
    width: 100%;
    font-weight: 600;
    color: white;
    border-radius: 10px;
    padding: 10px;
    margin: 8px 0;
  }
  .career-card {
    background-color: #ffa500;
    border-radius: 12px;
    padding: 20px;
    color: #000;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
  }
  .career-card:hover {
    transform: translateY(-3px);
  }
  .career-img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    flex-shrink: 0;
  }
  .section-title {
    font-weight: 700;
    margin-bottom: 20px;
  }
  @media (max-width: 576px) {
    .career-card {
      flex-direction: column !important;
      text-align: center;
    }
    .career-img {
      margin-bottom: 10px;
    }
  }
</style>
<section>
    <div class="">
        <div class="header-section" style="background-image: url('{{asset('website/assets/images/slider/pexels-bradleyhook-123335.webp')}}') !important;">
            <div class="header-title text-center">
                <h2>{{$title}}</h2>
            </div>
        </div>
    </div>
</section>

<section  class="py-5">
    <div class="container py-5">
      <div class="text-center mb-5">
        <h3 class="fw-bold">Let's see where your career will lead</h3>
        <p class="fst-italic">"What career is suitable for you?"</p>
      </div>

      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-3 mb-5">
        @foreach ($jurusans as $dt)
        <div class="col">
          <a href="{{route('career-navigator.search',$dt->slug)}}" class="btn btn-secondary btn-career" style="background: {{$dt->color}};">• {{$dt->nama}}</a>
        </div>
        @endforeach
      </div>

      <h4 class="text-center section-title">Examples of Careers</h4>

      <div class="row gy-4">
        @foreach ($careers as $dt )
        <div  class="col-md-12">
          <a href="{{$dt->link}}" target="_blank">
            <div class="career-card d-flex align-items-center">
              @if (!empty($dt->file_gambar))
               <img src="{{asset('images/career/thumb/'.$dt->file_gambar)}}" class="career-img me-3" alt="{{$dt->nama}}"/>
              @else
                <img src="https://img.icons8.com/ios-filled/100/code.png" class="career-img me-3" alt="Software Engineer"/>
              @endif
              <div>
                <h5 class="fw-bold mb-1 text-dark">{{$dt->nama}}</h5>
                <span class="mb-0 small bg-label" style="background:{{$dt->color}};">{{$dt->jurusan}}</span>
                <p class="mb-0 small">{{deskripsi_berita($dt->deskripsi,200)}}</p>
              </div>
            </div>
          </a>
        </div>  
        @endforeach
        
      </div>
    </div>
</section>



@endsection
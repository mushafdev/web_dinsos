
@extends('u.layouts.master')


@section('content')
<section>
    <div class="">
        <div class="header-section-hero" style="background-image: url('{{asset('website/assets/images/source/event1.png')}}') !important;">
            <div class="header-title text-center d-flex flex-column justify-content-center align-items-center">
                <h5>Layanan Kami / <span class="text-warning"> Jurnal</span></h5>
                <h1>Find the Perfect Journal for Your Research</h1>
                <a href="#jurnal-list" class="btn btn-warning rounded-pill px-5 py-2 fs-4 mt-3 fit-content">Eksplore Jurnal</a>
                <i class="bi bi-chevron-down fs-1 fw-bolder"></i>
            </div>
        </div>
    </div>
</section>

<section  class="py-5" id="jurnal-list">
    <div class="container">
      <div class="section-title text-center">
        <h2 class="mb-2 ">Journal List View</h2>
      </div>
      <div class="row d-flex justify-content-center">
        <div class="col-12 col-md-12">
          @foreach ($data as $dt )
          <div class="jurnal-list mt-5">
            <div class="jurnal-list-item">
              <img src="{{asset('images/jurnal/thumb/'.$dt->file_gambar)}}">
              <div class="description">
                <h5>{{$dt->nama}}</h5>
                <p>{{$dt->deskripsi}}</p>
                <a href="{{$dt->link}}" target="_blank" class="btn btn-warning text-white"><i class="bi bi-chevron-right"></i> Pelajari lebih lanjut</a>
              </div>
            </div>
          </div>  
          @endforeach
          
        </div>
      </div>
    </div>
</section>



@endsection

@extends('u.layouts.master')


@section('content')

<section>
    <div class="">
        <div class="header-section-hero" style="background-image: url('{{asset('website/assets/images/source/event1.png')}}') !important;">
            <div class="header-title text-center d-flex flex-column justify-content-center align-items-center">
                <h5>Layanan Kami /<span class="text-warning"> HKI</span></h5>
                <h1>HKI Publishing Services</h1>
                <i class="bi bi-chevron-down fs-1 fw-bolder"></i>
            </div>
        </div>
    </div>
</section>

<section  class="py-5 bg-warning mt-5">
    <div class="container">
      <div class="row d-flex justify-content-center">
        <div class="col-md-7 mb-5 d-flex justify-content-center flex-column">
            <h1 class="text-primary">Lindungi Karya Anda, Wujudkan Nilai Masa Depan!</h1>
            <a href="" class="btn btn-primary btn-lg fit-content">Kontak Kami</a>
        </div>
        <div class="col-md-5 mb-5">
            <img src="{{asset('website/assets/images/source/hki-image1.jpg')}}" class="img-fluid rounded-3">
        </div>
      </div>
    </div>
</section>

<section id="our-services" class="py-5">
  <div class="container text-center">
    <div class="row g-4">
      <div class="col-6 col-md">
        <div class="service-box wow animate__animated animate__fadeInUp animate__fast">
          <div class="service-box-icon mb-3">
            <i class="bi bi-lightbulb"></i>
          </div>
          <h5>Patent</h5>
          <p>Looks great on all screen sizes, from phones to desktops.</p>
        </div>
      </div>
      <div class="col-6 col-md">

        <div class="service-box wow animate__animated animate__fadeInUp animate__fast">
          <div class="service-box-icon mb-3">
            <i class="bi bi-badge-ad"></i>
          </div>
          <h5>Brand</h5>
          <p>Works seamlessly across all major browsers.</p>

        </div>
        
      </div>
      <div class="col-6 col-md">
        <div class="service-box wow animate__animated animate__fadeInUp animate__fast">
          <div class="service-box-icon mb-3">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>DTLST</h5>
          <p>Security best practices included from the start.</p>
        </div>
      </div>
      <div class="col-6 col-md">
        <div class="service-box wow animate__animated animate__fadeInUp animate__fast">
          <div class="service-box-icon mb-3">
            <i class="bi bi-tools"></i>
          </div>
          <h5>Industrial Design</h5>
          <p>Security best practices included from the start.</p>
        </div>
      </div>
      <div class="col-6 col-md">
        <div class="service-box wow animate__animated animate__fadeInUp animate__fast">
          <div class="service-box-icon mb-3">
            <i class="bi bi-c-circle"></i>
          </div>
          <h5>Copyright</h5>
          <p>Security best practices included from the start.</p>
        </div>
      </div>
    </div>
  </div>
</section>



@endsection
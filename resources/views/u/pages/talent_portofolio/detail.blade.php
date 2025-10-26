
@extends('u.layouts.master')


@section('content')
<style>
    .about-section {
      background-color: #f8f5ef;
      padding: 60px 0;
    }
    .profile-img {
      border-radius: 16px;
      overflow: hidden;
      max-width: 260px;
      margin: 0 auto;
    }
    .profile-img img {
      width: 100%;
      height: auto;
    }
    .about-title {
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 15px;
    }
    .about-text {
      font-size: 1.1rem;
    }
    .highlight {
      font-weight: 700;
      color: #000;
    }
    .entry-section {
      padding: 60px 0;
    }
    .entry-card {
      border-top: 2px solid #f7b733;
      padding: 25px 0;
    }
    .entry-icon {
      width: 50px;
      height: 50px;
    }
    .entry-title {
      font-weight: 600;
      font-size: 1.1rem;
    }
    .entry-desc {
      font-size: 0.95rem;
      color: #555;
    }
    .entry-image {
      width: 120px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
    }
    .entry-footer {
      font-size: 0.85rem;
      color: #666;
    }
    .entry-date {
      font-size: 0.9rem;
      color: #888;
    }


    .no-image-placeholder {
        width: 100%;
        height: 260px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 2px dashed #dee2e6;
        position: relative;
        overflow: hidden;
    }

    .no-image-placeholder::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent 49%, rgba(255,255,255,0.1) 50%, transparent 51%);
        animation: shimmer 3s infinite;
    }

    @media (max-width: 768px) {
      .entry-image {
        margin-top: 10px;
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

<!-- About Section -->
<section class="about-section">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-md-4 text-center">
        <div class="profile-img">
          @if ($talent->file_gambar)
            <img src="{{ asset('images/talent/medium/' . $talent->file_gambar) }}" alt="{{ $talent->nama }}">
          @else
          <div class="no-image-placeholder">
              <div class="no-image-icon">
                <i class="bi bi-person-bounding-box fs-1 text-secondary"></i>
              </div>
              <div class="no-image-text">Foto Tidak Tersedia</div>
          </div>
          @endif
            
        </div>
        <h5 class="mt-3 fw-semibold">{{ $talent->nama }}</h5>
        <p class="text-muted">{{ $talent->jurusan_nama }}</p>
      </div>
      <div class="col-md-8">
        <h2 class="about-title">About</h2>
        <p class="about-text">
          {!! nl2br($talent->deskripsi) !!}
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Entries Section -->
<section class="entry-section">
  <div class="container">

    @forelse ($portofolios as $pf)
    <div class="entry-card row align-items-center gy-3">
      <div class="col-md-1 text-center">
        <img src="https://img.icons8.com/color/96/medal.png" alt="Portofolio" class="entry-icon">
      </div>
      <div class="col-md-7">
        <div class="entry-title">{{ $pf->judul }}</div>
        <div class="entry-desc">{{ $pf->deskripsi }}</div>
      </div>
      <div class="col-md-2 text-md-end text-start">
        <div class="entry-date">{{ \Carbon\Carbon::parse($pf->tgl)->translatedFormat('d M Y') }}</div>
      </div>
      <div class="col-md-2 text-center text-md-end">
        @if ($pf->file_gambar)
        <img src="{{ asset('images/talent/portofolio/thumb/' . $pf->file_gambar) }}" alt="{{ $pf->judul }}" class="entry-image">  
        @endif
        @if($pf->link)
          <div class="entry-footer">
            <a href="{{ $pf->link }}" target="_blank">Lihat</a>
          </div>
        @endif
      </div>
    </div>
    @empty
      <p class="text-muted">Belum ada portofolio tersedia.</p>
    @endforelse


  </div>
</section>



@endsection
@extends('u.layouts.master')

@section('content')
<style>
    body {
      background-color: #fff;
      font-family: 'Segoe UI', sans-serif;
    }
    .portfolio-title {
      font-weight: 700;
      font-size: 2.5rem;
    }
    .portfolio-subtitle {
      font-size: 1.5rem;
      color: #444;
      margin-bottom: 40px;
    }
    .card-student {
      border: none;
      text-align: center;
      transition: all 0.3s ease;
      background-color: transparent;
    }
    .card-student img {
      border-radius: 10px;
      object-fit: cover;
      width: 100%;
      height: 260px;
    }
    .student-name {
      font-weight: 600;
      margin-top: 15px;
      font-size: 1.1rem;
    }
    .student-major {
      font-size: 0.95rem;
      color: #444;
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
</style>

<section>
    <div class="">
        <div class="header-section" style="background-image: url('{{ asset('website/assets/images/slider/pexels-bradleyhook-123335.webp') }}') !important;">
            <div class="header-title text-center">
                <h2>{{ $title }}</h2>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container py-5 text-center">
        <h1 class="portfolio-title">Student Digital Portfolio</h1>
        <p class="portfolio-subtitle">Skills &amp; Achievements</p>

        <div class="row g-4 justify-content-center">
            @forelse($talents as $item)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('talent-portofolio.detail', ($item->id)) }}" class="text-decoration-none text-dark">
                        <div class="card-student">
                          @if ($item->file_gambar)
                            <img src="{{ asset('images/talent/medium/' . $item->file_gambar) }}" alt="{{ $item->nama }}">
                          @else
                          <div class="no-image-placeholder">
                              <div class="no-image-icon">
                                <i class="bi bi-person-bounding-box fs-1 text-secondary"></i>
                              </div>
                              <div class="no-image-text">Foto Tidak Tersedia</div>
                          </div>
                          @endif
                            
                            <div class="student-name">{{ $item->nama }}</div>
                            <div class="student-major">{{ $item->jurusan_nama }}</div>
                        </div>
                    </a>
                </div>
            @empty
                <p class="text-muted">Belum ada talent tersedia.</p>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $talents->links() }}
        </div>
    </div>
</section>
@endsection


@extends('u.layouts.master')


@section('content')
<style>
     .social-share {
            background: linear-gradient(135deg, #808080 0%, #b5b5b5 100%);
            border-radius: 15px;
            padding: 1.5rem;
            color: white;
        }
        
        .social-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: white;
            transition: transform 0.3s ease;
            font-size: 23px;
        }
        
        .social-btn:hover {
            transform: translateY(-3px);
            color: white;
        }
        
        .facebook { background: #3b5998; }
        .twitter { background: #1da1f2; }
        .whatsapp { background: #25d366; }
        .telegram { background: #0088cc; }
        .linkedin { background: #0077b5; }
</style>
<section>
    <div class="">
        <div class="header-section" style="background-image: url('{{asset('website/assets/images/slider/pexels-bradleyhook-123335.webp')}}') !important;">
            <div class="header-title text-center">
                <h2>Detail Info</h2>
            </div>
        </div>
    </div>
</section>

<section  class="py-5" id="check">
    <div class="container px-md-5">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <article class="bg-white rounded-4 shadow-sm p-4 mb-4 pt-0">
                    <!-- Category Badge -->

                    <!-- Title -->
                    <h2 class="fw-bold mb-4 lh-base">{{$writing->title}}</h2>

                    <!-- Meta Info -->
                    <div class="row align-items-center mb-4 news-meta">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div>
                                    <div class="fw-semibold text-dark">Penulis</div>
                                    <div>{{$writing->writer}}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mt-3 mt-md-0">
                            <div class="d-flex flex-column flex-md-row justify-content-md-end">
                                <div class="me-md-3 mb-1 mb-md-0">
                                    <i class="fas fa-calendar me-1"></i>{{tgl_indo_datetime($writing->published_at)}}
                                </div>
                                <div class="mb-0">
                                    <span class="article-category">Berita</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Featured Image -->
                    @if (!empty($writing->file_gambar))
                        <div class="mb-4">
                            <img src="{{asset('images/writing/original/'.$writing->file_gambar)}}" 
                                    alt="{{$writing->title}}" class="img-fluid hero-image w-100">
                        </div>
                        
                    @endif

                    <!-- Content -->
                    <div class="content-text">
                        {!!preg_replace('/font-family:[^;"]+;?/i', '', $writing->content)!!}
                    </div>

                    <!-- Tags -->
                    @if (!empty($writing->tag))
                        <div class="mt-4 pt-3 border-top">
                            <div class="d-flex flex-wrap gap-2">
                                @foreach (explode(',', $writing->tag) as $tag)
                                    <span class="badge bg-light text-dark">#{{ trim($tag) }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </article>

                <!-- Related Articles -->
                {{-- <div class="bg-white rounded-4 shadow-sm p-4">
                    <h4 class="fw-bold mb-4">Berita Terkait</h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card related-card h-100">
                                <img src="https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=400&h=200&fit=crop" 
                                        class="card-img-top related-img" alt="Tech">
                                <div class="card-body">
                                    <h6 class="card-title">Startup Teknologi Indonesia Raih Pendanaan Seri A</h6>
                                    <p class="card-text text-muted small">Beberapa startup teknologi Indonesia berhasil meraih pendanaan signifikan...</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">26 Juli 2025</small>
                                        <a href="#" class="btn btn-outline-primary btn-sm">Baca</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card related-card h-100">
                                <img src="https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=400&h=200&fit=crop" 
                                        class="card-img-top related-img" alt="Data">
                                <div class="card-body">
                                    <h6 class="card-title">Keamanan Data di Era Digital: Tantangan Baru</h6>
                                    <p class="card-text text-muted small">Meningkatnya ancaman siber menuntut strategi keamanan yang lebih canggih...</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">25 Juli 2025</small>
                                        <a href="#" class="btn btn-outline-primary btn-sm">Baca</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Social Share -->
                <div class="social-share mb-4">
                <h5 class="fw-bold mb-3">Bagikan Artikel</h5>
                <div class="d-flex gap-2 flex-wrap">
                    {{-- Facebook --}}
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                    target="_blank" class="social-btn facebook" title="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>

                    {{-- Twitter / X --}}
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($writing->title) }}"
                    target="_blank" class="social-btn twitter" title="Twitter">
                        <i class="bi bi-twitter-x"></i>
                    </a>

                    {{-- WhatsApp --}}
                    <a href="https://wa.me/?text={{ urlencode($writing->title . ' ' . url()->current()) }}"
                    target="_blank" class="social-btn whatsapp" title="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>

                    {{-- Telegram --}}
                    <a href="https://t.me/share/url?url={{ urlencode(url()->current()) }}&text={{ urlencode($writing->title) }}"
                    target="_blank" class="social-btn telegram" title="Telegram">
                        <i class="bi bi-telegram"></i>
                    </a>

                    {{-- LinkedIn --}}
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}"
                    target="_blank" class="social-btn linkedin" title="LinkedIn">
                        <i class="bi bi-linkedin"></i>
                    </a>
                </div>
            </div>

            @include('u.component.sidebar')

            </div>
        </div>

    </div>
</section>





@endsection
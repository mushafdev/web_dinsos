
@extends('u.layouts.master')


@section('content')
<!-- GLightbox CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.2.0/css/glightbox.min.css">

<style>
    .photo-grid {
    }
    
    .photo-item {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
        background: white;
    }
    
    .photo-item:hover {
        transform: scale(1.05);
    }
    
    .photo-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .photo-item:hover img {
        transform: scale(1.1);
    }
    
    
    
    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .photo-caption {
        padding: 1rem;
        background: white;
        border-top: 1px solid #eee;
    }
    
    .photo-caption h6 {
        margin-bottom: 0.5rem;
        color: #333;
        font-weight: 600;
    }
    
    .photo-caption p {
        margin: 0;
        color: #666;
        font-size: 0.9rem;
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

<section class="py-5 p-3 bg-white">
  <div class="container">
       <div class="row  mb-4">
            <a href="{{route('gallery')}}" class="text-secondary mb-4 text-decoration-none">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Album
            </a>
            <div class="col-md-12">
                <div id="photosGrid" class="photo-grid">
                    <h2 class="text-white mb-4" id="albumTitle"></h2>
                    <div class="row g-4" id="photoContainer">
                        @foreach ($galleries as $dt )
                            <div class="col-sm-6 col-md-4 col-lg-3 fade-in">
                                <div class="photo-item">
                                    <a href="{{asset('images/galleries/'.$dt->file)}}" class="glightbox" data-title="{{$dt->caption}}" data-description="{{$dt->description}}">
                                        <img src="{{asset('images/galleries/'.$dt->file)}}" alt="{{$dt->caption}}" loading="lazy">
                                    </a>
                                    @if ($dt->caption || $dt->description)
                                        <div class="photo-caption">
                                            <h6>{{$dt->caption}}</h6>
                                            <p>{{$dt->description}}</p>
                                        </div>
                                    @endif
                                </div>    
                            </div>
                        @endforeach
                        
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.2.0/js/glightbox.min.js"></script>
<script type="text/javascript" src="{{asset('website/assets/pages/gallery.js')}}?v={{identity()['assets_version']}}"></script>

@endsection


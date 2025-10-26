
@extends('u.layouts.master')


@section('content')
<style>
     .album-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 15px;
        transition: all 0.3s ease;
        cursor: pointer;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    }
    
    .album-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }
    
    .album-cover {
        height: 250px;
        background-size: cover;
        background-position: center;
        position: relative;
        overflow: hidden;
    }
    
    .album-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgb(255 254 15 / 27%), rgb(254 254 15 / 38%));
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .album-card:hover .album-overlay {
        opacity: 1;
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
          
            <div class="col-md-12">
                <div id="albumsList" class="row g-4">
                    @foreach ($albums as $dt )
                        <a href="{{route('gallery.show',$dt->id)}}" class="col-lg-4 col-md-6">
                            <div class="album-card">
                                <div class="album-cover" style="background-image: url('{{asset('images/albums/'.$dt->file)}}');">
                                    <div class="album-overlay">
                                        <i class="bi bi-images text-white" style="font-size: 3rem;"></i>
                                    </div>
                                </div>
                                <div class="card-body p-4">
                                    <h5 class="card-title mb-3 text-dark">
                                        <i class="bi bi-tag text-success me-2"></i>{{$dt->title}}
                                    </h5>
                                    <p class="card-text text-muted">{{$dt->description}}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="bi bi-image me-1"></i>{{$dt->images_count}} Foto
                                        </small>
                                        <small class="text-primary">
                                            <i class="bi bi-arrow-right"></i>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </a>    
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>

@endsection



@extends('u.layouts.master')


@section('content')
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
          
            <div class="col-md-8">
                <h5 class="fw-bold mb-3">Berita Terbaru</h5>
                <div class="row">
                    @foreach ($writings as $dt)
                        <a href="{{route('writing.detail',$dt->slug)}}" class="col-md-6 mb-5">
                            <div class="blog-box">
                                @if(!empty($dt->file_gambar))
                                    <img src="{{asset('images/writing/thumb/'.$dt->file_gambar)}}"  class="img-fluid mb-0 w-100" alt="{{$dt->title}}">
                                @else
                                    <img class="blank-image" src="{{asset('website/assets/images/image-blank.svg')}}"  class="img-fluid mb-0" alt="{{$dt->title}}">
                                @endif
                                <div class="blog-description">
                                    <div class="label">
                                        @foreach ( $dt->kategories as $k)
                                        <span href="#" class="label-list">{{$k->kategori}}</span>
                                        @endforeach
                                    </div>
                                <h5>{{$dt->title}}</h5>
                                <p class="text-secondary"> <span><i class="bi bi-clock"></i> {{tgl_indo(DatetimeToDate($dt->published_at))}}</span></p>
                                </div>
                            </div>
                        </a>
                    @endforeach

                    <div class="d-flex justify-content-center mt-4">
                        {{ $writings->links() }}
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                @include('u.component.sidebar')
            </div>

        </div>
    </div>
</section>

@endsection


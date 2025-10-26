
@extends('u.layouts.master')


@section('content')
<section>
    <div class="">
        <div class="header-section" style="background-image: url('{{asset('website/assets/images/slider/pexels-bradleyhook-123335.webp')}}') !important;">
            <div class="header-title text-center">
                <h2>{{$page->title}}</h2>
            </div>
        </div>
    </div>
</section>

<section class="py-5 p-3">
  <div class="container">
       <div class="row mb-4">
            <div class="col-md-12">
                {!! $page->content !!}
            </div>

        </div>
    </div>
</section>

@endsection


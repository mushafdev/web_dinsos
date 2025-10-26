@foreach ($writings as $dt )
    <div class="col-12 col-md-4 mb-4">
    <div class="writing-box">
        @if(!empty($dt->file_gambar))
        <img src="{{asset('images/writing/thumb/'.$dt->file_gambar)}}">
        @else
        <img class="blank-image" src="{{asset('website/assets/images/image-blank.svg')}}">
        {{-- <div class="me-3"></div> --}}
        @endif
    <div class="description">
        <div class="label">
            @foreach ( $dt->kategories as $k)
            <a href="#" class="label-list">{{$k->kategori}}</a>
            @endforeach
        </div>
        <h6>{{$dt->title}}</h6>
        <p>
            <span><i class="bi bi-clock"></i> {{tgl_indo(DatetimeToDate($dt->published_at))}}</span>
            <span><i class="bi bi-person-bounding-box"></i> {{$dt->admin}}</span>
        </p>
        <a href="{{route('writing.detail',$dt->slug)}}" class="text-warning btn-sm fit-content"><i class="bi bi-chevron-right"></i> Baca lebih lanjut</a>
        </div>
    </div>
    </div>
@endforeach
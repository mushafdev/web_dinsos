<!-- Popular Articles -->
@php
    $others= DB::table('writings')
    ->join('admins', 'admins.user_id', '=', 'writings.writer_id')
    ->where('writings.status', 'published')
    ->select('writings.*', 'admins.nama as admin')
    ->orderBy('writings.published_at', 'desc')
    ->limit(8)->get(); 
@endphp
<div class="bg-white rounded-4 shadow-sm p-4 mb-4 pt-0">
    <h5 class="fw-bold mb-3">Berita Lainnya</h5>
    <div class="list-group list-group-flush">
        @foreach ($others as $dt)
            <a href="{{route('writing.detail', $dt->slug)}}" class="list-group-item list-group-item-action border-0 px-0">
                <div class="d-flex">
                    @if($dt->file_gambar)
                        <img src="{{asset('images/writing/medium/'.$dt->file_gambar)}}" 
                                class="rounded me-3" style="width: 60px; height: 45px; object-fit: cover;" alt="{{$dt->title}}">
                    @else
                        <div class="article-no-image d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 45px;">
                            <i class="bi bi-image fs-1 text-muted"></i>
                        </div>
                    @endif
                    <div class="flex-grow-1">
                        <h6 class="mb-1 lh-sm">{{$dt->title}}</h6>
                        <small class="text-muted">{{tgl_indo_datetime($dt->published_at)}}</small>
                    </div>
                </div>
            </a>
            
        @endforeach
    </div>
</div>
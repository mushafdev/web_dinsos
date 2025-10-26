@extends('a.layouts.master')
@section('content')
<div class="page-title">
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>{{$title}}</h3>
            <p class="text-subtitle text-muted"></p>
        </div>
    </div>
</div>
<div class="page-content"> 
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title">
                        Data {{$title}}
                    </h5>
                </div>
                <div>
                    @can('writings-create')
                    <a href="{{route('writings.create')}}" class="btn icon icon-left btn-success">
                        <i class="bi bi-plus-circle"></i> Create</a>
                        
                    @endcan
                </div>

            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="table" data-list="{{route('writings.get_writings')}}" data-url="{{route('writings.index')}}">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Gambar</th>
                                <th>Judul</th>
                                {{-- <th>Kategori</th> --}}
                                <th>Status</th>
                                <th>Waktu Publish</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody> 
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </section>
</div>
<div id="kategori_data" data-list='@json($kategories)'></div>
<script src="{{asset('app/assets/pages/writings/writings_list.js')}}?v={{identity()['assets_version']}}"></script>
@endsection
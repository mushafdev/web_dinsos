@extends('a.layouts.master')
@section('content')
<div class="page-title">
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3 class="text-title">{{$title}}</h3>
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
                </div>

            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="table" data-list="{{route('inbox.get_inbox')}}" data-url="{{route('inbox.index')}}">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>email</th>
                                <th>Subject</th>
                                <th>Pesan</th>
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

<div class="modal fade text-left" id="modal" tabindex="-1" role="dialog"
    aria-labelledby="modalAdd" aria-hidden="true">
    <div class="modal-dialog modal-md"
        role="document">
        <div class="modal-content">
            <div class="modal-load">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <div class="modal-header">
                <h4 class="modal-title" id="form-title">Form  </h4>
                <button type="button" class="close" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <form  id="form" name="form" data-index="{{route('inbox.index')}}" data-get-data="{{route('inbox.get_data')}}">
                {{csrf_field()}}
                <input type="hidden" id="id" name="id" readonly />
                <input type="hidden" id="param" name="param" readonly />
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="nama">Nama<span class="text-danger ms-0">*</span> </label>
                            <div class="form-group">
                                <input id="nama" name="nama" type="text" placeholder="Nama" class="form-control" required>
                            </div>
                        </div>
                       
                        <div class="col-md-12">
                            <label for="deskripsi">Deskripsi<span class="text-danger ms-0"></span> </label>
                            <div class="form-group">
                                <textarea id="deskripsi" name="deskripsi" type="text" placeholder="Deskripsi" class="form-control"></textarea>
                            </div>
                        </div> 
                        <div class="col-md-12">
                            <label for="link">Link<span class="text-danger ms-0"></span> </label>
                            <div class="form-group">
                                <input id="link" name="link" type="text" placeholder="Link" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label for="file_gambar">Gambar<span class="text-danger ms-0"></span> </label>
                            <div class="form-group">
                                <input type="file" id="file_gambar" name="file_gambar" accept="image/*"  placeholder="Testimoni" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary"
                        data-bs-dismiss="modal">
                        <i class="bx bx-x d-block d-sm-none"></i>
                        <span class="d-none d-sm-block">Close</span>
                    </button>
                    <button type="button" id="save" class="btn icon icon-left btn-primary"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{asset('app/assets/pages/inbox/inbox_list.js')}}?v={{identity()['assets_version']}}"></script>
@endsection
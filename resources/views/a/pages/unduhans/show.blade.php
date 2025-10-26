@extends('a.layouts.master')
@section('content')
<div class="page-title">
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3 class="text-title">{{$title}} {{$unduhan->nama}} </h3>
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
                        {{$unduhan->nama}}
                    </h5>
                </div>
                <div>
                    <button class="btn icon icon-left btn-success" id="addTable" data-bs-toggle="modal" data-bs-target="#modalTable">
                        <i class="bi bi-plus-circle"></i> Tambah Table</button>
                </div>

            </div>
            <div class="card-body">
                @forelse ($unduhan_tables as $dt )
                    <div class="table-container mb-5" data-table-id="{{$dt->id}}">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <h6 class="text-secondary">{{$dt->judul}}</h6>
                                <p class="text-muted mb-0">(Urutan : {{$dt->urutan}}). {{$dt->deskripsi}}</p>
                            </div>
                            <div>
                                <button class="btn btn-light btn-sm btn-edit-table" data-id="{{encrypt0($dt->id)}}" data-bs-toggle="modal" data-bs-target="#modalTable">
                                <i class="bi bi-pencil"></i> Edit Tabel
                                </button>
                                <button class="btn btn-danger btn-sm btn-delete-table" data-id="{{encrypt0($dt->id)}}">
                                <i class="bi bi-trash"></i> Hapus Tabel
                                </button>

                                <button class="btn btn-primary btn-sm btn-add-row" data-table-id="{{encrypt0($dt->id)}}" data-bs-toggle="modal" data-bs-target="#modalRow">
                                    <i class="bi bi-plus-lg"></i> Tambah File
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered mb-2">
                                <thead>
                                    <tr>
                                        <th style="width:50px;">No.</th>
                                        <th>Judul</th>
                                        <th>Link</th>
                                        <th>File</th>
                                        <th style="width:50px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($dt->unduhan_table_rows as $dd)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$dd->nama}}</td>
                                            <td>
                                                @if($dd->link)
                                                    <a href="{{$dd->link}}" target="_blank">Link</a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if($dd->file)
                                                    <a href="{{asset('files/unduhan/'.$dd->file)}}" target="_blank">Lihat File</a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center align-items-center gap-1">
                                                    <button class="btn btn-light btn-sm btn-edit-row" data-id="{{encrypt0($dd->id)}}" data-table-id="{{encrypt0($dt->id)}}" data-bs-toggle="modal" data-bs-target="#modalRow">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button class="btn btn-danger btn-sm btn-delete-row" data-id="{{encrypt0($dd->id)}}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Tidak ada data</td>
                                        </tr>
                                        
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Belum ada Tabel</p>
                    </div>
                @endforelse

            </div>
        </div>

    </section>
</div>

<div class="modal fade text-left" id="modalTable" tabindex="-1" role="dialog"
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
            <form  id="formTable" name="formTable" data-index="{{route('unduhans.show',encrypt0($unduhan->id))}}" data-store="{{route('unduhans.table.store')}}" data-get-data="{{route('unduhans.table.get_data')}}">
                {{csrf_field()}}
                <input type="hidden" id="id_table" name="id_table" readonly />
                <input type="hidden" id="param_table" name="param_table" readonly />
                <input type="hidden" id="unduhan_id" name="unduhan_id" value="{{encrypt0($unduhan->id)}}" readonly />

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="judul">Judul Tabel<span class="text-danger ms-0">*</span> </label>
                            <div class="form-group">
                                <input id="judul" name="judul" type="text" placeholder="Judul" class="form-control" required>
                            </div>
                        </div>
                       
                        <div class="col-md-12">
                            <label for="urutan">Urutan<span class="text-danger ms-0">*</span> </label>
                            <div class="form-group">
                                <input id="urutan" name="urutan" type="number" placeholder="0" class="form-control" required>
                            </div>
                        </div>
                       
                        <div class="col-md-12">
                            <label for="deskripsi">Deskripsi<span class="text-danger ms-0"></span> </label>
                            <div class="form-group">
                                <textarea id="deskripsi" name="deskripsi" type="text" placeholder="Deskripsi" class="form-control"></textarea>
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
                    <button type="button" id="saveTable" class="btn icon icon-left btn-primary"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade text-left" id="modalRow" tabindex="-1" role="dialog"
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
                <h4 class="modal-title" id="form-title-row">Form  </h4>
                <button type="button" class="close" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <form  id="formRow" name="formRow" data-index="{{route('unduhans.show',encrypt0($unduhan->id))}}" data-store="{{route('unduhans.row.store')}}" data-get-data="{{route('unduhans.row.get_data')}}">
                {{csrf_field()}}
                <input type="hidden" id="id_row" name="id_row" readonly />
                <input type="hidden" id="param_row" name="param_row" readonly />
                <input type="hidden" id="unduhan_table_id" name="unduhan_table_id"  readonly />

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="nama">Nama File<span class="text-danger ms-0">*</span> </label>
                            <div class="form-group">
                                <input id="nama" name="nama" type="text" placeholder="Nama File" class="form-control" required>
                            </div>
                        </div>
                       
                        <div class="col-md-12">
                            <label for="link">Link<span class="text-danger ms-0">*</span> </label>
                            <div class="form-group">
                                <input id="link" name="link" type="text" placeholder="Link File" class="form-control">
                            </div>
                        </div>
                       
                        <div class="col-md-12">
                            <label for="file">File<span class="text-info ms-0">*Harus PDF</span> </label>
                            <div class="form-group">
                                <input type="file" id="file" name="file" accept="application/pdf"  class="form-control"></input>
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
                    <button type="button" id="saveRow" class="btn icon icon-left btn-primary"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{asset('app/assets/pages/unduhans/unduhans.js')}}?v={{identity()['assets_version']}}"></script>
@endsection
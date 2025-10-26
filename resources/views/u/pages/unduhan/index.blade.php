
@extends('u.layouts.master')


@section('content')
<style>
    .accordion-button {
        background: #15527f;
        color: #FFF;
        font-weight: 500;
        border: none;
        box-shadow: none;
    }
    .accordion-button:not(.collapsed) {
        background: #15527f;
        color: #ffffff;
    }
    .accordion-button::after {
        filter: invert(1);
    }
    .accordion-button:focus {
        box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.15);
    }
    .table th {
        background: #f8f9fa;
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
    }
    .download-btn {
        transition: all 0.2s ease;
    }
    .download-btn:hover {
        transform: translateY(-1px);
    }
    .accordion-item {
        border: 1px solid #e3e6f0;
        margin-bottom: 0.5rem;
        border-radius: 0.5rem !important;
    }
    .accordion-item:first-of-type .accordion-button {
        border-radius: 0.5rem 0.5rem 0 0;
    }
    .accordion-item:last-of-type .accordion-collapse {
        border-radius: 0 0 0.5rem 0.5rem;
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
                <div class="accordion" id="downloadAccordion">
                    @foreach ($unduhans as $dt)
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#{{$dt->slug}}">
                                <i class="bi bi-file-earmark-text me-2"></i>
                                {{$dt->nama}}
                            </button>
                        </h2>
                        <div id="{{$dt->slug}}" class="accordion-collapse collapse {{$loop->iteration==1?'show':''}}" data-bs-parent="#downloadAccordion">
                            <div class="accordion-body p-0">
                                @foreach ($dt->tables as $table)
                                <h6 class="px-3 pt-3 mb-0 text-primary fw-bolder">{{$table->judul}}</h6>
                                <small class="px-3 text-muted">{{$table->deskripsi}}</small>
                                <div class="table-responsive mt-3">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th width="10%">No</th>
                                                <th width="60%">Judul</th>
                                                <th width="30%" class="text-center">Download</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($table->rows as $row )
                                            <tr>
                                                <td>{{$loop->iteration}}</td>
                                                <td>{{$row->nama}}</td>
                                                <td class="text-center">
                                                    @if (!empty($row->file))
                                                    <a href="{{asset('files/unduhan/'.$row->file)}}" target="_blank" class="btn btn-outline-primary btn-sm download-btn">
                                                        <i class="bi bi-download me-1"></i>PDF
                                                    </a>    
                                                    @endif
                                                    @if (!empty($row->link))
                                                    <a href="{{$row->link}}" target="_blank" class="btn btn-outline-secondary btn-sm download-btn">
                                                        <i class="bi bi-link me-1"></i>Link 
                                                    </a>    
                                                    @endif
                                                    
                                                </td>
                                            </tr>    
                                            @endforeach
                                            
                                        </tbody>
                                    </table>
                                </div>
                                    
                                @endforeach
                            </div>
                        </div>
                    </div>    
                    @endforeach
                    
                </div>
            </div>

        </div>
    </div>
</section>

@endsection


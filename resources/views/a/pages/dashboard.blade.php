
@extends('a.layouts.master')
@section('content')
<script src="{{asset('app/assets/extensions/apexcharts/apexcharts.min.js')}}"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<div class="page-title">
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Dashboard</h3>
            <p class="text-subtitle text-muted">{{identity()['title']}}</p>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<div class="page-content"> 
    <section class="row">
        <div class="col-12 col-lg-12">
            <div class="row">
                <div class="col-6 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-center ">
                                    <div class="stats-icon purple mb-2">
                                        <i class="iconly-boldEdit"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total Berita</h6>
                                    <h6 class="font-extrabold mb-0">{{$tot_writing}}</h6>
                                </div>
                            </div> 
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-4 col-md-6">
                    <div class="card"> 
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-center ">
                                    <div class="stats-icon blue mb-2">
                                        <i class="iconly-boldDocument"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total Unduhan</h6>
                                    <h6 class="font-extrabold mb-0">{{$tot_unduhans}}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-center ">
                                    <div class="stats-icon green mb-2">
                                        <i class="iconly-boldUser"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total Galeri</h6>
                                    <h6 class="font-extrabold mb-0">{{$tot_galleries}}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-8">
            <div class="card p-5">
              <h4>Grafik Pengunjung</h4>
                <!-- Filter Waktu -->
              <div class="row mb-3">
                <div class="col-md-6">
                    <label for="range" class="form-label ">Filter Waktu</label>
                    <select id="range" class="form-select">
                        <option value="7days">7 Hari Terakhir</option>
                        <option value="today">Hari Ini</option>
                        <option value="month">Bulan Ini</option>
                        <option value="custom">Custom Range</option>
                    </select>
                </div>
              </div>

              <!-- Custom Datepicker (Hidden by default) -->
              <div id="custom-date" class="row mb-3" style="display: none;">
                  <div class="col-md-4">
                      <input type="text" id="start" class="form-control" placeholder="Mulai">
                  </div>
                  <div class="col-md-4">
                      <input type="text" id="end" class="form-control" placeholder="Selesai">
                  </div>
                  <div class="col-md-4">
                      <button id="apply" class="btn btn-primary w-100">Terapkan</button>
                  </div>
              </div>

              <!-- Grafik Kunjungan -->
              <div id="visitorChart" class="mt-4"></div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
          <div class="card p-5">
            <h4 class="mb-3">Statistik Jenis Perangkat</h4>
            <div id="devicePieChart"></div>
          </div>
        </div>

        <div class="col-12 col-lg-12">
          <div class="card p-5">
            <h4 class="mt-4">5 Halaman Paling Sering Dikunjungi</h4>
            <ul id="topPages" class="list-group"></ul>
          </div>
        </div>
    </section>
</div>
<script src="{{asset('app/assets/pages/dashboard.js')}}?v={{identity()['assets_version']}}"></script>
@endsection
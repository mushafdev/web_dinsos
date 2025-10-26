
@extends('u.layouts.master')


@section('content')
<script src="https://cdn.amcharts.com/lib/5/index.js"></script>
<script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
<script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #fff;
    }
    .panel-box {
        background-color: #fbf8ee;
        border: 1px solid #aaa;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    .panel-header {
        background-color: orange;
        color: #fff;
        font-weight: bold;
        padding: 12px 20px;
    }
    .form-label {
        font-weight: 500;
    }
    .btn-daftar {
        background: linear-gradient(to right, orange, red);
        border: none;
        color: #fff;
        padding: 8px 25px;
        font-weight: bold;
        border-radius: 5px;
    }
    .stat-label {
        font-size: 1.1rem;
        font-weight: 600;
    }
    .stat-desc {
        font-size: 0.95rem;
        color: #333;
    }
    .divider {
        border-top: 3px solid #2e2e4e;
        width: 100px;
        margin-top: 8px;
    }
    #chartdiv {
        width: 100%;
        height: 280px;
    }
    .stat-box {
        margin-bottom: 25px;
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

<section  class="py-5">
    <div class="container py-5">
        <!-- Form Registrasi Alumni -->
        <div class="panel-box">
            <div class="panel-header">Form Registrasi Alumni SMKN 5 Barru</div>
            @if(session('success'))
              <div class="alert alert-success m-3">
                  {{ session('success') }}
              </div>
            @endif

            @if($errors->any())
              <div class="alert alert-danger">
                  <ul class="mb-0">
                      @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                      @endforeach
                  </ul>
              </div>
            @endif
            <div class="p-4">
              <form action="{{ route('tracer-study.store') }}" method="POST">
              @csrf
                <div class="row">
                    <div class="col-md-6">

                        <label for="nama">Nama<span class="text-danger ms-0">*</span> </label>
                        <div class="form-group">
                            <input id="nama" name="nama" type="text" placeholder="Nama" class="form-control" required>
                        </div>

                        <label for="nisn">NISN </label>
                        <div class="form-group">
                            <input id="nisn" name="nisn" type="text" placeholder="NISN" class="form-control">
                        </div>


                        <label for="kontak">Kontak </label>
                        <div class="form-group">
                            <input id="kontak" name="kontak" type="text" placeholder="Kontak" class="form-control">
                        </div>

                        <label for="alamat">Alamat<span class="text-danger ms-0"></span> </label>
                        <div class="form-group">
                            <textarea id="alamat" name="alamat" type="text" placeholder="Alamat" class="form-control"></textarea>
                        </div>
                    </div>
                    
                    <div class="col-md-6">

                        <label for="jurusan_id">Jurusan <span class="text-danger ms-0">*</span> </label>
                        <div class="form-group">
                            <select id="jurusan_id" name="jurusan_id" class="form-control" required>
                                <option value="">Pilih Jurusan</option>
                                @foreach($jurusans as $jurusan)
                                    <option value="{{$jurusan->id}}">{{$jurusan->nama}}</option>
                                @endforeach
                            </select>
                        </div>

                        <label for="kerja_kuliah">Kerja/Kuliah<span class="text-danger ms-0">*</span> </label>
                        <div class="form-group">
                            <select id="kerja_kuliah" name="kerja_kuliah" class="form-control" required>
                                <option value="">Pilih</option>
                                <option value="Kerja">Kerja</option>
                                <option value="Kuliah">Kuliah</option>
                            </select>
                        </div>
                        
                        <label for="instansi_universitas">Instansi/Universitas<span class="text-danger ms-0">*</span> </label>
                        <div class="form-group">
                            <input id="instansi_universitas" name="instansi_universitas" type="text" placeholder="Instansi/Universitas" class="form-control" required>
                        </div>
                    </div> 
                </div>
                <div class="text-center mt-4">
                  <button type="submit" class="btn-daftar">Daftar</button>
                </div>
            </form>
            </div>
        </div>

        <!-- Statistik Alumni -->
        <div class="panel-box">
            <div class="panel-header">Daftar Alumni SMKN 5 Barru</div>
            <div class="row p-4 align-items-center">
            <div class="col-md-6">
                <div class="stat-box">
                    <div class="text-danger fs-4 fw-bold">{{ $kuliahPercent }}%</div>
                    <div class="stat-label">
                        Alumni Melanjutkan Karir ke Bangku Kuliah ({{ $kuliahCount }} orang)
                    </div>
                    <div class="divider"></div>
                </div>
                <div class="stat-box">
                    <div class="text-warning fs-4 fw-bold">{{ $kerjaPercent }}%</div>
                    <div class="stat-label">
                        Alumni Melanjutkan Karir ke Dunia Kerja ({{ $kerjaCount }} orang)
                    </div>
                    <div class="divider"></div>
                </div>
            </div>
            <div class="col-md-6">
                <div id="chartdiv"></div>
            </div>
            </div>
        </div>
    </div>

</section>
<script>
  am5.ready(function() {
    let root = am5.Root.new("chartdiv");
    root.setThemes([am5themes_Animated.new(root)]);

    let chart = root.container.children.push(
      am5percent.PieChart.new(root, {
        innerRadius: am5.percent(40),
        layout: root.verticalLayout
      })
    );

    let series = chart.series.push(
      am5percent.PieSeries.new(root, {
        valueField: "value",
        categoryField: "category",
        alignLabels: false
      })
    );

    series.slices.template.setAll({
      cornerRadius: 10,
      innerCornerRadius: 7,
      tooltipText: "{category}: {value} orang",
      fillOpacity: 1
    });

    const kuliah = {{ $kuliahCount }};
    const kerja = {{ $kerjaCount }};
    const total = kuliah + kerja;

    const data = [
      { category: "Kuliah", value: kuliah },
      { category: "Kerja", value: kerja }
    ];

    series.data.setAll(data);

    series.slices.each(function(slice) {
      let category = slice.dataItem.dataContext.category;
      if (category === "Kuliah") {
        slice.set("fill", am5.color("#e53935"));
        slice.set("stroke", am5.color("#e53935"));
      } else if (category === "Kerja") {
        slice.set("fill", am5.color("#fbc02d"));
        slice.set("stroke", am5.color("#fbc02d"));
      }
    });

    // Remove default labels
    series.labels.template.setAll({ forceHidden: true });

    // Add custom labels
    series.bullets.push(function(root, series, dataItem) {
      let val = dataItem.get("value");
      let percent = ((val / total) * 100).toFixed(1);
      return am5.Bullet.new(root, {
        sprite: am5.Label.new(root, {
          text: dataItem.get("category") + ": " + percent + "%",
          centerX: am5.percent(50),
          centerY: am5.percent(50),
          fontSize: 16,
          fill: am5.color(0xff0000),
          background: am5.RoundedRectangle.new(root, {
            fill: am5.color(0xffffff),
            cornerRadiusTL: 10,
            cornerRadiusTR: 10,
            cornerRadiusBL: 10,
            cornerRadiusBR: 10
          }),
          paddingTop: 6,
          paddingBottom: 6,
          paddingLeft: 10,
          paddingRight: 10
        })
      });
    });

    series.appear(1000, 100);
    chart.appear(1000, 100);
  });
</script>



@endsection
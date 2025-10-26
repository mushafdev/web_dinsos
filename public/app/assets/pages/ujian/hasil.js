var urlGetHasil = $("#hasil").data('url');
var ujianPesertaId = $("#hasil").data('id');
const colors = ['bg-primary', 'bg-success', 'bg-info', 'bg-warning', 'bg-danger', 'bg-purple'];

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
getHasil();
function getHasil(){
    $.ajax({
        url: urlGetHasil, // URL untuk mengambil data
        method: 'GET',
        data: {
            id: ujianPesertaId
        },
        success: function(response) {
            $(".skor").text(response.skor);
            $(".jawaban_benar").text(response.jawaban_benar);
            $(".total_soal").text(response.total_soal);
            response.progressPerLevelKompetensi.forEach(function (item,index) {
              const colorClass = colors[index % colors.length];
              $('.progress-wrapper').append(`
                  <div class="progress-container">
                      <div class="level-label"> <span class="text-primary">${item.level_kompetensi}</span> <small class="text-muted ms-2">(${item.jawaban_benar}/${item.total_soal})</small></div>
                      <div class="progress">
                        <div class="progress-bar ${colorClass}" role="progressbar" style="width: ${item.skor}%" aria-valuenow="${item.skor}" aria-valuemin="0" aria-valuemax="100">
                            ${item.skor}
                        </div>
                      </div>
                  </div>
              `);
              if(item.rekomendasi !==''){
                $('.rekomendasi_kompetensi').append(`
                  <div class="mb-3">
                    <h6 class="mb-1"> ${item.level_kompetensi}</h6>
                    <div class="rekomendasi">
                        <span class="text-primary"></span> ${item.rekomendasi}
                    </div>
                  </div>
                `);
              }
          });

          radarLevelKompetensi(response.progressPerLevelKompetensi);
          barHots(response.progressPerHots);
         

        },
        error: function(xhr) {
            console.log('Error:', xhr);
        }
    });
}

function radarLevelKompetensi(levelKompetensi) {
  const categories = levelKompetensi.map(item => item.level_kompetensi);
  const scores = levelKompetensi.map(item => item.skor);

  const options = {
      chart: {
          height: 400,
          type: 'radar',
          toolbar: { show: false },
          offsetY: -40,
      },
      // title: {
      //     text: 'Chart Per Level Kompetensi'
      // },
      plotOptions: {
        radar: {
          size: 100,
          polygons: {
            strokeColors: '#e9e9e9',
            fill: {
              colors: ['#f8f8f8', '#fff']
            }
          }
        }
      },
      xaxis: {
          categories: categories
      },
      yaxis: {
          min: 0,
          max: 100,
          tickAmount: 5
      },
      series: [{
          name: 'Skor',
          data: scores
      }],
      colors: ['#FF4560'],
      markers: {
          size: 4,
          colors: ['#ffffff'],
          strokeColor: '#00B8D9',
          strokeWidth: 2
      },
      fill: {
          opacity: 0.4
      },
      stroke: {
          show: true,
          width: 2,
          dashArray: 0
      }
  };

  const chart = new ApexCharts(document.querySelector("#radar-chart"), options);
  chart.render();
}


function barHots(hots){
  const categories = hots.map(item => item.label);
  const scores = hots.map(item => item.skor);
    let options = {
      chart: {
        type: 'bar',
        height: 350,
        toolbar: { show: false },
      },
      series: [{
        name: 'Skor',
        data: scores
      }],
      xaxis: {
        categories: categories
      },
      colors: ['#00E396', '#FEB019', '#FF4560'], // Warna: hijau, oranye, merah
      plotOptions: {
        bar: {
          distributed: true,
          borderRadius: 10,
          dataLabels: {
            position: 'top'
          }
        }
      },
      dataLabels: {
        enabled: true,
        formatter: function (val, opts) {
          const index = opts.dataPointIndex;
          const benar = hots[index].jawaban_benar ?? 0;
          const total_soal = hots[index].total_soal ?? 0;
          return `${val} (${benar}/${total_soal})`;
        },
        offsetY: -20,
        style: {
          fontSize: '14px',
          colors: ["#000"]
        }
      },
      title: {
        text: 'Skor HOTS per Kategori',
        align: 'center',
        style: {
          fontSize: '18px'
        }
      }
  };

  let chart = new ApexCharts(document.querySelector("#bar-chart"), options);
  chart.render();
}
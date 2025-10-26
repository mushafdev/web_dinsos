const chartEl = document.querySelector("#visitorChart");
let chart;

// Fungsi untuk load data grafik
function loadChart(range = '7days', start = null, end = null) {
    const params = new URLSearchParams({ range });
    if (range === 'custom' && start && end) {
        params.append('start', start);
        params.append('end', end);
    }

    fetch('/dashboard/visitor-chart-data?' + params.toString())
        .then(res => res.json())
        .then(data => {
            const options = {
                chart: {
                    type: 'line',
                    height: 350
                },
                series: [{
                    name: 'Kunjungan',
                    data: data.totals
                }],
                xaxis: {
                    categories: data.dates
                },
                stroke: {
                    curve: 'smooth'
                },
                title: {
                    text: 'Statistik Pengunjung'
                }
            };

            if (chart) {
                chart.updateOptions(options);
            } else {
                chart = new ApexCharts(chartEl, options);
                chart.render();
            }
        });
}

function loadDevicePieChart() {
    fetch('/dashboard/device-stats')
    .then(res => res.json())
    .then(data => {
        const labels = data.map(item => item.device_type || 'Tidak Diketahui');
        const values = data.map(item => item.count);

        const options = {
            chart: {
                type: 'pie',
                height: 350
            },
            series: values,
            labels: labels,
            title: {
                text: 'Distribusi Perangkat Pengunjung'
            },
            legend: {
                position: 'bottom',
                horizontalAlign: 'center'
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 300
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        };

        const chart = new ApexCharts(document.querySelector("#devicePieChart"), options);
        chart.render();
    });
}

function loadTopPages() {
    fetch('/dashboard/top-pages')
        .then(res => res.json())
        .then(pages => {
            const ul = document.getElementById('topPages');
            ul.innerHTML = ''; // Clear previous data
            pages.forEach(page => {
                const li = document.createElement('li');
                li.classList.add('list-group-item');
                li.innerHTML = `${page.url} - <b>${page.visit_count}</b> Visitor`;
                ul.appendChild(li);
            });
        });
}

// Inisialisasi grafik
loadChart();
loadDevicePieChart();
loadTopPages();

// Event listener untuk range filter
document.getElementById('range').addEventListener('change', function () {
    const val = this.value;
    if (val === 'custom') {
        document.getElementById('custom-date').style.display = 'block';
    } else {
        document.getElementById('custom-date').style.display = 'none';
        loadChart(val);
    }
});

// Inisialisasi Flatpickr untuk start dan end date
flatpickr("#start", { dateFormat: "Y-m-d" });
flatpickr("#end", { dateFormat: "Y-m-d" });

// Terapkan filter custom date
document.getElementById('apply').addEventListener('click', function () {
    const start = document.getElementById('start').value;
    const end = document.getElementById('end').value;
    if (start && end) {
        loadChart('custom', start, end);
    }
});
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Virtual Tour SMKN 5 Barru</title>
    <script src="{{asset('website/assets/js/marzipano.js')}}"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{asset('website/assets/css/virtual_showcase.css')}}">
</head>
<body>
    <div class="tour-container">
        <div class="loading" id="loading">
            <i class="fas fa-spinner"></i>
            Memuat Virtual Tour...
        </div>

        <!-- Header Navigation -->
        <div class="nav-header">
            <div class="logo">
                <i class="fas fa-home"></i> Virtual Tour SMKN 5 Barru
            </div>
            <div class="nav-info">
                <h3 id="current-room-title">Jalan Masuk</h3>
                <p>Gunakan mouse untuk menjelajahi ruangan</p>
            </div>
        </div>

        <!-- Panorama Container -->
        <div id="pano"></div>

        <!-- Room Navigation Panel -->
        <div class="room-nav" id="roomNav" >
            <h4><i class="fas fa-map-marker-alt"></i> Pilih Ruangan</h4>
            <div style="max-height: 500px;overflow-y: auto;padding-right: 10px;">
                <div class="room-item active" data-room="jalan-masuk">
                    <i class="fas fa-couch"></i>
                    <span>Jalan Masuk</span>
                </div>
                <div class="room-item" data-room="kantor-kepsek">
                    <i class="fas fa-utensils"></i>
                    <span>Kantor Kepala Sekolah</span>
                </div>
                <div class="room-item" data-room="hotel">
                    <i class="fas fa-bed"></i>
                    <span>Hotel</span>
                </div>
                <div class="room-item" data-room="ruang-guru-1">
                    <i class="fas fa-bath"></i>
                    <span>Ruang Guru</span>
                </div>
                <div class="room-item" data-room="ruang-kelas-lapangan">
                    <i class="fas fa-bath"></i>
                    <span>Ruang Kelas</span>
                </div>
                <div class="room-item" data-room="lab_rpl">
                    <i class="fas fa-bath"></i>
                    <span>Lab RPL</span>
                </div>
                <div class="room-item" data-room="lab_fisika">
                    <i class="fas fa-bath"></i>
                    <span>Lab Fisika</span>
                </div>
                <div class="room-item" data-room="rps_1_tttl">
                    <i class="fas fa-bath"></i>
                    <span>RPS 1 TTTL</span>
                </div>
                <div class="room-item" data-room="rps_2_tttl">
                    <i class="fas fa-bath"></i>
                    <span>RPS 2 TTTL</span>
                </div>
                <div class="room-item" data-room="rps_gp">
                    <i class="fas fa-bath"></i>
                    <span>RPS GP</span>
                </div>
                <div class="room-item" data-room="lapangan">
                    <i class="fas fa-bath"></i>
                    <span>Lapangan</span>
                </div>
                <div class="room-item" data-room="perpus-1">
                    <i class="fas fa-bath"></i>
                    <span>Perpustakaan</span>
                </div>
                <div class="room-item" data-room="ruang-pertemuan">
                    <i class="fas fa-bath"></i>
                    <span>Ruang Pertemuan</span>
                </div>
            </div>
           
        </div>

        <!-- Control Panel -->
        <div class="control-panel">
            {{-- <button onclick="copyCurrentView()" class="control-btn">
                Ambil View
            </button> --}}
            <a href="{{route('home')}}" class="control-btn"  title="Toggle Navigation">
                <i class="bi bi-globe"></i>
            </a>
            <button class="control-btn" id="navToggle" title="Toggle Navigation">
                <i class="bi bi-list"></i>
            </button>
            <button class="control-btn" id="fullscreenBtn" title="Fullscreen">
                <i class="bi bi-arrows-fullscreen"></i>
            </button>
            {{-- <button class="control-btn" id="autoRotateBtn" title="Auto Rotate">
                <i class="bi bi-repeat"></i>
            </button> --}}
            {{-- <button class="control-btn" id="infoBtn" title="Room Info">
                <i class="bi bi-info"></i>
            </button> --}}
            <button class="control-btn" id="gyroBtn" title="Aktifkan Gyroscope">
                <i class="bi bi-compass"></i>
            </button>
        </div>

        <!-- Bottom Navigation -->
        <div class="bottom-nav">
            <div class="nav-counter">
                <span id="currentRoom">1</span> / <span id="totalRooms">4</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill"></div>
            </div>
            <div class="nav-counter">
                <i class="fas fa-mouse"></i> Drag untuk melihat sekeliling
            </div>
        </div>

        <!-- Info Panel -->
        <div class="info-panel" id="infoPanel">
            <button class="close-btn" id="closeInfo">×</button>
            <h4 id="infoTitle">Jalan Masuk</h4>
            <p id="infoDescription">Silahkan mengelilingi sekolah secara virtual</p>
        </div>
    </div>

    <script>
        // Room Data
        const rooms = {
            'jalan-masuk': {
                title: 'Jalan Masuk',
                description: 'Silahkan mengelilingi sekolah secara virtual',
                image: "{{asset('website/assets/images/360/jalan_1.jpg')}}",
                hotspots: [
                    { yaw: 0.855, pitch: 0.001, icon: 'bi bi-arrow-down-short', target: 'kantor-kepsek', tooltip: 'kantor Kepala Sekolah' },
                    { yaw: -1.359, pitch: -0.156, icon: 'bi bi-arrow-down-short', target: 'hotel', tooltip: 'Hotel' },
                    { yaw: 0.083, pitch: -0.053, icon: 'bi bi-arrow-down-short', target: 'jalan-2', tooltip: 'Terus' }
                ]
            },
            'jalan-2': {
                title: 'Jalan SMK Negeri 5 Barru',
                description: 'Silahkan mengelilingi sekolah secara virtual',
                image: "{{asset('website/assets/images/360/jalan_2.jpg')}}",
                view: { yaw: 1.5, pitch: 0.1, fov: Math.PI / 2 },
                hotspots: [
                    { yaw: 3.061, pitch: 0.128, icon: 'bi bi-arrow-down-short', target: 'lapangan', tooltip: 'Lapangan' },
                    { yaw: -1.325, pitch: -0.148, icon: 'bi bi-arrow-down-short', target: 'ruang-guru-1', tooltip: 'Ruang Guru' },
                    { yaw: -0.534, pitch: -0.163, icon: 'bi bi-arrow-down-short', target: 'jalan-3', tooltip: 'Jalan SMKN 5 Barru' },
                    { yaw: 1.158, pitch: -0.092, icon: 'bi bi-arrow-down-short', target: 'jalan-4', tooltip: 'Terus' },
                    { yaw: -1.860, pitch: 0.011, icon: 'bi bi-arrow-down-short', target: 'jalan-masuk', tooltip: 'Kembali' },
                ]
            },
            'jalan-3': {
                title: 'Jalan SMK Negeri 5 Barru',
                description: 'Silahkan mengelilingi sekolah secara virtual',
                image: "{{asset('website/assets/images/360/jalan_3.jpg')}}",
                view: { yaw: -1.811, pitch: 0.206, fov: 1.144 },
                hotspots: [
                    { yaw: 1.426, pitch: 0.010, icon: 'bi bi-arrow-down-short', target: 'jalan-2', tooltip: 'jalan SMKN 5 Barru' },
                    { yaw: -2.371, pitch: -0.056, icon: 'bi bi-arrow-down-short', target: 'lab_fisika', tooltip: 'Lab Fisika' },
                    { yaw: -2.973, pitch: -0.017, icon: 'bi bi-arrow-down-short', target: 'rps_gp', tooltip: 'RPS GP' },
                    { yaw: -1.166, pitch: -0.095, icon: 'bi bi-arrow-down-short', target: 'rps_1_tttl', tooltip: 'RPS 1 TTTL' },
                    { yaw: 0.755, pitch: -0.118, icon: 'bi bi-arrow-down-short', target: 'rps_2_tttl', tooltip: 'RPS 2 TTTL' },
                ]
            },
            'jalan-4': {
                title: 'Jalan SMK Negeri 5 Barru',
                description: 'Silahkan mengelilingi sekolah secara virtual',
                image: "{{asset('website/assets/images/360/jalan_4.jpg')}}",
                view: { yaw: -0.037, pitch: 0.008, fov: 1.144 },
                hotspots: [
                    { yaw: -3.105, pitch: 0.171, icon: 'bi bi-arrow-down-short', target: 'jalan-2', tooltip: 'Kembali' },
                     { yaw: -0.347, pitch: -0.131, icon: 'bi bi-arrow-down-short', target: 'jalan-5', tooltip: 'Terus' },
                     { yaw: 0.862, pitch: -0.013, icon: 'bi bi-arrow-down-short', target: 'jalan-7', tooltip: 'Belok' }
                ]
            },
            'jalan-5': {
                title: 'Jalan SMK Negeri 5 Barru',
                description: 'Silahkan mengelilingi sekolah secara virtual',
                image: "{{asset('website/assets/images/360/jalan_5.jpg')}}",
                view: { yaw: -0.037, pitch: 0.008, fov: 1.144 },
                hotspots: [
                    { yaw: 2.647, pitch: 0.035, icon: 'bi bi-arrow-down-short', target: 'jalan-4', tooltip: 'Kembali' }
                ]
            },
            'jalan-7': {
                title: 'Jalan SMK Negeri 5 Barru',
                description: 'Silahkan mengelilingi sekolah secara virtual',
                image: "{{asset('website/assets/images/360/jalan_7.jpg')}}",
                view: { yaw: 0.862, pitch: -0.013, fov: 1.144 },
                hotspots: [
                    { yaw: -0.072, pitch: 0.006, icon: 'bi bi-arrow-down-short', target: 'jalan-4', tooltip: 'Kembali' },
                    { yaw: 0.768, pitch: -0.075, icon: 'bi bi-arrow-down-short', target: 'perpus-1', tooltip: 'Perpustakaan' }
                ]
            },
            'perpus-1': {
                title: 'Perpustakaan',
                description: 'Perpustakaan',
                image: "{{asset('website/assets/images/360/perpus_1.jpg')}}",
                view: { yaw: 1.650, pitch: 0.253, fov: 1.144 },
                hotspots: [
                    { yaw: 2.687, pitch: 0.040, icon: 'bi bi-arrow-down-short', target: 'jalan-7', tooltip: 'Keluar' },
                    { yaw: 1.777, pitch: 0.068, icon: 'bi bi-arrow-down-short', target: 'perpus-2', tooltip: 'Sisi Lain Perpustakaan' }
                ]
            },
            'perpus-2': {
                title: 'Perpustakaan',
                description: 'Perpustakaan',
                image: "{{asset('website/assets/images/360/perpus_2.jpg')}}",
                view: { yaw: 1.354, pitch: 0.144, fov: 1.144 },
                hotspots: [
                    { yaw: 0.713, pitch: 0.046, icon: 'bi bi-arrow-down-short', target: 'jalan-7', tooltip: 'Keluar' },
                    { yaw: 1.495, pitch: 0.057, icon: 'bi bi-arrow-down-short', target: 'perpus-1', tooltip: 'Sisi Lain Perpustakaan' }
                ]
            },
            'lapangan': {
                title: 'Lapangan SMK Negeri 5 Barru',
                description: 'Lapangan SMK Negeri 5 Barru',
                image: "{{asset('website/assets/images/360/lapangan.jpg')}}",
                view: { yaw: 3.104, pitch: -0.094, fov: 1.144 },
                hotspots: [
                    { yaw: 0.932, pitch: 0.030, icon: 'bi bi-arrow-down-short', target: 'lab_rpl', tooltip: 'Lab RPL' },
                    { yaw: -2.631, pitch: -0.047, icon: 'bi bi-arrow-down-short', target: 'jalan-2', tooltip: 'Jalan SMKN 5 Barru' },
                    { yaw: 2.807, pitch: -0.110, icon: 'bi bi-arrow-down-short', target: 'ruang-guru-1', tooltip: 'Ruang Guru' },
                    { yaw: 0.322, pitch: 0.003, icon: 'bi bi-arrow-down-short', target: 'ruang-kelas-lapangan', tooltip: 'Ruang Kelas' },
                    { yaw: -0.404, pitch: 0.000, icon: 'bi bi-arrow-down-short', target: 'ruang-kelas-lapangan-tambang', tooltip: 'Ruang Kelas' },
                    { yaw: 1.803, pitch: 0.022, icon: 'bi bi-arrow-down-short', target: 'kantor-kepsek', tooltip: 'Kantor Kepala Sekolah' },
                    { yaw: -1.594, pitch: -0.099, icon: 'bi bi-arrow-down-short', target: 'ruang-pertemuan', tooltip: 'Ruang Pertemuan' }
                ]
            },
            'ruang-pertemuan': {
                title: 'Ruang Kelas',
                description: 'Ruang Kelas',
                image: "{{asset('website/assets/images/360/ruang_pertemuan.jpg')}}",
                view: { yaw: 0.775, pitch: 0.290, fov: 1.144 },
                hotspots: [
                    { yaw: 1.657, pitch: 0.071, icon: 'bi bi-arrow-down-short', target: 'lapangan', tooltip: 'Lapangan' },
                ]
            },
            'ruang-kelas-lapangan': {
                title: 'Ruang Kelas',
                description: 'Ruang Kelas',
                image: "{{asset('website/assets/images/360/ruang_kelas_lapangan.jpg')}}",
                view: { yaw: 2.803, pitch: 0.328, fov: 1.144 },
                hotspots: [
                    { yaw: -2.571, pitch: 0.023, icon: 'bi bi-arrow-down-short', target: 'lapangan', tooltip: 'Lapangan' },
                ]
            },
            'ruang-kelas-lapangan-tambang': {
                title: 'Ruang Kelas',
                description: 'Ruang Kelas',
                image: "{{asset('website/assets/images/360/ruang_kelas_lapangan_tambang.jpg')}}",
                view: { yaw: 1.655, pitch: 0.375, fov: 1.144 },
                hotspots: [
                    { yaw: 2.493, pitch: 0.054, icon: 'bi bi-arrow-down-short', target: 'lapangan', tooltip: 'Lapangan' },
                ]
            },
            'lab_rpl': {
                title: 'Lab. Rekayasa Perangkat Lunak',
                description: 'Lab. Rekayasa Perangkat Lunak',
                image: "{{asset('website/assets/images/360/lab_rpl.jpg')}}",
                view: { yaw: 0.786, pitch: 0.247, fov: 1.144 },
                hotspots: [
                    { yaw: -1.728, pitch: 0.030, icon: 'bi bi-arrow-down-short', target: 'lapangan', tooltip: 'Lapangan' },
                ]
            },
            'rps_gp': {
                title: 'RPS GP',
                description: 'RPS GP',
                image: "{{asset('website/assets/images/360/ruang_gp.jpg')}}",
                view: { yaw: 3.022, pitch: 0.198, fov: 1.144 },
                hotspots: [
                    { yaw: 1.147, pitch: 0.049, icon: 'bi bi-arrow-down-short', target: 'jalan-3', tooltip: 'Keluar' },
                ]
            },
            'lab_fisika': {
                title: 'Lab. Fisika',
                description: 'Lab. Fisika',
                image: "{{asset('website/assets/images/360/lab_fisika.jpg')}}",
                view: { yaw: -2.647, pitch: 0.076, fov: 1.144 },
                hotspots: [
                    { yaw: 1.147, pitch: 0.049, icon: 'bi bi-arrow-down-short', target: 'jalan-3', tooltip: 'Keluar' },
                ]
            },
            'rps_1_tttl': {
                title: 'RPS 1 TTTL',
                description: 'RPS 1 TTTL',
                image: "{{asset('website/assets/images/360/rps_1_tttl.jpg')}}",
                view: { yaw: -0.747, pitch: 0.235, fov: 1.144 },
                hotspots: [
                    { yaw: -2.686, pitch: -0.048, icon: 'bi bi-arrow-down-short', target: 'jalan-3', tooltip: 'Keluar' },
                ]
            },
            'rps_2_tttl': {
                title: 'RPS 2 TTTL',
                description: 'RPS 2 TTTL',
                image: "{{asset('website/assets/images/360/rps_2_tttl.jpg')}}",
                view: { yaw: 1.170, pitch: 0.242, fov: 1.144 },
                hotspots: [
                    { yaw: -2.032, pitch: 0.003, icon: 'bi bi-arrow-down-short', target: 'jalan-3', tooltip: 'Keluar' },
                ]
            },
            'ruang-guru-1': {
                title: 'Ruang Guru',
                description: 'Ruang Guru',
                image: "{{asset('website/assets/images/360/ruang_guru_1.jpg')}}",
                view: { yaw: -0.268, pitch: 0.360, fov: 1.144 },
                hotspots: [
                    { yaw: 1.355, pitch: 0.020, icon: 'bi bi-arrow-down-short', target: 'lapangan', tooltip: 'Lapangan' },
                    { yaw: -0.015, pitch: 0.011, icon: 'bi bi-arrow-down-short', target: 'ruang-guru-2', tooltip: 'Ruang Guru' },
                ]
            },
            'ruang-guru-2': {
                title: 'Ruang Guru',
                description: 'Ruang Guru',
                image: "{{asset('website/assets/images/360/ruang_guru_2.jpg')}}",
                view: { yaw: -3.019, pitch: 0.200, fov: 1.144 },
                hotspots: [
                    { yaw: -1.303, pitch: -0.039, icon: 'bi bi-arrow-down-short', target: 'lapangan', tooltip: 'Lapangan' },
                    { yaw: -0.015, pitch: 0.011, icon: 'bi bi-arrow-down-short', target: 'ruang-guru-1', tooltip: 'Ruang Guru' },
                ]
            },
            'kantor-kepsek': {
                title: 'Kantor Kepala Sekolah',
                description: 'Kantor Kepala Sekolah',
                image: "{{asset('website/assets/images/360/kepala_sekolah_2.jpg')}}",
                view: { yaw: -0.276, pitch: 0.451, fov: 1.144 },
                hotspots: [
                     { yaw: 2.383, pitch: 0.143, icon: 'bi bi-arrow-down-short', target: 'kantor-wakepsek', tooltip: 'kantor Wakil Kepala Sekolah' },
                     { yaw: 0.158, pitch: 0.029, icon: 'bi bi-arrow-down-short', target: 'lapangan', tooltip: 'Lapangan' },
                ]
            },
            'kantor-wakepsek': {
                title: 'Kantor Wakil Kepala Sekolah',
                description: 'Kantor Wakil Kepala Sekolah',
                image: "{{asset('website/assets/images/360/kepala_sekolah_4.jpg')}}",
                view: { yaw: -2.238, pitch: 0.395, fov: 1.144 },
                hotspots: [
                     { yaw: 3.029, pitch: 0.132, icon: 'bi bi-arrow-down-short', target: 'kantor-kepsek', tooltip: 'kantor Kepala Sekolah' },
                ]
            },
            'hotel': {
                title: 'Hotel',
                description: 'Lobi Hotel',
                image: "{{asset('website/assets/images/360/hotel_1.jpg')}}",
                view: { yaw: 1.664, pitch: 0.106, fov: 1.144 },
                hotspots: [
                    { yaw: -1.791, pitch: 0.200, icon: 'bi bi-arrow-down-short', target: 'jalan-masuk', tooltip: 'keluar' },
                    { yaw: 1.157, pitch: 0.158, icon: 'bi bi-arrow-down-short', target: 'kamar-hotel', tooltip: 'Kamar Hotel' }
                ]
            },
            'kamar-hotel': {
                title: 'Hotel',
                description: 'Lobi Hotel',
                image: "{{asset('website/assets/images/360/hotel_2.jpg')}}",
                hotspots: [
                    { yaw: 0.1, pitch: 0.6, icon: 'bi bi-arrow-down-short', target: 'hotel', tooltip: 'Lobi Hotel' },
                ]
            },
            'ruang-guru': {
                title: 'Kamar Mandi',
                description: 'Kamar mandi modern dengan shower dan bathtub. Desain yang bersih dan fungsional dengan ventilasi yang baik.',
                image: "{{asset('website/assets/images/360/20250703_200722_095.jpg')}}",
                hotspots: [
                    { yaw: 0.4, pitch: 0.7, icon: 'fas fa-bed', target: 'hotel', tooltip: 'Ke Kamar Tidur' },
                    { yaw: 0.6, pitch: 0.4, icon: 'fas fa-utensils', target: 'kantor-kepsek', tooltip: 'Ke Dapur' }
                ]
            }
        };

        // Global variables
        let viewer, currentScene, currentRoom = 'jalan-masuk', isAutoRotating = false;
        const roomKeys = Object.keys(rooms);
        let currentRoomIndex = 0;
        let isGyroEnabled = false;

        // Initialize the tour
        function initTour() {
            // Initialize Marzipano viewer
            viewer = new Marzipano.Viewer(document.getElementById('pano'));
            // requestDeviceOrientationPermission();
            const savedRoom = localStorage.getItem('lastRoom');
            const savedView = localStorage.getItem('lastView');
            // Load first room
            if (savedRoom && rooms[savedRoom]) {
                const room = rooms[savedRoom];
                if (savedView) {
                    try {
                        room.view = JSON.parse(savedView);
                    } catch (e) {
                        console.warn("Gagal parse lastView:", e);
                    }
                }
                loadRoom(savedRoom);
            } else {
                loadRoom(currentRoom);
            }
            
            // Setup event listeners
            setupEventListeners();
            
            // Hide loading
            document.getElementById('loading').style.display = 'none';
            
            // Show navigation after a short delay
            // setTimeout(() => {
            //     document.getElementById('roomNav').classList.add('active');
            // }, 500);

            // document.getElementById('pano').addEventListener('click', function (event) {
            //     if (!currentScene || !viewer) return;

            //     const view = currentScene.view();
            //     const rect = viewer.domElement().getBoundingClientRect();

            //     // Gunakan koordinat pixel relatif
            //     const x = event.clientX - (rect.left +50);
            //     const y = event.clientY - rect.top - 20;

            //     const coords = view.screenToCoordinates({ x, y });

            //     if (!coords) return;

            //     const yaw = coords.yaw;
            //     const pitch = coords.pitch;

            //     // Hapus hotspot preview sebelumnya
            //     const preview = document.getElementById('preview-hotspot');
            //     if (preview) preview.remove();

            //     const hotspotElement = document.createElement('div');
            //     hotspotElement.className = 'hotspot';
            //     hotspotElement.id = 'preview-hotspot';

            //     hotspotElement.innerHTML = `
            //         <div class="hotspot-icon">
            //             <i class="bi bi-plus-circle"></i>
            //         </div>
            //         <div class="hotspot-label">Yaw: ${yaw.toFixed(3)}, Pitch: ${pitch.toFixed(3)}</div>
            //     `;

            //     currentScene.hotspotContainer().createHotspot(hotspotElement, {
            //         yaw: yaw,
            //         pitch: pitch
            //     });

            //     console.log(`📍 Koordinat Klik — Yaw: ${yaw.toFixed(3)}, Pitch: ${pitch.toFixed(3)}`);
            // });






        }

        function copyCurrentView() {
            if (!currentScene) return;

            const view = currentScene.view();
            const yaw = view.yaw().toFixed(3);
            const pitch = view.pitch().toFixed(3);
            const fov = view.fov().toFixed(3);

            const viewData = `{ yaw: ${yaw}, pitch: ${pitch}, fov: ${fov} }`;

            // Salin ke clipboard
            navigator.clipboard.writeText(viewData).then(() => {
                alert("✅ View berhasil disalin ke clipboard:\n" + viewData);
                // Atau pakai Swal:
                // Swal.fire("Berhasil!", "View disalin ke clipboard:\n" + viewData, "success");
            }).catch(err => {
                alert("❌ Gagal menyalin view ke clipboard.");
                console.error(err);
            });
        }

        // Load room
        function loadRoom(roomId) {
            const room = rooms[roomId];
            if (!room) return;

            currentRoom = roomId;
            currentRoomIndex = roomKeys.indexOf(roomId);
            updateUI(room);

            const source = Marzipano.ImageUrlSource.fromString(room.image);
            const geometry = new Marzipano.EquirectGeometry([{ width: 4000 }]);
            const limiter = Marzipano.RectilinearView.limit.traditional(1024, 100 * Math.PI / 180);

            const initialView = room.view || { yaw: 0, pitch: 0, fov: Math.PI / 3 };
            const view = new Marzipano.RectilinearView(initialView, limiter);

            const newScene = viewer.createScene({
                source: source,
                geometry: geometry,
                view: view,
                pinFirstLevel: true
            });

            newScene.switchTo({ transitionDuration: 1000 }, () => {
                currentScene = newScene;
                addHotspots(room.hotspots);

                if (isGyroEnabled) {
                    enableGyroControl();
                }

                localStorage.setItem('lastRoom', roomId);
                const viewData = currentScene.view();
                const state = {
                    yaw: viewData.yaw(),
                    pitch: viewData.pitch(),
                    fov: viewData.fov()
                };
                localStorage.setItem('lastView', JSON.stringify(state));
            });

            
        }

        

        // Add hotspots
        function addHotspots(hotspots) {
            hotspots.forEach(hotspot => {
                const hotspotElement = document.createElement('div');
                hotspotElement.className = 'hotspot';

                hotspotElement.innerHTML = `
                    <div class="hotspot-icon">
                        <i class="${hotspot.icon}"></i>
                    </div>
                    <div class="hotspot-label">${hotspot.tooltip}</div>
                `;

                hotspotElement.title = hotspot.tooltip;

                hotspotElement.addEventListener('click', () => {
                    loadRoom(hotspot.target);
                });

                // Gunakan yaw dan pitch asli
                const position = {
                    yaw: hotspot.yaw,
                    pitch: hotspot.pitch
                };

                currentScene.hotspotContainer().createHotspot(hotspotElement, position);
            });
        }



        // Update UI
        function updateUI(room) {
            // Update header
            document.getElementById('current-room-title').textContent = room.title;
            
            // Update room navigation
            document.querySelectorAll('.room-item').forEach(item => {
                item.classList.remove('active');
                if (item.dataset.room === currentRoom) {
                    item.classList.add('active');
                }
            });
            
            // Update progress
            const progress = ((currentRoomIndex + 1) / roomKeys.length) * 100;
            document.getElementById('progressFill').style.width = progress + '%';
            document.getElementById('currentRoom').textContent = currentRoomIndex + 1;
            document.getElementById('totalRooms').textContent = roomKeys.length;
            
            // Update info panel
            document.getElementById('infoTitle').textContent = room.title;
            document.getElementById('infoDescription').textContent = room.description;
        }

        // Setup event listeners
        function setupEventListeners() {
            // Room navigation
            document.querySelectorAll('.room-item').forEach(item => {
                item.addEventListener('click', () => {
                    const roomId = item.dataset.room;
                    loadRoom(roomId);
                });
            });

            // Navigation toggle
            document.getElementById('navToggle').addEventListener('click', () => {
                const nav = document.getElementById('roomNav');
                const btn = document.getElementById('navToggle');
                
                if (nav.classList.contains('active')) {
                    nav.classList.remove('active');
                    btn.classList.remove('active');
                } else {
                    nav.classList.add('active');
                    btn.classList.add('active');
                }
            });

            // Fullscreen
            document.getElementById('fullscreenBtn').addEventListener('click', () => {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen();
                } else {
                    document.exitFullscreen();
                }
            });

            // Auto rotate
            // document.getElementById('autoRotateBtn').addEventListener('click', () => {
            //     const btn = document.getElementById('autoRotateBtn');
            //     if (isAutoRotating) {
            //         viewer.controls().disable();
            //         viewer.controls().enable();
            //         btn.classList.remove('active');
            //         isAutoRotating = false;
            //     } else {
            //         startAutoRotate();
            //         btn.classList.add('active');
            //         isAutoRotating = true;
            //     }
            // });

            // Info panel
            // document.getElementById('infoBtn').addEventListener('click', () => {
            //     const panel = document.getElementById('infoPanel');
            //     const btn = document.getElementById('infoBtn');
                
            //     if (panel.classList.contains('active')) {
            //         panel.classList.remove('active');
            //         btn.classList.remove('active');
            //     } else {
            //         panel.classList.add('active');
            //         btn.classList.add('active');
            //     }
            // });

            document.getElementById('closeInfo').addEventListener('click', () => {
                document.getElementById('infoPanel').classList.remove('active');
                document.getElementById('infoBtn').classList.remove('active');
            });

            // Keyboard navigation
            document.addEventListener('keydown', (e) => {
                switch(e.key) {
                    case 'ArrowLeft':
                        navigateRoom(-1);
                        break;
                    case 'ArrowRight':
                        navigateRoom(1);
                        break;
                    case 'Escape':
                        document.getElementById('infoPanel').classList.remove('active');
                        document.getElementById('infoBtn').classList.remove('active');
                        break;
                }
            });
            
            document.getElementById('gyroBtn').addEventListener('click', () => {
               isGyroEnabled = true;
                requestDeviceOrientationPermission();
                
            });
        }

        // Navigate between rooms
        function navigateRoom(direction) {
            const newIndex = (currentRoomIndex + direction + roomKeys.length) % roomKeys.length;
            loadRoom(roomKeys[newIndex]);
        }

        // Start auto rotate
        function startAutoRotate() {
            const view = currentScene.view();
            const rotateSpeed = 0.5; // degrees per frame
            
            function rotate() {
                if (!isAutoRotating) return;
                
                const currentYaw = view.yaw();
                view.setYaw(currentYaw + rotateSpeed * Math.PI / 180);
                
                requestAnimationFrame(rotate);
            }
            
            rotate();
        }

        function requestDeviceOrientationPermission() {
            if (
                typeof DeviceOrientationEvent !== 'undefined' &&
                typeof DeviceOrientationEvent.requestPermission === 'function'
            ) {
                DeviceOrientationEvent.requestPermission()
                    .then(permissionState => {
                        if (permissionState === 'granted') {
                            enableGyroControl();
                        } else {
                            alert("Akses sensor gyroscope ditolak.");
                        }
                    })
                    .catch(console.error);
            } else {
                // Android atau browser yang tidak memerlukan izin
                enableGyroControl();
            }
        }

        function enableGyroControl() {
          window.removeEventListener("deviceorientation", handleDeviceOrientation); // bersihkan dulu
          window.addEventListener("deviceorientation", handleDeviceOrientation, true);
              const view = currentScene.view();

              window.addEventListener("deviceorientation", (event) => {
                  const alpha = event.alpha || 0;
                  const beta = event.beta || 0;
                  const gamma = event.gamma || 0;

                  // Ubah orientasi menjadi yaw dan pitch
                  const yaw = -alpha * Math.PI / 180;
                  const pitch = beta * Math.PI / 180;

                  view.setYaw(yaw);
                  view.setPitch(pitch);
              }, true);
          }



        // Initialize when page loads
        window.addEventListener('load', initTour);
    </script>
</body>
</html>
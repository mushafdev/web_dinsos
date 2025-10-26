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
        <div class="room-nav" id="roomNav">
            <h4><i class="fas fa-map-marker-alt"></i> Pilih Ruangan</h4>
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
            <div class="room-item" data-room="ruang-guru">
                <i class="fas fa-bath"></i>
                <span>Ruang Guru</span>
            </div>
        </div>

        <!-- Control Panel -->
        <div class="control-panel">
            <a href="{{route('home')}}" class="control-btn" id="navToggle" title="Toggle Navigation">
                <i class="bi bi-globe"></i>
            </a>
            <button class="control-btn" id="navToggle" title="Toggle Navigation">
                <i class="bi bi-list"></i>
            </button>
            <button class="control-btn" id="fullscreenBtn" title="Fullscreen">
                <i class="bi bi-arrows-fullscreen"></i>
            </button>
            <button class="control-btn" id="autoRotateBtn" title="Auto Rotate">
                <i class="bi bi-repeat"></i>
            </button>
            <button class="control-btn" id="infoBtn" title="Room Info">
                <i class="bi bi-info"></i>
            </button>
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
                view: { yaw: 0.0, pitch: 0.1, fov: Math.PI / 4 },
                hotspots: [
                    { x: 0.15, y: 0.5, icon: 'bi bi-arrow-down-short', target: 'kantor-kepsek', tooltip: 'kantor Kepala Sekolah' },
                    { x: -0.2, y: 0.45, icon: 'bi bi-arrow-down-short', target: 'hotel', tooltip: 'Hotel' },
                    { x: 0.022, y: 0.48, icon: 'bi bi-arrow-down-short', target: 'jalan-2', tooltip: 'Terus' }
                ]
            },
            'jalan-2': {
                title: 'Jalan SMK Negeri 5 Barru',
                description: 'Silahkan mengelilingi sekolah secara virtual',
                image: "{{asset('website/assets/images/360/jalan_2.jpg')}}",
                view: { yaw: 1.5, pitch: 0.1, fov: Math.PI / 2 },
                hotspots: [
                    { x: 0.15, y: 0.5, icon: 'bi bi-arrow-down-short', target: 'kantor-kepsek', tooltip: 'kantor Kepala Sekolah' },
                    { x: -0.2, y: 0.45, icon: 'bi bi-arrow-down-short', target: 'hotel', tooltip: 'Hotel' },
                    { x: 0.02, y: 0.5, icon: 'bi bi-arrow-down-short', target: 'jalan-2', tooltip: 'Terus' }
                ]
            },
            'kantor-kepsek': {
                title: 'Dapur',
                description: 'Dapur modern dengan peralatan lengkap dan island counter yang fungsional. Desain yang efisien untuk aktivitas memasak sehari-hari.',
                image: "{{asset('website/assets/images/360/kepala_sekolah_4.jpg')}}",
                hotspots: [
                    { x: 0.2, y: 0.5, icon: 'fas fa-couch', target: 'jalan-masuk', tooltip: 'Ke Jalan Masuk' },
                    { x: 0.8, y: 0.4, icon: 'fas fa-bath', target: 'ruang-guru', tooltip: 'Ke Kamar Mandi' }
                ]
            },
            'hotel': {
                title: 'Hotel',
                description: 'Lobi Hotel',
                image: "{{asset('website/assets/images/360/hotel_1.jpg')}}",
                hotspots: [
                    { x: -0.446, y: 0.321, icon: 'bi bi-arrow-down-short', target: 'jalan-masuk', tooltip: 'keluar' },
                    { x: 0.044, y: 0.379, icon: 'bi bi-arrow-down-short', target: 'kamar-hotel', tooltip: 'Kamar Hotel' }
                ]
            },
            'kamar-hotel': {
                title: 'Hotel',
                description: 'Lobi Hotel',
                image: "{{asset('website/assets/images/360/hotel_2.jpg')}}",
                hotspots: [
                    { x: 0.1, y: 0.6, icon: 'bi bi-arrow-down-short', target: 'hotel', tooltip: 'Lobi Hotel' },
                ]
            },
            'ruang-guru': {
                title: 'Kamar Mandi',
                description: 'Kamar mandi modern dengan shower dan bathtub. Desain yang bersih dan fungsional dengan ventilasi yang baik.',
                image: "{{asset('website/assets/images/360/20250703_200722_095.jpg')}}",
                hotspots: [
                    { x: 0.4, y: 0.7, icon: 'fas fa-bed', target: 'hotel', tooltip: 'Ke Kamar Tidur' },
                    { x: 0.6, y: 0.4, icon: 'fas fa-utensils', target: 'kantor-kepsek', tooltip: 'Ke Dapur' }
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
            // Load first room
            loadRoom(currentRoom);
            
            // Setup event listeners
            setupEventListeners();
            
            // Hide loading
            document.getElementById('loading').style.display = 'none';
            
            // Show navigation after a short delay
            // setTimeout(() => {
            //     document.getElementById('roomNav').classList.add('active');
            // }, 500);

            document.getElementById('pano').addEventListener('click', function (event) {
                if (!currentScene || !viewer) return;

                const view = currentScene.view();
                const rect = viewer.domElement().getBoundingClientRect();

                // Hitung posisi klik relatif ke container panorama
                const x = (event.clientX - rect.left) / rect.width;
                const y = (event.clientY - rect.top) / rect.height;

                // Konversi ke koordinat panorama
                const coords = view.screenToCoordinates({ x, y });

                // Ubah ke format normalisasi untuk hotspot
                const normYaw = coords.yaw / (2 * Math.PI);           // x: 0–1
                const normPitch = coords.pitch / Math.PI + 0.5;       // y: 0–1

                const yawRounded = normYaw.toFixed(3);
                const pitchRounded = normPitch.toFixed(3);

                // Tampilkan hasil di alert dan console
                const message = `🧭 Koordinat Hotspot (untuk rooms):\n\nx: ${yawRounded},\ny: ${pitchRounded}\n\n📌 Salin ke data room Anda.`;
                console.log(message);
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
            });
        }

        

        // Add hotspots
        function addHotspots(hotspots) {
            hotspots.forEach(hotspot => {
                const hotspotElement = document.createElement('div');
                hotspotElement.className = 'hotspot';

                // Tambahkan ikon dan teks di bawahnya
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

                const position = {
                    yaw: hotspot.x * 2 * Math.PI,
                    pitch: (hotspot.y - 0.5) * Math.PI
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
            document.getElementById('autoRotateBtn').addEventListener('click', () => {
                const btn = document.getElementById('autoRotateBtn');
                if (isAutoRotating) {
                    viewer.controls().disable();
                    viewer.controls().enable();
                    btn.classList.remove('active');
                    isAutoRotating = false;
                } else {
                    startAutoRotate();
                    btn.classList.add('active');
                    isAutoRotating = true;
                }
            });

            // Info panel
            document.getElementById('infoBtn').addEventListener('click', () => {
                const panel = document.getElementById('infoPanel');
                const btn = document.getElementById('infoBtn');
                
                if (panel.classList.contains('active')) {
                    panel.classList.remove('active');
                    btn.classList.remove('active');
                } else {
                    panel.classList.add('active');
                    btn.classList.add('active');
                }
            });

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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Virtual Room Tour</title>
    <script src="{{asset('website/assets/js/marzipano.js')}}"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            overflow: hidden;
        }

        .tour-container {
            position: relative;
            width: 100vw;
            height: 100vh;
            background: #000;
        }

        #pano {
            width: 100%;
            height: 100%;
            position: relative;
        }

        /* Header Navigation */
        .nav-header {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            background: linear-gradient(180deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
            padding: 20px;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .nav-info {
            color: white;
            text-align: right;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        .nav-info h3 {
            margin: 0;
            font-size: 18px;
        }

        .nav-info p {
            margin: 5px 0 0 0;
            opacity: 0.8;
            font-size: 14px;
        }

        /* Room Navigation Panel */
        .room-nav {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            min-width: 200px;
            opacity: 0;
            transform: translateY(-50%) translateX(-20px);
            transition: all 0.3s ease;
        }

        .room-nav.active {
            opacity: 1;
            transform: translateY(-50%) translateX(0);
        }

        .room-nav h4 {
            color: #333;
            margin-bottom: 15px;
            font-size: 16px;
            text-align: center;
        }

        .room-item {
            display: flex;
            align-items: center;
            padding: 12px;
            margin: 8px 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .room-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .room-item.active {
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            transform: translateX(5px);
        }

        .room-item i {
            margin-right: 10px;
            font-size: 16px;
        }

        .room-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .room-item:hover::before {
            left: 100%;
        }

        /* Control Panel */
        .control-panel {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .control-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255,255,255,0.9);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #333;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .control-btn:hover {
            background: #fff;
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        .control-btn.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        /* Bottom Navigation */
        .bottom-nav {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(0deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
            padding: 20px;
            z-index: 1000;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .progress-bar {
            flex: 1;
            max-width: 600px;
            height: 4px;
            background: rgba(255,255,255,0.3);
            border-radius: 2px;
            margin: 0 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
            transition: width 0.3s ease;
            width: 25%;
        }

        .nav-counter {
            color: white;
            font-size: 14px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        /* Hotspot Styles */
        .hotspot {
            position: absolute;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            animation: pulse 2s infinite;
        }

        .hotspot:hover {
            transform: scale(1.2);
            background: #fff;
        }

        .hotspot i {
            color: #333;
            font-size: 16px;
        }

        @keyframes pulse {
            0% { box-shadow: 0 4px 12px rgba(0,0,0,0.3), 0 0 0 0 rgba(255,255,255,0.7); }
            70% { box-shadow: 0 4px 12px rgba(0,0,0,0.3), 0 0 0 10px rgba(255,255,255,0); }
            100% { box-shadow: 0 4px 12px rgba(0,0,0,0.3), 0 0 0 0 rgba(255,255,255,0); }
        }

        /* Info Panel */
        .info-panel {
            position: absolute;
            bottom: 80px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            opacity: 0;
            transform: translateX(-50%) translateY(20px);
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .info-panel.active {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
            pointer-events: auto;
        }

        .info-panel h4 {
            color: #333;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .info-panel p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .info-panel .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #999;
        }

        .info-panel .close-btn:hover {
            color: #333;
        }

        /* Loading Animation */
        .loading {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 18px;
            z-index: 2000;
        }

        .loading i {
            animation: spin 1s linear infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .room-nav {
                left: 10px;
                min-width: 160px;
                padding: 15px;
            }
            
            .control-panel {
                right: 10px;
            }
            
            .control-btn {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
            
            .nav-header {
                padding: 15px;
            }
            
            .logo {
                font-size: 20px;
            }
        }
    </style>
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
                <i class="fas fa-home"></i> Virtual Room Tour
            </div>
            <div class="nav-info">
                <h3 id="current-room-title">Ruang Tamu</h3>
                <p>Gunakan mouse untuk menjelajahi ruangan</p>
            </div>
        </div>

        <!-- Panorama Container -->
        <div id="pano"></div>

        <!-- Room Navigation Panel -->
        <div class="room-nav" id="roomNav">
            <h4><i class="fas fa-map-marker-alt"></i> Pilih Ruangan</h4>
            <div class="room-item active" data-room="living-room">
                <i class="fas fa-couch"></i>
                <span>Ruang Tamu</span>
            </div>
            <div class="room-item" data-room="kitchen">
                <i class="fas fa-utensils"></i>
                <span>Dapur</span>
            </div>
            <div class="room-item" data-room="bedroom">
                <i class="fas fa-bed"></i>
                <span>Kamar Tidur</span>
            </div>
            <div class="room-item" data-room="bathroom">
                <i class="fas fa-bath"></i>
                <span>Kamar Mandi</span>
            </div>
        </div>

        <!-- Control Panel -->
        <div class="control-panel">
            <button class="control-btn active" id="navToggle" title="Toggle Navigation">
                <i class="fas fa-bars"></i>
            </button>
            <button class="control-btn" id="fullscreenBtn" title="Fullscreen">
                <i class="fas fa-expand"></i>
            </button>
            <button class="control-btn" id="autoRotateBtn" title="Auto Rotate">
                <i class="fas fa-sync-alt"></i>
            </button>
            <button class="control-btn" id="infoBtn" title="Room Info">
                <i class="fas fa-info"></i>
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
            <h4 id="infoTitle">Ruang Tamu</h4>
            <p id="infoDescription">Ruang tamu yang luas dengan desain modern dan minimalis. Dilengkapi dengan sofa yang nyaman dan pencahayaan yang optimal untuk bersantai bersama keluarga.</p>
        </div>
    </div>

    <script>
        // Room Data
        const rooms = {
            'living-room': {
                title: 'Ruang Tamu',
                description: 'Ruang tamu yang luas dengan desain modern dan minimalis. Dilengkapi dengan sofa yang nyaman dan pencahayaan yang optimal untuk bersantai bersama keluarga.',
                // Placeholder image - replace with actual panorama
                image: Marzipano.ImageUrlSource.fromString("{{asset('website/assets/images/360/20250703_200722_095.jpg')}}")
                hotspots: [
                    { x: 0.3, y: 0.5, icon: 'fas fa-utensils', target: 'kitchen', tooltip: 'Ke Dapur' },
                    { x: 0.7, y: 0.6, icon: 'fas fa-bed', target: 'bedroom', tooltip: 'Ke Kamar Tidur' }
                ]
            },
            'kitchen': {
                title: 'Dapur',
                description: 'Dapur modern dengan peralatan lengkap dan island counter yang fungsional. Desain yang efisien untuk aktivitas memasak sehari-hari.',
                image: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwMCIgaGVpZ2h0PSIyMDAwIiB2aWV3Qm94PSIwIDAgNDAwMCAyMDAwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPgo8cmVjdCB3aWR0aD0iNDAwMCIgaGVpZ2h0PSIyMDAwIiBmaWxsPSJsaW5lYXItZ3JhZGllbnQoMTgwZGVnLCAjZmY2YjZiIDAlLCAjZWU1YTI0IDEwMCUpIi8+Cjx0ZXh0IHg9IjIwMDAiIHk9IjEwMDAiIGZpbGw9IndoaXRlIiBmb250LXNpemU9IjEyMCIgZm9udC1mYW1pbHk9IkFyaWFsIiBkb21pbmFudC1iYXNlbGluZT0iY2VudHJhbCIgdGV4dC1hbmNob3I9Im1pZGRsZSI+RGFwdXI8L3RleHQ+Cjwvc3ZnPg==',
                hotspots: [
                    { x: 0.2, y: 0.5, icon: 'fas fa-couch', target: 'living-room', tooltip: 'Ke Ruang Tamu' },
                    { x: 0.8, y: 0.4, icon: 'fas fa-bath', target: 'bathroom', tooltip: 'Ke Kamar Mandi' }
                ]
            },
            'bedroom': {
                title: 'Kamar Tidur',
                description: 'Kamar tidur yang nyaman dengan tempat tidur queen size dan area kerja. Dilengkapi dengan lemari pakaian yang spacious.',
                image: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwMCIgaGVpZ2h0PSIyMDAwIiB2aWV3Qm94PSIwIDAgNDAwMCAyMDAwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPgo8cmVjdCB3aWR0aD0iNDAwMCIgaGVpZ2h0PSIyMDAwIiBmaWxsPSJsaW5lYXItZ3JhZGllbnQoMTgwZGVnLCAjZjA5NDMzIDAlLCAjZWQ0YTdiIDEwMCUpIi8+Cjx0ZXh0IHg9IjIwMDAiIHk9IjEwMDAiIGZpbGw9IndoaXRlIiBmb250LXNpemU9IjEyMCIgZm9udC1mYW1pbHk9IkFyaWFsIiBkb21pbmFudC1iYXNlbGluZT0iY2VudHJhbCIgdGV4dC1hbmNob3I9Im1pZGRsZSI+S2FtYXIgVGlkdXI8L3RleHQ+Cjwvc3ZnPg==',
                hotspots: [
                    { x: 0.1, y: 0.6, icon: 'fas fa-couch', target: 'living-room', tooltip: 'Ke Ruang Tamu' },
                    { x: 0.9, y: 0.3, icon: 'fas fa-bath', target: 'bathroom', tooltip: 'Ke Kamar Mandi' }
                ]
            },
            'bathroom': {
                title: 'Kamar Mandi',
                description: 'Kamar mandi modern dengan shower dan bathtub. Desain yang bersih dan fungsional dengan ventilasi yang baik.',
                image: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwMCIgaGVpZ2h0PSIyMDAwIiB2aWV3Qm94PSIwIDAgNDAwMCAyMDAwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPgo8cmVjdCB3aWR0aD0iNDAwMCIgaGVpZ2h0PSIyMDAwIiBmaWxsPSJsaW5lYXItZ3JhZGllbnQoMTgwZGVnLCAjNDNlOTdkIDAlLCAjMzhhZWY3IDEwMCUpIi8+Cjx0ZXh0IHg9IjIwMDAiIHk9IjEwMDAiIGZpbGw9IndoaXRlIiBmb250LXNpemU9IjEyMCIgZm9udC1mYW1pbHk9IkFyaWFsIiBkb21pbmFudC1iYXNlbGluZT0iY2VudHJhbCIgdGV4dC1hbmNob3I9Im1pZGRsZSI+S2FtYXIgTWFuZGk8L3RleHQ+Cjwvc3ZnPg==',
                hotspots: [
                    { x: 0.4, y: 0.7, icon: 'fas fa-bed', target: 'bedroom', tooltip: 'Ke Kamar Tidur' },
                    { x: 0.6, y: 0.4, icon: 'fas fa-utensils', target: 'kitchen', tooltip: 'Ke Dapur' }
                ]
            }
        };

        // Global variables
        let viewer, currentScene, currentRoom = 'living-room', isAutoRotating = false;
        const roomKeys = Object.keys(rooms);
        let currentRoomIndex = 0;

        // Initialize the tour
        function initTour() {
            // Initialize Marzipano viewer
            viewer = new Marzipano.Viewer(document.getElementById('pano'));
            
            // Load first room
            loadRoom(currentRoom);
            
            // Setup event listeners
            setupEventListeners();
            
            // Hide loading
            document.getElementById('loading').style.display = 'none';
            
            // Show navigation after a short delay
            setTimeout(() => {
                document.getElementById('roomNav').classList.add('active');
            }, 500);
        }

        // Load room
        function loadRoom(roomId) {
            const room = rooms[roomId];
            if (!room) return;

            // Update current room
            currentRoom = roomId;
            currentRoomIndex = roomKeys.indexOf(roomId);
            
            // Update UI
            updateUI(room);
            
            // Create image source
            const source = Marzipano.ImageUrlSource.fromString(room.image);
            
            // Create geometry
            const geometry = new Marzipano.EquirectGeometry([{ width: 4000 }]);
            
            // Create view
            const limiter = Marzipano.RectilinearView.limit.traditional(1024, 100*Math.PI/180);
            const view = new Marzipano.RectilinearView(null, limiter);
            
            // Create scene
            if (currentScene) {
                currentScene.destroy();
            }
            
            currentScene = viewer.createScene({
                source: source,
                geometry: geometry,
                view: view,
                pinFirstLevel: true
            });
            
            // Add hotspots
            addHotspots(room.hotspots);
            
            // Switch to scene
            currentScene.switchTo({ transitionDuration: 1000 });
        }

        // Add hotspots
        function addHotspots(hotspots) {
            hotspots.forEach(hotspot => {
                const hotspotElement = document.createElement('div');
                hotspotElement.className = 'hotspot';
                hotspotElement.innerHTML = `<i class="${hotspot.icon}"></i>`;
                hotspotElement.title = hotspot.tooltip;
                
                hotspotElement.addEventListener('click', () => {
                    loadRoom(hotspot.target);
                });
                
                // Convert normalized coordinates to screen coordinates
                const position = { yaw: hotspot.x * 2 * Math.PI, pitch: (hotspot.y - 0.5) * Math.PI };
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

        // Initialize when page loads
        window.addEventListener('load', initTour);
    </script>
</body>
</html>

@extends('u.layouts.master')


@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<style>
    :root {
        --primary-color: #2c5282;
        --accent-color: #e53e3e;
        --light-blue: #ebf8ff;
        --dark-blue: #1a365d;
    }

    .hero-section {
        background: linear-gradient(135deg, var(--primary-color) 0%, #019a31 100%);
        color: white;
        padding: 80px 0;
        position: relative;
        overflow: hidden;
        height: auto;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
        opacity: 0.3;
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .category-filter {
        margin-bottom: 2rem;
    }

    .category-btn {
        border-radius: 25px;
        padding: 10px 20px;
        font-weight: 500;
        transition: all 0.3s ease;
        border: 2px solid var(--primary-color);
    }

    .category-btn:hover, .category-btn.active {
        background: var(--primary-color);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(44, 82, 130, 0.3);
    }

    .service-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        height: 100%;
        position: relative;
    }

    .service-card.hidden {
        display: none;
    }

    .service-category-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 0.75rem;
        padding: 5px 10px;
        border-radius: 15px;
    }

    .category-rehabilitasi {
        background: var(--primary-color);
    }

    .category-pemberdayaan {
        background: #28a745;
    }

    .category-kesejahteraan {
        background: var(--accent-color);
    }

    .category-pusdatin {
        background: #17a2b8;
    }

    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    .service-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        font-size: 2rem;
    }

    .service-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--dark-blue);
        margin-bottom: 15px;
    }

    .service-description {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .section-title {
        position: relative;
        padding-bottom: 15px;
        margin-bottom: 40px;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, var(--accent-color), var(--secondary-color));
        border-radius: 2px;
    }

    .btn-custom {
        background: linear-gradient(135deg, var(--accent-color), #c53030);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 25px;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(229, 62, 62, 0.3);
        color: white;
    }
    .footer {
        background: var(--dark-blue);
        color: white;
        padding: 40px 0 20px;
    }

    

    @media (max-width: 768px) {
        .hero-section {
            padding: 60px 0;
        }
        
        .service-card {
            margin-bottom: 30px;
        }
        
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

<!-- Hero Section -->
    <section class="hero-section">
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3">Layanan Sosial</h1>
                    <p class="lead mb-4">Kami berkomitmen memberikan layanan sosial terbaik untuk masyarakat Kabupaten Gowa melalui berbagai program bantuan dan pemberdayaan sosial yang komprehensif.</p>
                    <a href="#layanan" class="btn btn-warning btn-lg">
                        Jelajahi Layanan
                    </a>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="hero-icon">
                        <i class="bi bi-hands-helping" style="font-size: 8rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Services Section -->
    <section id="layanan" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold section-title">Layanan Kami</h2>
                <p class="lead text-muted">Berbagai program bantuan sosial untuk kesejahteraan masyarakat Jakarta</p>
            </div>

            <!-- Category Filter -->
            <div class="row justify-content-center mb-5">
                <div class="col-lg-10">
                    <div class="category-filter text-center">
                        <button class="btn btn-outline-primary category-btn active me-2 mb-2" data-category="all">
                            <i class="bi bi-menu-th me-2"></i>Semua Layanan
                        </button>
                        <button class="btn btn-outline-primary category-btn me-2 mb-2" data-category="rehabilitasi">
                            <i class="bi bi-person me-2"></i>Rehabilitasi Sosial
                        </button>
                        <button class="btn btn-outline-primary category-btn me-2 mb-2" data-category="pemberdayaan">
                            <i class="bi bi-persons me-2"></i>Pemberdayaan Sosial
                        </button>
                        <button class="btn btn-outline-primary category-btn me-2 mb-2" data-category="kesejahteraan">
                            <i class="bi bi-heart me-2"></i>Pengembangan Kesejahteraan Sosial
                        </button>
                        <button class="btn btn-outline-primary category-btn mb-2" data-category="pusdatin">
                            <i class="bi bi-database me-2"></i>Pusdatin Kesos
                        </button>
                    </div>
                </div>
            </div>

            <div class="row g-4" id="servicesContainer">
            </div>
        </div>
    </section>


<script>
        // Services data with categories
      const servicesData = [
    {
        category: 'rehabilitasi',
        icon: 'bi bi-person', // user-shield -> diganti shield-person
        title: 'Rehabilitasi Anak Jalanan',
        description: 'Program rehabilitasi khusus untuk anak jalanan meliputi pembinaan mental, spiritual, dan keterampilan hidup untuk kembali ke masyarakat.'
    },
    {
        category: 'rehabilitasi',
        icon: 'bi bi-heart', // hands-helping -> diganti people-heart
        title: 'Rehabilitasi PMKS',
        description: 'Layanan rehabilitasi untuk Penyandang Masalah Kesejahteraan Sosial termasuk gelandangan, pengemis, dan komunitas adat terpencil.'
    },
    {
        category: 'rehabilitasi',
        icon: 'bi bi-house-heart', // home -> lebih relevan house-heart
        title: 'Panti Rehabilitasi',
        description: 'Pengelolaan panti rehabilitasi sebagai tempat pembinaan dan perawatan untuk berbagai penyandang masalah sosial.'
    },
    {
        category: 'pemberdayaan',
        icon: 'bi bi-people', // users -> pakai people
        title: 'Pemberdayaan Masyarakat',
        description: 'Program pemberdayaan masyarakat melalui pelatihan keterampilan, modal usaha, dan pendampingan untuk kemandirian ekonomi.'
    },
    {
        category: 'pemberdayaan',
        icon: 'bi bi-briefcase-fill', // briefcase sudah ada, bisa pakai fill biar tegas
        title: 'Pelatihan Kerja',
        description: 'Pelatihan keterampilan kerja dan kewirausahaan untuk meningkatkan kapasitas dan kemandirian ekonomi masyarakat.'
    },
    {
        category: 'pemberdayaan',
        icon: 'bi bi-flower3', // seedling -> diganti flower3
        title: 'Program Wirausaha Sosial',
        description: 'Pendampingan dan bantuan modal untuk pengembangan usaha mikro, kecil, dan menengah di bidang sosial.'
    },
    {
        category: 'kesejahteraan',
        icon: 'bi bi-heart-pulse', // hand-holding-heart -> diganti heart-pulse
        title: 'Bantuan Sosial',
        description: 'Program bantuan sosial berupa sembako, uang tunai, dan kebutuhan pokok lainnya untuk masyarakat kurang mampu.'
    },
    {
        category: 'kesejahteraan',
        icon: 'bi bi-person-bounding-box', // child -> diganti person-bounding-box
        title: 'Perlindungan Anak',
        description: 'Layanan perlindungan khusus anak yang membutuhkan perlindungan khusus, termasuk anak terlantar dan berkebutuhan khusus.'
    },
    {
        category: 'kesejahteraan',
        icon: 'bi bi-universal-access-circle', // wheelchair -> diganti universal-access-circle
        title: 'Layanan Lansia & Disabilitas',
        description: 'Program khusus untuk lansia dan penyandang disabilitas meliputi bantuan kesehatan, perawatan, dan aksesibilitas.'
    },
    {
        category: 'kesejahteraan',
        icon: 'bi bi-house-heart-fill', // heart -> lebih cocok house-heart-fill untuk keluarga
        title: 'Program Keluarga Harapan',
        description: 'Pembinaan dan konseling keluarga, program keluarga harapan, dan bantuan untuk keluarga bermasalah sosial ekonomi.'
    },
    {
        category: 'kesejahteraan',
        icon: 'bi bi-life-preserver', // first-aid -> diganti life-preserver
        title: 'Bantuan Bencana',
        description: 'Tanggap darurat dan bantuan logistik untuk korban bencana alam maupun bencana sosial di wilayah Kabupaten Gowa.'
    },
    {
        category: 'pusdatin',
        icon: 'bi bi-database-fill', // database -> diganti database-fill
        title: 'Sistem Informasi Kessos',
        description: 'Pengelolaan data dan informasi kesejahteraan sosial untuk mendukung perencanaan dan evaluasi program sosial.'
    },
    {
        category: 'pusdatin',
        icon: 'bi bi-bar-chart-line-fill', // chart-bar -> diganti bar-chart-line-fill
        title: 'Monitoring & Evaluasi',
        description: 'Sistem monitoring dan evaluasi program-program sosial untuk memastikan efektivitas dan dampak yang optimal.'
    },
    {
        category: 'pusdatin',
        icon: 'bi bi-laptop-fill', // laptop -> pakai laptop-fill
        title: 'Layanan Digital',
        description: 'Platform digital untuk pendaftaran dan konsultasi layanan sosial secara online untuk kemudahan akses masyarakat.'
    }
];


        // Function to get category badge class
        function getCategoryBadge(category) {
            const badges = {
                'rehabilitasi': { class: 'category-rehabilitasi', text: 'Rehabilitasi' },
                'pemberdayaan': { class: 'category-pemberdayaan', text: 'Pemberdayaan' },
                'kesejahteraan': { class: 'category-kesejahteraan', text: 'Kesejahteraan' },
                'pusdatin': { class: 'category-pusdatin', text: 'Pusdatin' }
            };
            return badges[category] || { class: '', text: '' };
        }

        // Function to render services
        function renderServices(category = 'all') {
            const container = document.getElementById('servicesContainer');
            const filteredServices = category === 'all' ? servicesData : servicesData.filter(service => service.category === category);
            
            container.innerHTML = filteredServices.map(service => {
                const badge = getCategoryBadge(service.category);
                return `
                    <div class="col-lg-4 col-md-6 service-item" data-category="${service.category}">
                        <div class="service-card">
                            <span class="badge text-white service-category-badge ${badge.class}">${badge.text}</span>
                            <div class="service-icon">
                                <i class="${service.icon}"></i>
                            </div>
                            <h3 class="service-title">${service.title}</h3>
                            <p class="service-description">${service.description}</p>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Category filter functionality
        function initCategoryFilter() {
            const categoryBtns = document.querySelectorAll('.category-btn');
            
            categoryBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Remove active class from all buttons
                    categoryBtns.forEach(b => b.classList.remove('active'));
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    // Get category and render services
                    const category = this.getAttribute('data-category');
                    renderServices(category);
                });
            });
        }

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            renderServices();
            initCategoryFilter();
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-custom');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
                navbar.style.backdropFilter = 'blur(10px)';
            } else {
                navbar.style.background = 'white';
                navbar.style.backdropFilter = 'none';
            }
        });

        // Counter animation
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');
            counters.forEach(counter => {
                const target = counter.textContent;
                const numericTarget = parseInt(target.replace(/\D/g, ''));
                const suffix = target.replace(/[\d,]/g, '');
                let current = 0;
                const increment = numericTarget / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= numericTarget) {
                        current = numericTarget;
                        clearInterval(timer);
                    }
                    counter.textContent = Math.floor(current) + suffix;
                }, 30);
            });
        }

        // Trigger counter animation when stats section is visible
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.disconnect();
                }
            });
        });

        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            observer.observe(statsSection);
        }
    </script>

@endsection
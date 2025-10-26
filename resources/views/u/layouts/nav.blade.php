<nav class="navbar navbar-expand-lg navbar-light fixed-top bg-transparent">
<div class="container">
    <a class="navbar-brand" href="#">
    <div class="logo">
        <img src="{{asset('website/assets/images/logo/logo.png')}}">
        <div class="sub-text text-white">
            <h5 class="text-warning fw-bolder">DINAS SOSIAL</h5>
            <div>Kabupaten Gowa</div>
        </div>
    </div>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
    <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{url('/')}}">Beranda</a></li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                Profil
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="/prakata"><i class="bi bi-chevron-right me-2"></i>Prakata</a></li>
                <li><a class="dropdown-item" href="/selayang-pandang"><i class="bi bi-chevron-right me-2"></i>Selayang Pandang</a></li>
                <li><a class="dropdown-item" href="/bagan-struktur-organisasi-dinas-sosial"><i class="bi bi-chevron-right me-2"></i>Bagan Struktur Organisasi Dinas Sosial</a></li>
              

            </ul>
        </li>
        <li class="nav-item"><a class="nav-link {{ Request::is('layanan') ? 'active' : '' }}" href="{{route('layanan')}}">Layanan</a></li>
        <li class="nav-item"><a class="nav-link {{ Request::is('info*') ? 'active' : '' }} " href="{{route('writing','berita')}}">Berita</a></li>
        <li class="nav-item"><a class="nav-link {{ Request::is('gallery') ? 'active' : '' }} " href="{{route('gallery')}}">Galeri</a></li>
        <li class="nav-item"><a class="nav-link {{ Request::is('unduhan') ? 'active' : '' }} " href="{{route('unduhan')}}">Unduhan</a></li>
        
        
    </ul>
    </div>
</div>
</nav>
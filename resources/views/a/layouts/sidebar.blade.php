
<div id="sidebar">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center" style="flex-flow: column;">
                <div class="logo text-center">
                    <img src="{{asset('website/assets/images/logo/logo.png')}}" class="img-fluid">
                    <h2 class="mb-0 text-warning font-bold fs-4">Web<span class="text-white"> Mng</span></h2>
                </div>

            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                
                <li class="sidebar-item {{ request()->is('dashboard') ? 'active' : '' }}">
                    <a href="{{route('dashboard')}}" class='sidebar-link'>
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @can('writings-list')
                <li class="sidebar-item {{ request()->is('writings','writings/*') ? 'active' : '' }}">
                    <a href="{{route('writings.index')}}" class='sidebar-link'>
                        <i class="bi bi-pencil"></i>
                        <span>Postingan</span>
                    </a>
                </li>
                @endcan
                
                @can('page static-list')
                <li class="sidebar-item {{ request()->is('page-static','page-static/*') ? 'active' : '' }}">
                    <a href="{{route('page-static.index')}}" class='sidebar-link'>
                        <i class="bi bi-file-earmark-text-fill"></i>
                        <span>Halaman Statis</span>
                    </a>
                </li>
                @endcan
                
                
                @can('unduhans-list')
                <li class="sidebar-item {{ request()->is('unduhans','unduhans/*') ? 'active' : '' }}">
                    <a href="{{route('unduhans.index')}}" class='sidebar-link'>
                        <i class="bi bi-download"></i>
                        <span>Unduhan</span>
                    </a>
                </li>
                @endcan

                <li class="sidebar-item has-sub  {{ menu_active(['galleries*','banners*','links*','youtubes*']) }} ">
                    <a href="#" class='sidebar-link'>
                        <i class="bi bi-card-image"></i>
                        <span>Media</span>
                    </a>
                    <ul class="submenu">
                        
                        @can('gallery-list')
                        <li class="submenu-item  {{ menu_active(['galleries*']) }}">
                            <a href="{{route('galleries.index')}}" class='submenu-link'>
                                <i class="bi bi-chevron-right me-2"></i>
                                <span>Galeri</span>
                            </a>
                        </li>
                        @endcan
                        
                        @can('banner-list')
                        <li class="submenu-item  {{ menu_active(['banners*']) }}">
                            <a href="{{route('banners.index')}}" class='submenu-link'>
                                <i class="bi bi-chevron-right me-2"></i>
                                <span>Banner</span>
                            </a>
                        </li>
                        @endcan
                        
                        @can('link-list')
                        <li class="submenu-item  {{ menu_active(['links*']) }}">
                            <a href="{{route('links.index')}}" class='submenu-link'>
                                <i class="bi bi-chevron-right me-2"></i>
                                <span>Link Terkait</span>
                            </a>
                        </li>
                        @endcan
                        
                        @can('youtube-list')
                        <li class="submenu-item  {{ menu_active(['youtubes*']) }}">
                            <a href="{{route('youtubes.index')}}" class='submenu-link'>
                                <i class="bi bi-chevron-right me-2"></i>
                                <span>Video Youtube</span>
                            </a>
                        </li>
                        @endcan
                        
                        
                    </ul>
                </li>

             
               
                @can('user-list')
                <li class="sidebar-item {{ request()->is('users','users/*') ? 'active' : '' }}">
                    <a href="{{route('users.index')}}" class='sidebar-link'>
                        <i class="bi bi-people"></i>
                        <span>Admin</span>
                    </a>
                </li>
                @endcan
                <li class="sidebar-item {{ request()->is('account') ? 'active' : '' }}">
                    <a href="{{route('account')}}" class='sidebar-link'>
                        <i class="bi bi-person-bounding-box"></i>
                        <span>My Account</span>
                    </a>
                </li>
                <li class="sidebar-item ">
                    <a href="{{route('admin.logout')}}" class='sidebar-link'>
                        <i class="bi bi-box-arrow-left"></i>
                        <span>Logout</span>
                    </a>
                </li>
                
            </ul>
        </div>
    </div>
</div>
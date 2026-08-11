<aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="#" class="brand-link">
            <img src="{{ asset('uploads/images/avatar1.png') }}" alt="AdminLTE Logo" class="brand-image opacity-75 shadow">
            <span class="brand-text fw-light">SiCerdas SDN LB</span>
        </a>
        <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->
    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
        <!--begin::Sidebar Menu-->
        <ul
            class="nav sidebar-menu flex-column"
            data-lte-toggle="treeview"
            role="navigation"
            aria-label="Main navigation"
            data-accordion="false"
            id="navigation"
        >
            <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}">
                <i class="nav-icon bi bi-speedometer"></i>
                <p>Dashboard</p>
            </a>
            </li>
            
            @if(auth()->user()->level == "admin" || auth()->user()->level == "kepsek")

            <li class="nav-item {{ Route::is('siswa*','kelas*','guru*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link">
                    <i class="nav-icon bi bi-clipboard-fill"></i>
                    <p>
                    Master Data
                    <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('kelas') }}" class="nav-link {{ Route::is('kelas*') ? 'active' : '' }}">
                            <i class="nav-icon fa fa-chevron-right fa-reguler"></i>
                            <p>Kelas</p>
                        </a>
                    </li>

                     <li class="nav-item">
                        <a href="{{ route('siswa') }}" class="nav-link {{ Route::is('siswa*') ? 'active' : '' }}">
                            <i class="nav-icon fa fa-chevron-right fa-reguler"></i>
                            <p>Siswa</p>
                        </a>
                    </li>

                    
                    <li class="nav-item">
                        <a href="{{ route('guru') }}" class="nav-link {{ Route::is('guru*') ? 'active' : '' }}">
                            <i class="nav-icon fa fa-chevron-right fa-reguler"></i>
                            <p>Guru</p>
                        </a>
                    </li>
                   
                </ul>
            </li>
            <li class="nav-item">
            <a href="{{ route('media_belajar') }}" class="nav-link {{ Route::is('media_belajar') ? 'active' : '' }}">
                <i class="nav-icon fa fa-chalkboard-teacher"></i>
                <p>Media Belajar</p>
            </a>
            </li>
            <li class="nav-item">
            <a href="{{ route('jadwal') }}" class="nav-link {{ Route::is('jadwal') ? 'active' : '' }}">
                <i class="nav-icon fa fa-calendar-check"></i>
                <p>Jadwal</p>
            </a>
            </li>
            @if(auth()->user()->level == "admin")
            <li class="nav-item">
            <a href="{{ route('user') }}" class="nav-link {{ Route::is('user') ? 'active' : '' }}">
                <i class="nav-icon fa fa-users"></i>
                <p>User Login</p>
            </a>
            </li>
            @endif
            @endif
            @if(auth()->user()->level == "guru")
            <li class="nav-item">
            <a href="{{ route('jadwal_mengajar') }}" class="nav-link {{ Route::is('jadwal_mengajar') ? 'active' : '' }}">
                <i class="nav-icon fa fa-calendar-check"></i>
                <p>Jadwal Mengajar</p>
            </a>
            </li>
            @endif
            @if(auth()->user()->level == "siswa")
            <li class="nav-item">
            <a href="{{ route('jadwal_belajar') }}" class="nav-link {{ Route::is('jadwal_belajar') ? 'active' : '' }}">
                <i class="nav-icon fa fa-calendar-check"></i>
                <p>Jadwal Belajar</p>
            </a>
            </li>
            @endif
           
        </ul>
        <!--end::Sidebar Menu-->
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
    </aside>
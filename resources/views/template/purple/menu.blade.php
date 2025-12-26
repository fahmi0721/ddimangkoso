<!-- partial:../../partials/_sidebar.html -->
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item nav-profile">
            <a href="#" class="nav-link">
            <div class="nav-profile-image">
                <img src="{{ asset('images/logo.png') }}" alt="profile" />
                <span class="login-status online"></span>
                <!--change to offline or busy as needed-->
            </div>
            <div class="nav-profile-text d-flex flex-column">
                <span class="font-weight-bold mb-2">{{ auth()->user()->nama }}</span>
                <span class="text-secondary text-small">{{ ucfirst(auth()->user()->level) }}</span>
            </div>
            <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
            </a>
        </li>
        <li class="nav-item @if(empty(Request::segment(2))) active @endif">
            <a class="nav-link" href="{{ route('home') }}">
            <span class="menu-title">Home</span>
            <i class="mdi mdi-home menu-icon"></i>
            </a>
        </li>
        <!-- Rule Master Data -->
        @php $master_data = ["artikel","berita","pengumuman","agenda","slide"] @endphp
        <li class="nav-item @if(in_array(Request::segment(2),$master_data)) active @endif">
            <a class="nav-link" data-bs-toggle="collapse" href="#master_data" aria-expanded="@if(in_array(Request::segment(2),$master_data)) true @endif" aria-controls="page-layouts">
            <span class="menu-title">Master Data</span>
            <i class="menu-arrow"></i>
            <i class="fa fa-archive menu-icon"></i>
            </a>
            <div class="collapse @if(in_array(Request::segment(2),$master_data)) show @endif" id="master_data">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"><a class="nav-link @if(Request::segment(2) == 'artikel') active @endif" href="{{ route('admin.artikel') }}">Artikel</a></li>
                    <li class="nav-item"><a class="nav-link @if(Request::segment(2) == 'berita') active @endif" href="{{ route('admin.berita') }}">Berita</a></li>
                    <li class="nav-item"><a class="nav-link @if(Request::segment(2) == 'pengumuman') active @endif" href="{{ route('admin.pengumuman') }}">Pengumuman</a></li>
                    <li class="nav-item"><a class="nav-link @if(Request::segment(2) == 'agenda') active @endif" href="{{ route('admin.agenda') }}">Agenda</a></li>
                    <li class="nav-item"><a class="nav-link @if(Request::segment(2) == 'slide') active @endif" href="{{ route('admin.slide') }}">Slide</a></li>
                </ul>
            </div>
        </li>
        @if(in_array(auth()->user()->level,array('admin','user','tarbiyah','syariah')))
        <li class="nav-item @if(Request::segment(2) == 'e-jurnal') active @endif">
            <a class="nav-link" href="{{ route('admin.e_jurnal') }}">
            <span class="menu-title">E-Jurnal</span>
            <i class="fa fa-book menu-icon"></i>
            </a>
        </li>
        @endif
        @if(in_array(auth()->user()->level,array('admin','user')))
        <li class="nav-item @if(Request::segment(2) == 'profil') active @endif">
            <a class="nav-link" href="{{ route('admin.profil') }}">
            <span class="menu-title">Profil</span>
            <i class="fa fa-info menu-icon"></i>
            </a>
        </li>
        
        <li class="nav-item @if(Request::segment(2) == 'program-studi') active @endif">
            <a class="nav-link" href="{{ route('admin.program_studi') }}">
            <span class="menu-title">Program Studi</span>
            <i class="fa fa-graduation-cap menu-icon"></i>
            </a>
        </li>
        <li class="nav-item @if(Request::segment(2) == 'akademik') active @endif">
            <a class="nav-link" href="{{ route('admin.akademik') }}">
            <span class="menu-title">Akademik</span>
            <i class="fa fa-graduation-cap menu-icon"></i>
            </a>
        </li>
        <li class="nav-item @if(Request::segment(2) == 'kemahasiswaan') active @endif">
            <a class="nav-link" href="{{ route('admin.kemahasiswaan') }}">
            <span class="menu-title">Kemahasiswaan</span>
            <i class="fa fa-graduation-cap menu-icon"></i>
            </a>
        </li>
        <li class="nav-item @if(Request::segment(2) == 'lembaga') active @endif">
            <a class="nav-link" href="{{ route('admin.lembaga') }}">
            <span class="menu-title">Lembaga</span>
            <i class="fa fa-graduation-cap menu-icon"></i>
            </a>
        </li>

        @php $galeri = ["video","foto"] @endphp
        <li class="nav-item @if(in_array(Request::segment(2),$galeri)) active @endif">
            <a class="nav-link" data-bs-toggle="collapse" href="#galeri" aria-expanded="@if(in_array(Request::segment(2),$master_data)) true @endif" aria-controls="page-layouts">
            <span class="menu-title">Galeri</span>
            <i class="menu-arrow"></i>
            <i class="fa fa-film menu-icon"></i>
            </a>
            <div class="collapse @if(in_array(Request::segment(2),$galeri)) show @endif" id="galeri">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"><a class="nav-link @if(Request::segment(2) == 'video') active @endif" href="{{ route('admin.video') }}">Video</a></li>
                    <li class="nav-item"><a class="nav-link @if(Request::segment(2) == 'foto') active @endif" href="{{ route('admin.foto') }}">Foto</a></li>
                </ul>
            </div>
        </li>
        <li class="nav-item @if(Request::segment(2) == 'download') active @endif">
            <a class="nav-link" href="{{ route('admin.download') }}">
            <span class="menu-title">Download</span>
            <i class="fa fa-download menu-icon"></i>
            </a>
        </li>
        <li class="nav-item @if(Request::segment(2) == 'visitasi') active @endif">
            <a class="nav-link" href="{{ route('admin.visitasi') }}">
            <span class="menu-title">Visitasi</span>
            <i class="fa fa-download menu-icon"></i>
            </a>
        </li>
        @endif
        @if(auth()->user()->level == "admin")
        <li class="nav-item @if(Request::segment(2) == 'user') active @endif">
            <a class="nav-link" href="{{ route('admin.users') }}">
            <span class="menu-title">User</span>
            <i class="fa fa-user menu-icon"></i>
            </a>
        </li>
        @endif
    </ul>
</nav>
<!-- partial -->
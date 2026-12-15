<ul class="pc-navbar">
    
    <li class="pc-item {{ Request::is('/') ? 'active' : '' }}">
        <a href="{{ url('/') }}" class="pc-link">
            <span class="pc-micon"><i class="fas fa-tachometer-alt"></i></span>
            <span class="pc-mtext">Dashboard</span>
        </a>
    </li>

    @if(Auth::user()->access_id == '1')
        <li class="pc-item pc-caption">
            <label>Admin Area</label>
        </li>

        <li class="pc-item pc-hasmenu {{ Request::is('master*') ? 'active pc-trigger' : '' }}">
            <a href="#!" class="pc-link">
                <span class="pc-micon"><i class="fas fa-database"></i></span>
                <span class="pc-mtext">Master Data</span>
                <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
            </a>
            <ul class="pc-submenu" style="display: {{ Request::is('master*') ? 'block' : 'none' }};">
                <li class="pc-item {{ Request::is('master/school*') ? 'active' : '' }}">
                    <a class="pc-link" href="{{ url('/master/school') }}">Schools</a>
                </li>
                <li class="pc-item {{ Request::is('master/admin*') ? 'active' : '' }}">
                    <a class="pc-link" href="{{ url('/master/admin') }}">Administrators</a>
                </li>
                <li class="pc-item {{ Request::is('master/teacher*') ? 'active' : '' }}">
                    <a class="pc-link" href="{{ url('/master/teacher') }}">Teachers</a>
                </li>
                <li class="pc-item {{ Request::is('master/student*') ? 'active' : '' }}">
                    <a class="pc-link" href="{{ url('/master/student') }}">Students</a>
                </li>
                <li class="pc-item {{ Request::is('master/avatar*') ? 'active' : '' }}">
                    <a class="pc-link" href="{{ url('/master/avatar') }}">Avatars</a>
                </li>
            </ul>
        </li>

        <li class="pc-item pc-hasmenu {{ Request::is('subject*', 'enrollment*', 'assesment*') ? 'active pc-trigger' : '' }}">
            <a href="#!" class="pc-link">
                <span class="pc-micon"><i class="fas fa-graduation-cap"></i></span>
                <span class="pc-mtext">Learning Panel</span>
                <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
            </a>
            <ul class="pc-submenu" style="display: {{ Request::is('subject*', 'enrollment*', 'assesment*') ? 'block' : 'none' }};">
                <li class="pc-item {{ Request::is('master/subject*') ? 'active' : '' }}">
                    <a class="pc-link" href="{{ url('/master/subject') }}">Subjects</a>
                </li>
                <li class="pc-item {{ Request::is('enrollment*') ? 'active' : '' }}">
                    <a class="pc-link" href="{{ url('/enrollment') }}">Enrollments</a>
                </li>
                <li class="pc-item {{ Request::is('assesment*') ? 'active' : '' }}">
                    <a class="pc-link" href="{{ url('/assesment') }}">Assessments</a>
                </li>
            </ul>
        </li>

    @elseif(Auth::user()->access_id == '2')
        <li class="pc-item pc-caption"><label>Panel Guru</label></li>
        <li class="pc-item"><a class="pc-link" href="{{ url('/master/school') }}">Sekolah Saya</a></li>
        <li class="pc-item"><a class="pc-link" href="{{ url('/master/student') }}">Siswa Saya</a></li>
        <li class="pc-item"><a class="pc-link" href="{{ url('/assesment') }}">Penilaian & Rapor</a></li>
    @elseif(Auth::user()->access_id == '3')
        <li class="pc-item pc-caption">
            <label>Student Area</label>
        </li>

        <li class="pc-item pc-hasmenu {{ Request::is('student*') ? 'active pc-trigger' : '' }}">
            <a href="#!" class="pc-link">
                <span class="pc-micon"><i class="fas fa-book-reader"></i></span>
                <span class="pc-mtext">My Learning</span>
                <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
            </a>
            <ul class="pc-submenu" style="display: {{ Request::is('student*') ? 'block' : 'none' }};">
                <li class="pc-item {{ Request::is('student/subject*') ? 'active' : '' }}">
                    <a class="pc-link" href="{{ url('/student/subject') }}">My Subjects</a>
                </li>
                <li class="pc-item {{ Request::is('student/result*') ? 'active' : '' }}">
                    <a class="pc-link" href="{{ url('/student/result') }}">Exam Results</a>
                </li>
                <li class="pc-item {{ Request::is('student/certificate*') ? 'active' : '' }}">
                    <a class="pc-link" href="{{ url('/student/certificate') }}">Certificates</a>
                </li>
            </ul>
        </li>
    @endif

</ul>
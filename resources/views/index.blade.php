<!DOCTYPE html>
<html lang="en">
<!-- [Head] start -->

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    @include('components.css')
    @yield('css')
    <title>@yield('title') | LMS Mutji</title>
    <link rel="icon" href="{{url('/icon.png')}}" type="image/png">
</head>
<!-- [Head] end -->
<!-- [Body] Start -->

<body>
<!-- @if(isset($module->content))
@if($module->content == '3')
<div class="position-absolute top-0 start-0 p-3" style="max-width: 250px;z-index: 1028 !important;position: fixed !important;">
    <div class="card bg-dark text-white shadow opacity-75" style="font-size: 0.75rem;">
        <div class="card-header py-1 fw-bold d-flex justify-content-between align-items-center">
            <span>🔧 Debug Mode</span>
            <span class="badge bg-warning text-dark" id="debug-status">Active</span>
        </div>
        <div class="card-body p-2">
            <div class="d-flex justify-content-between">
                <span>Turns Used:</span>
                <span id="debug-used" class="fw-mono">0</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Max Turns:</span>
                <span id="debug-max" class="fw-mono">{{ $scenario->max_turns ?? 10 }}</span>
            </div>
            <hr class="my-1 border-secondary">
            <div class="d-flex justify-content-between fw-bold text-info">
                <span>Turns Left:</span>
                <span id="debug-left">-</span>
            </div>
        </div>
    </div>
</div>
@endif
@endif -->
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->

    <!-- [ Sidebar Menu ] start -->
    <nav class="pc-sidebar" id="sidebar-apps">
        <div class="navbar-wrapper">
            <div class="m-header">
            <a href="{{url('/')}}" class="b-brand text-primary">
                <!-- ========   Change your logo from here   ============ -->
                LMS Mutji
            </a>
            </div>
            <div class="navbar-content">
                @include('components.sidebar')
            </div>
        </div>
    </nav>
    <!-- [ Sidebar Menu ] end -->

    <!-- [ Header Topbar ] start -->
    <header class="pc-header">
        <div class="header-wrapper">
            <!-- [Mobile Media Block] start -->
            <div class="me-auto pc-mob-drp">
                <ul class="list-unstyled">
                    <!-- ======= Menu collapse Icon ===== -->
                    <li class="pc-h-item pc-sidebar-collapse">
                    <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
                        <i class="ti ti-menu-2"></i>
                    </a>
                    </li>
                    <li class="pc-h-item pc-sidebar-popup">
                    <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
                        <i class="ti ti-menu-2"></i>
                    </a>
                    </li>
                </ul>
                </div>
                <div class="ms-auto">
                @include('components.profilenav')
            </div>
        </div>
    </header>
    <!-- [ Header ] end -->

  <!-- [ Main Content ] start -->
  <div class="pc-container">
    <div class="pc-content">
      <!-- [ breadcrumb ] start -->
        <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
            <div class="col-md-12">
                <div class="page-header-title">
                <h5 class="m-b-10">@yield('title')</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0)">@yield('title')</a></li>
                </ul>
            </div>
            </div>
        </div>
        </div>
        <!-- [ breadcrumb ] end -->
      <!-- [ Main Content ] start -->
      <div class="row">
        @yield('content')
      </div>
    </div>
  </div>
  <!-- [ Main Content ] end -->
    <footer class="pc-footer">
    <div class="footer-wrapper container-fluid">
        <div class="row">
        <div class="col-sm my-1">
            <p class="m-0">LMS MUTJI &#9829; crafted by Team <a href="https://mutjiverse.com" target="_blank">Mutjiverse</a></p
            >
        </div>
        <div class="col-auto my-1">
            <ul class="list-inline footer-link mb-0">
            <li class="list-inline-item"><a href="{{url('/')}}">Dashboard</a></li>
            </ul>
        </div>
        </div>
    </div>
    </footer>

    @include('components.js')
    <script>
    window.submitDelete = function (url) {
        const form = document.createElement('form');
        form.method = 'POST'; form.action = url;
        for (const [name, value] of Object.entries({_token: @json(csrf_token()), _method: 'DELETE'})) {
            const input = document.createElement('input');
            input.type = 'hidden'; input.name = name; input.value = value;
            form.appendChild(input);
        }
        document.body.appendChild(form); form.submit();
    };
    </script>
    @yield('js')
        
</body>
<!-- [Body] end -->

</html>

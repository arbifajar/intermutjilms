<!DOCTYPE html>
<html lang="en">
<head>
    <title>LMS Mutji</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Mantis is made using Bootstrap 5 design framework. Download the free admin template & use it for your project.">
    <meta name="keywords" content="Mantis, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template">
    <meta name="author" content="CodedThemes">
    <!-- [Favicon] icon -->
    <link rel="icon" href="{{url('/icon.png')}}" type="image/png">
    <!-- [Google Font] Family -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
    <!-- [Tabler Icons] https://tablericons.com -->
    <link rel="stylesheet" href="{{url('/')}}/fonts/tabler-icons.min.css" >
    <!-- [Feather Icons] https://feathericons.com -->
    <link rel="stylesheet" href="{{url('/')}}/fonts/feather.css" >
    <!-- [Font Awesome Icons] https://fontawesome.com/icons -->
    <link rel="stylesheet" href="{{url('/')}}/fonts/fontawesome.css" >
    <!-- [Material Icons] https://fonts.google.com/icons -->
    <link rel="stylesheet" href="{{url('/')}}/fonts/material.css" >
    <!-- [Template CSS Files] -->
    <link rel="stylesheet" href="{{url('/')}}/css/style.css" id="main-style-link" >
    <link rel="stylesheet" href="{{url('/')}}/css/style-preset.css" >
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
      .auth-header img {
          max-width: 150px;   /* batas maksimal */
          width: 100%;        /* responsif */
          height: auto;
          display: block;
      }
      .auth-main .auth-wrapper.v3 .auth-form {
        width: 100% !important;
      }
    </style>
</head>
<!-- [Head] end -->
<!-- [Body] Start -->

<body>
  <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->
     @if(isset($_GET['error']))
     <script>
        Swal.fire({
            title: "Aww!!!",
            text: "{{$_GET['error']}} wrong!!!",
            icon: "error"
        });
     </script>
     @endif
     @if(isset($_GET['logout']))
     <script>
        Swal.fire({
            title: "OK",
            text: "Account Logged Out!!!",
            icon: "success"
        });
     </script>
     @endif
  <div class="auth-main">
    <div class="auth-wrapper v3">
      <div class="auth-form">
        <div class="auth-header">
            <a href="#">
                <img src="{{ url('/icon.png') }}" alt="Logo">
            </a>
        </div>
        <div class="card my-5">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-end mb-4">
              <h3 class="mb-0"><b>Login</b></h3>
            </div>
            <form action="{{url('/login')}}" method="post">
            @csrf
            <div class="form-group mb-3">
              <label class="form-label">Username</label>
              <input type="text" class="form-control" placeholder="Username" name="username">
            </div>
            <div class="form-group mb-3">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" placeholder="Password" name="password">
            </div>
            <div class="d-flex mt-1 justify-content-between">
              <div class="form-check">
                <input class="form-check-input input-info" type="checkbox" id="customCheckc1" checked="" name="remember">
                <label class="form-check-label text-muted" for="customCheckc1">Keep me sign in</label>
              </div>
              <!-- <h5 class="text-secondary f-w-400">Forgot Password?</h5> -->
            </div>
            <div class="d-grid mt-4">
              <button type="submit" class="btn btn-info">Login</button>
            </div>
            </form>
          </div>
        </div>
        <div class="auth-footer row">
          <!-- <div class=""> -->
            <div class="col my-1">
              <p class="m-0">Copyright © <a href="#" style="color: blue;">Mutjiverse</a></p>
            </div>
          <!-- </div> -->
        </div>
      </div>
    </div>
  </div>
  <!-- [ Main Content ] end -->
  <!-- Required Js -->
    <script src="{{url('/')}}/js/plugins/popper.min.js"></script>
    <script src="{{url('/')}}/js/plugins/simplebar.min.js"></script>
    <script src="{{url('/')}}/js/plugins/bootstrap.min.js"></script>
    <script src="{{url('/')}}/js/fonts/custom-font.js"></script>
    <script src="{{url('/')}}/js/pcoded.js"></script>
    <script src="{{url('/')}}/js/plugins/feather.min.js"></script>
    <audio autoplay loop muted>
        <source src="{{ url('/login.wav') }}" type="audio/wav">
        Your browser does not support the audio element.
    </audio>
</body>
<!-- [Body] end -->
</html>
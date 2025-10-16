<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Meta cache control -->
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
  <meta http-equiv="Pragma" content="no-cache" />
  <meta http-equiv="Expires" content="0" />

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Pemetaan | Sistem Pemetaan Pasien TBC</title>


  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('lte/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- AdminLTE & Plugins -->
  <link rel="stylesheet" href="{{ asset('lte/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('lte/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('lte/plugins/jqvmap/jqvmap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('lte/dist/css/adminlte.min.css') }}">
  <link rel="stylesheet" href="{{ asset('lte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
  <link rel="stylesheet" href="{{ asset('lte/plugins/daterangepicker/daterangepicker.css') }}">
  <link rel="stylesheet" href="{{ asset('lte/plugins/summernote/summernote-bs4.min.css') }}">

  <!-- Custom Styles -->
  <style>
    body {
      background: #f4f6f9;
    }

    .main-header {
      background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
      color: white;
      box-shadow: 0 4px 6px rgba(0,0,0,0.3);
    }

    .main-footer {
      background: linear-gradient(to right, #2c5364, #203a43, #0f2027);
      color: white;
      text-align: center;
      padding: 15px;
      box-shadow: 0 -4px 6px rgba(0,0,0,0.3);
    }

    .nav-sidebar .nav-item a {
      border-radius: 10px;
      margin-bottom: 5px;
      transition: all 0.3s ease;
      box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
    }

    .nav-sidebar .nav-item a:hover {
      background: #1e282c;
      transform: scale(1.02);
    }

    .nav-sidebar .nav-icon {
      color: #17a2b8;
    }

    .navbar-nav.ml-auto .nav-link {
      color: white;
    }

    .nav-header-text {
      flex: 1;
      text-align: center;
      font-size: 1.2rem;
      font-weight: bold;
      color: white;
      letter-spacing: 1px;
    }

    .logo-mss {
      height: 70px;
      width: auto;
      transition: opacity 0.3s ease, transform 0.3s ease;
    }

    .sidebar-collapse .logo-mss {
      height: 70px;
      width: auto;
    }

    .sidebar-collapse .nav-text {
      display: none !important;
    }

    @media (max-width: 991.98px) { /* Tablet */
  .nav-header-text {
    font-size: 1rem;
    padding: 0 10px;
    text-align: center;
  }
}

@media (max-width: 767.98px) { /* HP */
  .nav-header-text {
    font-size: 0.8rem;
    padding: 0 10px;
    text-align: center;
    line-height: 1.2;
    margin-left: 40px; /* Biar tidak tertutup toggle di kiri */
    margin-right: 40px; /* Biar tidak tertutup fullscreen di kanan */
    white-space: normal;
    overflow: hidden;
    text-overflow: ellipsis;
  }
}
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button">
          <i class="fas fa-bars text-white"></i>
        </a>
      </li>
    </ul>
    <div class="nav-header-text">
      Sistem Informasi Geografis Sebaran Wilayah Pasien TBC Berisiko Tinggi di Kota Palembang
    </div>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt text-white"></i>
        </a>
      </li>
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link d-flex align-items-center justify-content-center">
      <img src="{{ asset('img/logo MSS.png') }}" alt="Logo MSS" class="logo-mss">
    </a>

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
        <li class="nav-item">
          <a href="{{ route('admin.pemetaan') }}" class="nav-link {{ request()->routeIs('admin.pemetaan') ? 'active' : '' }}">
            <i class="nav-icon fas fa-map-marked-alt"></i>
            <span class="nav-text">Pemetaan</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ route('admin.datatb') }}" class="nav-link {{ request()->routeIs('admin.datatb') ? 'active' : '' }}">
            <i class="nav-icon fas fa-user-injured"></i> {{-- Ikon untuk data pasien --}}
            <span class="nav-text">Data Pasien TBC</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ route('admin.index') }}" class="nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
            <i class="nav-icon fas fa-user-cog"></i>
            <span class="nav-text">Data Admin</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link" data-toggle="modal" data-target="#modal-logout">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <span class="nav-text">Logout</span>
          </a>
        </li>
      </ul>
    </nav>
  </aside>

  <!-- Content Wrapper -->
  @yield('content')
   @yield('scripts')

  <!-- Footer -->
  <footer class="main-footer">
    <strong>&copy; 2025 <a href="#">Daffa JP</a>.</strong>
  </footer>

  <aside class="control-sidebar control-sidebar-dark"></aside>
</div>

<!-- Logout Modal -->
<div class="modal fade" id="modal-logout" tabindex="-1" role="dialog" aria-labelledby="modalLogoutLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLogoutLabel">Konfirmasi Logout</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Apakah kamu yakin ingin keluar dari sistem?
      </div>
      <div class="modal-footer">
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Ya, Logout</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="{{ asset('lte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('lte/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<script>$.widget.bridge('uibutton', $.ui.button)</script>
<script src="{{ asset('lte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('lte/plugins/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('lte/plugins/sparklines/sparkline.js') }}"></script>
<script src="{{ asset('lte/plugins/jqvmap/jquery.vmap.min.js') }}"></script>
<script src="{{ asset('lte/plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
<script src="{{ asset('lte/plugins/jquery-knob/jquery.knob.min.js') }}"></script>
<script src="{{ asset('lte/plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('lte/plugins/daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('lte/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{ asset('lte/plugins/summernote/summernote-bs4.min.js') }}"></script>
<script src="{{ asset('lte/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<script src="{{ asset('lte/dist/js/adminlte.js') }}"></script>
@stack('scripts')

<script>
  document.addEventListener('DOMContentLoaded', () => {
    if (localStorage.getItem('isFullscreen') === 'true') {
      const el = document.documentElement;
      if (!document.fullscreenElement) {
        el.requestFullscreen().catch(err => console.log(err));
      }
    }

    document.querySelector('[data-widget="fullscreen"]').addEventListener('click', function (e) {
      e.preventDefault();
      if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen().then(() => {
          localStorage.setItem('isFullscreen', 'true');
        });
      } else {
        document.exitFullscreen().then(() => {
          localStorage.setItem('isFullscreen', 'false');
        });
      }
    });

    document.addEventListener('fullscreenchange', () => {
      if (!document.fullscreenElement) {
        localStorage.setItem('isFullscreen', 'false');
      }
    });
  });
</script>
</body>
</html>

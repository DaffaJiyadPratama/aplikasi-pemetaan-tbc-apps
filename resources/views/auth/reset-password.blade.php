<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reset Password | Sistem Pemetaan Pasien TBC</title>

  <!-- Google Fonts -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('lte/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{ asset('lte/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('lte/dist/css/adminlte.min.css') }}">

  <style>
    body.login-page {
      background: linear-gradient(145deg, #203a43, #2c5364);
      background-size: cover;
      height: 100vh;
      font-family: 'Source Sans Pro', sans-serif;
    }

    .login-box {
      transform: perspective(1000px) rotateX(3deg);
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
    }

    .card-outline.card-primary {
      border-top: 4px solid #17a2b8;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 15px;
    }

    .card-header .h1 {
      font-weight: 700;
      color: #203a43;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
    }

    .btn-success {
      background: linear-gradient(145deg, #28a745, #218838);
      border: none;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
      transition: 0.3s ease;
    }

    .btn-success:hover {
      transform: translateY(-2px);
      background: #1e7e34;
    }

    .login-box-msg {
      font-size: 0.9rem;
      color: #666;
    }

    .form-error {
      font-size: 0.85rem;
      color: #e74c3c;
      margin-top: 4px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="{{ route('login') }}" class="h1">Sistem Pemetaan Pasien TBC</a>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Masukkan Email yang Terdaftar</p>

      <form action="{{ route('reset-password-proses') }}" method="post">
        @csrf

        <div class="mb-3">
          <div class="input-group">
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Email" required>
            <div class="input-group-append">
              <div class="input-group-text"><span class="fas fa-envelope"></span></div>
            </div>
          </div>
          @error('email')
            <div class="form-error">{{ $message }}</div>
          @enderror
        </div>

        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-success btn-block">Lanjut ke Reset Password</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="{{ asset('lte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('lte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('lte/dist/js/adminlte.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('success'))
<script>
  Swal.fire({ icon: 'success', title: 'Berhasil', text: "{{ session('success') }}" });
</script>
@endif
@if (session('failed'))
<script>
  Swal.fire({ icon: 'error', title: 'Gagal', text: "{{ session('failed') }}" });
</script>
@endif
</body>
</html>

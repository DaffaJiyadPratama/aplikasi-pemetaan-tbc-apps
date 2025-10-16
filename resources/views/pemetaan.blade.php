@extends('layout.main')

@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-4">
        <div class="col-md-12 text-center">
          <h1 class="display-5 font-weight-bold">📍 Pemetaan Kasus Tuberkulosis Kota Palembang</h1>
          <p class="lead">Klik untuk melihat sebaran kasus TBC secara interaktif berbasis sistem geospasial KDE.</p>
        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="card shadow-lg border-0 rounded-lg">
            <div class="card-body text-center">
              <img src="https://cdn-icons-png.flaticon.com/512/854/854878.png" width="100" class="mb-3" alt="Map Icon">
              <h4 class="card-title">Lihat Peta Interaktif</h4>
              <p class="card-text">Telusuri persebaran kasus TBC di tiap kecamatan dan kelurahan menggunakan heatmap KDE.</p>
              <a href="{{ url('/') }}" class="btn btn-success btn-lg mt-3">
                Buka Peta Sekarang 🚀
              </a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection

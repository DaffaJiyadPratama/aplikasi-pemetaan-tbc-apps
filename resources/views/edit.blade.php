@extends('layout.main')

@section('content')
<div class="content-wrapper">
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 small">Edit Data Staff Admin</h1>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row justify-content-center"> <!-- Centering -->
        <div class="col-md-6"> <!-- Width -->
          <div class="card shadow border-0">
            <div class="card-header text-white small" style="background-color: #203a43;">
              <h3 class="card-title small mb-0">Form Edit Data Staff Admin</h3>
            </div>

            <form action="{{ route('admin.user.update', ['id' => $data->id]) }}" method="post" class="small">
              @csrf
              @method('put')
              <div class="card-body">

                <div class="form-group">
                  <label for="email">Email</label>
                  <input type="email" class="form-control form-control-sm" name="email" value="{{ $data->email }}" placeholder="Masukkan email">
                  @error('email')
                    <small class="text-danger">{{ $message }}</small>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="name">Nama</label>
                  <input type="text" name="name" class="form-control form-control-sm" value="{{ $data->name }}" placeholder="Masukkan nama">
                  @error('name')
                    <small class="text-danger">{{ $message }}</small>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="password">Password</label>
                  <input type="password" name="password" class="form-control form-control-sm" placeholder="Masukkan password (kosongkan jika tidak diubah)">
                  @error('password')
                    <small class="text-danger">{{ $message }}</small>
                  @enderror
                </div>

              </div>

              <div class="card-footer text-right">
                <button type="submit" class="btn btn-success btn-sm shadow">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>
      </div> <!-- End Row -->
    </div>
  </section>
</div>
@endsection

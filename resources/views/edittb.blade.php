@extends('layout.main')

@section('content')
<div class="content-wrapper">
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 small">Edit Data Pasien TBC</h1>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="card shadow border-0">
            <div class="card-header text-white small" style="background-color: #203a43;">
              <h3 class="card-title small mb-0">Form Edit Data Pasien TBC</h3>
            </div>

            <form action="{{ route('admin.TbcData.updatetb', ['No' => $datatb->No]) }}" method="post" class="small">
              @csrf
              @method('put')
              <div class="card-body">

                <div class="form-group">
                  <label>ID Unik</label>
                  <input type="text" name="ID_Unik" value="{{ old('ID_Unik', $datatb->ID_Unik) }}" class="form-control form-control-sm" placeholder="Masukkan ID Unik" required>
                  @error('ID_Unik') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                  <label>Umur</label>
                  <input type="number" name="Umur" value="{{ old('Umur', $datatb->Umur) }}" class="form-control form-control-sm" placeholder="Masukkan Umur" required>
                  @error('Umur') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                  <label>Jenis Kelamin</label>
                  <select name="Jenis_Kelamin" class="form-control form-control-sm" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki" {{ old('Jenis_Kelamin', $datatb->Jenis_Kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('Jenis_Kelamin', $datatb->Jenis_Kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                  </select>
                </div>

                <div class="form-group">
                  <label>Kecamatan</label>
                  <select name="Kecamatan" id="kecamatan" class="form-control form-control-sm" required>
                    <option value="">-- Pilih Kecamatan --</option>
                  </select>
                  <input type="hidden" id="selectedKecamatan" value="{{ old('Kecamatan', $datatb->Kecamatan) }}">
                </div>

                <div class="form-group">
                  <label>Kelurahan</label>
                  <select name="Kelurahan" id="kelurahan" class="form-control form-control-sm" required>
                    <option value="">-- Pilih Kelurahan --</option>
                  </select>
                  <input type="hidden" id="selectedKelurahan" value="{{ old('Kelurahan', $datatb->Kelurahan) }}">
                </div>

                <div class="form-group">
                  <label>Tanggal Diagnosis</label>
                  <input type="date" name="Tgl_Diagnosis" value="{{ old('Tgl_Diagnosis', $datatb->Tgl_Diagnosis) }}" class="form-control form-control-sm" required>
                </div>

              </div>

              <div class="card-footer text-right">
                <button type="submit" class="btn btn-success btn-sm shadow">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection

@section('scripts')
<script>
  let DataKoordinat = {};

  fetch('/js/DataKoordinat.json')
    .then(response => response.json())
    .then(data => {
      DataKoordinat = data;

      const kecSelect = document.getElementById('kecamatan');
      const kelSelect = document.getElementById('kelurahan');
      const selectedKec = document.getElementById('selectedKecamatan').value;
      const selectedKel = document.getElementById('selectedKelurahan').value;

      for (let kec in DataKoordinat) {
        const opt = document.createElement('option');
        opt.value = kec;
        opt.text = kec;
        if (kec === selectedKec) opt.selected = true;
        kecSelect.appendChild(opt);
      }

      if (selectedKec && DataKoordinat[selectedKec]) {
        kelSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
        for (let kel in DataKoordinat[selectedKec]) {
          const opt = document.createElement('option');
          opt.value = kel;
          opt.text = kel;
          if (kel === selectedKel) opt.selected = true;
          kelSelect.appendChild(opt);
        }
      }

      kecSelect.addEventListener('change', function () {
        const kelurahanList = DataKoordinat[this.value];
        kelSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
        for (let kel in kelurahanList) {
          const opt = document.createElement('option');
          opt.value = kel;
          opt.text = kel;
          kelSelect.appendChild(opt);
        }
      });
    });
</script>
@endsection

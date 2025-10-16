@extends('layout.main')

@section('content')
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 small">Tambah Data Pasien TBC</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow border-0">
                        <div class="card-header text-white small" style="background-color: #203a43;">
                            <h3 class="card-title small mb-0">Form Tambah Data Pasien TBC</h3>
                        </div>

                        <form action="{{ route('admin.TbcData.storetb') }}" method="post" class="small">
                            @csrf
                            <div class="card-body">

                                <div class="form-group">
                                    <label>ID Unik</label>
                                    <input type="text" name="ID_Unik" value="{{ old('ID_Unik') }}" class="form-control form-control-sm" placeholder="Masukkan ID Unik">
                                    @error('ID_Unik') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Umur</label>
                                    <input type="number" name="Umur" value="{{ old('Umur') }}" class="form-control form-control-sm" placeholder="Masukkan Umur">
                                    @error('Umur') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Jenis Kelamin</label>
                                    <select name="Jenis_Kelamin" class="form-control form-control-sm">
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="Laki-laki" {{ old('Jenis_Kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="Perempuan" {{ old('Jenis_Kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('Jenis_Kelamin') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Kecamatan</label>
                                    <select name="Kecamatan" id="kecamatan" class="form-control form-control-sm">
                                        <option value="">-- Pilih Kecamatan --</option>
                                    </select>
                                    @error('Kecamatan') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Kelurahan</label>
                                    <select name="Kelurahan" id="kelurahan" class="form-control form-control-sm">
                                        <option value="">-- Pilih Kelurahan --</option>
                                    </select>
                                    @error('Kelurahan') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Tanggal Diagnosis</label>
                                    <input type="date" name="Tgl_Diagnosis" value="{{ old('Tgl_Diagnosis') }}" class="form-control form-control-sm">
                                    @error('Tgl_Diagnosis') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                            </div>

                            <div class="card-footer text-right">
                                <button type="submit" class="btn btn-success btn-sm shadow">Simpan Data</button>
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

    // Muat data koordinat
    fetch('/js/DataKoordinat.json')
        .then(response => response.json())
        .then(data => {
            DataKoordinat = data;

            const kecSelect = document.getElementById('kecamatan');
            const kelSelect = document.getElementById('kelurahan');

            // Isi dropdown kecamatan
            for (const kec in data) {
                const option = document.createElement('option');
                option.value = kec;
                option.textContent = kec;
                kecSelect.appendChild(option);
            }

            // Tetapkan nilai lama (jika ada)
            const oldKec = "{{ old('Kecamatan') }}";
            const oldKel = "{{ old('Kelurahan') }}";
            if (oldKec) {
                kecSelect.value = oldKec;
                populateKelurahan(oldKec, oldKel);
            }

            // Event saat kecamatan berubah
            kecSelect.addEventListener('change', function() {
                populateKelurahan(this.value);
            });

            function populateKelurahan(kecamatan, selectedKel = '') {
                kelSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';
                const kelList = DataKoordinat[kecamatan];
                if (!kelList) return;
                for (const kel in kelList) {
                    const option = document.createElement('option');
                    option.value = kel;
                    option.textContent = kel;
                    if (kel === selectedKel) option.selected = true;
                    kelSelect.appendChild(option);
                }
            }
        })
        .catch(err => {
            console.error("Gagal memuat DataKoordinat.json:", err);
        });
</script>
@endsection

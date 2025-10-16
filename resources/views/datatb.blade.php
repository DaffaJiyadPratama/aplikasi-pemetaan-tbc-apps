@extends('layout.main')

@section('content')

<style>
/* Umumkan scroll horizontal saat layar kecil */
@media (max-width: 768px) {
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    table.table {
        font-size: 11px;
        min-width: 1000px; /* Biar tidak terlalu rapat */
    }

    .card-header h3 {
        font-size: 14px;
    }

    .btn, .form-control, select {
        font-size: 11px !important;
        padding: 4px 6px;
    }

    .form-inline {
        flex-direction: column;
        align-items: flex-start;
    }

    .form-inline .input-group,
    .form-inline select {
        width: 100% !important;
        margin-bottom: 6px;
    }

    .sticky-pagination {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .pagination {
        flex-wrap: wrap;
        justify-content: center;
        font-size: 11px;
    }

    .btn-sm {
        padding: 2px 6px;
    }

    .card-title {
        font-size: 14px;
    }

    th a, th {
        font-size: 11px;
    }

    td {
        font-size: 11px;
        white-space: nowrap;
    }
}

/* Tambahan untuk HP ekstra kecil */
@media (max-width: 480px) {
    .table-responsive {
        max-height: 220px;
    }

    .card-title {
        font-size: 12px;
    }

    table.table {
        font-size: 10px;
        min-width: 900px;
    }

    .form-inline {
        gap: 4px;
    }
}
</style>

<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-gradient small">Data Pasien TBC</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <a href="{{ route('admin.TbcData.createtb') }}" class="btn btn-success mb-3 shadow btn-sm">Tambah Data</a>

                    <form method="GET" action="{{ route('admin.datatb') }}" class="form-inline mb-3">
                        <div class="input-group input-group-sm mr-2">
                            <input type="text" name="search" class="form-control" placeholder="Cari data..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>

                        <select name="limit" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                            <option value="5" {{ request('limit') == 5 ? 'selected' : '' }}>5</option>
                            <option value="10" {{ request('limit') == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('limit') == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('limit') == 50 ? 'selected' : '' }}>50</option>
                        </select>
                    </form>

                    <div class="card-header" style="background-color: #203a43; color: white; top: 0; z-index: 1020;" class="rounded-top small position-sticky">
                        <h3 class="card-title">Data Pasien Ternotifikasi TBC di Kota Palembang</h3>
                    </div>
                    <div class="card shadow-lg border-0 rounded-xl">
                        <div class="card-body table-responsive p-0 rounded-bottom" style="max-height: 260px; overflow-y: auto;">
                            @php
                            $sortFieldValue = request('sort', 'No');
                            $sortDirectionValue = request('order', 'asc');
                            $sortIcon = function($field) use ($sortFieldValue, $sortDirectionValue) {
                            if ($sortFieldValue === $field) {
                            return $sortDirectionValue === 'asc' ? '↑' : '↓';
                            }
                            return '↕';
                            };
                            @endphp

                            <table class="table table-hover text-nowrap shadow-sm small">
                                <thead class="bg-light text-primary position-sticky" style="top: 0px;  z-index: 1010;">
                                    <tr>
                                        <th>No</th>
                                        <th>
                                            <a href="{{ route('admin.datatb', array_merge(request()->query(), ['sort' => 'ID_Unik', 'order' => ($sortFieldValue === 'ID_Unik' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}" class="btn btn-link p-0 text-primary">ID Unik {!! $sortIcon('ID_Unik') !!}</a>
                                        </th>
                                        <th>
                                            <a href="{{ route('admin.datatb', array_merge(request()->query(), ['sort' => 'Umur', 'order' => ($sortFieldValue === 'Umur' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}" class="btn btn-link p-0 text-primary">Umur {!! $sortIcon('Umur') !!}</a>
                                        </th>
                                        <th>
                                            <a href="{{ route('admin.datatb', array_merge(request()->query(), ['sort' => 'Jenis_Kelamin', 'order' => ($sortFieldValue === 'Jenis_Kelamin' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}" class="btn btn-link p-0 text-primary">Jenis Kelamin {!! $sortIcon('Jenis_Kelamin') !!}</a>
                                        </th>
                                        <th>
                                            <a href="{{ route('admin.datatb', array_merge(request()->query(), ['sort' => 'Kecamatan', 'order' => ($sortFieldValue === 'Kecamatan' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}" class="btn btn-link p-0 text-primary">Kecamatan {!! $sortIcon('Kecamatan') !!}</a>
                                        </th>
                                        <th>
                                            <a href="{{ route('admin.datatb', array_merge(request()->query(), ['sort' => 'Kelurahan', 'order' => ($sortFieldValue === 'Kelurahan' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}" class="btn btn-link p-0 text-primary">Kelurahan {!! $sortIcon('Kelurahan') !!}</a>
                                        </th>
                                        <th>
                                            <a href="{{ route('admin.datatb', array_merge(request()->query(), ['sort' => 'Tgl_Diagnosis', 'order' => ($sortFieldValue === 'Tgl_Diagnosis' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}" class="btn btn-link p-0 text-primary">Tgl Diagnosis {!! $sortIcon('Tgl_Diagnosis') !!}</a>
                                        </th>
                                        <th>
                                            <a href="{{ route('admin.datatb', array_merge(request()->query(), ['sort' => 'Latitude', 'order' => ($sortFieldValue === 'Latitude' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}" class="btn btn-link p-0 text-primary">Latitude {!! $sortIcon('Latitude') !!}</a>
                                        </th>
                                        <th>
                                            <a href="{{ route('admin.datatb', array_merge(request()->query(), ['sort' => 'Longitude', 'order' => ($sortFieldValue === 'Longitude' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}" class="btn btn-link p-0 text-primary">Longitude {!! $sortIcon('Longitude') !!}</a>
                                        </th>
                                        <th>
                                            <a href="{{ route('admin.datatb', array_merge(request()->query(), ['sort' => 'Jittered_Latitude', 'order' => ($sortFieldValue === 'Jittered_Latitude' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}" class="btn btn-link p-0 text-primary">Jitter Latitude {!! $sortIcon('Jittered_Latitude') !!}</a>
                                        </th>
                                        <th>
                                            <a href="{{ route('admin.datatb', array_merge(request()->query(), ['sort' => 'Jittered_Longitude', 'order' => ($sortFieldValue === 'Jittered_Longitude' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}" class="btn btn-link p-0 text-primary">Jitter Longitude {!! $sortIcon('Jittered_Longitude') !!}</a>
                                        </th>
                                        <th>
                                            <a href="{{ route('admin.datatb', array_merge(request()->query(), ['sort' => 'KDE', 'order' => ($sortFieldValue === 'KDE' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}" class="btn btn-link p-0 text-primary">Hasil KDE {!! $sortIcon('KDE') !!}</a>
                                        </th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="dataTable">
                                    @foreach ($datatb as $tb)
                                    <tr>
                                        <td>{{ ($datatb->currentPage() - 1) * $datatb->perPage() + $loop->iteration }}</td>
                                        <td>{{ $tb->ID_Unik }}</td>
                                        <td>{{ $tb->Umur }}</td>
                                        <td>{{ $tb->Jenis_Kelamin }}</td>
                                        <td>{{ $tb->Kecamatan }}</td>
                                        <td>{{ $tb->Kelurahan }}</td>
                                        <td>{{ $tb->Tgl_Diagnosis }}</td>
                                        <td>{{ $tb->Latitude }}</td>
                                        <td>{{ $tb->Longitude }}</td>
                                        <td>{{ $tb->Jittered_Latitude }}</td>
                                        <td>{{ $tb->Jittered_Longitude }}</td>
                                        <td>{{ $tb->KDE }}</td>
                                        <td>
                                            <a href="{{ route('admin.TbcData.edittb', ['No' => $tb->No]) }}" class="btn btn-sm btn-outline-primary shadow"><i class="fas fa-pen"></i></a>
                                            <a data-toggle="modal" data-target="#modal-hapus{{ $tb->No }}" class="btn btn-sm btn-outline-danger shadow"><i class="fas fa-trash-alt"></i></a>
                                        </td>
                                    </tr>

                                    <!-- Modal Hapus -->
                                    <div class="modal fade" id="modal-hapus{{ $tb->No }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Konfirmasi Hapus Data</h4>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Apakah kamu yakin untuk menghapus data? <b>{{ $tb->ID_Unik }}</b></p>
                                                </div>
                                                <div class="modal-footer justify-content-between">
                                                    <form action="{{ route('admin.TbcData.deletetb', ['No' => $tb->No]) }}" method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-danger">Ya, hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end mt-3 mr-3 sticky-pagination small position-sticky bg-white" style="bottom: 0; z-index: 1020;">
                            {{ $datatb->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>
@endsection

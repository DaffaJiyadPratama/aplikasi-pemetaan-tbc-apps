@extends('layout.main')

@section('content')
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-gradient small">Hasil Implementasi Metode</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <form method="GET" action="{{ route('admin.metode') }}" class="form-inline mb-3">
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
                        <h3 class="card-title">Hasil Implementasi Pemetaan Dengan Metode KDE</h3>
                    </div>

                    <div class="card shadow-lg border-0 rounded-xl">
                        <div class="card-body table-responsive p-0 rounded-bottom" style="max-height: 260px; overflow-y: auto;">
                            @php
                            $sortFieldValue = request('sort', 'Tgl_Diagnosis');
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
                                        <th><a href="{{ route('admin.metode', array_merge(request()->query(), ['sort' => 'ID_Unik', 'order' => ($sortFieldValue === 'ID_Unik' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}">ID Unik {!! $sortIcon('ID_Unik') !!}</a></th>
                                        <th><a href="{{ route('admin.metode', array_merge(request()->query(), ['sort' => 'Umur', 'order' => ($sortFieldValue === 'Umur' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}">Umur {!! $sortIcon('Umur') !!}</a></th>
                                        <th><a href="{{ route('admin.metode', array_merge(request()->query(), ['sort' => 'Jenis_Kelamin', 'order' => ($sortFieldValue === 'Jenis_Kelamin' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}">Jenis Kelamin {!! $sortIcon('Jenis_Kelamin') !!}</a></th>
                                        <th><a href="{{ route('admin.metode', array_merge(request()->query(), ['sort' => 'Kecamatan', 'order' => ($sortFieldValue === 'Kecamatan' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}">Kecamatan {!! $sortIcon('Kecamatan') !!}</a></th>
                                        <th><a href="{{ route('admin.metode', array_merge(request()->query(), ['sort' => 'Kelurahan', 'order' => ($sortFieldValue === 'Kelurahan' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}">Kelurahan {!! $sortIcon('Kelurahan') !!}</a></th>
                                        <th><a href="{{ route('admin.metode', array_merge(request()->query(), ['sort' => 'Tgl_Diagnosis', 'order' => ($sortFieldValue === 'Tgl_Diagnosis' && $sortDirectionValue === 'asc') ? 'desc' : 'asc'])) }}">Tgl Diagnosis {!! $sortIcon('Tgl_Diagnosis') !!}</a></th>
                                        <th>Latitude</th>
                                        <th>Longitude</th>
                                        <th class="text-info">Jittered Lat</th>
                                        <th class="text-info">Jittered Lng</th>
                                        <th class="text-danger">KDE</th>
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
                                        <td>{{ number_format($tb->Latitude ?? 0, 6) }}</td>
                                        <td>{{ number_format($tb->Longitude ?? 0, 6) }}</td>
                                        <td class="jitter-lat">{{ number_format($tb->JitteredLat ?? 0, 6) }}</td>
                                        <td class="jitter-lng">{{ number_format($tb->JitteredLng ?? 0, 6) }}</td>
                                        <td class="kde-value text-danger font-weight-bold">{{ $tb->KDE ?? '0.000' }}</td>

                                    </tr>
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

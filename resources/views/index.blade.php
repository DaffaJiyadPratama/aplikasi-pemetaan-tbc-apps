@extends('layout.main')

@section('content')
<div class="content-wrapper" style="padding-top: 1rem;">
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 small text-dark">Data Staff Admin</h1>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            <div class="card-body table-responsive p-0 rounded-bottom" style="max-height: 300px; overflow-y: auto; background-color: #e9f7ef;">
              @php
                $currentSort = request('sort');
                $currentOrder = request('order') ?? 'asc';
                $sortIcon = function ($column, $currentSort, $currentOrder) {
                  if ($column === $currentSort) {
                      return $currentOrder === 'asc' ? '↑' : '↓';
                  }
                  return '↕';
                };
              @endphp

              <table class="table table-hover text-nowrap small mb-0">
                <thead class="position-sticky" style="top: 0; background-color: #203a43; color: white; z-index: 1010;">
                  <tr>
                    <th>No</th>
                    <th>
                      <a href="{{ route('admin.index', array_merge(request()->all(), [
                        'sort' => 'name',
                        'order' => $currentSort === 'name' && $currentOrder === 'asc' ? 'desc' : 'asc'
                      ])) }}" class="text-white">
                        Nama Lengkap {!! $sortIcon('name', $currentSort, $currentOrder) !!}
                      </a>
                    </th>
                    <th>
                      <a href="{{ route('admin.index', array_merge(request()->all(), [
                        'sort' => 'email',
                        'order' => $currentSort === 'email' && $currentOrder === 'asc' ? 'desc' : 'asc'
                      ])) }}" class="text-white">
                        Email {!! $sortIcon('email', $currentSort, $currentOrder) !!}
                      </a>
                    </th>
                    <th class="text-white">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($data as $d)
                  <tr>
                    <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
                    <td>{{ $d->name }}</td>
                    <td>{{ $d->email }}</td>
                    <td>
                      <a href="{{ route('admin.user.edit',['id' => $d->id]) }}" class="btn btn-sm btn-outline-info shadow"><i class="fas fa-pen"></i></a>
                      <a data-toggle="modal" data-target="#modal-hapus{{ $d->id }}" class="btn btn-sm btn-outline-danger shadow"><i class="fas fa-trash-alt"></i></a>
                    </td>
                  </tr>

                  <div class="modal fade" id="modal-hapus{{ $d->id }}">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h4 class="modal-title">Konfirmasi Hapus Data</h4>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">
                          <p>Apakah kamu yakin untuk menghapus data? <b>{{ $d->name }}</b></p>
                        </div>
                        <div class="modal-footer justify-content-between">
                          <form action="{{ route('admin.user.delete', ['id' => $d->id]) }}" method="post">
                            @csrf
                            @method('delete')
                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-sm btn-danger">Ya, hapus</button>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                  @endforeach
                </tbody>
              </table>

              <div class="d-flex justify-content-end mt-3 mr-3 position-sticky bg-white" style="bottom: 0; z-index: 1020;">
                {{ $data->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-4') }}
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
</div>
@endsection

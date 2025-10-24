@extends('admin.layouts.main')

@section('content')
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-7 align-self-center">
      <h3 class="page-title text-truncate text-dark font-weight-medium mb-1">Tahapan Lamaran</h3>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb m-0 p-0">
            <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Stages</li>
          </ol>
        </nav>
      </div>
    </div>
    <div class="col-5 text-end">
      <a href="{{ route('lamaran.tahapan.create') }}" class="btn btn-primary btn-sm">
        <i class="fa fa-plus-circle"></i> Tambah
      </a>
    </div>
  </div>
</div>

<div class="container-fluid">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">

          {{-- <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
              <div class="input-group input-group-sm">
                <input type="text" name="q" class="form-control" placeholder="Cari nama tahapan…" value="{{ request('q') }}">
                <button class="btn btn-primary">Cari</button>
                @if(request('q'))
                  <a href="{{ route('stages.index') }}" class="btn btn-light">Reset</a>
                @endif
              </div>
            </div>
          </form> --}}

          <div class="table-responsive">
            <table class="table border table-hover table-bordered text-nowrap">
              <thead>
                <tr>
                  <th style="width:70px">No</th>
                  <th>Nama Tahapan</th>
                  <th>Default</th>
                  <th style="width:140px">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($data as $dt)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $dt->nama }}</td>
                  <td>
                    @if($dt->is_default)
                      <span class="badge bg-success-subtle text-success">Default</span>
                    @else
                      <span class="text-muted">—</span>
                    @endif
                  </td>
                  <td>
                    <div class="d-flex gap-1">
                      <a href="{{ route('lamaran.tahapan.edit', $dt) }}" class="btn btn-sm" title="Ubah">
                        <i class="fa fa-edit text-primary"></i>
                      </a>

                        <a href="{{ route('lamaran.tahapan.destroy', $dt) }}" data-confirm-delete="true" class="btn btn-sm" title="Hapus">
                          <i class="fa fa-trash-alt text-danger"></i>
                        </a>
                    </div>
                  </td>
                </tr>
                @empty
                  <tr>
                    <td colspan="4" class="text-center text-muted">Belum ada tahapan</td>
                  </tr>
                @endforelse
              </tbody>
              <tfoot>
                <tr>
                  <th>No</th>
                  <th>Nama Tahapan</th>
                  <th>Default</th>
                  <th>Aksi</th>
                </tr>
              </tfoot>
            </table>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
@endsection

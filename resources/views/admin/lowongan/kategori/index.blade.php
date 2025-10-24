@extends('admin.layouts.main')

@section('content')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-7 align-self-center">
            <h3 class="page-title text-truncate text-dark font-weight-medium mb-1">Daftar Kategori Lowongan</h3>
            <div class="d-flex align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb m-0 p-0">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Daftar Kategori Lowongan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row d-flex justify-content-between mb-3">
                        <div class="col-lg-2 col-md-6 col-sm-12">
                            <form method="GET" action="">
                                <select class="form-select mr-sm-2 form-select-sm w-100" name="form_view" onchange="this.form.submit()">
                                    <option value="" {{ request('form_view') == '' ? 'selected' : '' }}>Semua</option>
                                </select>
                            </form>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 text-end">
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <a href="{{ route('lowongan.kategori.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus-circle"></i> Tambah
                                </a>
                                {{-- <a href="" class="btn btn-primary btn-sm">
                                    <i class="fa fa-upload"></i> Import
                                </a>
                                <a href="" class="btn btn-primary btn-sm">
                                    <i class="fa fa-download"></i> Download
                                </a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="zero_config" class="table border table-hover table-bordered text-nowrap">
                            <thead>
                                <tr>
                                    <th style="width:60px">No</th>
                                    <th>Nama</th>
                                    <th>Slug</th>
                                    <th style="width:120px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $dt)
                                <tr>
                                    <td>{{ ($data->currentPage()-1)*$data->perPage() + $loop->iteration }}</td>
                                    <td>{{ $dt->nama }}</td>
                                    <td><small class="text-muted">{{ $dt->slug }}</small></td>
                                    <td>
                                    <div class="btn-group">
                                        <a href="{{ route('lowongan.kategori.edit', $dt) }}" class="btn btn-sm">
                                        <i class="fa fa-edit text-primary"></i>
                                        </a>
                                        <a href="{{ route('lowongan.kategori.destroy', $dt) }}" data-confirm-delete="true" class="btn btn-sm">
                                            <i class="fa fa-trash-alt text-danger"></i>
                                        </a>
                                    </div>
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th style="width:60px">No</th>
                                    <th>Nama</th>
                                    <th>Slug</th>
                                    <th style="width:120px">Aksi</th>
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

@push('scripts')


@endpush
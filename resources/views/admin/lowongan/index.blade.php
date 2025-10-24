@extends('admin.layouts.main')

@section('content')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-7 align-self-center">
            <h3 class="page-title text-truncate text-dark font-weight-medium mb-1">Daftar Lowongan</h3>
            <div class="d-flex align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb m-0 p-0">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Daftar Lowongan</li>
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
                                <a href="{{ route('lowongan.create') }}" class="btn btn-primary btn-sm">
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
                                    <th style="width:50px">No</th>
                                    <th>Perusahaan</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Gaji</th>
                                    <th>Tipe</th>
                                    <th>Status</th>
                                    <th>Kadaluarsa</th>
                                    <th style="width:120px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data as $dt)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $dt->company?->nama ?? '—' }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $dt->title }}</div>
                                        <small class="text-muted">/{{ $dt->slug }}</small>
                                    </td>
                                    <td>{{ $dt->category?->nama ?? '—' }}</td>
                                    <td>
                                    @if($dt->tampilkan_gaji && ($dt->min_gaji || $dt->max_gaji))
                                        {{ $dt->min_gaji ? number_format($dt->min_gaji) : '—' }}
                                        –
                                        {{ $dt->max_gaji ? number_format($dt->max_gaji) : '—' }}
                                        <small class="text-muted">({{ str_replace('_',' ',$dt->periode_gaji) }})</small>
                                    @else
                                        <span class="text-muted">Disembunyikan</span>
                                    @endif
                                    </td>
                                    <td>{{ Str::headline(str_replace('_',' ',$dt->tipe)) }}</td>
                                    <td>
                                        @php $badge = ['draft'=>'secondary','published'=>'success','closed'=>'dark'][$dt->status] ?? 'secondary'; @endphp
                                        <span class="badge bg-{{ $badge }}">{{ ucfirst($dt->status) }}</span>
                                    </td>
                                    <td>{{ $dt->expired_at ? $dt->expired_at->format('d M Y') : '—' }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('lowongan.edit', $dt) }}" class="btn btn-sm">
                                            <i class="fa fa-edit text-primary"></i>
                                            </a>
                                            <a href="{{ route('lowongan.destroy', $dt) }}" data-confirm-delete="true" class="btn btn-sm">
                                                <i class="fa fa-trash-alt text-danger"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="9" class="text-center text-muted">Belum ada data.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>No</th>
                                    <th>Perusahaan</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Gaji</th>
                                    <th>Tipe</th>
                                    <th>Status</th>
                                    <th>Kadaluarsa</th>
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

@push('scripts')


@endpush
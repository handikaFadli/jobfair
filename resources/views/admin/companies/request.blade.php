@extends('admin.layouts.main')

@section('content')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-7 align-self-center">
            <h3 class="page-title text-truncate text-dark font-weight-medium mb-1">Request Perusahaan</h3>
            <div class="d-flex align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb m-0 p-0">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Request Perusahaan</li>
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
                            {{-- <form method="GET" action="">
                                <select class="form-select mr-sm-2 form-select-sm w-100" name="form_view" onchange="this.form.submit()">
                                    <option value="" {{ request('form_view') == '' ? 'selected' : '' }}>Semua</option>
                                    <option value="referral_mitra" {{ request('form_view') == 'referral_mitra' ? 'selected' : '' }}>Mitra</option>
                                    <option value="referral_non_mitra" {{ request('form_view') == 'referral_non_mitra' ? 'selected' : '' }}>Non Mitra</option>
                                    <option value="reaktivasi_referral" {{ request('form_view') == 'reaktivasi_referral' ? 'selected' : '' }}>Reaktivasi</option>
                                </select>
                            </form> --}}
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 text-end">
                            <div class="btn-group" role="group" aria-label="Basic example">
                                {{-- <a href="{{ route('perusahaan.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus-circle"></i> Tambah
                                </a> --}}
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
                                    <th>No</th>
                                    <th>Logo</th>
                                    <th>Nama</th>
                                    <th>Telepon</th>
                                    <th>Website</th>
                                    <th>Alamat</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $dt)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                        @if($dt->logo_url)
                                            <img src="{{ $dt->logo_url }}" alt="{{ $dt->nama }}" style="height:40px;object-fit:contain;">
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                        </td>
                                        <td>{{ $dt->nama }}</td>
                                        <td>{{ $dt->nomor_telepon }}</td>
                                        <td>{{ $dt->website }}</td>
                                        <td>{{ $dt->alamat }}</td>
                                        <td>{{ $dt->is_verified ? 'Terverifikasi' : 'Belum Terverifikasi' }}</td>
                                        <td>
                                            <div class="btn-group" role="group" aria-label="Basic example">
                                                <a href="{{ route('perusahaan.edit', $dt) }}" class="btn">
                                                    <i class="fa fa-edit text-primary"></i>
                                                </a>
                                                <a href="{{ route('perusahaan.destroy', $dt) }}" data-confirm-delete="true" class="btn">
                                                    <i class="fa fa-trash-alt text-danger"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>No</th>
                                    <th>Logo</th>
                                    <th>Nama</th>
                                    <th>Telepon</th>
                                    <th>Website</th>
                                    <th>Alamat</th>
                                    <th>Status</th>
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
@extends('admin.layouts.main')

@section('content')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-7 align-self-center">
            <h3 class="page-title text-truncate text-dark font-weight-medium mb-1">Daftar Lamaran</h3>
            <div class="d-flex align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb m-0 p-0">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Daftar Lamaran</li>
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
                    <form method="GET" class="row g-2 mb-3">
											<div class="col-md-3">
												<select class="form-select form-select-sm" name="job" onchange="this.form.submit()">
													<option value="">Semua Job</option>
													@foreach($jobs as $j)
														<option value="{{ $j->id }}" {{ request('job')==$j->id ? 'selected' : '' }}>
															{{ $j->title }}
														</option>
													@endforeach
												</select>
											</div>
											<div class="col-md-3">
												<select class="form-select form-select-sm" name="stage" onchange="this.form.submit()">
													<option value="">Semua Stage</option>
													@foreach($stages as $s)
														<option value="{{ $s->id }}" {{ request('stage')==$s->id ? 'selected' : '' }}>
															{{ $s->nama }}
														</option>
													@endforeach
												</select>
											</div>
										</form>
                    <div class="table-responsive">
                        <table id="zero_config" class="table border table-hover table-bordered text-nowrap">
                            <thead>
                                <tr>
																	<th style="width:60px">No</th>
																	<th>Kandidat</th>
																	<th>Email</th>
																	<th>Lowongan</th>
																	<th>Perusahaan</th>
																	<th>Tahap</th>
																	<th>Diajukan</th>
																	<th>CV</th>
																	<th style="width:120px">Aksi</th>
																</tr>
                            </thead>
                            <tbody>
                                @forelse($data as $dt)
																@php
																	$cvCandidate = optional(optional($dt->candidateUser)->candidate)->cv;
																	$cvApp = $dt->cv;
																	$cvPath = $cvApp ?: $cvCandidate; // pakai yang ada
																@endphp
																<tr>
																	<td>{{ $loop->iteration }}</td>
																	<td>{{ optional($dt->candidateUser)->nama ?? '-' }}</td>
																	<td><small class="text-muted">{{ optional($dt->candidateUser)->email ?? '-' }}</small></td>
																	<td>{{ optional($dt->job)->title ?? '-' }}</td>
																	<td>{{ optional(optional($dt->job)->company)->nama ?? '-' }}</td>
																	<td>
																		<span class="badge bg-success-subtle text-success">
																			{{ optional($dt->stage)->nama ?? '—' }}
																		</span>
																	</td>
																	<td>
																		<small class="text-muted">{{ \Carbon\Carbon::parse($dt->submitted_at)->format('d M Y H:i') }}</small>
																	</td>
																	<td>
																		@if($cvPath)
																			<a href="{{ Storage::url($cvPath) }}" target="_blank" class="btn btn-link btn-sm p-0">Lihat</a>
																		@else
																			<span class="text-muted">—</span>
																		@endif
																	</td>
																	<td>
																		<div class="btn-group">
																			{{-- <a href="{{ route('lamaran.show', $dt) }}" class="btn btn-sm" title="Detail">
																				<i class="fa fa-eye text-info"></i>
																			</a> --}}
																			<a href="{{ route('lamaran.edit', $dt) }}" class="btn btn-sm" title="Ubah">
																				<i class="fa fa-edit text-primary"></i>
																			</a>
																			<a href="{{ route('lamaran.destroy', $dt) }}" data-confirm-delete="true" class="btn btn-sm" title="Hapus">
																				<i class="fa fa-trash-alt text-danger"></i>
																			</a>
																		</div>
																	</td>
																</tr>
															@empty
																<tr>
																	<td colspan="8" class="text-center text-muted">Belum ada lamaran</td>
																</tr>
															@endforelse
                            </tbody>
                            <tfoot>
                                <tr>
																	<th>No</th>
																	<th>Kandidat</th>
																	<th>Email</th>
																	<th>Lowongan</th>
																	<th>Perusahaan</th>
																	<th>Tahap</th>
																	<th>Diajukan</th>
																	<th>CV</th>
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
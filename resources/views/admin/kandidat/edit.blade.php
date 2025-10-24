{{-- resources/views/kandidat/edit.blade.php --}}
@extends('admin.layouts.main')

@section('content')
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-7 align-self-center">
      <h3 class="page-title text-truncate text-dark font-weight-medium mb-1">Edit Kandidat</h3>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb m-0 p-0">
            <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kandidat.index') }}">kandidat</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="container-fluid">
  <div class="row">
    <div class="col-12">
      <form action="{{ route('kandidat.update', $kandidat) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="card">
          <div class="card-header py-2"><strong class="text-primary">Data Kandidat</strong></div>
          <div class="card-body">

            <div class="mb-3">
              <label class="form-label">User (tidak bisa diubah)</label>
              <input type="text" class="form-control" value="{{ optional($kandidat->user)->nama }} — {{ optional($kandidat->user)->email }}" readonly>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $kandidat->nama) }}" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">No Telepon</label>
                <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon', $kandidat->no_telepon) }}">
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $kandidat->tempat_lahir) }}">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', optional($kandidat->tanggal_lahir)->format('Y-m-d')) }}">
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <input type="text" name="status" class="form-control" value="{{ old('status', $kandidat->status) }}">
              </div>

              <div class="col-12 mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $kandidat->alamat) }}</textarea>
              </div>

              <div class="col-12 mb-3">
                <label class="form-label">CV (opsional: ganti)</label>
                <input type="file" name="cv" class="form-control @error('cv') is-invalid @enderror" accept=".pdf,.doc,.docx">
                @error('cv') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted d-block mt-1">
                  @if($kandidat->cv)
                    CV saat ini: <a href="{{ Storage::url($kandidat->cv) }}" target="_blank">Lihat</a>
                  @else
                    Belum ada CV.
                  @endif
                </small>
              </div>
            </div>

            <div class="d-flex gap-2">
              <a href="{{ route('kandidat.index') }}" class="btn btn-light">Batal</a>
              <button type="submit" class="btn btn-primary">Update</button>
            </div>

          </div>
        </div>

      </form>
    </div>
  </div>
</div>
@endsection

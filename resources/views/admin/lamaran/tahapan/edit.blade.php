@extends('admin.layouts.main')

@section('content')
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-7 align-self-center">
      <h3 class="page-title text-truncate text-dark font-weight-medium mb-1">Edit Tahapan</h3>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb m-0 p-0">
            <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('lamaran.tahapan.index') }}">Stages</a></li>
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
      <form action="{{ route('lamaran.tahapan.update', $tahapan) }}" method="POST">
        @csrf @method('PUT')

        <div class="card">
          <div class="card-header py-2"><strong class="text-primary">Data Tahapan</strong></div>
          <div class="card-body">
            <div class="mb-3">
              <label class="form-label">Nama</label>
              <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                     value="{{ old('nama', $tahapan->nama) }}" maxlength="150" required>
              @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" value="1" id="is_default" name="is_default" {{ old('is_default', $tahapan->is_default) ? 'checked' : '' }}>
              <label class="form-check-label" for="is_default">
                Jadikan default
              </label>
              <small class="text-muted d-block">Hanya satu tahapan yang dapat menjadi default.</small>
            </div>

            <div class="d-flex gap-2">
              <a href="{{ route('lamaran.tahapan.index') }}" class="btn btn-light">Batal</a>
              <button type="submit" class="btn btn-primary">Update</button>
            </div>
          </div>
        </div>

      </form>
    </div>
  </div>
</div>
@endsection

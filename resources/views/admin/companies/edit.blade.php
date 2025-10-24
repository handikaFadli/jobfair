@extends('admin.layouts.main')

@section('content')
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-7 align-self-center">
      <h3 class="page-title text-truncate text-dark font-weight-medium mb-1">Edit Perusahaan</h3>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb m-0 p-0">
            <li class="breadcrumb-item"><a href="">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('perusahaan.index') }}">Daftar Perusahaan</a></li>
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
      <form action="{{ route('perusahaan.update', $perusahaan) }}" method="POST" enctype="multipart/form-data">
        @csrf 
				@method('PUT')
        <div class="card mb-3">
          <div class="card-header py-2">
            <strong class="text-primary">Informasi Perusahaan</strong>
          </div>
          <div class="card-body">

            <div class="form-group row mb-3">
              <label for="nama" class="col-lg-3 col-md-4 col-form-label">Nama Perusahaan</label>
              <div class="col-lg-9 col-md-8">
                <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror"
                  value="{{ old('nama', $perusahaan->nama) }}" maxlength="150">
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="form-group row mb-3">
              <label for="deskripsi" class="col-lg-3 col-md-4 col-form-label">Deskripsi</label>
              <div class="col-lg-9 col-md-8">
                <textarea id="deskripsi" name="deskripsi" rows="4"
                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $perusahaan->deskripsi) }}</textarea>
                @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="form-group row mb-3">
              <label for="nomor_telepon" class="col-lg-3 col-md-4 col-form-label">Nomor Telepon</label>
              <div class="col-lg-9 col-md-8">
                <input type="text" id="nomor_telepon" name="nomor_telepon"
                  class="form-control @error('nomor_telepon') is-invalid @enderror"
                  value="{{ old('nomor_telepon', $perusahaan->nomor_telepon) }}" maxlength="30" placeholder="08123456789">
                @error('nomor_telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="form-group row mb-3">
              <label for="website" class="col-lg-3 col-md-4 col-form-label">Website</label>
              <div class="col-lg-9 col-md-8">
                <input type="url" id="website" name="website"
                  class="form-control @error('website') is-invalid @enderror"
                  value="{{ old('website', $perusahaan->website) }}" maxlength="255" placeholder="https://contoh.com">
                @error('website') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="form-group row mb-3">
              <label for="alamat" class="col-lg-3 col-md-4 col-form-label">Alamat</label>
              <div class="col-lg-9 col-md-8">
                <input type="text" id="alamat" name="alamat"
                  class="form-control @error('alamat') is-invalid @enderror"
                  value="{{ old('alamat', $perusahaan->alamat) }}" maxlength="255">
                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="form-group row mb-3">
              <label class="col-lg-3 col-md-4 col-form-label">Logo Saat Ini</label>
              <div class="col-lg-9 col-md-8">
                @if($perusahaan->logo_url)
                  <img src="{{ $perusahaan->logo_url }}" alt="logo" style="height:60px;object-fit:contain;">
                @else
                  <span class="text-muted">—</span>
                @endif
              </div>
            </div>

            <div class="form-group row mb-3">
              <label for="logo" class="col-lg-3 col-md-4 col-form-label">Ganti Logo</label>
              <div class="col-lg-9 col-md-8">
                <input type="file" id="logo" name="logo" accept="image/*"
                  class="form-control @error('logo') is-invalid @enderror">
                @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="form-text text-muted">JPG/PNG/WEBP maks 2MB.</small>

                @if($perusahaan->logo)
                  <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" value="1" id="hapus_logo" name="hapus_logo">
                    <label class="form-check-label" for="hapus_logo">Hapus logo</label>
                  </div>
                @endif
              </div>
            </div>

            {{-- opsional: regenerate slug --}}
            {{-- 
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" value="1" id="regenerate_slug" name="regenerate_slug">
              <label class="form-check-label" for="regenerate_slug">
                Regenerasi slug dari nama
              </label>
            </div>
            --}}

            <div class="d-flex gap-2">
              <a href="{{ route('perusahaan.index') }}" class="btn btn-light">Batal</a>
              <button type="submit" class="btn btn-primary">Simpan</button>
            </div>

          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

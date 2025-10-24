@extends('admin.layouts.main')

@section('content')
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-7 align-self-center">
      <h3 class="page-title text-truncate text-dark font-weight-medium mb-1">Edit Lowongan</h3>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb m-0 p-0">
            <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('lowongan.index') }}">Daftar Lowongan</a></li>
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
      <form action="{{ route('lowongan.update', $job) }}" method="POST">
        @csrf @method('PUT')

        <div class="card mb-3">
          <div class="card-header py-2">
            <strong class="text-primary">Informasi Lowongan</strong>
          </div>
          <div class="card-body">

            {{-- Perusahaan --}}
            <div class="mb-3">
              <label class="form-label">Perusahaan</label>
              <select name="company_id" class="form-select @error('company_id') is-invalid @enderror" required>
                <option value="">Pilih</option>
                @foreach($companies as $c)
                  <option value="{{ $c->id }}" {{ (int)old('company_id', $job->company_id)===$c->id ? 'selected':'' }}>
                    {{ $c->nama }}
                  </option>
                @endforeach
              </select>
              @error('company_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Judul --}}
            <div class="mb-3">
              <label class="form-label">Judul Lowongan</label>
              <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                     value="{{ old('title', $job->title) }}" maxlength="200" required>
              @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
              <label for="deskripsi" class="form-label">Deskripsi</label>
              <textarea class="form-select @error('deskripsi') is-invalid @enderror" id="editor" name="deskripsi">{{ old('deskripsi', $job->deskripsi ?? '') }}</textarea>
              @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Kategori & Tipe --}}
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Kategori</label>
                <select name="job_category_id" class="form-select @error('job_category_id') is-invalid @enderror">
                  <option value="">Pilih</option>
                  @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (int)old('job_category_id', $job->job_category_id)===$cat->id ? 'selected':'' }}>
                      {{ $cat->nama }}
                    </option>
                  @endforeach
                </select>
                @error('job_category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <a href="javascript:void(0)" class="form-text text-primary" data-bs-toggle="modal" data-bs-target="#tambahKategoriModal">
                  <i class="fas fa-plus-circle"></i> Tambah Kategori
                </a>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Tipe</label>
                <select name="tipe" class="form-select @error('tipe') is-invalid @enderror" required>
                  @foreach(['full_time','part_time','contract','internship','freelance'] as $t)
                    <option value="{{ $t }}" {{ old('tipe', $job->tipe)===$t ? 'selected':'' }}>
                      {{ Str::headline(str_replace('_',' ',$t)) }}
                    </option>
                  @endforeach
                </select>
                @error('tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
            </div>

            {{-- Gaji --}}
            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="form-label">Min Gaji</label>
                <input type="number" name="min_gaji" min="0" step="1"
                       class="form-control @error('min_gaji') is-invalid @enderror"
                       value="{{ old('min_gaji', $job->min_gaji) }}">
                @error('min_gaji') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Max Gaji</label>
                <input type="number" name="max_gaji" min="0" step="1"
                       class="form-control @error('max_gaji') is-invalid @enderror"
                       value="{{ old('max_gaji', $job->max_gaji) }}">
                @error('max_gaji') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Periode Gaji</label>
                <select name="periode_gaji" class="form-select @error('periode_gaji') is-invalid @enderror">
                  @foreach(['per_bulan','per_minggu','per_hari'] as $p)
                    <option value="{{ $p }}" {{ old('periode_gaji', $job->periode_gaji)===$p ? 'selected':'' }}>
                      {{ Str::headline(str_replace('_',' ',$p)) }}
                    </option>
                  @endforeach
                </select>
                @error('periode_gaji') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
            </div>

            {{-- Status, tampilkan gaji, expired --}}
            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                  @foreach(['draft','published','closed'] as $s)
                    <option value="{{ $s }}" {{ old('status', $job->status)===$s ? 'selected':'' }}>
                      {{ ucfirst($s) }}
                    </option>
                  @endforeach
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-4 mb-3">
                <label class="form-label">Tampilkan Gaji?</label>
                <select name="tampilkan_gaji" class="form-select @error('tampilkan_gaji') is-invalid @enderror">
                  <option value="1" {{ old('tampilkan_gaji', (int)$job->tampilkan_gaji) ? 'selected':'' }}>Ya</option>
                  <option value="0" {{ old('tampilkan_gaji', (int)$job->tampilkan_gaji) ? '' : 'selected' }}>Tidak</option>
                </select>
                @error('tampilkan_gaji') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-4 mb-3">
                <label class="form-label">Tanggal Kadaluarsa</label>
                <input type="datetime-local" name="expired_at"
                       class="form-control @error('expired_at') is-invalid @enderror"
                       value="{{ old('expired_at', optional($job->expired_at)->format('Y-m-d\TH:i')) }}">
                @error('expired_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="d-flex gap-2 mt-3">
              <a href="{{ route('lowongan.index') }}" class="btn btn-light">Batal</a>
              <button type="submit" class="btn btn-primary">Update</button>
            </div>

          </div>
        </div>

      </form>
    </div>
  </div>
</div>

{{-- Modal Tambah Kategori --}}
<div id="tambahKategoriModal" class="modal fade" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('lowongan.kategori.store') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header">
        <h4 class="modal-title">Tambah Kategori</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Nama Kategori</label>
          <input type="text" name="nama" class="form-control" maxlength="100" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')

@endpush

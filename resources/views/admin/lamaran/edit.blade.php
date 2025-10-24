@extends('admin.layouts.main')

@section('content')
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-7 align-self-center">
      <h3 class="page-title text-truncate text-dark font-weight-medium mb-1">Edit Lamaran</h3>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb m-0 p-0">
            <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('lamaran.index') }}">Lamaran</a></li>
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

      <form action="{{ route('lamaran.update', $lamaran) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="card">
          <div class="card-header py-2">
            <strong class="text-primary">Data Application</strong>
          </div>

          <div class="card-body">
            {{-- read-only context --}}
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Kandidat</label>
                <input type="text" class="form-control" value="{{ optional($lamaran->candidateUser)->nama ?? '-' }}" readonly>
                <small class="text-muted">
                  {{ optional($lamaran->candidateUser)->email ?? '' }}
                </small>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Job</label>
                <input type="text" class="form-control" value="{{ optional($lamaran->job)->title ?? '-' }}" readonly>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Submitted At</label>
                <input type="text" class="form-control" value="{{ optional($lamaran->submitted_at)->format('d M Y H:i') }}" readonly>
              </div>
            </div>

            <hr>

            {{-- editable fields --}}
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Stage</label>
                <select name="stage_id" class="form-select @error('stage_id') is-invalid @enderror">
                  <option value="">— Pilih Stage —</option>
                  @foreach($stages as $s)
                    <option value="{{ $s->id }}" {{ (old('stage_id', $lamaran->stage_id) == $s->id) ? 'selected' : '' }}>
                      {{ $s->nama }}
                    </option>
                  @endforeach
                </select>
                @error('stage_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">CV (opsional: ganti)</label>
                <input type="file" name="cv" class="form-control @error('cv') is-invalid @enderror" accept=".pdf,.doc,.docx">
                @error('cv') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-muted d-block mt-1">
                  @if($lamaran->cv)
                    CV saat ini: <a href="{{ Storage::url($lamaran->cv) }}" target="_blank">Lihat</a>
                  @else
                    Belum ada CV di application (cek profil kandidat).
                  @endif
                </small>
              </div>
            </div>

            <div class="d-flex gap-2 mt-3">
              <a href="{{ route('lamaran.index') }}" class="btn btn-light">Batal</a>
              <button type="submit" class="btn btn-primary">Update</button>
            </div>
          </div>
        </div>

      </form>

    </div>
  </div>
</div>
@endsection

@extends('backend.layouts.template')

@section('content')
<main id="main" class="main"> {{-- NiceAdmin biasanya pakai <main id="main"> agar CSS-nya pas --}}
    <div class="pagetitle">
      <h1>Riwayat Hidup</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Riwayat Hidup</li>
          <li class="breadcrumb-item active">Pendidikan</li>
        </ol>
      </nav>
    </div><section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">{{ isset($pendidikan) ? 'Mengubah' : 'Menambahkan' }} Pendidikan</h5>

              {{-- Menampilkan Error Validasi --}}
              @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <strong>Whoops!</strong> Ada masalah dengan inputan saya.
                  <ul class="mt-2 mb-0">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              @endif

              {{-- Form Start --}}
              <form class="row g-3" id="pendidikan_form" method="POST" 
                    action="{{ isset($pendidikan) ? route('pendidikan.update', $pendidikan->id) : route('pendidikan.store') }}">
                
                @csrf
                @if(isset($pendidikan))
                    @method('PUT')
                @endif

                <div class="col-12">
                  <label for="nama" class="form-label">Nama Sekolah <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="nama" name="nama" minlength="5" 
                         value="{{ isset($pendidikan) ? $pendidikan->nama : old('nama') }}" required>
                </div>

                <div class="col-md-12">
                  <label for="tingkatan" class="form-label">Tingkatan <span class="text-danger">*</span></label>
                  <select class="form-select" name="tingkatan" id="tingkatan" required>
                    <option value="1" {{ (isset($pendidikan) && $pendidikan->tingkatan == 1) || old('tingkatan') == 1 ? 'selected' : '' }}>TK</option>
                    <option value="2" {{ (isset($pendidikan) && $pendidikan->tingkatan == 2) || old('tingkatan') == 2 ? 'selected' : '' }}>SD</option>
                    <option value="3" {{ (isset($pendidikan) && $pendidikan->tingkatan == 3) || old('tingkatan') == 3 ? 'selected' : '' }}>SMP</option>
                    <option value="4" {{ (isset($pendidikan) && $pendidikan->tingkatan == 4) || old('tingkatan') == 4 ? 'selected' : '' }}>SMA/SMK</option>
                    <option value="5" {{ (isset($pendidikan) && $pendidikan->tingkatan == 5) || old('tingkatan') == 5 ? 'selected' : '' }}>D3</option>
                    <option value="6" {{ (isset($pendidikan) && $pendidikan->tingkatan == 6) || old('tingkatan') == 6 ? 'selected' : '' }}>D4/S1</option>
                    <option value="7" {{ (isset($pendidikan) && $pendidikan->tingkatan == 7) || old('tingkatan') == 7 ? 'selected' : '' }}>S2</option>
                    <option value="8" {{ (isset($pendidikan) && $pendidikan->tingkatan == 8) || old('tingkatan') == 8 ? 'selected' : '' }}>S3</option>
                  </select>
                </div>

                <div class="col-md-6">
                  <label for="tahun_masuk" class="form-label">Tahun Masuk <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="tahun_masuk" name="tahun_masuk" 
                         value="{{ isset($pendidikan) ? $pendidikan->tahun_masuk : old('tahun_masuk') }}" required>
                </div>

                <div class="col-md-6">
                  <label for="tahun_keluar" class="form-label">Tahun Selesai <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="tahun_keluar" name="tahun_keluar" 
                         value="{{ isset($pendidikan) ? $pendidikan->tahun_keluar : old('tahun_keluar') }}" required>
                </div>

                <div class="text-center mt-4">
                  <button type="submit" class="btn btn-primary">Save</button>
                  <a href="{{ route('pendidikan.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
              </form>
              {{-- Form End --}}

            </div>
          </div>
        </div>
      </div>
    </section>
</main>
@endsection

@push('content-css')
<link href="{{ asset('assets/css/bootstrap-datepicker.css') }}" rel="stylesheet" />
<style>
    /* Tambahan biar tampilan form-label kamu lebih rapi */
    .form-label { font-weight: 600; }
</style>
@endpush

@push('content-js')
<script src="{{ asset('assets/js/bootstrap-datepicker.js') }}"></script>
<script type="text/javascript">
    $('#tahun_masuk').datepicker({
        format: "yyyy",
        viewMode: "years",
        minViewMode: "years",
        autoclose: true
    });
    $('#tahun_keluar').datepicker({
        format: "yyyy",
        viewMode: "years",
        minViewMode: "years",
        autoclose: true
    });
</script>
@endpush
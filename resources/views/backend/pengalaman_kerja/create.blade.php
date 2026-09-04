@extends('backend.layouts.template')

@section('content')
<section id="main-content">
    <section class="wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="page-header"><i class="icon_document_alt"></i> Riwayat Hidup</h3>
                <ol class="breadcrumb">
                    <li><i class="fa fa-home"></i><a href="{{ url('dashboard') }}">Home</a></li>
                    <li><i class="icon_document_alt"></i>Riwayat Hidup</li>
                    <li><i class="fa fa-files-o"></i>Pengalaman Kerja</li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <section class="panel">
                    <header class="panel-heading">
                        {{ isset($pengalaman_kerja) ? 'Mengedit' : 'Menambah' }} Pengalaman Kerja
                    </header>
                    <div class="panel-body">
                        <div class="form">
                            <form class="form-validate form-horizontal" id="feedback_form" method="POST" 
                                  action="{{ isset($pengalaman_kerja) ? route('pengalaman_kerja.update', $pengalaman_kerja->id) : route('pengalaman_kerja.store') }}">
                                
                                @csrf
                                {{-- Jika dalam mode edit, tambahkan method PUT --}}
                                @if(isset($pengalaman_kerja))
                                    @method('PUT')
                                @endif
                                
                                <div class="form-group">
                                    <label for="nama" class="control-label col-lg-2">Nama Perusahaan <span class="required">*</span></label>
                                    <div class="col-lg-10">
                                        <input class="form-control" id="nama" name="nama" minlength="5" type="text" 
                                               value="{{ isset($pengalaman_kerja) ? $pengalaman_kerja->nama : old('nama') }}" required />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="jabatan" class="control-label col-lg-2">Jabatan <span class="required">*</span></label>
                                    <div class="col-lg-10">
                                        <input class="form-control" id="jabatan" name="jabatan" type="text" 
                                               value="{{ isset($pengalaman_kerja) ? $pengalaman_kerja->jabatan : old('jabatan') }}" required />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="tahun_masuk" class="control-label col-lg-2">Tahun Masuk <span class="required">*</span></label>
                                    <div class="col-lg-10">
                                        <input class="form-control" id="tahun_masuk" name="tahun_masuk" type="number" 
                                               value="{{ isset($pengalaman_kerja) ? $pengalaman_kerja->tahun_masuk : old('tahun_masuk') }}" required />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="tahun_keluar" class="control-label col-lg-2">Tahun Selesai <span class="required">*</span></label>
                                    <div class="col-lg-10">
                                        <input class="form-control" id="tahun_keluar" name="tahun_keluar" type="number" 
                                               value="{{ isset($pengalaman_kerja) ? $pengalaman_kerja->tahun_keluar : old('tahun_keluar') }}" required />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-lg-offset-2 col-lg-10">
                                        <button class="btn btn-primary" type="submit">Save</button>
                                        <a href="{{ route('pengalaman_kerja.index') }}" class="btn btn-default">Cancel</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>
</section>
@endsection
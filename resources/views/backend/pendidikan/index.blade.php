@extends('backend.layouts.template')

@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Riwayat Hidup</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item">Riwayat Hidup</li>
                <li class="breadcrumb-item active">Pendidikan</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Pendidikan</h5>

                        {{-- Pesan Sukses --}}
                        @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                        @endif

                        <div class="mb-3">
                            <a href="{{ route('pendidikan.create') }}" class="btn btn-primary">
                                <i class="fa fa-plus"></i> Tambah
                            </a>
                        </div>

                        {{-- Tabel Data --}}
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">Nama Sekolah</th>
                                    <th scope="col">Tingkatan</th>
                                    <th scope="col">Tahun Masuk</th>
                                    <th scope="col">Tahun Selesai</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pendidikan as $item)
                                <tr>
                                    <td>{{ $item->nama }}</td>
                                    <td>
                                        @switch($item->tingkatan)
                                            @case(1) TK @break
                                            @case(2) SD @break
                                            @case(3) SMP @break
                                            @case(4) SMA/SMK @break
                                            @case(5) D3 @break
                                            @case(6) D4/S1 @break
                                            @case(7) S2 @break
                                            @case(8) S3 @break
                                            @default -
                                        @endswitch
                                    </td>
                                    <td>{{ $item->tahun_masuk }}</td>
                                    <td>{{ $item->tahun_keluar }}</td>
                                    <td>
                                        <div class="btn-group">
                                            {{-- Tombol Edit --}}
                                            <a class="btn btn-warning" href="{{ route('pendidikan.edit', $item->id) }}">
                                                <i class="fa fa-edit"></i>
                                            </a>

                                            {{-- Tombol Hapus (Form POST dengan Method DELETE) --}}
                                            <form action="{{ route('pendidikan.destroy', $item->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                    <i class="fa fa-trash-o"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
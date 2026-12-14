@extends('layoutadmin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-tags mr-2"></i>Daftar Kategori Buku Perpustakaan</h3>
                <div class="card-tools">
                    <a href="{{ route('kategori.create') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-plus mr-1"></i> Tambah Kategori
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 50px;" class="text-center">No</th>
                            <th style="width: 140px;">Kode Kategori</th>
                            <th>Nama Kategori</th>
                            <th style="width: 130px;" class="text-center">Jumlah Buku</th>
                            <th style="width: 165px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dataKategori as $index => $kat)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td><span class="badge badge-info badge-kategori">{{ $kat->kd_kategori }}</span></td>
                                <td>{{ $kat->nama_kategori }}</td>
                                <td class="text-center"><span class="badge badge-secondary">{{ $kat->buku_count }} Buku</span></td>
                                <td class="text-center">
                                    <a href="{{ route('kategori.edit', $kat->kd_kategori) }}" class="btn btn-warning btn-sm mr-1">
                                        <i class="fas fa-edit mr-1"></i>Edit
                                    </a>
                                    <form action="{{ route('kategori.destroy', $kat->kd_kategori) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori {{ $kat->nama_kategori }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash mr-1"></i>Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

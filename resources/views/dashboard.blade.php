@extends('layoutadmin.main')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalBuku }}</h3>
                <p>Total Koleksi Buku</p>
            </div>
            <div class="icon">
                <i class="fas fa-book"></i>
            </div>
            <a href="{{ route('buku.index') }}" class="small-box-footer">Kelola Data Buku <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalKategori }}</h3>
                <p>Kategori Buku</p>
            </div>
            <div class="icon">
                <i class="fas fa-tags"></i>
            </div>
            <a href="{{ route('kategori.index') }}" class="small-box-footer">Lihat Kategori <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $tahunTerbaru }}</h3>
                <p>Tahun Terbit Terbaru</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <a href="{{ route('buku.create') }}" class="small-box-footer">Tambah Buku Baru <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>4</h3>
                <p>Endpoint RESTful API</p>
            </div>
            <div class="icon">
                <i class="fas fa-plug"></i>
            </div>
            <a href="{{ url('/api/buku') }}" target="_blank" class="small-box-footer">Buka /api/buku <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-book-open mr-2"></i>Daftar Koleksi Buku Terbaru</h3>
                <div class="card-tools">
                    <a href="{{ route('buku.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Kode Buku</th>
                            <th>Judul Buku</th>
                            <th>Tahun</th>
                            <th>Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bukuTerbaru as $item)
                            <tr>
                                <td><span class="badge badge-secondary">{{ $item->kd_buku }}</span></td>
                                <td>{{ $item->judul_buku }}</td>
                                <td>{{ $item->tahun_terbit }}</td>
                                <td><span class="badge badge-info">{{ $item->kd_kategori }} - {{ $item->nama_kategori }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Belum ada data buku.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-server mr-2"></i>Endpoint RESTful API</h3>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <code>/api/buku</code>
                        <span class="badge badge-success">GET</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <code>/api/buku</code>
                        <span class="badge badge-primary">POST</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <code>/api/buku/update/{id}</code>
                        <span class="badge badge-warning">PUT</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <code>/api/buku/destroy/{id}</code>
                        <span class="badge badge-danger">DELETE</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

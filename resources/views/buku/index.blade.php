@extends('layoutadmin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-book mr-2"></i>Daftar Data Buku Perpustakaan (Relasi Kategori)
                </h3>
                <div class="card-tools">
                    <a href="{{ route('buku.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus mr-1"></i> Tambah Buku
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 50px;" class="text-center">No</th>
                            <th style="width: 120px;">Kode Buku</th>
                            <th>Judul Buku</th>
                            <th style="width: 120px;" class="text-center">Tahun Terbit</th>
                            <th style="width: 210px;">Kategori</th>
                            <th style="width: 165px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dataBuku as $index => $buku)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td><strong>{{ $buku->kd_buku }}</strong></td>
                                <td>{{ $buku->judul_buku }}</td>
                                <td class="text-center">{{ $buku->tahun_terbit }}</td>
                                <td>
                                    <span class="badge badge-info badge-kategori">
                                        {{ $buku->kd_kategori }} - {{ $buku->nama_kategori }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('buku.edit', $buku->kd_buku) }}" class="btn btn-warning btn-sm mr-1" title="Ubah Data Buku">
                                        <i class="fas fa-edit mr-1"></i>Edit
                                    </a>
                                    <button type="button"
                                        class="btn btn-danger btn-sm btn-hapus"
                                        data-kode="{{ $buku->kd_buku }}"
                                        data-judul="{{ $buku->judul_buku }}"
                                        data-url="{{ route('buku.destroy', $buku->kd_buku) }}"
                                        title="Hapus Data Buku">
                                        <i class="fas fa-trash mr-1"></i>Hapus
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="modalHapusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalHapusLabel">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Konfirmasi Hapus Data Buku
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Apakah Anda yakin ingin menghapus data buku berikut dari sistem?</p>
                <div class="alert alert-light border mb-0">
                    <div><strong>Kode Buku:</strong> <span id="hapusKode"></span></div>
                    <div><strong>Judul Buku:</strong> <span id="hapusJudul"></span></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <form id="formHapus" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash mr-1"></i>Ya, Hapus Buku
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
    $(document).on('click', '.btn-hapus', function () {
        const kode = $(this).data('kode');
        const judul = $(this).data('judul');
        const url = $(this).data('url');

        $('#hapusKode').text(kode);
        $('#hapusJudul').text(judul);
        $('#formHapus').attr('action', url);
        $('#modalHapus').modal('show');
    });
</script>
@endsection

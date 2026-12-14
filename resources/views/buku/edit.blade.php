@extends('layoutadmin.main')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-warning card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-edit mr-2"></i>Form Edit Data Buku ({{ $buku->kd_buku }})</h3>
            </div>
            <form action="{{ route('buku.update', $buku->kd_buku) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="kd_buku">Kode Buku (Primary Key)</label>
                        <input type="text"
                               name="kd_buku"
                               id="kd_buku"
                               class="form-control bg-light"
                               value="{{ $buku->kd_buku }}"
                               readonly>
                        <small class="form-text text-muted">Kode buku tidak dapat diubah karena menjadi kunci utama (Primary Key).</small>
                    </div>

                    <div class="form-group">
                        <label for="judul_buku">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text"
                               name="judul_buku"
                               id="judul_buku"
                               class="form-control @error('judul_buku') is-invalid @enderror"
                               value="{{ old('judul_buku', $buku->judul_buku) }}"
                               maxlength="150"
                               required>
                        @error('judul_buku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tahun_terbit">Tahun Terbit <span class="text-danger">*</span></label>
                                <input type="number"
                                       name="tahun_terbit"
                                       id="tahun_terbit"
                                       class="form-control @error('tahun_terbit') is-invalid @enderror"
                                       value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                                       min="1900"
                                       max="2100"
                                       required>
                                @error('tahun_terbit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="kd_kategori">Kategori Buku <span class="text-danger">*</span></label>
                                <select name="kd_kategori"
                                        id="kd_kategori"
                                        class="form-control @error('kd_kategori') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($dataKategori as $kat)
                                        <option value="{{ $kat->kd_kategori }}" {{ old('kd_kategori', $buku->kd_kategori) == $kat->kd_kategori ? 'selected' : '' }}>
                                            {{ $kat->kd_kategori }} - {{ $kat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kd_kategori')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

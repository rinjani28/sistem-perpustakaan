@extends('layoutadmin.main')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-plus-circle mr-2"></i>Form Tambah Buku Baru</h3>
            </div>
            <form action="{{ route('buku.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="kd_buku">Kode Buku <span class="text-danger">*</span></label>
                        <input type="text"
                               name="kd_buku"
                               id="kd_buku"
                               class="form-control @error('kd_buku') is-invalid @enderror"
                               value="{{ old('kd_buku') }}"
                               placeholder="Contoh: BK004"
                               maxlength="15"
                               required>
                        @error('kd_buku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="judul_buku">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text"
                               name="judul_buku"
                               id="judul_buku"
                               class="form-control @error('judul_buku') is-invalid @enderror"
                               value="{{ old('judul_buku') }}"
                               placeholder="Masukkan judul lengkap buku"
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
                                       value="{{ old('tahun_terbit', date('Y')) }}"
                                       min="1900"
                                       max="2100"
                                       placeholder="Contoh: 2026"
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
                                        <option value="{{ $kat->kd_kategori }}" {{ old('kd_kategori') == $kat->kd_kategori ? 'selected' : '' }}>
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
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan Data Buku
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i>Petunjuk Pengisian</h3>
            </div>
            <div class="card-body">
                <ul class="pl-3 mb-0">
                    <li class="mb-2"><strong>Kode Buku</strong> bersifat unik (Primary Key), misalnya <code>BK004</code>.</li>
                    <li class="mb-2"><strong>Judul Buku</strong> diisi sesuai katalog perpustakaan kampus.</li>
                    <li class="mb-2"><strong>Tahun Terbit</strong> menggunakan format 4 digit tahun (contoh: 2026).</li>
                    <li><strong>Kategori Buku</strong> merujuk ke tabel <code>kategori</code> melalui Foreign Key <code>kd_kategori</code>.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

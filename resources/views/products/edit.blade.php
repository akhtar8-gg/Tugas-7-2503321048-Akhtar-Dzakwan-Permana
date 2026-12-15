@extends('layouts.app')

@section('title', 'Edit Produk — MikroLab Store')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold" style="color: #005C5F;">
                            <i class="bi bi-pencil-square me-2"></i>Edit Produk: {{ $product->nama_produk }}
                        </h5>
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small">Kode SKU *</label>
                                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control @error('sku') is-invalid @enderror" required>
                                    @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label fw-semibold small">Nama Produk *</label>
                                    <input type="text" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}" class="form-control @error('nama_produk') is-invalid @enderror" required>
                                    @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small">Kategori *</label>
                                    <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat }}" {{ old('kategori', $product->kategori) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                    @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small">Harga (Rp) *</label>
                                    <input type="number" name="harga" value="{{ old('harga', $product->harga) }}" min="0" class="form-control @error('harga') is-invalid @enderror" required>
                                    @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small">Stok (Unit) *</label>
                                    <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" min="0" class="form-control @error('stok') is-invalid @enderror" required>
                                    @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Ganti Foto Produk (Upload dari Laptop)</label>
                                    <input type="file" name="gambar_file" id="gambarFile" accept="image/*,.avif,.webp" class="form-control @error('gambar_file') is-invalid @enderror">
                                    <div class="form-text">Biarkan kosong jika tidak ingin mengganti foto saat ini.</div>
                                    @error('gambar_file') <div class="invalid-feedback">{{ $message }}</div> @enderror

                                    <div id="previewBox" class="mt-3 {{ $product->image_src ? '' : 'd-none' }}">
                                        <img id="previewImg" src="{{ $product->image_src ?? '' }}" alt="Preview" class="img-thumbnail" style="max-height: 180px;">
                                        @if ($product->image_src)
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" name="hapus_gambar" value="1" id="hapusGambar">
                                                <label class="form-check-label small text-danger" for="hapusGambar">Hapus foto produk saat ini</label>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small text-muted">Atau Ganti dengan URL Gambar</label>
                                    @php
                                        $existingUrl = ($product->gambar_url && str_starts_with($product->gambar_url, 'http')) ? $product->gambar_url : '';
                                    @endphp
                                    <input type="url" name="gambar_url" value="{{ old('gambar_url', $existingUrl) }}" class="form-control form-control-sm @error('gambar_url') is-invalid @enderror" placeholder="https://...">
                                    @error('gambar_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Deskripsi Singkat</label>
                                    <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                                    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="{{ route('products.index') }}" class="btn btn-light border rounded-pill px-4">Batal</a>
                                <button type="submit" class="btn btn-brand px-4">
                                    <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('gambarFile').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const previewBox = document.getElementById('previewBox');
        const previewImg = document.getElementById('previewImg');
        previewImg.src = URL.createObjectURL(file);
        previewBox.classList.remove('d-none');
    });
</script>
@endpush
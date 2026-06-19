@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')
@section('page-subtitle', 'Perbarui data produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="form-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('admin.products.index') }}"
                   class="btn btn-outline-secondary btn-sm" style="border-radius:10px;">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h5 class="fw-700 mb-0" style="font-family:'Playfair Display',serif;">
                        <i class="bi bi-pencil-square me-2" style="color:var(--primary);"></i>Edit Produk
                    </h5>
                    <p class="text-muted small mb-0">{{ $product->nama_produk }}</p>
                </div>
            </div>

            <form action="{{ route('admin.products.update', $product) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                {{-- Nama Produk --}}
                <div class="mb-4">
                    <label for="nama_produk" class="form-label">Nama Produk *</label>
                    <input type="text"
                           class="form-control @error('nama_produk') is-invalid @enderror"
                           id="nama_produk" name="nama_produk"
                           value="{{ old('nama_produk', $product->nama_produk) }}"
                           placeholder="Nama produk">
                    @error('nama_produk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="mb-4">
                    <label for="harga" class="form-label">Harga (Rupiah) *</label>
                    <div class="input-group">
                        <span class="input-group-text"
                              style="background:#F4DFC8;border:1.5px solid #E8D5C0;border-right:none;
                                     border-radius:10px 0 0 10px;color:var(--primary);font-size:0.85rem;font-weight:700;">
                            Rp
                        </span>
                        <input type="number"
                               class="form-control @error('harga') is-invalid @enderror"
                               id="harga" name="harga"
                               value="{{ old('harga', $product->harga) }}"
                               min="0" step="500"
                               style="border-left:none;border-radius:0 10px 10px 0;">
                    </div>
                    @error('harga')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label for="deskripsi" class="form-label">Deskripsi Produk *</label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                              id="deskripsi" name="deskripsi"
                              rows="4">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Gambar --}}
                <div class="mb-4">
                    <label class="form-label">Gambar Produk</label>

                    {{-- Gambar saat ini --}}
                    @if($product->gambar && file_exists(storage_path('app/public/'.$product->gambar)))
                        <div class="mb-3">
                            <p class="text-muted small mb-2"><i class="bi bi-image me-1"></i>Gambar saat ini:</p>
                            <img src="{{ asset('storage/'.$product->gambar) }}"
                                 alt="{{ $product->nama_produk }}"
                                 id="current-img"
                                 style="width:120px;height:120px;object-fit:cover;border-radius:14px;
                                        border:2px solid rgba(200,118,58,0.3);">
                        </div>
                    @endif

                    <input type="file"
                           class="form-control @error('gambar') is-invalid @enderror"
                           id="gambar" name="gambar"
                           accept="image/jpeg,image/png,image/jpg,image/webp"
                           onchange="previewImage(this)">
                    <div class="text-muted small mt-1">
                        Kosongkan jika tidak ingin mengubah gambar. Format: JPG, PNG, WEBP. Maks. 2MB.
                    </div>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    {{-- Preview gambar baru --}}
                    <div id="preview-wrap" class="mt-3" style="display:none;">
                        <p class="text-muted small mb-2">Preview gambar baru:</p>
                        <img id="img-preview" src="" alt="Preview"
                             style="width:120px;height:120px;object-fit:cover;border-radius:14px;
                                    border:2px dashed rgba(200,118,58,0.5);">
                    </div>
                </div>

                <hr style="border-color:rgba(200,118,58,0.15);margin:1.5rem 0;">

                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('admin.products.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewImage(input) {
    const wrap = document.getElementById('preview-wrap');
    const img  = document.getElementById('img-preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { img.src = e.target.result; wrap.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    } else {
        wrap.style.display = 'none';
    }
}
</script>
@endsection
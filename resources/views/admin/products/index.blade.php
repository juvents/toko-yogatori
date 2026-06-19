@extends('layouts.admin')

@section('title', 'Manajemen Produk')
@section('page-title', 'Manajemen Produk')
@section('page-subtitle', 'Kelola daftar produk kue Yoga Tori')

@section('content')

<div class="table-card">
    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h6 class="fw-700 mb-1" style="font-family:'Playfair Display',serif;">
                <i class="bi bi-box-seam me-2" style="color:var(--primary);"></i>Daftar Produk
            </h6>
            <p class="text-muted small mb-0">Total {{ $products->total() }} produk terdaftar</p>
        </div>
        <a href="{{ route('admin.products.create') }}"
           class="btn btn-primary d-flex align-items-center gap-2">
            <i class="bi bi-plus-circle"></i> Tambah Produk
        </a>
    </div>

    {{-- Table --}}
    @if($products->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th style="width:70px">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th style="width:50px">Pesanan</th>
                        <th style="width:130px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $i => $product)
                        <tr>
                            <td class="text-muted small">{{ $products->firstItem() + $i }}</td>
                            <td>
                                <div style="width:50px;height:50px;border-radius:10px;overflow:hidden;
                                            background:linear-gradient(135deg,#F4DFC8,#E8B86D);
                                            display:flex;align-items:center;justify-content:center;font-size:1.5rem;">
                                    @if($product->gambar && file_exists(storage_path('app/public/'.$product->gambar)))
                                        <img src="{{ asset('storage/'.$product->gambar) }}"
                                             style="width:100%;height:100%;object-fit:cover;"
                                             alt="{{ $product->nama_produk }}">
                                    @else
                                        🧁
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="fw-600">{{ $product->nama_produk }}</div>
                            </td>
                            <td>
                                <span style="color:var(--primary);font-family:'Playfair Display',serif;font-weight:700;">
                                    {{ $product->harga_format }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted small">{{ Str::limit($product->deskripsi, 60) }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill"
                                      style="background:#F4DFC8;color:var(--primary);font-size:0.78rem;">
                                    {{ $product->orders->count() }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       class="btn btn-sm btn-outline-secondary"
                                       style="border-radius:8px;"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus produk \"{{ $product->nama_produk }}\"?\nPesanan terkait akan ikut terhapus.')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                style="border-radius:8px;"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @endif

    @else
        <div class="text-center py-5 text-muted">
            <i class="bi bi-box fs-1 d-block mb-3 opacity-25"></i>
            <h6 class="mb-1">Belum Ada Produk</h6>
            <p class="small mb-3">Tambahkan produk pertama Anda sekarang</p>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Produk
            </a>
        </div>
    @endif
</div>

@endsection
@extends('layouts.app')

@section('title', 'Produk Kami')

@section('extra-styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #f7f2ea 0%, #ece4d9 100%);
        padding: 4rem 0 3rem;
        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
    }
    .badge-hero {
        display: inline-flex; align-items: center; gap: 0.4rem;
        background: var(--primary); color: #fff;
        padding: 0.4rem 1rem; border-radius: 50px;
        font-size: 0.82rem; font-weight: 600;
        border: 1px solid rgba(255, 255, 255, 0.1);
        margin-bottom: 1rem;
    }
    .product-card {
        background: var(--surface-strong);
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid rgba(15, 23, 42, 0.08);
        transition: all 0.3s;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.1);
    }
    .product-img-wrap {
        height: 210px;
        background: linear-gradient(135deg, var(--primary-light), var(--secondary));
        display: flex; align-items: center; justify-content: center;
        font-size: 4.5rem;
        overflow: hidden;
        flex-shrink: 0;
    }
    .product-img-wrap img { width:100%; height:100%; object-fit:cover; }
    .product-body { padding: 1.5rem; flex: 1; display: flex; flex-direction: column; }
    .product-name { font-weight: 700; font-size: 1.05rem; margin-bottom: 0.4rem; color: var(--primary); }
    .product-desc { font-size: 0.85rem; color: var(--text-muted); line-height: 1.65; flex: 1; margin-bottom: 1rem; }
    .product-price { font-family:'Playfair Display',serif; font-size:1.25rem; color:var(--accent); font-weight:700; }
    .btn-order {
        background: var(--primary);
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 0.5rem 1.25rem;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.2s;
    }
    .btn-order:hover {
        background: var(--primary-dark);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.3);
    }
    .empty-state {
        text-align: center;
        padding: 5rem 2rem;
        color: var(--text-muted);
    }
    .empty-state .icon { font-size: 5rem; margin-bottom: 1.5rem; opacity: 0.5; }

    /* ══════════════════════════════════════════════
       SCROLL REVEAL
    ══════════════════════════════════════════════ */
    [data-reveal] {
        opacity: 0;
        transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: opacity, transform;
    }
    [data-reveal="left"]   { transform: translateX(-55px); }
    [data-reveal="right"]  { transform: translateX(55px); }
    [data-reveal="bottom"] { transform: translateY(45px); }
    [data-reveal="fade"]   { transform: scale(0.96); }

    [data-reveal].revealed {
        opacity: 1 !important;
        transform: none !important;
    }

    @media (prefers-reduced-motion: reduce) {
        [data-reveal] {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
    }
</style>
@endsection

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header">
    <div class="container" data-reveal="bottom">
        <div class="badge-hero"><i class="bi bi-grid-3x3-gap"></i> Semua Produk</div>
        <h1 class="fs-1 mb-2">Menu Kue Kami</h1>
        <p class="text-muted mb-0" style="max-width:500px;line-height:1.7;">
            Temukan berbagai pilihan kue homemade berkualitas tinggi.
            Semua diproduksi segar sesuai pesanan Anda.
        </p>
    </div>
</div>

{{-- PRODUCTS GRID --}}
<div class="container py-5">
    @if($products->count() > 0)

        {{-- Info jumlah produk — dari kiri --}}
        <div class="d-flex align-items-center justify-content-between mb-4" data-reveal="left">
            <p class="text-muted mb-0 small">
                Menampilkan <strong>{{ $products->firstItem() }}–{{ $products->lastItem() }}</strong>
                dari <strong>{{ $products->total() }}</strong> produk
            </p>
        </div>

        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-sm-6 col-lg-4">
                    {{--
                        Kartu bergantian kiri/kanan berdasarkan posisi loop
                        Delay bertahap per baris (modulo 3 untuk grid 3 kolom)
                    --}}
                    <div class="product-card"
                         data-reveal="{{ $loop->index % 2 === 0 ? 'left' : 'right' }}"
                         style="transition-delay: {{ ($loop->index % 3) * 0.1 }}s">
                        <div class="product-img-wrap">
                            @if($product->gambar_url)
                                <img src="{{ $product->gambar_url }}"
                                     alt="{{ $product->nama_produk }}">
                            @else
                                🧁
                            @endif
                        </div>
                        <div class="product-body">
                            <div class="product-name">{{ $product->nama_produk }}</div>
                            <div class="product-desc">{{ $product->deskripsi }}</div>
                            <div class="d-flex align-items-center justify-content-between mt-auto">
                                <span class="product-price">{{ $product->harga_format }}</span>
                                <a href="{{ route('order.create', ['product' => $product->id]) }}"
                                   class="btn-order">
                                    <i class="bi bi-bag-plus"></i> Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- PAGINATION --}}
        @if($products->hasPages())
            <div class="d-flex justify-content-center mt-5" data-reveal="bottom">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @endif

    @else
        <div class="empty-state" data-reveal="bottom">
            <div class="icon">🍰</div>
            <h4 class="fw-bold mb-2">Belum Ada Produk</h4>
            <p class="text-muted">Produk sedang dalam persiapan. Silakan cek kembali nanti.</p>
        </div>
    @endif
</div>

{{-- CTA STRIP --}}
<div style="background:var(--surface-muted);padding:3rem 0;border-top:1px solid rgba(15, 23, 42, 0.08);">
    <div class="container text-center" data-reveal="bottom">
        <h4 class="mb-2" style="color:var(--primary);">Sudah menemukan kue yang Anda suka? 🎉</h4>
        <p class="text-muted mb-3">Lakukan pre-order sekarang sebelum slot produksi penuh!</p>
        <a href="{{ route('order.create') }}" class="btn btn-primary-custom px-4">
            <i class="bi bi-bag-plus-fill me-2"></i>Pre-Order Sekarang
        </a>
    </div>
</div>

@endsection

@section('scripts')
<script>
/**
 * ══════════════════════════════════════════════════════
 *  SCROLL REVEAL — Yoga Tori
 * ══════════════════════════════════════════════════════
 */
(function () {
    'use strict';

    var elements = document.querySelectorAll('[data-reveal]');
    if (!elements.length) return;

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.90,
        rootMargin: '0px 0px -50px 0px'
    });

    elements.forEach(function (el) {
        observer.observe(el);
    });
})();
</script>
@endsection
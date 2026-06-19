@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan')
@section('page-subtitle', 'Informasi lengkap pesanan pre-order')

@section('content')

<div class="row gy-4">
    <div class="col-lg-8">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h5 class="fw-700 mb-1">Pesanan #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h5>
                    <p class="text-muted small mb-0">{{ $order->created_at->format('d F Y H:i') }}</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <h6 class="fw-600 mb-2">Data Pelanggan</h6>
                    <p class="mb-1"><strong>Nama:</strong> {{ $order->nama_pelanggan }}</p>
                    <p class="mb-1"><strong>No. HP:</strong> {{ $order->no_hp }}</p>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-600 mb-2">Pengambilan</h6>
                    <p class="mb-1"><strong>Tanggal Ambil:</strong> {{ $order->tanggal_ambil?->format('d F Y') ?? '-' }}</p>
                    <p class="mb-1"><strong>Status:</strong>
                        <span class="badge {{ 'badge-'.$order->status }} px-2 py-1 rounded-pill small">
                            {{ $order->status_label }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr>
                            <th class="px-0" style="width:150px;">Produk</th>
                            <td>{{ $order->product->nama_produk ?? '(Dihapus)' }}</td>
                        </tr>
                        <tr>
                            <th class="px-0">Harga Satuan</th>
                            <td>{{ $order->product?->harga ? 'Rp ' . number_format($order->product->harga, 0, ',', '.') : '-' }}</td>
                        </tr>
                        <tr>
                            <th class="px-0">Jumlah</th>
                            <td>{{ $order->jumlah }} pcs</td>
                        </tr>
                        <tr>
                            <th class="px-0">Delivery</th>
                            <td>{{ $order->delivery_type === 'delivery' ? 'Antar ke Rumah' : 'Ambil Sendiri' }}</td>
                        </tr>
                        @if($order->delivery_type === 'delivery')
                            <tr>
                                <th class="px-0">Alamat Pengantaran</th>
                                <td>{{ $order->delivery_address ?? '-' }}</td>
                            </tr>
                        @endif
                        <tr>
                            <th class="px-0">Metode Pembayaran</th>
                            <td>{{ $order->payment_method ?? '-' }}</td>
                        </tr>
                        @if(!empty($order->payment_detail))
                            <tr>
                                <th class="px-0">Detail Pembayaran</th>
                                <td>{{ $order->payment_detail }}</td>
                            </tr>
                        @endif
                        <tr>
                            <th class="px-0">Total Harga</th>
                            <td class="fw-700 text-primary">{{ $order->total_harga_format }}</td>
                        </tr>
                        <tr>
                            <th class="px-0">Catatan</th>
                            <td>{{ $order->catatan ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-column flex-sm-row gap-2">
                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Hapus Pesanan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-700 mb-3">Ubah Status Pesanan</h6>
            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status" required>
                        @foreach($statusList as $key => $label)
                            <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i> Simpan Status
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
@extends('layouts.app')

@section('title', 'Form Pre-Order')

@section('extra-styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #f7f2ea 0%, #e9dfd4 100%);
        padding: 3.5rem 0 3rem;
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
    .order-card {
        background: var(--surface-strong);
        border-radius: 20px;
        padding: 2.5rem;
        border: 1px solid rgba(15, 23, 42, 0.08);
        box-shadow: 0 4px 24px rgba(15, 23, 42, 0.05);
    }
    .form-control, .form-select {
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        font-size: 0.9rem;
        padding: 0.7rem 1rem;
        transition: all 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.08);
        outline: none;
    }
    .form-control.is-invalid, .form-select.is-invalid {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220,53,69,0.15);
    }
    .input-group .form-control.is-invalid {
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
    }
    .btn-outline-secondary.is-invalid {
        border-color: #dc3545;
        color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220,53,69,0.12);
    }
    .invalid-feedback {
        display: block;
        color: #dc3545;
        font-size: 0.85rem;
        margin-top: 0.35rem;
    }
    .form-label {
        font-weight: 600;
        font-size: 0.88rem;
        color: var(--primary);
        margin-bottom: 0.4rem;
    }
    .input-group-text {
        background: #f1f5f9;
        border: 1.5px solid #e2e8f0;
        border-right: none;
        border-radius: 12px 0 0 12px;
        color: var(--primary);
        font-size: 1rem;
    }
    .input-group .form-control {
        border-left: none;
        border-radius: 0 12px 12px 0;
    }
    .input-group .form-control:focus { border-color: var(--primary); }

    .order-summary-card {
        background: var(--surface-muted);
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid rgba(15, 23, 42, 0.08);
        position: sticky;
        top: 90px;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        font-size: 0.88rem;
    }
    .summary-row + .summary-row {
        border-top: 1px dashed #e2e8f0;
    }
    .summary-total {
        font-family: 'Playfair Display', serif;
        font-size: 1.3rem;
        color: var(--accent);
        font-weight: 700;
    }
    .btn-submit {
        background: var(--primary);
        border: none;
        color: #fff;
        border-radius: 50px;
        padding: 0.85rem;
        font-size: 1rem;
        font-weight: 700;
        width: 100%;
        transition: all 0.25s;
        display: flex; align-items: center; justify-content: center; gap: 0.5rem;
    }
    .btn-submit:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.3);
    }
    .info-item {
        display: flex; align-items: flex-start; gap: 0.75rem;
        padding: 0.75rem 0;
    }
    .info-item + .info-item { border-top: 1px solid #f1f5f9; }
    .info-icon {
        width: 36px; height: 36px; flex-shrink: 0;
        border-radius: 10px; background: #f1f5f9;
        display: flex; align-items: center; justify-content: center;
        color: var(--primary); font-size: 1rem;
    }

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
        <div class="badge-hero"><i class="bi bi-bag-plus"></i> Pre-Order</div>
        <h1 class="fs-1 mb-2">Form Pre-Order</h1>
        <p class="text-muted mb-0">Isi data pesanan Anda dengan lengkap dan benar.</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4 justify-content-center">

        {{-- ═══ FORM — muncul dari kiri ═══ --}}
        <div class="col-lg-7">
            <div class="order-card" data-reveal="left">
                <h5 class="fw-bold mb-1" style="font-family:'Playfair Display',serif; color: var(--primary);">
                    <i class="bi bi-pencil-square me-2"></i>Data Pesanan
                </h5>
                <p class="text-muted small mb-4">Semua kolom bertanda * wajib diisi</p>

                @if(session('success'))
                    <div class="alert alert-success rounded-4 border border-success-subtle mb-4">
                        <strong>Sukses!</strong> {{ session('success') }}
                        @if(session('kode_pesanan'))
                            <div class="mt-2">
                                <strong>Kode Pesanan:</strong>
                                <span class="text-dark">{{ session('kode_pesanan') }}</span>
                            </div>
                            <div class="mt-2 small text-muted">
                                Simpan kode ini dan gunakan menu <a href="{{ route('order.check') }}">Cek Pesanan</a> untuk melacak status.
                            </div>
                        @endif
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger rounded-4 border border-danger-subtle mb-4">
                        <strong>Gagal!</strong> {{ session('error') }}
                    </div>
                @endif

                @php
                    $fieldLabels = [
                        'nama_pelanggan' => 'Nama Pelanggan',
                        'no_hp' => 'Nomor HP',
                        'product_id' => 'Produk',
                        'jumlah' => 'Jumlah Pesanan',
                        'delivery_type' => 'Opsi Pengantaran',
                        'delivery_address' => 'Alamat Pengantaran',
                        'tanggal_ambil' => 'Tanggal Pengambilan',
                        'payment_method' => 'Metode Pembayaran',
                        'payment_detail' => 'Detail Pembayaran',
                    ];
                    $invalidFields = collect($errors->keys())->map(fn($field) => $fieldLabels[$field] ?? $field)->implode(', ');
                @endphp

                @if($errors->any())
                    <div class="alert alert-warning rounded-4 border border-warning-subtle mb-4">
                        <strong>Periksa kembali data Anda.</strong> Terdapat {{ $errors->count() }} error pada formulir.
                        @if($invalidFields)
                            Field yang perlu diperbaiki: <strong>{{ $invalidFields }}</strong>.
                        @endif
                    </div>
                @endif

                <form action="{{ route('order.store') }}" method="POST" id="orderForm">
                    @csrf

                    {{-- Nama Pelanggan --}}
                    <div class="mb-4">
                        <label for="nama_pelanggan" class="form-label">Nama Pelanggan *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text"
                                   class="form-control @error('nama_pelanggan') is-invalid @enderror"
                                   id="nama_pelanggan"
                                   name="nama_pelanggan"
                                   value="{{ old('nama_pelanggan') }}"
                                   placeholder="Masukkan nama lengkap Anda"
                                   required>
                        </div>
                        @error('nama_pelanggan')
                            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nomor HP --}}
                    <div class="mb-4">
                        <label for="no_hp" class="form-label">Nomor HP / WhatsApp *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input type="tel"
                                   class="form-control @error('no_hp') is-invalid @enderror"
                                   id="no_hp"
                                   name="no_hp"
                                   value="{{ old('no_hp') }}"
                                   placeholder="Contoh: 08123456789"
                                   required>
                        </div>
                        @error('no_hp')
                            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Pilih Produk --}}
                    <div class="mb-4">
                        <label for="product_id" class="form-label">Pilih Produk *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
                            <select class="form-select @error('product_id') is-invalid @enderror"
                                    id="product_id"
                                    name="product_id"
                                    required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}"
                                            data-harga="{{ $product->harga }}"
                                            data-nama="{{ $product->nama_produk }}"
                                            {{ (old('product_id', $selectedProductId) == $product->id) ? 'selected' : '' }}>
                                        {{ $product->nama_produk }} — {{ $product->harga_format }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('product_id')
                            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jumlah --}}
                    <div class="mb-4">
                        <label for="jumlah" class="form-label">Jumlah Pesanan *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-hash"></i></span>
                            <input type="number"
                                   class="form-control @error('jumlah') is-invalid @enderror"
                                   id="jumlah"
                                   name="jumlah"
                                   value="{{ old('jumlah', 1) }}"
                                   min="1" max="100"
                                   placeholder="Masukkan jumlah"
                                   required>
                            <span class="input-group-text" style="border-left:none;border-radius:0 12px 12px 0;">pcs</span>
                        </div>
                        @error('jumlah')
                            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Opsi Pengantaran --}}
                    <div class="mb-4">
                        <label class="form-label">Opsi Pengantaran *</label>
                        <div class="d-flex gap-3 flex-wrap">
                            <label class="btn btn-outline-secondary d-flex align-items-center gap-2 py-2 px-3 {{ old('delivery_type', 'pickup') === 'pickup' ? 'active' : '' }} {{ $errors->has('delivery_type') ? 'is-invalid' : '' }}">
                                <input type="radio" name="delivery_type" value="pickup" class="d-none" {{ old('delivery_type', 'pickup') === 'pickup' ? 'checked' : '' }}>
                                <i class="bi bi-shop"></i> Ambil Sendiri
                            </label>
                            <label class="btn btn-outline-secondary d-flex align-items-center gap-2 py-2 px-3 {{ old('delivery_type') === 'delivery' ? 'active' : '' }} {{ $errors->has('delivery_type') ? 'is-invalid' : '' }}">
                                <input type="radio" name="delivery_type" value="delivery" class="d-none" {{ old('delivery_type') === 'delivery' ? 'checked' : '' }}>
                                <i class="bi bi-truck"></i> Antar ke Rumah
                            </label>
                        </div>
                        @error('delivery_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Alamat Pengantaran --}}
                    <div class="mb-4 delivery-address-group" style="display: {{ old('delivery_type') === 'delivery' ? 'block' : 'none' }};">
                        <label for="delivery_address" class="form-label">Alamat Pengantaran *</label>
                        <textarea class="form-control @error('delivery_address') is-invalid @enderror"
                                  id="delivery_address"
                                  name="delivery_address"
                                  rows="3"
                                  placeholder="Masukkan alamat lengkap untuk pengantaran">{{ old('delivery_address') }}</textarea>
                        @error('delivery_address')
                            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tanggal Pengambilan --}}
                    <div class="mb-4" id="tanggal-ambil-group" style="display: {{ old('delivery_type', 'pickup') === 'pickup' ? 'block' : 'none' }};">
                        <label for="tanggal_ambil" class="form-label">Tanggal Pengambilan *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                            <input type="date"
                                   class="form-control @error('tanggal_ambil') is-invalid @enderror"
                                   id="tanggal_ambil"
                                   name="tanggal_ambil"
                                   value="{{ old('tanggal_ambil') }}"
                                   min="{{ now()->addDays(1)->toDateString() }}">
                        </div>
                        <div class="text-muted small mt-1">
                            <i class="bi bi-info-circle me-1"></i>Minimal pengambilan adalah <strong>besok</strong>
                        </div>
                        @error('tanggal_ambil')
                            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Metode Pembayaran --}}
                    <div class="mb-4">
                        <label for="payment_method" class="form-label">Metode Pembayaran *</label>
                        <select class="form-select @error('payment_method') is-invalid @enderror"
                                id="payment_method"
                                name="payment_method"
                                required>
                            <option value="">-- Pilih Metode Pembayaran --</option>
                            <option value="BRI"     {{ old('payment_method') === 'BRI'     ? 'selected' : '' }}>Transfer Bank BRI</option>
                            <option value="BCA"     {{ old('payment_method') === 'BCA'     ? 'selected' : '' }}>Transfer Bank BCA</option>
                            <option value="MANDIRI" {{ old('payment_method') === 'MANDIRI' ? 'selected' : '' }}>Transfer Bank Mandiri</option>
                            <option value="GOPAY"   {{ old('payment_method') === 'GOPAY'   ? 'selected' : '' }}>GoPay</option>
                            <option value="OVO"     {{ old('payment_method') === 'OVO'     ? 'selected' : '' }}>OVO</option>
                            <option value="CASH"    {{ old('payment_method') === 'CASH'    ? 'selected' : '' }}>Bayar di Tempat</option>
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Detail Pembayaran --}}
                    <div class="mb-4" id="payment-detail-group" style="display: {{ in_array(old('payment_method'), ['BRI','BCA','MANDIRI','GOPAY','OVO']) ? 'block' : 'none' }};">
                        <label for="payment_detail" id="payment-detail-label" class="form-label">Nomor Rekening / Dompet Digital *</label>
                        <input type="text"
                               class="form-control @error('payment_detail') is-invalid @enderror"
                               id="payment_detail"
                               name="payment_detail"
                               value="{{ old('payment_detail') }}"
                               placeholder="Masukkan nomor rekening atau nomor e-wallet Anda"
                               maxlength="255">
                        <div class="text-muted small mt-1" id="payment-detail-help">
                            Gunakan nomor rekening atau ID dompet digital sesuai metode pembayaran yang Anda pilih.
                        </div>
                        @error('payment_detail')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr style="border-color:rgba(200,118,58,0.15);margin:1.5rem 0;">

                    <button type="submit" class="btn-submit">
                        <i class="bi bi-bag-check-fill"></i> Kirim Pesanan Pre-Order
                    </button>
                </form>
            </div>
        </div>

        {{-- ═══ SIDEBAR — muncul dari kanan ═══ --}}
        <div class="col-lg-4">

            {{-- Order Summary --}}
            <div class="order-summary-card mb-4" data-reveal="right">
                <h6 class="fw-bold mb-3" style="color:var(--primary);font-family:'Playfair Display',serif;">
                    <i class="bi bi-receipt me-2"></i>Ringkasan Pesanan
                </h6>
                <div class="summary-row">
                    <span class="text-muted">Produk</span>
                    <span id="summary-produk" class="fw-semibold text-end" style="max-width:55%;font-size:0.85rem;">–</span>
                </div>
                <div class="summary-row">
                    <span class="text-muted">Harga Satuan</span>
                    <span id="summary-harga" class="fw-semibold">–</span>
                </div>
                <div class="summary-row">
                    <span class="text-muted">Jumlah</span>
                    <span id="summary-jumlah" class="fw-semibold">–</span>
                </div>
                <div class="summary-row">
                    <span class="text-muted">Tanggal Ambil</span>
                    <span id="summary-tanggal" class="fw-semibold">–</span>
                </div>
                <div class="summary-row">
                    <span class="text-muted">Layanan</span>
                    <span id="summary-delivery" class="fw-semibold">Ambil Sendiri</span>
                </div>
                <div class="summary-row">
                    <span class="text-muted">Pembayaran</span>
                    <span id="summary-payment" class="fw-semibold">–</span>
                </div>
                <hr style="border-color:rgba(200,118,58,0.25);margin:0.75rem 0;">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold" style="color:var(--secondary);">Total</span>
                    <span class="summary-total" id="summary-total">Rp 0</span>
                </div>
            </div>

            {{-- Info --}}
            <div class="order-card" style="padding:1.5rem;" data-reveal="right" style="transition-delay:0.15s;">
                <h6 class="fw-bold mb-3" style="font-family:'Playfair Display',serif;">
                    <i class="bi bi-info-circle me-2" style="color:var(--primary);"></i>Informasi
                </h6>
                @php
                    $infos = [
                        ['icon'=>'bi-clock',      'title'=>'Waktu Produksi', 'desc'=>'Pesanan membutuhkan waktu 1–2 hari untuk diproduksi.'],
                        ['icon'=>'bi-truck',       'title'=>'Pengantaran',   'desc'=>'Kami menyediakan layanan antar ke rumah bagi area yang terjangkau.'],
                        ['icon'=>'bi-cash-stack',  'title'=>'Pembayaran',    'desc'=>'Pilih transfer bank atau bayar di tempat sesuai kenyamanan Anda.'],
                        ['icon'=>'bi-headset',     'title'=>'Konfirmasi',    'desc'=>'Kami akan menghubungi Anda via WhatsApp untuk konfirmasi pesanan.'],
                    ];
                @endphp
                @foreach($infos as $info)
                    <div class="info-item">
                        <div class="info-icon"><i class="bi {{ $info['icon'] }}"></i></div>
                        <div>
                            <div class="fw-semibold small">{{ $info['title'] }}</div>
                            <div class="text-muted" style="font-size:0.8rem;line-height:1.5;">{{ $info['desc'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // ── Format Rupiah ──
    function formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    // ── Format tanggal Indonesia ──
    function formatTanggal(dateStr) {
        if (!dateStr) return '–';
        const d = new Date(dateStr);
        return d.toLocaleDateString('id-ID', { weekday:'long', day:'numeric', month:'long', year:'numeric' });
    }

    const deliveryRadios      = document.querySelectorAll('input[name="delivery_type"]');
    const deliveryGroup       = document.querySelector('.delivery-address-group');
    const tanggalAmbilGroup   = document.getElementById('tanggal-ambil-group');
    const tanggalAmbilInput   = document.getElementById('tanggal_ambil');
    const paymentSelect       = document.getElementById('payment_method');
    const paymentDetailGroup  = document.getElementById('payment-detail-group');
    const paymentDetailLabel  = document.getElementById('payment-detail-label');
    const paymentDetailInput  = document.getElementById('payment_detail');
    const paymentDetailHelp   = document.getElementById('payment-detail-help');

    function updateDeliveryGroup() {
        const selectedDelivery = document.querySelector('input[name="delivery_type"]:checked');
        const isDelivery = selectedDelivery && selectedDelivery.value === 'delivery';

        if (isDelivery) {
            deliveryGroup.style.display    = 'block';
            tanggalAmbilGroup.style.display = 'none';
            tanggalAmbilInput.required     = false;
            tanggalAmbilInput.disabled     = true;
        } else {
            deliveryGroup.style.display    = 'none';
            tanggalAmbilGroup.style.display = 'block';
            tanggalAmbilInput.required     = true;
            tanggalAmbilInput.disabled     = false;
        }
    }

    function updatePaymentDetailGroup() {
        const method     = paymentSelect.value;
        const isTransfer = ['BRI', 'BCA', 'MANDIRI'].includes(method);
        const isEwallet  = ['GOPAY', 'OVO'].includes(method);

        if (isTransfer || isEwallet) {
            paymentDetailGroup.style.display = 'block';
            paymentDetailInput.required      = true;
            paymentDetailInput.disabled      = false;
            paymentDetailLabel.textContent   = isTransfer ? 'Nomor Rekening Pengirim *' : 'Nomor Dompet Digital *';
            paymentDetailInput.placeholder   = isTransfer ? 'Contoh: 1234567890' : 'Contoh: 081234567890';
            paymentDetailHelp.textContent    = isTransfer
                ? 'Masukkan nomor rekening pengirim untuk transfer bank.'
                : 'Masukkan nomor e-wallet atau ID pembayaran Anda untuk GoPay/OVO.';
        } else {
            paymentDetailGroup.style.display = 'none';
            paymentDetailInput.required      = false;
            paymentDetailInput.disabled      = true;
        }
    }

    function getPaymentLabel(value) {
        const labels = {
            BRI: 'Transfer Bank BRI', BCA: 'Transfer Bank BCA',
            MANDIRI: 'Transfer Bank Mandiri', GOPAY: 'GoPay',
            OVO: 'OVO', CASH: 'Bayar di Tempat'
        };
        return labels[value] || '–';
    }

    function updateActiveLabels() {
        deliveryRadios.forEach(function (radio) {
            const label = radio.closest('label');
            if (label) label.classList.toggle('active', radio.checked);
        });
    }

    function updateSummary() {
        const select   = document.getElementById('product_id');
        const jumlah   = parseInt(document.getElementById('jumlah').value) || 0;
        const tgl      = document.getElementById('tanggal_ambil').value;
        const opt      = select.options[select.selectedIndex];
        const harga    = opt && opt.dataset.harga ? parseInt(opt.dataset.harga) : 0;
        const nama     = opt && opt.dataset.nama  ? opt.dataset.nama : '–';
        const delivery = document.querySelector('input[name="delivery_type"]:checked');
        const payment  = paymentSelect.value;

        document.getElementById('summary-produk').textContent   = nama;
        document.getElementById('summary-harga').textContent    = harga ? formatRupiah(harga) : '–';
        document.getElementById('summary-jumlah').textContent   = jumlah > 0 ? jumlah + ' pcs' : '–';
        document.getElementById('summary-tanggal').textContent  = tgl ? formatTanggal(tgl) : '–';
        document.getElementById('summary-delivery').textContent = delivery && delivery.value === 'delivery' ? 'Antar ke Rumah' : 'Ambil Sendiri';
        document.getElementById('summary-payment').textContent  = getPaymentLabel(payment);
        document.getElementById('summary-total').textContent    = formatRupiah(harga * jumlah);
    }

    document.getElementById('product_id').addEventListener('change', updateSummary);
    document.getElementById('jumlah').addEventListener('input', updateSummary);
    document.getElementById('tanggal_ambil').addEventListener('change', updateSummary);
    paymentSelect.addEventListener('change', function () {
        updatePaymentDetailGroup();
        updateSummary();
    });
    deliveryRadios.forEach(function (radio) {
        radio.addEventListener('change', function () {
            updateDeliveryGroup();
            updateActiveLabels();
            updateSummary();
        });
    });

    // Inisialisasi saat halaman dimuat (untuk nilai old())
    updateDeliveryGroup();
    updatePaymentDetailGroup();
    updateActiveLabels();
    updateSummary();

    // Scroll ke field yang error
    var firstInvalid = document.querySelector('.is-invalid');
    if (firstInvalid) {
        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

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
            threshold: 0.50,
            rootMargin: '0px 0px -50px 0px'
        });

        elements.forEach(function (el) {
            observer.observe(el);
        });
    })();
</script>
@endsection
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_pesanan',
        'nama_pelanggan',
        'no_hp',
        'product_id',
        'jumlah',
        'tanggal_ambil',
        'delivery_type',
        'delivery_address',
        'payment_method',
        'payment_detail',
        'total_harga',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_ambil' => 'date',
        'total_harga' => 'decimal:0',
    ];

    // Status constants
    const STATUS_MENUNGGU  = 'menunggu';
    const STATUS_DIPROSES  = 'diproses';
    const STATUS_SELESAI   = 'selesai';

    public static $statusList = [
        self::STATUS_MENUNGGU => 'Menunggu',
        self::STATUS_DIPROSES => 'Diproses',
        self::STATUS_SELESAI  => 'Selesai',
    ];

    /**
     * Relasi: Pesanan milik satu produk
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Badge warna status untuk UI
     */
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            self::STATUS_MENUNGGU => 'warning',
            self::STATUS_DIPROSES => 'info',
            self::STATUS_SELESAI  => 'success',
            default               => 'secondary',
        };
    }

    /**
     * Label status dalam bahasa Indonesia
     */
    public function getStatusLabelAttribute(): string
    {
        return self::$statusList[$this->status] ?? 'Tidak Diketahui';
    }

    public function getStatusMessageAttribute(): string
    {
        return match($this->status) {
            self::STATUS_MENUNGGU => 'Pesanan Anda sudah diterima dan akan segera diproses.',
            self::STATUS_DIPROSES => $this->delivery_type === 'delivery'
                ? 'Pesanan Anda sedang dipersiapkan dan akan segera dikirimkan.'
                : 'Pesanan Anda sedang dipersiapkan. Silakan ambil di lokasi sesuai jadwal.',
            self::STATUS_SELESAI => $this->delivery_type === 'delivery'
                ? 'Pesanan selesai. Tim kami akan segera mengantarkan pesanan ke alamat Anda.'
                : 'Pesanan selesai. Silakan ambil pesanan Anda di tempat sesuai informasi yang diberikan.',
            default => 'Status pesanan belum tersedia. Silakan hubungi kami untuk informasi lebih lanjut.',
        };
    }

    /**
     * Total harga pesanan
     */
    public function getTotalHargaAttribute(): int
    {
        return $this->jumlah * ($this->product->harga ?? 0);
    }

    public function getTotalHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }
}
<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create(Request $request)
    {
        $products = Product::latest()->get();
        $selectedProductId = $request->old('product_id');

        return view('public.order', compact('products', 'selectedProductId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1|max:100',
            'tanggal_ambil' => 'exclude_unless:delivery_type,pickup|required|date|after_or_equal:' . now()->addDay()->toDateString(),
            'delivery_type' => 'required|in:pickup,delivery',
            'delivery_address' => 'exclude_unless:delivery_type,delivery|required|string|max:1000',
            'payment_method' => 'required|in:BRI,BCA,MANDIRI,GOPAY,OVO,CASH',
            'payment_detail' => 'exclude_unless:payment_method,BRI,BCA,MANDIRI,GOPAY,OVO|required|string|max:255',
        ]);

        if ($validated['delivery_type'] !== 'delivery') {
            $validated['delivery_address'] = null;
        }

        if ($validated['delivery_type'] === 'delivery') {
            $validated['tanggal_ambil'] = null;
        }

        if ($validated['payment_method'] === 'CASH') {
            $validated['payment_detail'] = null;
        }

        $validated['status'] = Order::STATUS_MENUNGGU;
        $validated['kode_pesanan'] = 'PO' . strtoupper(Str::random(8));

        $product = Product::findOrFail($validated['product_id']);
        $validated['total_harga'] = $product->harga * $validated['jumlah'];

        Order::create($validated);

        return redirect()->route('order.create')
            ->with('success', 'Pesanan Anda telah dikirim. Kami akan menghubungi Anda segera.')
            ->with('kode_pesanan', $validated['kode_pesanan']);
    }

    public function check(Request $request)
    {
        $kodePesanan = old('kode_pesanan', $request->query('kode_pesanan'));
        return view('public.order-check', compact('kodePesanan'));
    }

    public function lookup(Request $request)
    {
        $validated = $request->validate([
            'kode_pesanan' => 'required|string|max:50',
        ]);

        $order = Order::with('product')
            ->where('kode_pesanan', trim($validated['kode_pesanan']))
            ->first();

        if (! $order) {
            return back()
                ->withErrors(['kode_pesanan' => 'Kode pesanan tidak ditemukan. Periksa kembali kode yang Anda masukkan.'])
                ->withInput();
        }

        return view('public.order-check', compact('order'));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Daftar semua pesanan dengan filter status
     */
    public function index(Request $request)
    {
        $query = Order::with('product')->latest();

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal ambil
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_ambil', $request->tanggal);
        }

        // Pencarian nama pelanggan
        if ($request->filled('search')) {
            $query->where('nama_pelanggan', 'like', '%' . $request->search . '%');
        }

        $orders = $query->paginate(15)->withQueryString();

        $statusList = Order::$statusList;

        return view('admin.orders.index', compact('orders', 'statusList'));
    }

    /**
     * Detail satu pesanan
     */
    public function show(Order $order)
    {
        $order->load('product');
        $statusList = Order::$statusList;
        return view('admin.orders.show', compact('order', 'statusList'));
    }

    /**
     * Update status pesanan
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status tidak valid.',
        ]);

        $statusLama = $order->status_label;
        $order->update(['status' => $request->status]);
        $statusBaru = $order->fresh()->status_label;

        return redirect()->back()
            ->with('success', "Status pesanan #" . str_pad($order->id, 4, '0', STR_PAD_LEFT) .
                " diubah dari '{$statusLama}' menjadi '{$statusBaru}'.");
    }

    /**
     * Hapus pesanan
     */
    public function destroy(Order $order)
    {
        $idPesanan = str_pad($order->id, 4, '0', STR_PAD_LEFT);
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', "Pesanan #{$idPesanan} berhasil dihapus.");
    }
}
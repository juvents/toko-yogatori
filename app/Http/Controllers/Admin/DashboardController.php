<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard dengan statistik
     */
    public function index()
    {
        $stats = [
            'total_pesanan'   => Order::count(),
            'pesanan_hari_ini' => Order::whereDate('created_at', today())->count(),
            'total_produk'    => Product::count(),
            'pesanan_menunggu' => Order::where('status', Order::STATUS_MENUNGGU)->count(),
            'pesanan_diproses' => Order::where('status', Order::STATUS_DIPROSES)->count(),
            'pesanan_selesai'  => Order::where('status', Order::STATUS_SELESAI)->count(),
        ];

        // 5 pesanan terbaru
        $pesananTerbaru = Order::with('product')
            ->latest()
            ->take(5)
            ->get();

        // ─── DATA PENDAPATAN (Income) ───

        // Weekly (7 hari terakhir)
        $weeklyData = Order::where('status', Order::STATUS_SELESAI)
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_harga) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('total', 'date')
            ->all();

        // Siapkan label dan value untuk chart mingguan
        $chartMingguan = [
            'labels' => [],
            'values' => []
        ];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $label = now()->subDays($i)->translatedFormat('D, d M');
            $chartMingguan['labels'][] = $label;
            $chartMingguan['values'][] = (int) ($weeklyData[$date] ?? 0);
        }

        // Monthly (Tahun ini per bulan)
        $monthlyData = Order::where('status', Order::STATUS_SELESAI)
            ->whereYear('created_at', now()->year)
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(total_harga) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->all();

        $chartBulanan = [
            'labels' => [],
            'values' => []
        ];
        for ($m = 1; $m <= 12; $m++) {
            $label = Carbon::create(now()->year, $m, 1)->translatedFormat('M');
            $chartBulanan['labels'][] = $label;
            $chartBulanan['values'][] = (int) ($monthlyData[$m] ?? 0);
        }

        // Yearly (5 tahun terakhir)
        $yearlyData = Order::where('status', Order::STATUS_SELESAI)
            ->where('created_at', '>=', now()->subYears(4)->startOfYear())
            ->select(DB::raw('YEAR(created_at) as year'), DB::raw('SUM(total_harga) as total'))
            ->groupBy('year')
            ->orderBy('year')
            ->get()
            ->pluck('total', 'year')
            ->all();

        $chartTahunan = [
            'labels' => [],
            'values' => []
        ];
        for ($y = now()->year - 4; $y <= now()->year; $y++) {
            $chartTahunan['labels'][] = (string) $y;
            $chartTahunan['values'][] = (int) ($yearlyData[$y] ?? 0);
        }

        // ─── TOP SELLING PRODUCTS ───
        $topProducts = Order::where('status', Order::STATUS_SELESAI)
            ->select('product_id', DB::raw('SUM(jumlah) as total_sold'))
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(3)
            ->with('product')
            ->get();

        return view('admin.dashboard', compact(
            'stats', 
            'pesananTerbaru', 
            'chartMingguan', 
            'chartBulanan', 
            'chartTahunan',
            'topProducts'
        ));
    }
}
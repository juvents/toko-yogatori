<?php
// =============================================
// app/Http/Controllers/Public/HomeController.php
// =============================================

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 3 produk terbaru untuk ditampilkan di beranda
        $featuredProducts = Product::latest()->take(3)->get();
        $productCount = Product::count();
        $orderCount = Order::count();
        $completedOrders = Order::where('status', Order::STATUS_SELESAI)->count();
        
        // Ambil background image dari config
        $heroBackgroundImage = config('hero.hero.background_image');

        return view('public.home', compact(
            'featuredProducts',
            'productCount',
            'orderCount',
            'completedOrders',
            'heroBackgroundImage'
        ));
    }
}
<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Dashboard extends Component
{
    public $totalSales;
    public $totalOrders;
    public $totalProducts;
    public $totalCustomers;
    public $recentOrders;
    public $salesChart;
    public $topProducts;

    public function mount()
    {
        $this->totalSales = Order::where('payment_status', Order::PAYMENT_PAID)
            ->sum('total_amount');

        $this->totalOrders = Order::count();
        $this->totalProducts = Product::count();
        $this->totalCustomers = User::where('is_admin', false)->count();

        $this->recentOrders = Order::with(['user', 'items'])
            ->latest()
            ->take(5)
            ->get();

        // Get sales data for the last 7 days
        $this->salesChart = Order::where('payment_status', Order::PAYMENT_PAID)
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total')
            )
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'total' => (float) $item->total
                ];
            });

        // Get top 5 selling products
        $this->topProducts = Product::withCount(['orderItems as total_sold' => function ($query) {
                $query->whereHas('order', function ($q) {
                    $q->where('payment_status', Order::PAYMENT_PAID);
                });
            }])
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.dashboard');
    }
}
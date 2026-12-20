<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $from = Carbon::parse($request->input('dari', now()->subDays(29)->toDateString()))->startOfDay();
        $to = Carbon::parse($request->input('sampai', now()->toDateString()))->endOfDay();
        $range = [$from, $to];

        $orders = Order::whereBetween('created_at', $range);
        $revenue = (int) (clone $orders)->sum('total');
        $orderCount = (clone $orders)->count();

        $itemsInRange = fn ($q) => $q->whereBetween('created_at', $range);

        $daily = Order::selectRaw('DATE(created_at) as day, COUNT(*) as orders, SUM(total) as revenue')
            ->whereBetween('created_at', $range)->groupBy('day')->orderBy('day')->get();

        return view('admin.reports.index', [
            'from' => $from,
            'to' => $to,
            'revenue' => $revenue,
            'orderCount' => $orderCount,
            'average' => $orderCount ? intdiv($revenue, $orderCount) : 0,
            'itemsSold' => (int) OrderItem::whereHas('order', $itemsInRange)->sum('quantity'),
            'daily' => $daily,
            'maxDaily' => (int) $daily->max('revenue'),
            'topProducts' => OrderItem::selectRaw('product_name, SUM(quantity) as qty, SUM(subtotal) as revenue')
                ->whereHas('order', $itemsInRange)->groupBy('product_name')->orderByDesc('qty')->limit(10)->get(),
            'recentOrders' => Order::withCount('items')->whereBetween('created_at', $range)->latest()->limit(15)->get(),
        ]);
    }
}

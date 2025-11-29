<?php namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\ReceiptItem;

class ProductInventoryController extends Controller
{
    public function profitDashboard(Request $request)
    {
        // ✅ Automatically use current month/year if not selected
        $selectedMonth = $request->get('month');
        $selectedYear = $request->get('year');

        $month = $selectedMonth ? $selectedMonth : date('m');
        $year = $selectedYear ? $selectedYear : date('Y');

        // ✅ Filter by month & year (auto current if none selected)
        $items = ReceiptItem::whereRaw('YEAR(created_at) = ?', [$year])
            ->whereRaw('MONTH(created_at) = ?', [$month])
            ->get();

        $dailyProfits = [];
        $monthlyProfits = [];
        $brandProfits = [];

        $totalSales = 0;
        $totalCost = 0;

        foreach ($items as $item) {
            $profit = ($item->price - $item->cost_price) * $item->quantity;

            $date = date('Y-m-d', strtotime($item->created_at));
            $monthKey = date('Y-m', strtotime($item->created_at));
            $brand = $item->brand ? $item->brand : 'Unknown';

            if (!isset($dailyProfits[$date])) $dailyProfits[$date] = 0;
            if (!isset($monthlyProfits[$monthKey])) $monthlyProfits[$monthKey] = 0;
            if (!isset($brandProfits[$brand])) $brandProfits[$brand] = 0;

            $dailyProfits[$date] += $profit;
            $monthlyProfits[$monthKey] += $profit;
            $brandProfits[$brand] += $profit;

            $totalSales += $item->price * $item->quantity;
            $totalCost += $item->cost_price * $item->quantity;
        }

        $totalProfit = $totalSales - $totalCost;

        return view('product-inventory.index', compact(
            'items',
            'dailyProfits',
            'monthlyProfits',
            'brandProfits',
            'totalProfit',
            'totalSales',
            'totalCost',
            'month',
            'year'
        ));
    }
}

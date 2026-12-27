<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\IncomingItem;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Models\OutgoingItem;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the enterprise analytics inventory dashboard.
     */
    public function index(Request $request): View
    {
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // 1. Core Summary Statistics
        $stats = [
            'total_items' => Item::count(),
            'total_stock' => (int) Item::sum('quantity'),
            'available_stock' => (int) Item::where('status', 'tersedia')->sum('quantity'),
            'borrowed_stock' => (int) Item::where('status', 'dipinjam')->sum('quantity'),
            'maintenance_count' => Item::whereIn('condition', ['rusak_ringan', 'rusak_berat', 'dalam_perbaikan'])->count(),
            'incoming_this_month' => (int) IncomingItem::whereMonth('transaction_date', $currentMonth)
                ->whereYear('transaction_date', $currentYear)
                ->sum('quantity'),
            'outgoing_this_month' => (int) OutgoingItem::whereMonth('transaction_date', $currentMonth)
                ->whereYear('transaction_date', $currentYear)
                ->sum('quantity'),
            'total_categories' => Category::count(),
            'total_locations' => Location::count(),
            'total_suppliers' => Supplier::count(),
            'active_borrowings' => Borrowing::active()->count(),
            'overdue_borrowings' => Borrowing::overdue()->count(),
            'recent_movements' => ItemMovement::count(),
        ];

        // 2. Chart.js Data: Monthly Trend (Last 6 Months: Incoming vs Outgoing)
        $months = [];
        $incomingMonthly = [];
        $outgoingMonthly = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthNum = $date->month;
            $yearNum = $date->year;
            $months[] = $date->translatedFormat('M Y');

            $incomingMonthly[] = (int) IncomingItem::whereMonth('transaction_date', $monthNum)
                ->whereYear('transaction_date', $yearNum)
                ->sum('quantity');

            $outgoingMonthly[] = (int) OutgoingItem::whereMonth('transaction_date', $monthNum)
                ->whereYear('transaction_date', $yearNum)
                ->sum('quantity');
        }

        $trendChart = [
            'labels' => $months,
            'incoming' => $incomingMonthly,
            'outgoing' => $outgoingMonthly,
        ];

        // 3. Chart.js Data: Condition Distribution (Doughnut Chart)
        $conditions = [
            'Baik' => Item::where('condition', 'baik')->count(),
            'Rusak Ringan' => Item::where('condition', 'rusak_ringan')->count(),
            'Rusak Berat' => Item::where('condition', 'rusak_berat')->count(),
            'Dalam Perbaikan' => Item::where('condition', 'dalam_perbaikan')->count(),
            'Hilang' => Item::where('condition', 'hilang')->count(),
        ];

        $conditionChart = [
            'labels' => array_keys($conditions),
            'data' => array_values($conditions),
        ];

        // 4. Chart.js Data: Stock per Category (Bar Chart)
        $categoriesData = Category::withCount('items')
            ->orderBy('name')
            ->take(8)
            ->get();

        $categoryChart = [
            'labels' => $categoriesData->pluck('name')->toArray(),
            'data' => $categoriesData->pluck('items_count')->toArray(),
        ];

        // Batas minimum stok dinamis dari pengaturan sistem
        $threshold = (int) setting('low_stock_threshold', 2);

        // 5. Low Stock Alert Widget (Stok <= $threshold                                                                                                                             dan status tersedia)
        $lowStockItems = Item::with(['category', 'location'])
            ->where('quantity', '<=', $threshold)
            ->where('status', 'tersedia')
            ->orderBy('quantity')
            ->take(5)
            ->get();

        // 6. Recent Activity Feed (8 latest audit entries)
        $recentActivities = ActivityLog::with('user')
            ->latest('created_at')
            ->take(8)
            ->get();

        // 7. Recent Items added
        $recentItems = Item::with(['category', 'location'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'stats',
            'trendChart',
            'conditionChart',
            'categoryChart',
            'lowStockItems',
            'recentActivities',
            'recentItems'
        ));
    }
}

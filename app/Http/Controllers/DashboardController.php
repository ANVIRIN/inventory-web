<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the enterprise inventory dashboard.
     */
    public function index(Request $request): View
    {
        $stats = [
            'total_items' => Item::count(),
            'total_stock' => Item::sum('quantity'),
            'total_categories' => Category::count(),
            'total_locations' => Location::count(),
            'total_suppliers' => Supplier::count(),
            'active_borrowings' => Borrowing::active()->count(),
            'overdue_borrowings' => Borrowing::overdue()->count(),
            'recent_movements' => ItemMovement::count(),
        ];

        // 5 most recent ICT inventory items with relations
        $recentItems = Item::with(['category', 'location'])
            ->latest()
            ->take(5)
            ->get();

        // 5 most recent activity audit logs
        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentItems', 'recentActivities'));
    }
}
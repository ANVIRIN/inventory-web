<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    /**
     * Display a listing of immutable system activity logs (Audit Trail).
     */
    public function index(Request $request): View
    {
        $query = ActivityLog::with('user');

        // Filter by user
        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        // Filter by module
        if ($module = $request->input('module')) {
            $query->where('module', $module);
        }

        // Filter by action
        if ($action = $request->input('action')) {
            $query->where('action', strtoupper($action));
        }

        // Filter by search query (description or IP address)
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by date range
        if ($startDate = $request->input('start_date')) {
            $query->whereDate('created_at', '>=', Carbon::parse($startDate)->startOfDay());
        }

        if ($endDate = $request->input('end_date')) {
            $query->whereDate('created_at', '<=', Carbon::parse($endDate)->endOfDay());
        }

        $logs = $query->latest('created_at')->paginate(20)->withQueryString();

        // Statistical summary for audit overview
        $today = Carbon::today();
        $summary = [
            'total_logs' => ActivityLog::count(),
            'today_logs' => ActivityLog::whereDate('created_at', $today)->count(),
            'auth_logs' => ActivityLog::whereIn('action', ['LOGIN', 'LOGOUT'])->count(),
            'transaction_logs' => ActivityLog::whereIn('module', ['incoming', 'outgoing', 'movement', 'borrowing'])->count(),
            'critical_mutations' => ActivityLog::whereIn('action', ['DELETE', 'UPDATE'])->count(),
        ];

        $users = User::orderBy('name')->get();
        $modules = ActivityLog::select('module')->distinct()->orderBy('module')->pluck('module');

        return view('activity-logs.index', compact('logs', 'summary', 'users', 'modules'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Http\Requests\BorrowingRequest;
use App\Models\Borrowing;
use App\Models\Item;
use App\Services\BorrowingService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    public function __construct(
        protected BorrowingService $borrowingService
    ) {}

    /**
     * Display a listing of borrowings with status tabs and search.
     */
    public function index(Request $request): View
    {
        // Auto-check and update any overdue items
        $this->borrowingService->checkOverdueBorrowings();

        $query = Borrowing::with('item.category');

        // Filter status tab
        $statusTab = $request->input('status', 'all');
        if ($statusTab === 'borrowed') {
            $query->where('status', 'borrowed');
        } elseif ($statusTab === 'overdue') {
            $query->where('status', 'overdue');
        } elseif ($statusTab === 'returned') {
            $query->where('status', 'returned');
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('borrowing_code', 'LIKE', "%{$search}%")
                    ->orWhere('borrower', 'LIKE', "%{$search}%")
                    ->orWhere('department', 'LIKE', "%{$search}%")
                    ->orWhereHas('item', function ($iq) use ($search) {
                        $iq->where('name', 'LIKE', "%{$search}%")
                            ->orWhere('item_code', 'LIKE', "%{$search}%");
                    });
            });
        }

        $borrowings = $query->latest('borrow_date')->latest('id')->paginate(10)->withQueryString();

        $stats = [
            'total' => Borrowing::count(),
            'active' => Borrowing::where('status', 'borrowed')->count(),
            'overdue' => Borrowing::where('status', 'overdue')->count(),
            'returned' => Borrowing::where('status', 'returned')->count(),
        ];

        return view('borrowings.index', compact('borrowings', 'stats', 'statusTab'));
    }

    /**
     * Show the form for creating a new borrowing record.
     */
    public function create(): View
    {
        $items = Item::where('quantity', '>', 0)->orderBy('name')->get();

        return view('borrowings.create', compact('items'));
    }

    /**
     * Store a newly created borrowing in database.
     */
    public function store(BorrowingRequest $request): RedirectResponse
    {
        try {
            $borrowing = $this->borrowingService->borrow($request->validated());

            return redirect()->route('borrowings.index')
                ->with('success', "Peminjaman perangkat [Kode: {$borrowing->borrowing_code}] untuk {$borrowing->borrower} berhasil dicatat.");
        } catch (InsufficientStockException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            return back()->withInput()->with('error', "Gagal mencatat peminjaman: {$e->getMessage()}");
        }
    }

    /**
     * Mark borrowed item as returned and restore physical stock.
     */
    public function returnItem(Request $request, Borrowing $borrowing): RedirectResponse
    {
        $request->validate([
            'return_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        try {
            $this->borrowingService->returnItem(
                $borrowing,
                $request->input('return_date', Carbon::now()->toDateString()),
                $request->input('notes')
            );

            return redirect()->route('borrowings.index')
                ->with('success', "Perangkat [Kode: {$borrowing->borrowing_code}] berhasil dikembalikan ke inventaris fisik.");
        } catch (\Exception $e) {
            return back()->with('error', "Gagal memproses pengembalian: {$e->getMessage()}");
        }
    }

    /**
     * Cancel an active borrowing request.
     */
    public function cancel(Request $request, Borrowing $borrowing): RedirectResponse
    {
        $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $this->borrowingService->cancelBorrowing(
                $borrowing,
                $request->input('reason', 'Dibatalkan oleh administrator')
            );

            return redirect()->route('borrowings.index')
                ->with('success', "Permohonan peminjaman [{$borrowing->borrowing_code}] telah dibatalkan dan stok dikembalikan.");
        } catch (\Exception $e) {
            return back()->with('error', "Gagal membatalkan peminjaman: {$e->getMessage()}");
        }
    }
}
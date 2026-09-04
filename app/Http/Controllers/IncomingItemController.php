<?php

namespace App\Http\Controllers;

use App\Http\Requests\IncomingItemRequest;
use App\Models\IncomingItem;
use App\Models\Item;
use App\Models\Supplier;
use App\Services\InventoryService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IncomingItemController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    /**
     * Display a paginated listing of incoming transactions.
     */
    public function index(Request $request): View
    {
        $query = IncomingItem::with(['item.category', 'supplier']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'LIKE', "%{$search}%")
                    ->orWhere('purchase_order', 'LIKE', "%{$search}%")
                    ->orWhere('invoice_number', 'LIKE', "%{$search}%")
                    ->orWhere('received_by', 'LIKE', "%{$search}%")
                    ->orWhereHas('item', function ($iq) use ($search) {
                        $iq->where('name', 'LIKE', "%{$search}%")
                            ->orWhere('item_code', 'LIKE', "%{$search}%");
                    });
            });
        }

        if ($supplierId = $request->input('supplier_id')) {
            $query->where('supplier_id', $supplierId);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('transaction_date', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('transaction_date', '<=', $dateTo);
        }

        $incomingItems = $query->latest('transaction_date')->latest('id')->paginate(10)->withQueryString();

        $stats = [
            'total_transactions' => IncomingItem::count(),
            'total_quantity' => IncomingItem::sum('quantity'),
            'this_month' => IncomingItem::whereMonth('transaction_date', Carbon::now()->month)
                ->whereYear('transaction_date', Carbon::now()->year)
                ->sum('quantity'),
        ];

        $suppliers = Supplier::orderBy('name')->get();

        return view('incoming.index', compact('incomingItems', 'stats', 'suppliers'));
    }

    /**
     * Show the form for recording incoming item.
     */
    public function create(): View
    {
        $items = Item::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('incoming.create', compact('items', 'suppliers'));
    }

    /**
     * Store incoming item transaction and increment stock.
     */
    public function store(IncomingItemRequest $request): RedirectResponse
    {
        try {
            $incoming = $this->inventoryService->recordIncomingItem($request->validated());

            return redirect()->route('incoming.index')
                ->with('success', "Transaksi pengadaan barang masuk [{$incoming->transaction_code}] berhasil disimpan (+{$incoming->quantity} unit ditambahkan ke stok).");
        } catch (\Exception $e) {
            return back()->withInput()->with('error', "Gagal mencatat barang masuk: {$e->getMessage()}");
        }
    }

    /**
     * Revert and delete incoming transaction (deducts stock).
     */
    public function destroy(IncomingItem $incoming): RedirectResponse
    {
        try {
            $this->inventoryService->deleteIncomingItem($incoming);

            return redirect()->route('incoming.index')
                ->with('success', "Transaksi barang masuk berhasil dibatalkan dan stok telah dikurangi kembali.");
        } catch (\Exception $e) {
            return back()->with('error', "Gagal membatalkan transaksi: {$e->getMessage()}");
        }
    }
}
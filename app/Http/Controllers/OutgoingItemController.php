<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Http\Requests\OutgoingItemRequest;
use App\Models\Item;
use App\Models\OutgoingItem;
use App\Services\InventoryService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OutgoingItemController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    /**
     * Display a listing of outgoing distribution transactions.
     */
    public function index(Request $request): View
    {
        $query = OutgoingItem::with(['item.category', 'item.location']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'LIKE', "%{$search}%")
                    ->orWhere('destination', 'LIKE', "%{$search}%")
                    ->orWhere('recipient', 'LIKE', "%{$search}%")
                    ->orWhere('purpose', 'LIKE', "%{$search}%")
                    ->orWhereHas('item', function ($iq) use ($search) {
                        $iq->where('name', 'LIKE', "%{$search}%")
                            ->orWhere('item_code', 'LIKE', "%{$search}%");
                    });
            });
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('transaction_date', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('transaction_date', '<=', $dateTo);
        }

        $outgoingItems = $query->latest('transaction_date')->latest('id')->paginate(10)->withQueryString();

        $stats = [
            'total_transactions' => OutgoingItem::count(),
            'total_quantity' => OutgoingItem::sum('quantity'),
            'this_month' => OutgoingItem::whereMonth('transaction_date', Carbon::now()->month)
                ->whereYear('transaction_date', Carbon::now()->year)
                ->sum('quantity'),
        ];

        return view('outgoing.index', compact('outgoingItems', 'stats'));
    }

    /**
     * Show the form for recording outgoing item.
     */
    public function create(): View
    {
        // Load items with current available stock
        $items = Item::where('quantity', '>', 0)->orderBy('name')->get();

        return view('outgoing.create', compact('items'));
    }

    /**
     * Store outgoing transaction and decrement stock atomically.
     */
    public function store(OutgoingItemRequest $request): RedirectResponse
    {
        try {
            $outgoing = $this->inventoryService->recordOutgoingItem($request->validated());

            return redirect()->route('outgoing.index')
                ->with('success', "Transaksi pengeluaran barang [{$outgoing->transaction_code}] berhasil diproses (-{$outgoing->quantity} unit dialokasikan ke {$outgoing->destination}).");
        } catch (InsufficientStockException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            return back()->withInput()->with('error', "Gagal memproses pengeluaran barang: {$e->getMessage()}");
        }
    }

    /**
     * Revert and delete outgoing transaction (restores stock).
     */
    public function destroy(OutgoingItem $outgoing): RedirectResponse
    {
        try {
            $this->inventoryService->deleteOutgoingItem($outgoing);

            return redirect()->route('outgoing.index')
                ->with('success', "Transaksi pengeluaran barang dibatalkan dan kuantitas unit telah dikembalikan ke stok fisik.");
        } catch (\Exception $e) {
            return back()->with('error', "Gagal membatalkan transaksi pengeluaran: {$e->getMessage()}");
        }
    }
}
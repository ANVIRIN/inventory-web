<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\IncomingItem;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Models\OutgoingItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Perform global multi-entity asynchronous search.
     */
    public function search(Request $request): JsonResponse
    {
        $query = trim($request->input('q', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([
                'items' => [],
                'locations' => [],
                'categories' => [],
                'transactions' => [],
                'total_results' => 0,
            ]);
        }

        // 1. Search in Items (by name, item_code, serial_number, brand, model)
        $items = Item::with(['location', 'category'])
            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('item_code', 'LIKE', "%{$query}%")
                    ->orWhere('serial_number', 'LIKE', "%{$query}%")
                    ->orWhere('brand', 'LIKE', "%{$query}%")
                    ->orWhere('model', 'LIKE', "%{$query}%");
            })
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->name,
                    'code' => $item->item_code,
                    'subtitle' => "SN: " . ($item->serial_number ?: '-') . " • " . ($item->location->name ?? 'Tanpa Lokasi'),
                    'badge' => $item->status_label,
                    'url' => route('items.show', $item->id),
                ];
            });

        // 2. Search in Locations
        $locations = Location::withCount('items')
            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('building', 'LIKE', "%{$query}%")
                    ->orWhere('room', 'LIKE', "%{$query}%");
            })
            ->take(3)
            ->get()
            ->map(function ($loc) {
                return [
                    'id' => $loc->id,
                    'title' => $loc->name,
                    'code' => $loc->building ?: 'Gedung TIK',
                    'subtitle' => $loc->room ? "Ruang: {$loc->room}" : 'Lokasi Diskominfo',
                    'badge' => "{$loc->items_count} Perangkat",
                    'url' => route('locations.index', ['search' => $loc->name]),
                ];
            });

        // 3. Search in Categories
        $categories = Category::withCount('items')
            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('code', 'LIKE', "%{$query}%");
            })
            ->take(3)
            ->get()
            ->map(function ($cat) {
                return [
                    'id' => $cat->id,
                    'title' => $cat->name,
                    'code' => $cat->code,
                    'subtitle' => "Kategori Aset Perangkat TIK",
                    'badge' => "{$cat->items_count} Perangkat",
                    'url' => route('categories.index', ['search' => $cat->code]),
                ];
            });

        // 4. Search in Transactions (Incoming, Outgoing, Movements, Borrowings)
        $transactions = collect();

        // Incoming
        $incoming = IncomingItem::with('item')
            ->where(function ($q) use ($query) {
                $q->where('transaction_code', 'LIKE', "%{$query}%")
                    ->orWhere('invoice_number', 'LIKE', "%{$query}%");
            })
            ->take(2)
            ->get()
            ->map(function ($inc) {
                return [
                    'title' => "Pengadaan: {$inc->transaction_code}",
                    'code' => $inc->transaction_code,
                    'subtitle' => "Barang: " . ($inc->item->name ?? '-') . " (+{$inc->quantity})",
                    'badge' => 'Masuk',
                    'url' => route('incoming.index', ['search' => $inc->transaction_code]),
                ];
            });
        $transactions = $transactions->concat($incoming);

        // Outgoing
        $outgoing = OutgoingItem::with('item')
            ->where(function ($q) use ($query) {
                $q->where('transaction_code', 'LIKE', "%{$query}%")
                    ->orWhere('recipient', 'LIKE', "%{$query}%")
                    ->orWhere('destination', 'LIKE', "%{$query}%");
            })
            ->take(2)
            ->get()
            ->map(function ($out) {
                return [
                    'title' => "Distribusi: {$out->transaction_code}",
                    'code' => $out->transaction_code,
                    'subtitle' => "Ke: {$out->destination} ({$out->recipient})",
                    'badge' => 'Keluar',
                    'url' => route('outgoing.index', ['search' => $out->transaction_code]),
                ];
            });
        $transactions = $transactions->concat($outgoing);

        // Movements
        $movements = ItemMovement::with('item')
            ->where('reference_number', 'LIKE', "%{$query}%")
            ->take(2)
            ->get()
            ->map(function ($mov) {
                return [
                    'title' => "Mutasi: {$mov->reference_number}",
                    'code' => $mov->reference_number,
                    'subtitle' => "Perangkat: " . ($mov->item->name ?? '-'),
                    'badge' => 'Mutasi',
                    'url' => route('movements.index', ['search' => $mov->reference_number]),
                ];
            });
        $transactions = $transactions->concat($movements);

        // Borrowings
        $borrowings = Borrowing::with('item')
            ->where(function ($q) use ($query) {
                $q->where('borrowing_code', 'LIKE', "%{$query}%")
                    ->orWhere('borrower', 'LIKE', "%{$query}%");
            })
            ->take(2)
            ->get()
            ->map(function ($brw) {
                return [
                    'title' => "Pinjam: {$brw->borrowing_code}",
                    'code' => $brw->borrowing_code,
                    'subtitle' => "Oleh: {$brw->borrower} ({$brw->department})",
                    'badge' => $brw->status_label,
                    'url' => route('borrowings.index', ['search' => $brw->borrowing_code]),
                ];
            });
        $transactions = $transactions->concat($borrowings);

        $totalResults = $items->count() + $locations->count() + $categories->count() + $transactions->count();

        return response()->json([
            'items' => $items,
            'locations' => $locations,
            'categories' => $categories,
            'transactions' => $transactions->take(5)->values(),
            'total_results' => $totalResults,
        ]);
    }
}
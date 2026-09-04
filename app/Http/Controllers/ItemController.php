<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    /**
     * Display a paginated listing of items with search & advanced filters.
     */
    public function index(Request $request): View
    {
        $query = Item::with(['category', 'location']);

        // Keyword Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('item_code', 'LIKE', "%{$search}%")
                    ->orWhere('serial_number', 'LIKE', "%{$search}%")
                    ->orWhere('brand', 'LIKE', "%{$search}%")
                    ->orWhere('model', 'LIKE', "%{$search}%")
                    ->orWhere('responsible_person', 'LIKE', "%{$search}%");
            });
        }

        // Filters
        if ($catId = $request->input('category_id')) {
            $query->where('category_id', $catId);
        }

        if ($locId = $request->input('location_id')) {
            $query->where('location_id', $locId);
        }

        if ($cond = $request->input('condition')) {
            $query->where('condition', $cond);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $items = $query->latest()->paginate(10)->withQueryString();

        // Statistics for summary badges
        $summary = [
            'total' => Item::count(),
            'available' => Item::where('status', 'tersedia')->count(),
            'in_use' => Item::where('status', 'digunakan')->count(),
            'borrowed' => Item::where('status', 'dipinjam')->count(),
            'maintenance' => Item::whereIn('condition', ['rusak_ringan', 'rusak_berat', 'dalam_perbaikan'])->count(),
        ];

        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('items.index', compact('items', 'summary', 'categories', 'locations'));
    }

    /**
     * Show the form for creating a new ICT item.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('items.create', compact('categories', 'locations'));
    }

    /**
     * Store a newly created ICT item.
     */
    public function store(ItemRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Handle image upload if provided
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('items', 'public');
            $data['image'] = $path;
        }

        $item = $this->inventoryService->createItem($data);

        return redirect()->route('items.show', $item)
            ->with('success', "Perangkat TIK '{$item->name}' [{$item->item_code}] berhasil didaftarkan ke sistem.");
    }

    /**
     * Display item detailed specifications and unified chronological history timeline.
     */
    public function show(Item $item): View
    {
        $item->load([
            'category',
            'location',
            'incomingItems.supplier',
            'outgoingItems',
            'movements.fromLocation',
            'movements.toLocation',
            'movements.user',
            'borrowings',
        ]);

        // Build Chronological Unified History Timeline
        $timeline = collect();

        // 1. Initial Creation Event
        $timeline->push([
            'type' => 'creation',
            'title' => 'Pendaftaran Awal Aset',
            'date' => $item->created_at,
            'actor' => $item->responsible_person ?? 'Administrator TIK',
            'description' => "Perangkat didaftarkan ke sistem dengan stok awal {$item->quantity} {$item->unit}.",
            'badge' => 'Aset Baru',
            'badge_color' => 'brand',
        ]);

        // 2. Incoming Transactions
        foreach ($item->incomingItems as $in) {
            $timeline->push([
                'type' => 'incoming',
                'title' => "Penerimaan Pengadaan [{$in->transaction_code}]",
                'date' => $in->created_at ?? $in->transaction_date,
                'actor' => $in->received_by ?? ($in->supplier->name ?? 'Vendor'),
                'description' => "Penerimaan +{$in->quantity} unit. No Invoice: " . ($in->invoice_number ?? '-') . ". Catatan: " . ($in->notes ?? '-'),
                'badge' => 'Barang Masuk',
                'badge_color' => 'success',
            ]);
        }

        // 3. Outgoing Transactions
        foreach ($item->outgoingItems as $out) {
            $timeline->push([
                'type' => 'outgoing',
                'title' => "Pengeluaran Distribusi [{$out->transaction_code}]",
                'date' => $out->created_at ?? $out->transaction_date,
                'actor' => $out->issued_by ?? 'Admin Distribusi',
                'description' => "Pengeluaran -{$out->quantity} unit ke {$out->destination} untuk {$out->recipient}. Tujuan: " . ($out->purpose ?? '-'),
                'badge' => 'Barang Keluar',
                'badge_color' => 'danger',
            ]);
        }

        // 4. Movement Transactions
        foreach ($item->movements as $mut) {
            $from = $mut->fromLocation->name ?? 'Gudang/Asal';
            $to = $mut->toLocation->name ?? 'Tujuan';
            $timeline->push([
                'type' => 'movement',
                'title' => "Mutasi Antar Ruangan [{$mut->reference_number}]",
                'date' => $mut->created_at ?? $mut->movement_date,
                'actor' => $mut->user->name ?? 'Petugas Mutasi',
                'description' => "Pemindahan {$mut->quantity} unit dari '{$from}' menuju '{$to}'. Catatan: " . ($mut->notes ?? '-'),
                'badge' => 'Mutasi Lokasi',
                'badge_color' => 'info',
            ]);
        }

        // 5. Borrowing Transactions
        foreach ($item->borrowings as $brw) {
            $timeline->push([
                'type' => 'borrowing',
                'title' => "Peminjaman [{$brw->borrowing_code}]",
                'date' => $brw->created_at ?? $brw->borrow_date,
                'actor' => "{$brw->borrower} ({$brw->department})",
                'description' => "Peminjaman {$brw->quantity} unit. Status: {$brw->status_label}. " . ($brw->return_date ? "Dikembalikan pada: {$brw->return_date->format('d/m/Y')}" : "Estimasi kembali: " . ($brw->expected_return_date ? $brw->expected_return_date->format('d/m/Y') : '-')),
                'badge' => $brw->status === 'returned' ? 'Selesai Pinjam' : 'Sedang Dipinjam',
                'badge_color' => $brw->status === 'returned' ? 'gray' : ($brw->status === 'overdue' ? 'danger' : 'warning'),
            ]);
        }

        // Sort timeline descending (latest events first)
        $sortedTimeline = $timeline->sortByDesc('date')->values();

        return view('items.show', compact('item', 'sortedTimeline'));
    }

    /**
     * Show the form for editing an item.
     */
    public function edit(Item $item): View
    {
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('items.edit', compact('item', 'categories', 'locations'));
    }

    /**
     * Update an item in storage.
     */
    public function update(ItemRequest $request, Item $item): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image_file')) {
            // Remove old image if stored locally
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image_file')->store('items', 'public');
        }

        $this->inventoryService->updateItem($item, $data);

        return redirect()->route('items.show', $item)
            ->with('success', "Data perangkat TIK '{$item->name}' berhasil diperbarui.");
    }

    /**
     * Remove the specified item from storage.
     */
    public function destroy(Item $item): RedirectResponse
    {
        $name = $item->name;
        $code = $item->item_code;

        try {
            $this->inventoryService->deleteItem($item);
            return redirect()->route('items.index')
                ->with('success', "Perangkat TIK '{$name}' [{$code}] berhasil dihapus dari inventaris.");
        } catch (\Exception $e) {
            return back()->with('error', "Gagal menghapus perangkat: {$e->getMessage()}");
        }
    }

    /**
     * Display printable asset label sticker.
     */
    public function printLabel(Item $item): View
    {
        $item->load(['category', 'location']);
        $qrCodeSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(130)
            ->margin(1)
            ->errorCorrection('H')
            ->generate(route('items.show', $item->id));

        return view('items.print-label', compact('item', 'qrCodeSvg'));
    }

    /**
     * Download standalone high-resolution SVG QR Code file.
     */
    public function downloadQrCode(Item $item)
    {
        $qrSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size(400)
            ->margin(1)
            ->errorCorrection('H')
            ->generate(route('items.show', $item->id));

        return response($qrSvg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="QR-' . $item->item_code . '.svg"',
        ]);
    }
}
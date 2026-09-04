<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    /**
     * Display a listing of suppliers / vendors.
     */
    public function index(Request $request): View
    {
        $query = Supplier::withCount('incomingItems');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('contact_person', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('address', 'LIKE', "%{$search}%");
            });
        }

        $suppliers = $query->orderBy('name')->paginate(10)->withQueryString();

        $stats = [
            'total' => Supplier::count(),
            'total_transacted' => Supplier::has('incomingItems')->count(),
        ];

        return view('suppliers.index', compact('suppliers', 'stats'));
    }

    /**
     * Show the form for creating a new supplier.
     */
    public function create(): View
    {
        return view('suppliers.create');
    }

    /**
     * Store a newly created supplier in storage.
     */
    public function store(SupplierRequest $request): RedirectResponse
    {
        $supplier = Supplier::create($request->validated());

        $this->activityLogService->log(
            'CREATE',
            'suppliers',
            "Menambahkan rekanan/vendor baru: {$supplier->name}",
            $supplier
        );

        return redirect()->route('suppliers.index')
            ->with('success', "Rekanan / Vendor '{$supplier->name}' berhasil ditambahkan.");
    }

    /**
     * Show the form for editing the specified supplier.
     */
    public function edit(Supplier $supplier): View
    {
        return view('suppliers.edit', compact('supplier'));
    }

    /**
     * Update the specified supplier in storage.
     */
    public function update(SupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($request->validated());

        $this->activityLogService->log(
            'UPDATE',
            'suppliers',
            "Memperbarui data rekanan/vendor: {$supplier->name}",
            $supplier
        );

        return redirect()->route('suppliers.index')
            ->with('success', "Data Rekanan / Vendor '{$supplier->name}' berhasil diperbarui.");
    }

    /**
     * Remove the specified supplier from storage.
     */
    public function destroy(Supplier $supplier): RedirectResponse
    {
        $incomingCount = $supplier->incomingItems()->count();

        if ($incomingCount > 0) {
            return back()->with('error', "Rekanan '{$supplier->name}' tidak dapat dihapus karena tercatat dalam {$incomingCount} riwayat penerimaan barang.");
        }

        $name = $supplier->name;
        $supplier->delete();

        $this->activityLogService->log(
            'DELETE',
            'suppliers',
            "Menghapus rekanan/vendor: {$name}"
        );

        return redirect()->route('suppliers.index')
            ->with('success', "Rekanan / Vendor '{$name}' berhasil dihapus.");
    }
}
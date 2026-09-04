<?php

namespace App\Services;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\IncomingItem;
use App\Models\Item;
use App\Models\Location;
use App\Models\OutgoingItem;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ReportService
{
    /**
     * Build filtered dataset and statistics for reports.
     */
    public function generateReport(array $filters): array
    {
        $type = $filters['type'] ?? 'inventory';
        $dateFrom = !empty($filters['date_from']) ? Carbon::parse($filters['date_from'])->startOfDay() : null;
        $dateTo = !empty($filters['date_to']) ? Carbon::parse($filters['date_to'])->endOfDay() : null;

        return match ($type) {
            'incoming' => $this->generateIncomingReport($filters, $dateFrom, $dateTo),
            'outgoing' => $this->generateOutgoingReport($filters, $dateFrom, $dateTo),
            'borrowing' => $this->generateBorrowingReport($filters, $dateFrom, $dateTo),
            'maintenance' => $this->generateMaintenanceReport($filters),
            default => $this->generateInventoryReport($filters, $dateFrom, $dateTo),
        };
    }

    /**
     * 1. Inventory Stock Report
     */
    protected function generateInventoryReport(array $filters, ?Carbon $dateFrom, ?Carbon $dateTo): array
    {
        $query = Item::with(['category', 'location'])->latest('created_at');

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['location_id'])) {
            $query->where('location_id', $filters['location_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['condition'])) {
            $query->where('condition', $filters['condition']);
        }

        if ($dateFrom && $dateTo) {
            $query->whereBetween('acquisition_date', [$dateFrom, $dateTo]);
        } elseif ($dateFrom) {
            $query->where('acquisition_date', '>=', $dateFrom);
        } elseif ($dateTo) {
            $query->where('acquisition_date', '<=', $dateTo);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('item_code', 'LIKE', "%{$search}%")
                    ->orWhere('serial_number', 'LIKE', "%{$search}%")
                    ->orWhere('brand', 'LIKE', "%{$search}%");
            });
        }

        $records = $query->get();

        $summary = [
            'total_records' => $records->count(),
            'total_units' => (int) $records->sum('quantity'),
            'total_value' => (float) $records->sum(fn ($item) => (float) $item->acquisition_price * (int) $item->quantity),
            'available_units' => (int) $records->where('status', 'tersedia')->sum('quantity'),
            'borrowed_units' => (int) $records->where('status', 'dipinjam')->sum('quantity'),
        ];

        return [
            'type' => 'inventory',
            'title' => 'Laporan Rekapitulasi Stok & Inventaris Aset TIK',
            'records' => $records,
            'summary' => $summary,
            'filters' => $filters,
        ];
    }

    /**
     * 2. Incoming Goods (Procurement) Report
     */
    protected function generateIncomingReport(array $filters, ?Carbon $dateFrom, ?Carbon $dateTo): array
    {
        $query = IncomingItem::with(['item.category', 'supplier'])->latest('transaction_date');

        if ($dateFrom && $dateTo) {
            $query->whereBetween('transaction_date', [$dateFrom, $dateTo]);
        } elseif ($dateFrom) {
            $query->where('transaction_date', '>=', $dateFrom);
        } elseif ($dateTo) {
            $query->where('transaction_date', '<=', $dateTo);
        }

        if (!empty($filters['category_id'])) {
            $query->whereHas('item', fn ($q) => $q->where('category_id', $filters['category_id']));
        }

        if (!empty($filters['supplier_id'])) {
            $query->where('supplier_id', $filters['supplier_id']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'LIKE', "%{$search}%")
                    ->orWhere('invoice_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('item', fn ($i) => $i->where('name', 'LIKE', "%{$search}%")->orWhere('item_code', 'LIKE', "%{$search}%"));
            });
        }

        $records = $query->get();

        $summary = [
            'total_records' => $records->count(),
            'total_units' => (int) $records->sum('quantity'),
            'total_value' => (float) $records->sum('total_price'),
        ];

        return [
            'type' => 'incoming',
            'title' => 'Laporan Pengadaan & Penerimaan Barang Masuk TIK',
            'records' => $records,
            'summary' => $summary,
            'filters' => $filters,
        ];
    }

    /**
     * 3. Outgoing Goods (Distribution) Report
     */
    protected function generateOutgoingReport(array $filters, ?Carbon $dateFrom, ?Carbon $dateTo): array
    {
        $query = OutgoingItem::with(['item.category'])->latest('transaction_date');

        if ($dateFrom && $dateTo) {
            $query->whereBetween('transaction_date', [$dateFrom, $dateTo]);
        } elseif ($dateFrom) {
            $query->where('transaction_date', '>=', $dateFrom);
        } elseif ($dateTo) {
            $query->where('transaction_date', '<=', $dateTo);
        }

        if (!empty($filters['category_id'])) {
            $query->whereHas('item', fn ($q) => $q->where('category_id', $filters['category_id']));
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'LIKE', "%{$search}%")
                    ->orWhere('recipient', 'LIKE', "%{$search}%")
                    ->orWhere('destination', 'LIKE', "%{$search}%")
                    ->orWhereHas('item', fn ($i) => $i->where('name', 'LIKE', "%{$search}%"));
            });
        }

        $records = $query->get();

        $summary = [
            'total_records' => $records->count(),
            'total_units' => (int) $records->sum('quantity'),
        ];

        return [
            'type' => 'outgoing',
            'title' => 'Laporan Distribusi & Pengeluaran Barang TIK',
            'records' => $records,
            'summary' => $summary,
            'filters' => $filters,
        ];
    }

    /**
     * 4. Borrowing & Loan History Report
     */
    protected function generateBorrowingReport(array $filters, ?Carbon $dateFrom, ?Carbon $dateTo): array
    {
        $query = Borrowing::with(['item.category'])->latest('borrow_date');

        if ($dateFrom && $dateTo) {
            $query->whereBetween('borrow_date', [$dateFrom, $dateTo]);
        } elseif ($dateFrom) {
            $query->where('borrow_date', '>=', $dateFrom);
        } elseif ($dateTo) {
            $query->where('borrow_date', '<=', $dateTo);
        }

        if (!empty($filters['status'])) {
            if ($filters['status'] === 'overdue') {
                $query->overdue();
            } else {
                $query->where('status', $filters['status']);
            }
        }

        if (!empty($filters['category_id'])) {
            $query->whereHas('item', fn ($q) => $q->where('category_id', $filters['category_id']));
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('borrowing_code', 'LIKE', "%{$search}%")
                    ->orWhere('borrower', 'LIKE', "%{$search}%")
                    ->orWhere('department', 'LIKE', "%{$search}%")
                    ->orWhereHas('item', fn ($i) => $i->where('name', 'LIKE', "%{$search}%"));
            });
        }

        $records = $query->get();

        $summary = [
            'total_records' => $records->count(),
            'total_units' => (int) $records->sum('quantity'),
            'active_count' => $records->where('status', 'borrowed')->count(),
            'returned_count' => $records->where('status', 'returned')->count(),
            'overdue_count' => $records->where('status', 'overdue')->count(),
        ];

        return [
            'type' => 'borrowing',
            'title' => 'Laporan Peminjaman & Sirkulasi Perangkat TIK',
            'records' => $records,
            'summary' => $summary,
            'filters' => $filters,
        ];
    }

    /**
     * 5. Damaged & Maintenance Device Report
     */
    protected function generateMaintenanceReport(array $filters): array
    {
        $query = Item::with(['category', 'location'])
            ->whereIn('condition', ['rusak_ringan', 'rusak_berat', 'dalam_perbaikan', 'hilang'])
            ->latest('updated_at');

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['location_id'])) {
            $query->where('location_id', $filters['location_id']);
        }

        if (!empty($filters['condition'])) {
            $query->where('condition', $filters['condition']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('item_code', 'LIKE', "%{$search}%")
                    ->orWhere('serial_number', 'LIKE', "%{$search}%");
            });
        }

        $records = $query->get();

        $summary = [
            'total_records' => $records->count(),
            'total_units' => (int) $records->sum('quantity'),
            'minor_damage' => $records->where('condition', 'rusak_ringan')->count(),
            'major_damage' => $records->where('condition', 'rusak_berat')->count(),
            'under_repair' => $records->where('condition', 'dalam_perbaikan')->count(),
            'lost_count' => $records->where('condition', 'hilang')->count(),
        ];

        return [
            'type' => 'maintenance',
            'title' => 'Laporan Perangkat TIK Rusak, Servis & Non-Aktif',
            'records' => $records,
            'summary' => $summary,
            'filters' => $filters,
        ];
    }
}
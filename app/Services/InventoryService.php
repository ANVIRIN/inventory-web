<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Category;
use App\Models\IncomingItem;
use App\Models\Item;
use App\Models\OutgoingItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventoryService
{
    public function __construct(
        protected StockService $stockService,
        protected CodeGeneratorService $codeGenerator,
        protected ActivityLogService $activityLogger
    ) {}

    /**
     * Create a new Item with unique item_code.
     */
    public function createItem(array $data): Item
    {
        return DB::transaction(function () use ($data) {
            // Auto generate item_code if omitted
            if (empty($data['item_code'])) {
                $categoryPrefix = 'TIK-IT';
                if (!empty($data['category_id'])) {
                    $category = Category::find($data['category_id']);
                    if ($category && $category->code) {
                        $categoryPrefix = "TIK-{$category->code}";
                    }
                }
                $data['item_code'] = $this->codeGenerator->generateItemCode($categoryPrefix);
            }

            $initialQuantity = isset($data['quantity']) ? (int) $data['quantity'] : 0;
            if ($initialQuantity < 0) {
                throw new InvalidArgumentException("Stok awal perangkat tidak boleh bernilai negatif.");
            }

            $item = Item::create($data);

            $this->activityLogger->log(
                'CREATE',
                'items',
                "Pendaftaran perangkat TIK baru: '{$item->name}' [Kode: {$item->item_code}] dengan stok awal {$item->quantity} {$item->unit}.",
                $item
            );

            return $item;
        });
    }

    /**
     * Update existing item details.
     */
    public function updateItem(Item|int $item, array $data): Item
    {
        $itemModel = $item instanceof Item ? $item : Item::findOrFail($item);

        return DB::transaction(function () use ($itemModel, $data) {
            // If quantity is explicitly modified directly, check for negative values
            if (isset($data['quantity']) && (int) $data['quantity'] < 0) {
                throw new InvalidArgumentException("Jumlah stok tidak boleh bernilai negatif.");
            }

            $itemModel->update($data);

            $this->activityLogger->log(
                'UPDATE',
                'items',
                "Pembaruan data perangkat TIK: '{$itemModel->name}' [Kode: {$itemModel->item_code}].",
                $itemModel
            );

            return $itemModel->fresh();
        });
    }

    /**
     * Delete an item (only allowed if no incoming/outgoing transaction constraints block it).
     */
    public function deleteItem(Item|int $item): bool
    {
        $itemModel = $item instanceof Item ? $item : Item::findOrFail($item);

        return DB::transaction(function () use ($itemModel) {
            $name = $itemModel->name;
            $code = $itemModel->item_code;

            $deleted = $itemModel->delete();

            $this->activityLogger->log(
                'DELETE',
                'items',
                "Penghapusan perangkat TIK: '{$name}' [Kode: {$code}]."
            );

            return $deleted;
        });
    }

    /**
     * Record an incoming item (Pengadaan / Barang Masuk) and increment stock atomically.
     */
    public function recordIncomingItem(array $data): IncomingItem
    {
        return DB::transaction(function () use ($data) {
            $quantity = (int) ($data['quantity'] ?? 0);
            if ($quantity <= 0) {
                throw new InvalidArgumentException("Jumlah barang masuk harus lebih besar dari 0.");
            }

            $transactionDate = $data['transaction_date'] ?? Carbon::now()->toDateString();

            // Auto-generate transaction code if not provided
            if (empty($data['transaction_code'])) {
                $data['transaction_code'] = $this->codeGenerator->generateIncomingCode($transactionDate);
            }

            $data['transaction_date'] = $transactionDate;

            // Create incoming transaction record
            $incoming = IncomingItem::create($data);

            // Increment item stock via StockService
            $this->stockService->addStock(
                $incoming->item_id,
                $incoming->quantity,
                "Pengadaan barang masuk No: {$incoming->transaction_code}",
                $incoming->transaction_code
            );

            $this->activityLogger->log(
                'INCOMING',
                'incoming_items',
                "Pencatatan barang masuk {$incoming->transaction_code} (+{$incoming->quantity} unit) untuk item ID #{$incoming->item_id}.",
                $incoming
            );

            return $incoming->load(['item', 'supplier']);
        });
    }

    /**
     * Revert/Delete an incoming item transaction (deducts stock).
     */
    public function deleteIncomingItem(IncomingItem|int $incoming): bool
    {
        $model = $incoming instanceof IncomingItem ? $incoming : IncomingItem::findOrFail($incoming);

        return DB::transaction(function () use ($model) {
            // Deduct previously added stock
            $this->stockService->deductStock(
                $model->item_id,
                $model->quantity,
                "Pembatalan transaksi barang masuk No: {$model->transaction_code}",
                $model->transaction_code
            );

            $code = $model->transaction_code;
            $deleted = $model->delete();

            $this->activityLogger->log(
                'DELETE_INCOMING',
                'incoming_items',
                "Pembatalan & penghapusan transaksi barang masuk {$code}."
            );

            return $deleted;
        });
    }

    /**
     * Record an outgoing item (Distribusi / Barang Keluar) and decrement stock atomically.
     */
    public function recordOutgoingItem(array $data): OutgoingItem
    {
        return DB::transaction(function () use ($data) {
            $quantity = (int) ($data['quantity'] ?? 0);
            if ($quantity <= 0) {
                throw new InvalidArgumentException("Jumlah barang keluar harus lebih besar dari 0.");
            }

            $transactionDate = $data['transaction_date'] ?? Carbon::now()->toDateString();

            if (empty($data['transaction_code'])) {
                $data['transaction_code'] = $this->codeGenerator->generateOutgoingCode($transactionDate);
            }

            $data['transaction_date'] = $transactionDate;

            // Deduct item stock first (throws InsufficientStockException if stock < quantity)
            $this->stockService->deductStock(
                $data['item_id'],
                $quantity,
                "Pengeluaran barang No: {$data['transaction_code']} tujuan {$data['destination']}",
                $data['transaction_code']
            );

            $outgoing = OutgoingItem::create($data);

            $this->activityLogger->log(
                'OUTGOING',
                'outgoing_items',
                "Pencatatan barang keluar {$outgoing->transaction_code} (-{$outgoing->quantity} unit) ke {$outgoing->destination}.",
                $outgoing
            );

            return $outgoing->load('item');
        });
    }

    /**
     * Revert/Delete an outgoing item transaction (restores deducted stock).
     */
    public function deleteOutgoingItem(OutgoingItem|int $outgoing): bool
    {
        $model = $outgoing instanceof OutgoingItem ? $outgoing : OutgoingItem::findOrFail($outgoing);

        return DB::transaction(function () use ($model) {
            // Restore previously deducted stock
            $this->stockService->addStock(
                $model->item_id,
                $model->quantity,
                "Pembatalan pengeluaran barang No: {$model->transaction_code}",
                $model->transaction_code
            );

            $code = $model->transaction_code;
            $deleted = $model->delete();

            $this->activityLogger->log(
                'DELETE_OUTGOING',
                'outgoing_items',
                "Pembatalan & pengembalian stok barang keluar {$code}."
            );

            return $deleted;
        });
    }
}
<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Item;
use InvalidArgumentException;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function __construct(
        protected ActivityLogService $activityLogger
    ) {}

    /**
     * Add physical stock to an item inside a pessimistic lock transaction.
     *
     * @throws InvalidArgumentException
     */
    public function addStock(Item|int $item, int $quantity, string $reason = 'Penambahan stok', ?string $referenceCode = null): Item
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException("Jumlah penambahan stok harus bernilai positif lebih dari 0. Diberikan: {$quantity}");
        }

        $itemId = $item instanceof Item ? $item->id : $item;

        return DB::transaction(function () use ($itemId, $quantity, $reason, $referenceCode) {
            // Pessimistic lock row to prevent race conditions
            /** @var Item $lockedItem */
            $lockedItem = Item::lockForUpdate()->findOrFail($itemId);

            $oldStock = $lockedItem->quantity;
            $newStock = $oldStock + $quantity;

            $updateData = ['quantity' => $newStock];

            // If item was inactive or 0 stock and now has stock, update status to available if stored
            if ($oldStock === 0 && $lockedItem->status === 'disimpan') {
                $updateData['status'] = 'tersedia';
            }

            $lockedItem->update($updateData);

            $refText = $referenceCode ? " [Ref: {$referenceCode}]" : "";
            $this->activityLogger->log(
                'STOCK_IN',
                'items',
                "Penambahan stok {$lockedItem->name} (+{$quantity} {$lockedItem->unit}). Stok dari {$oldStock} menjadi {$newStock}. {$reason}{$refText}",
                $lockedItem
            );

            return $lockedItem->fresh();
        });
    }

    /**
     * Deduct physical stock from an item with strict negative stock prevention.
     *
     * @throws InsufficientStockException|InvalidArgumentException
     */
    public function deductStock(Item|int $item, int $quantity, string $reason = 'Pengurangan stok', ?string $referenceCode = null): Item
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException("Jumlah pengurangan stok harus bernilai positif lebih dari 0. Diberikan: {$quantity}");
        }

        $itemId = $item instanceof Item ? $item->id : $item;

        return DB::transaction(function () use ($itemId, $quantity, $reason, $referenceCode) {
            // Pessimistic lock row
            /** @var Item $lockedItem */
            $lockedItem = Item::lockForUpdate()->findOrFail($itemId);

            $currentStock = (int) $lockedItem->quantity;

            // Zero-negative stock guarantee
            if ($currentStock < $quantity) {
                throw new InsufficientStockException(
                    "Stok untuk '{$lockedItem->name}' tidak mencukupi. Tersedia: {$currentStock} {$lockedItem->unit}, Diminta: {$quantity} {$lockedItem->unit}."
                );
            }

            $newStock = $currentStock - $quantity;

            if ($newStock < 0) {
                throw new InsufficientStockException("Transaksi dibatalkan: pengurangan akan menyebabkan stok bernilai negatif ({$newStock}).");
            }

            $updateData = ['quantity' => $newStock];

            $lockedItem->update($updateData);

            $refText = $referenceCode ? " [Ref: {$referenceCode}]" : "";
            $this->activityLogger->log(
                'STOCK_OUT',
                'items',
                "Pengurangan stok {$lockedItem->name} (-{$quantity} {$lockedItem->unit}). Stok dari {$currentStock} menjadi {$newStock}. {$reason}{$refText}",
                $lockedItem
            );

            return $lockedItem->fresh();
        });
    }

    /**
     * Set/adjust absolute physical stock (e.g. during stock opname).
     *
     * @throws InvalidArgumentException
     */
    public function adjustStock(Item|int $item, int $newQuantity, string $reason = 'Penyesuaian stok opname'): Item
    {
        if ($newQuantity < 0) {
            throw new InvalidArgumentException("Stok opname tidak boleh bernilai negatif. Diberikan: {$newQuantity}");
        }

        $itemId = $item instanceof Item ? $item->id : $item;

        return DB::transaction(function () use ($itemId, $newQuantity, $reason) {
            /** @var Item $lockedItem */
            $lockedItem = Item::lockForUpdate()->findOrFail($itemId);

            $oldStock = (int) $lockedItem->quantity;
            $diff = $newQuantity - $oldStock;

            $lockedItem->update(['quantity' => $newQuantity]);

            $diffText = ($diff >= 0 ? "+{$diff}" : "{$diff}");
            $this->activityLogger->log(
                'STOCK_ADJUST',
                'items',
                "Penyesuaian stok opname {$lockedItem->name}: dari {$oldStock} menjadi {$newQuantity} ({$diffText} {$lockedItem->unit}). Alasan: {$reason}",
                $lockedItem
            );

            return $lockedItem->fresh();
        });
    }

    /**
     * Check if item has enough available stock.
     */
    public function checkAvailableStock(Item|int $item, int $requestedQuantity): bool
    {
        if ($requestedQuantity <= 0) {
            return false;
        }

        $itemId = $item instanceof Item ? $item->id : $item;
        $currentStock = Item::where('id', $itemId)->value('quantity');

        return $currentStock !== null && $currentStock >= $requestedQuantity;
    }
}
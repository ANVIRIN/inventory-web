<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class MovementService
{
    public function __construct(
        protected CodeGeneratorService $codeGenerator,
        protected ActivityLogService $activityLogger
    ) {}

    /**
     * Record an item movement between locations inside a transaction.
     *
     * @throws InvalidArgumentException|InsufficientStockException
     */
    public function moveItem(array $data): ItemMovement
    {
        return DB::transaction(function () use ($data) {
            $itemId = $data['item_id'];
            $fromLocationId = $data['from_location_id'] ?? null;
            $toLocationId = $data['to_location_id'];
            $quantity = (int) ($data['quantity'] ?? 1);

            if ($quantity <= 0) {
                throw new InvalidArgumentException("Jumlah perangkat yang dimutasi harus lebih dari 0.");
            }

            if ($fromLocationId && (int) $fromLocationId === (int) $toLocationId) {
                throw new InvalidArgumentException("Lokasi tujuan mutasi tidak boleh sama dengan lokasi asal.");
            }

            /** @var Item $item */
            $item = Item::lockForUpdate()->findOrFail($itemId);

            if ($item->quantity < $quantity) {
                throw new InsufficientStockException(
                    "Stok aset '{$item->name}' tidak mencukupi untuk dimutasi. Tersedia: {$item->quantity}, Diminta: {$quantity}."
                );
            }

            $movementDate = $data['movement_date'] ?? Carbon::now()->toDateString();

            if (empty($data['reference_number'])) {
                $data['reference_number'] = $this->codeGenerator->generateMovementCode($movementDate);
            }

            $data['movement_date'] = $movementDate;
            $data['user_id'] = $data['user_id'] ?? Auth::id();

            // Create movement record
            $movement = ItemMovement::create($data);

            // Update item's current location to destination
            $item->update([
                'location_id' => $toLocationId,
            ]);

            $fromName = $fromLocationId ? Location::find($fromLocationId)?->name : 'Gudang/Awal';
            $toName = Location::find($toLocationId)?->name ?? 'Lokasi Baru';

            $this->activityLogger->log(
                'MOVEMENT',
                'movements',
                "Mutasi {$quantity} unit {$item->name} [Ref: {$movement->reference_number}] dari '{$fromName}' ke '{$toName}'.",
                $movement
            );

            return $movement->load(['item', 'fromLocation', 'toLocation', 'user']);
        });
    }

    /**
     * Revert/Cancel an item movement.
     */
    public function revertMovement(ItemMovement|int $movement): bool
    {
        $movementModel = $movement instanceof ItemMovement ? $movement : ItemMovement::findOrFail($movement);

        return DB::transaction(function () use ($movementModel) {
            $item = Item::lockForUpdate()->findOrFail($movementModel->item_id);

            // Revert location back to origin if origin was set
            if ($movementModel->from_location_id) {
                $item->update(['location_id' => $movementModel->from_location_id]);
            }

            $ref = $movementModel->reference_number;
            $deleted = $movementModel->delete();

            $this->activityLogger->log(
                'REVERT_MOVEMENT',
                'movements',
                "Pembatalan mutasi perangkat [Ref: {$ref}] untuk item '{$item->name}'."
            );

            return $deleted;
        });
    }
}
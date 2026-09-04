<?php

namespace App\Services;

use App\Models\Borrowing;
use App\Models\IncomingItem;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\OutgoingItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CodeGeneratorService
{
    /**
     * Generate unique Item Code: TIK-IT-0001 (or with Category prefix e.g. TIK-NET-2026-0001).
     */
    public function generateItemCode(?string $prefix = null): string
    {
        $basePrefix = $prefix ? strtoupper(trim($prefix)) : 'TIK-IT';
        $year = Carbon::now()->format('Y');

        // Look for existing items matching the prefix pattern
        $pattern = "{$basePrefix}-{$year}-%";
        $latest = Item::where('item_code', 'LIKE', $pattern)
            ->orderBy('id', 'desc')
            ->value('item_code');

        if ($latest) {
            $parts = explode('-', $latest);
            $lastNumber = (int) end($parts);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            // Check fallback pattern without year: TIK-IT-xxxx
            $simplePattern = "{$basePrefix}-%";
            $latestSimple = Item::where('item_code', 'LIKE', $simplePattern)
                ->where('item_code', 'NOT LIKE', "{$basePrefix}-%-0%")
                ->orderBy('id', 'desc')
                ->value('item_code');

            if ($latestSimple) {
                $parts = explode('-', $latestSimple);
                $lastNumber = (int) end($parts);
                $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '0001';
            }
        }

        $code = "{$basePrefix}-{$year}-{$newNumber}";

        // Fallback collision check
        while (Item::where('item_code', $code)->exists()) {
            $newNumber = str_pad((int) $newNumber + 1, 4, '0', STR_PAD_LEFT);
            $code = "{$basePrefix}-{$year}-{$newNumber}";
        }

        return $code;
    }

    /**
     * Generate unique Incoming Transaction Code: IN-YYYYMMDD-xxxx.
     */
    public function generateIncomingCode(?string $date = null): string
    {
        $dateStr = $date ? Carbon::parse($date)->format('Ymd') : Carbon::now()->format('Ymd');
        $prefix = "IN-{$dateStr}-";

        $latest = IncomingItem::where('transaction_code', 'LIKE', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->value('transaction_code');

        if ($latest) {
            $parts = explode('-', $latest);
            $sequence = (int) end($parts);
            $nextSeq = str_pad($sequence + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextSeq = '0001';
        }

        $code = "{$prefix}{$nextSeq}";

        while (IncomingItem::where('transaction_code', $code)->exists()) {
            $nextSeq = str_pad((int) $nextSeq + 1, 4, '0', STR_PAD_LEFT);
            $code = "{$prefix}{$nextSeq}";
        }

        return $code;
    }

    /**
     * Generate unique Outgoing Transaction Code: OUT-YYYYMMDD-xxxx.
     */
    public function generateOutgoingCode(?string $date = null): string
    {
        $dateStr = $date ? Carbon::parse($date)->format('Ymd') : Carbon::now()->format('Ymd');
        $prefix = "OUT-{$dateStr}-";

        $latest = OutgoingItem::where('transaction_code', 'LIKE', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->value('transaction_code');

        if ($latest) {
            $parts = explode('-', $latest);
            $sequence = (int) end($parts);
            $nextSeq = str_pad($sequence + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextSeq = '0001';
        }

        $code = "{$prefix}{$nextSeq}";

        while (OutgoingItem::where('transaction_code', $code)->exists()) {
            $nextSeq = str_pad((int) $nextSeq + 1, 4, '0', STR_PAD_LEFT);
            $code = "{$prefix}{$nextSeq}";
        }

        return $code;
    }

    /**
     * Generate unique Item Movement Reference Code: MUT-YYYYMMDD-xxxx.
     */
    public function generateMovementCode(?string $date = null): string
    {
        $dateStr = $date ? Carbon::parse($date)->format('Ymd') : Carbon::now()->format('Ymd');
        $prefix = "MUT-{$dateStr}-";

        $latest = ItemMovement::where('reference_number', 'LIKE', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->value('reference_number');

        if ($latest) {
            $parts = explode('-', $latest);
            $sequence = (int) end($parts);
            $nextSeq = str_pad($sequence + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextSeq = '0001';
        }

        $code = "{$prefix}{$nextSeq}";

        while (ItemMovement::where('reference_number', $code)->exists()) {
            $nextSeq = str_pad((int) $nextSeq + 1, 4, '0', STR_PAD_LEFT);
            $code = "{$prefix}{$nextSeq}";
        }

        return $code;
    }

    /**
     * Generate unique Borrowing Code: PINJAM-YYYYMMDD-xxxx.
     */
    public function generateBorrowingCode(?string $date = null): string
    {
        $dateStr = $date ? Carbon::parse($date)->format('Ymd') : Carbon::now()->format('Ymd');
        $prefix = "PINJAM-{$dateStr}-";

        $latest = Borrowing::where('borrowing_code', 'LIKE', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->value('borrowing_code');

        if ($latest) {
            $parts = explode('-', $latest);
            $sequence = (int) end($parts);
            $nextSeq = str_pad($sequence + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextSeq = '0001';
        }

        $code = "{$prefix}{$nextSeq}";

        while (Borrowing::where('borrowing_code', $code)->exists()) {
            $nextSeq = str_pad((int) $nextSeq + 1, 4, '0', STR_PAD_LEFT);
            $code = "{$prefix}{$nextSeq}";
        }

        return $code;
    }
}
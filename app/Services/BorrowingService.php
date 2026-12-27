<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Borrowing;
use App\Models\Item;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class BorrowingService
{
    public function __construct(
        protected StockService $stockService,
        protected CodeGeneratorService $codeGenerator,
        protected ActivityLogService $activityLogger
    ) {}

    /**
     * Create a new item borrowing record and deduct available stock.
     *
     * @throws InvalidArgumentException|InsufficientStockException
     */
    public function borrow(array $data): Borrowing
    {
        return DB::transaction(function () use ($data) {
            $itemId = $data['item_id'];
            $quantity = (int) ($data['quantity'] ?? 1);
            $borrower = trim($data['borrower'] ?? '');

            if ($quantity <= 0) {
                throw new InvalidArgumentException("Jumlah peminjaman barang harus lebih dari 0.");
            }

            if (empty($borrower)) {
                throw new InvalidArgumentException("Nama peminjam wajib diisi.");
            }

            $borrowDate = $data['borrow_date'] ?? Carbon::now()->toDateString();

            if (empty($data['expected_return_date'])) {
                $maxDays = (int) setting('max_borrow_days', 14);
                $data['expected_return_date'] = Carbon::parse($borrowDate)
                    ->addDays($maxDays)
                    ->toDateString();
            }

            if (empty($data['borrowing_code'])) {
                $data['borrowing_code'] = $this->codeGenerator->generateBorrowingCode($borrowDate);
            }

            $data['borrow_date'] = $borrowDate;
            $data['status'] = $data['status'] ?? 'borrowed';

            // Deduct available item stock during borrowing
            $this->stockService->deductStock(
                $itemId,
                $quantity,
                "Peminjaman oleh {$borrower} [Kode: {$data['borrowing_code']}]",
                $data['borrowing_code']
            );

            // Create borrowing record
            $borrowing = Borrowing::create($data);

            $this->activityLogger->log(
                'BORROW',
                'borrowings',
                "Peminjaman {$quantity} unit perangkat untuk '{$borrower}' ({$borrowing->department}) [Kode: {$borrowing->borrowing_code}].",
                $borrowing
            );

            return $borrowing->load('item');
        });
    }

    /**
     * Process return of a borrowed item and restore physical stock.
     *
     * @throws InvalidArgumentException
     */
    public function returnItem(Borrowing|int $borrowing, ?string $returnDate = null, ?string $notes = null): Borrowing
    {
        $borrowingModel = $borrowing instanceof Borrowing ? $borrowing : Borrowing::findOrFail($borrowing);

        if (!in_array($borrowingModel->status, ['borrowed', 'overdue', 'pending'])) {
            throw new InvalidArgumentException("Hanya peminjaman berstatus 'borrowed', 'overdue', atau 'pending' yang dapat dikembalikan.");
        }

        return DB::transaction(function () use ($borrowingModel, $returnDate, $notes) {
            // Restore item stock
            $this->stockService->addStock(
                $borrowingModel->item_id,
                $borrowingModel->quantity,
                "Pengembalian peminjaman [Kode: {$borrowingModel->borrowing_code}]",
                $borrowingModel->borrowing_code
            );

            $actualReturnDate = $returnDate ?? Carbon::now()->toDateString();
            $updatedNotes = $borrowingModel->notes;
            if ($notes) {
                $updatedNotes = ($updatedNotes ? "{$updatedNotes} | " : "") . "Catatan Pengembalian: {$notes}";
            }

            $borrowingModel->update([
                'return_date' => $actualReturnDate,
                'status' => 'returned',
                'notes' => $updatedNotes,
            ]);

            $this->activityLogger->log(
                'RETURN',
                'borrowings',
                "Pengembalian peminjaman {$borrowingModel->borrowing_code} oleh {$borrowingModel->borrower} (+{$borrowingModel->quantity} unit dikembalikan ke stok).",
                $borrowingModel
            );

            return $borrowingModel->fresh()->load('item');
        });
    }

    /**
     * Cancel an active borrowing and restore physical stock if previously deducted.
     */
    public function cancelBorrowing(Borrowing|int $borrowing, string $reason = 'Pembatalan permohonan peminjaman'): Borrowing
    {
        $borrowingModel = $borrowing instanceof Borrowing ? $borrowing : Borrowing::findOrFail($borrowing);

        if ($borrowingModel->status === 'returned') {
            throw new InvalidArgumentException("Peminjaman yang sudah dikembalikan tidak dapat dibatalkan.");
        }

        if ($borrowingModel->status === 'cancelled') {
            return $borrowingModel;
        }

        return DB::transaction(function () use ($borrowingModel, $reason) {
            // If it was already borrowed or overdue, add stock back
            if (in_array($borrowingModel->status, ['borrowed', 'overdue'])) {
                $this->stockService->addStock(
                    $borrowingModel->item_id,
                    $borrowingModel->quantity,
                    "Pembatalan peminjaman [Kode: {$borrowingModel->borrowing_code}]. Alasan: {$reason}",
                    $borrowingModel->borrowing_code
                );
            }

            $borrowingModel->update([
                'status' => 'cancelled',
                'notes' => ($borrowingModel->notes ? "{$borrowingModel->notes} | " : "") . "Dibatalkan: {$reason}",
            ]);

            $this->activityLogger->log(
                'CANCEL_BORROW',
                'borrowings',
                "Pembatalan peminjaman {$borrowingModel->borrowing_code} untuk {$borrowingModel->borrower}. Alasan: {$reason}",
                $borrowingModel
            );

            return $borrowingModel->fresh()->load('item');
        });
    }

    /**
     * Check and flag all overdue borrowings automatically.
     */
    public function checkOverdueBorrowings(): int
    {
        $today = Carbon::now()->toDateString();
        $maxDays = (int) setting('max_borrow_days', 14);

        $overdues = Borrowing::where('status', 'borrowed')
            ->where(function ($query) use ($today, $maxDays) {
                $query->where(function ($query) use ($today) {
                    $query->whereNotNull('expected_return_date')
                        ->where('expected_return_date', '<', $today);
                })->orWhere(function ($query) use ($today, $maxDays) {
                    $query->whereNull('expected_return_date')
                        ->whereDate('borrow_date', '<', Carbon::parse($today)->subDays($maxDays)->toDateString());
                });
            })
            ->get();

        $count = 0;
        foreach ($overdues as $borrowing) {
            $borrowing->update(['status' => 'overdue']);
            $count++;

            $this->activityLogger->log(
                'STATUS_OVERDUE',
                'borrowings',
                "Peminjaman {$borrowing->borrowing_code} ({$borrowing->borrower}) otomatis ditandai Overdue / Jatuh Tempo.",
                $borrowing
            );
        }

        return $count;
    }
}
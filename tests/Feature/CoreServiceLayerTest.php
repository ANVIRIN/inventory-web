<?php

namespace Tests\Feature;

use App\Exceptions\InsufficientStockException;
use App\Models\ActivityLog;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\IncomingItem;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Models\OutgoingItem;
use App\Models\Supplier;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\BorrowingService;
use App\Services\CodeGeneratorService;
use App\Services\InventoryService;
use App\Services\MovementService;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Tests\TestCase;

class CoreServiceLayerTest extends TestCase
{
    protected CodeGeneratorService $codeGenerator;
    protected StockService $stockService;
    protected InventoryService $inventoryService;
    protected MovementService $movementService;
    protected BorrowingService $borrowingService;
    protected ActivityLogService $activityLogger;

    protected function setUp(): void
    {
        parent::setUp();

        $this->codeGenerator = app(CodeGeneratorService::class);
        $this->stockService = app(StockService::class);
        $this->inventoryService = app(InventoryService::class);
        $this->movementService = app(MovementService::class);
        $this->borrowingService = app(BorrowingService::class);
        $this->activityLogger = app(ActivityLogService::class);
    }

    public function test_code_generators_produce_expected_unique_formats(): void
    {
        $today = Carbon::now()->format('Ymd');
        $thisYear = Carbon::now()->format('Y');

        $itemCode = $this->codeGenerator->generateItemCode('TIK-TEST');
        $this->assertStringStartsWith("TIK-TEST-{$thisYear}-", $itemCode);

        $inCode = $this->codeGenerator->generateIncomingCode();
        $this->assertStringStartsWith("IN-{$today}-", $inCode);

        $outCode = $this->codeGenerator->generateOutgoingCode();
        $this->assertStringStartsWith("OUT-{$today}-", $outCode);

        $mutCode = $this->codeGenerator->generateMovementCode();
        $this->assertStringStartsWith("MUT-{$today}-", $mutCode);

        $pinjamCode = $this->codeGenerator->generateBorrowingCode();
        $this->assertStringStartsWith("PINJAM-{$today}-", $pinjamCode);
    }

    public function test_stock_service_adds_and_deducts_stock_correctly(): void
    {
        $rand = Str::upper(Str::random(5));
        $item = Item::create([
            'item_code' => "TEST-STK-{$rand}",
            'name' => 'Test Access Point',
            'category_id' => Category::first()->id,
            'quantity' => 10,
            'unit' => 'unit',
            'condition' => 'baik',
            'status' => 'tersedia',
        ]);

        // Add 5 units
        $updated = $this->stockService->addStock($item, 5, 'Testing add stock');
        $this->assertEquals(15, $updated->quantity);

        // Deduct 4 units
        $updated = $this->stockService->deductStock($item, 4, 'Testing deduct stock');
        $this->assertEquals(11, $updated->quantity);

        // Verify activity logs created
        $logsCount = ActivityLog::where('subject_type', Item::class)
            ->where('subject_id', $item->id)
            ->count();
        $this->assertGreaterThanOrEqual(2, $logsCount);
    }

    public function test_stock_service_prevents_negative_stock(): void
    {
        $rand = Str::upper(Str::random(5));
        $item = Item::create([
            'item_code' => "TEST-STK-{$rand}",
            'name' => 'Test Core Switch',
            'category_id' => Category::first()->id,
            'quantity' => 2,
            'unit' => 'unit',
            'condition' => 'baik',
            'status' => 'tersedia',
        ]);

        $this->expectException(InsufficientStockException::class);
        $this->stockService->deductStock($item, 5, 'Deduct exceeding quantity');
    }

    public function test_stock_service_rejects_invalid_quantities(): void
    {
        $item = Item::first();

        $this->expectException(InvalidArgumentException::class);
        $this->stockService->addStock($item, -5);
    }

    public function test_inventory_service_records_incoming_items_and_updates_stock(): void
    {
        $item = Item::first();
        $initialStock = $item->quantity;

        $incoming = $this->inventoryService->recordIncomingItem([
            'item_id' => $item->id,
            'supplier_id' => Supplier::first()?->id,
            'quantity' => 10,
            'transaction_date' => Carbon::now()->toDateString(),
            'purchase_order' => 'PO/TEST/2026/01',
            'notes' => 'Uji penerimaan barang masuk',
        ]);

        $this->assertInstanceOf(IncomingItem::class, $incoming);
        $this->assertStringStartsWith('IN-', $incoming->transaction_code);

        $item->refresh();
        $this->assertEquals($initialStock + 10, $item->quantity);

        // Revert / Delete incoming item
        $this->inventoryService->deleteIncomingItem($incoming);
        $item->refresh();
        $this->assertEquals($initialStock, $item->quantity);
    }

    public function test_inventory_service_records_outgoing_items_and_decrements_stock(): void
    {
        $rand = Str::upper(Str::random(5));
        $item = Item::create([
            'item_code' => "TEST-OUT-{$rand}",
            'name' => 'Test Laptop Operasional',
            'category_id' => Category::first()->id,
            'quantity' => 5,
            'unit' => 'unit',
            'condition' => 'baik',
            'status' => 'tersedia',
        ]);

        $outgoing = $this->inventoryService->recordOutgoingItem([
            'item_id' => $item->id,
            'quantity' => 2,
            'destination' => 'Dinas Pendidikan Sidoarjo',
            'recipient' => 'Seksi Sarana Prasarana',
            'purpose' => 'Ujian Berbasis Komputer',
            'transaction_date' => Carbon::now()->toDateString(),
        ]);

        $this->assertInstanceOf(OutgoingItem::class, $outgoing);
        $this->assertStringStartsWith('OUT-', $outgoing->transaction_code);

        $item->refresh();
        $this->assertEquals(3, $item->quantity);

        // Revert / Delete outgoing item
        $this->inventoryService->deleteOutgoingItem($outgoing);
        $item->refresh();
        $this->assertEquals(5, $item->quantity);
    }

    public function test_movement_service_mutates_item_location(): void
    {
        $locations = Location::take(2)->get();
        $fromLoc = $locations[0];
        $toLoc = $locations[1];

        $rand = Str::upper(Str::random(5));
        $item = Item::create([
            'item_code' => "TEST-MUT-{$rand}",
            'name' => 'Test PDU Rackmount',
            'category_id' => Category::first()->id,
            'location_id' => $fromLoc->id,
            'quantity' => 4,
            'unit' => 'unit',
            'condition' => 'baik',
            'status' => 'tersedia',
        ]);

        $movement = $this->movementService->moveItem([
            'item_id' => $item->id,
            'from_location_id' => $fromLoc->id,
            'to_location_id' => $toLoc->id,
            'quantity' => 2,
            'movement_date' => Carbon::now()->toDateString(),
            'notes' => 'Pemasangan ke rack server baru',
        ]);

        $this->assertInstanceOf(ItemMovement::class, $movement);
        $this->assertStringStartsWith('MUT-', $movement->reference_number);

        $item->refresh();
        $this->assertEquals($toLoc->id, $item->location_id);

        // Revert movement
        $this->movementService->revertMovement($movement);
        $item->refresh();
        $this->assertEquals($fromLoc->id, $item->location_id);
    }

    public function test_movement_service_rejects_same_location_movement(): void
    {
        $loc = Location::first();
        $item = Item::first();

        $this->expectException(InvalidArgumentException::class);
        $this->movementService->moveItem([
            'item_id' => $item->id,
            'from_location_id' => $loc->id,
            'to_location_id' => $loc->id,
            'quantity' => 1,
        ]);
    }

    public function test_borrowing_service_flow_borrow_and_return(): void
    {
        $rand = Str::upper(Str::random(5));
        $item = Item::create([
            'item_code' => "TEST-BRW-{$rand}",
            'name' => 'Test Proyektor Mobile',
            'category_id' => Category::first()->id,
            'quantity' => 3,
            'unit' => 'unit',
            'condition' => 'baik',
            'status' => 'tersedia',
        ]);

        // 1. Borrow 1 unit
        $borrowing = $this->borrowingService->borrow([
            'item_id' => $item->id,
            'borrower' => 'Doni Irawan, S.Kom',
            'department' => 'Dinas Kesehatan Sidoarjo',
            'quantity' => 1,
            'borrow_date' => Carbon::now()->toDateString(),
            'expected_return_date' => Carbon::now()->addDays(3)->toDateString(),
            'notes' => 'Untuk sosialisasi Satu Sehat di Puskesmas',
        ]);

        $this->assertInstanceOf(Borrowing::class, $borrowing);
        $this->assertEquals('borrowed', $borrowing->status);
        $this->assertStringStartsWith('PINJAM-', $borrowing->borrowing_code);

        $item->refresh();
        $this->assertEquals(2, $item->quantity);

        // 2. Return the borrowed unit
        $returned = $this->borrowingService->returnItem(
            $borrowing,
            Carbon::now()->toDateString(),
            'Perangkat kembali lengkap dengan tas dan kabel HDMI'
        );

        $this->assertEquals('returned', $returned->status);
        $this->assertNotNull($returned->return_date);

        $item->refresh();
        $this->assertEquals(3, $item->quantity);
    }

    public function test_borrowing_service_rejects_when_quantity_exceeds_stock(): void
    {
        $rand = Str::upper(Str::random(5));
        $item = Item::create([
            'item_code' => "TEST-BRW-{$rand}",
            'name' => 'Test Kamera Video Conference',
            'category_id' => Category::first()->id,
            'quantity' => 1,
            'unit' => 'unit',
            'condition' => 'baik',
            'status' => 'tersedia',
        ]);

        $this->expectException(InsufficientStockException::class);
        $this->borrowingService->borrow([
            'item_id' => $item->id,
            'borrower' => 'Staf Prokopim',
            'quantity' => 3, // exceeds 1
        ]);
    }

    public function test_borrowing_service_cancel_restores_stock(): void
    {
        $rand = Str::upper(Str::random(5));
        $item = Item::create([
            'item_code' => "TEST-BRW-{$rand}",
            'name' => 'Test Barcode Scanner',
            'category_id' => Category::first()->id,
            'quantity' => 5,
            'unit' => 'unit',
            'condition' => 'baik',
            'status' => 'tersedia',
        ]);

        $borrowing = $this->borrowingService->borrow([
            'item_id' => $item->id,
            'borrower' => 'Petugas Loket Dispendukcapil',
            'quantity' => 2,
        ]);

        $item->refresh();
        $this->assertEquals(3, $item->quantity);

        // Cancel
        $cancelled = $this->borrowingService->cancelBorrowing($borrowing, 'Acara mendadak dibatalkan');
        $this->assertEquals('cancelled', $cancelled->status);

        $item->refresh();
        $this->assertEquals(5, $item->quantity);
    }

    public function test_borrowing_service_detects_and_updates_overdue(): void
    {
        $item = Item::first();
        $rand = Str::upper(Str::random(5));

        // Create an overdue borrowing directly in DB
        $borrowing = Borrowing::create([
            'borrowing_code' => "TEST-OVD-{$rand}",
            'item_id' => $item->id,
            'borrower' => 'Budi Staf Pengujian',
            'department' => 'Kecamatan Waru',
            'quantity' => 1,
            'borrow_date' => Carbon::now()->subDays(10)->toDateString(),
            'expected_return_date' => Carbon::now()->subDays(3)->toDateString(),
            'status' => 'borrowed',
        ]);

        $count = $this->borrowingService->checkOverdueBorrowings();
        $this->assertGreaterThanOrEqual(1, $count);

        $borrowing->refresh();
        $this->assertEquals('overdue', $borrowing->status);
    }
}
<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\IncomingItem;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Models\OutgoingItem;
use App\Models\Supplier;
use App\Models\User;
use Carbon\Carbon;
use Tests\TestCase;

class InventoryAndTransactionModulesTest extends TestCase
{
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::where('email', 'superadmin@sidoarjokab.go.id')->first();
    }

    public function test_items_index_page_loads_with_search_and_filters(): void
    {
        $response = $this->actingAs($this->admin)->get('/items');

        $response->assertStatus(200);
        $response->assertSee('Inventaris Perangkat TIK');
        $response->assertSee('Total Aset');
        $response->assertSee('Tambah Perangkat');
    }

    public function test_items_create_and_store_new_item(): void
    {
        $category = Category::first();
        $location = Location::first();

        $response = $this->actingAs($this->admin)->get('/items/create');
        $response->assertStatus(200);

        $response = $this->actingAs($this->admin)->post('/items', [
            'name' => 'Fortinet FortiAP 231F Wi-Fi 6',
            'category_id' => $category->id,
            'brand' => 'Fortinet',
            'model' => 'FAP-231F',
            'serial_number' => 'FAP231F-TEST-8819',
            'specification' => 'Dual radio 2x2 Wi-Fi 6',
            'quantity' => 5,
            'unit' => 'unit',
            'condition' => 'baik',
            'status' => 'tersedia',
            'location_id' => $location->id,
            'responsible_person' => 'Ahmad Fauzi, S.Kom',
            'acquisition_date' => Carbon::now()->toDateString(),
            'acquisition_price' => 7500000,
            'source' => 'APBD TA 2026',
        ]);

        $item = Item::where('serial_number', 'FAP231F-TEST-8819')->latest('id')->first();
        $this->assertNotNull($item);
        $response->assertRedirect(route('items.show', $item));
    }

    public function test_items_show_renders_specs_and_timeline(): void
    {
        $item = Item::first();

        $response = $this->actingAs($this->admin)->get(route('items.show', $item));

        $response->assertStatus(200);
        $response->assertSee($item->name);
        $response->assertSee($item->item_code);
        $response->assertSee('Jejak Riwayat Aset');
        $response->assertSee('Label Aset');
    }

    public function test_items_edit_and_update(): void
    {
        $item = Item::first();

        $response = $this->actingAs($this->admin)->get(route('items.edit', $item));
        $response->assertStatus(200);

        $response = $this->actingAs($this->admin)->put(route('items.update', $item), [
            'name' => $item->name . ' Updated',
            'category_id' => $item->category_id,
            'quantity' => $item->quantity,
            'unit' => $item->unit,
            'condition' => 'baik',
            'status' => 'tersedia',
        ]);

        $response->assertRedirect(route('items.show', $item));
        $item->refresh();
        $this->assertStringContainsString('Updated', $item->name);
    }

    public function test_incoming_items_index_and_create_flow(): void
    {
        $response = $this->actingAs($this->admin)->get('/incoming');
        $response->assertStatus(200);
        $response->assertSee('Penerimaan Barang');

        $item = Item::first();
        $supplier = Supplier::first();
        $initialStock = $item->quantity;

        $response = $this->actingAs($this->admin)->post('/incoming', [
            'item_id' => $item->id,
            'supplier_id' => $supplier?->id,
            'quantity' => 3,
            'transaction_date' => Carbon::now()->toDateString(),
            'purchase_order' => 'PO/TEST/2026/01',
            'notes' => 'Uji penerimaan barang masuk',
        ]);

        $response->assertRedirect(route('incoming.index'));

        $item->refresh();
        $this->assertEquals($initialStock + 3, $item->quantity);
    }

    public function test_outgoing_items_index_and_create_flow(): void
    {
        $response = $this->actingAs($this->admin)->get('/outgoing');
        $response->assertStatus(200);
        $response->assertSee('Distribusi');

        $item = Item::where('quantity', '>', 2)->first();
        $initialStock = $item->quantity;

        $response = $this->actingAs($this->admin)->post('/outgoing', [
            'item_id' => $item->id,
            'quantity' => 2,
            'transaction_date' => Carbon::now()->toDateString(),
            'destination' => 'Kecamatan Sukodono',
            'recipient' => 'Pak Camat',
            'purpose' => 'Layanan Publik Terpadu',
        ]);

        $response->assertRedirect(route('outgoing.index'));

        $item->refresh();
        $this->assertEquals($initialStock - 2, $item->quantity);
    }

    public function test_movements_index_and_create_flow(): void
    {
        $response = $this->actingAs($this->admin)->get('/movements');
        $response->assertStatus(200);
        $response->assertSee('Mutasi');

        $item = Item::first();
        $locations = Location::take(2)->get();

        $response = $this->actingAs($this->admin)->post('/movements', [
            'item_id' => $item->id,
            'from_location_id' => $locations[0]->id,
            'to_location_id' => $locations[1]->id,
            'quantity' => 1,
            'movement_date' => Carbon::now()->toDateString(),
            'notes' => 'Mutasi uji coba ruangan',
        ]);

        $response->assertRedirect(route('movements.index'));
        $item->refresh();
        $this->assertEquals($locations[1]->id, $item->location_id);
    }

    public function test_borrowings_index_and_flow(): void
    {
        $response = $this->actingAs($this->admin)->get('/borrowings');
        $response->assertStatus(200);
        $response->assertSee('Peminjaman');

        $item = Item::where('quantity', '>', 1)->first();
        $initialStock = $item->quantity;

        // 1. Borrow item
        $response = $this->actingAs($this->admin)->post('/borrowings', [
            'item_id' => $item->id,
            'borrower' => 'Siti Nurhaliza, S.E',
            'department' => 'Bagian Organisasi Setda',
            'quantity' => 1,
            'borrow_date' => Carbon::now()->toDateString(),
            'expected_return_date' => Carbon::now()->addDays(5)->toDateString(),
            'notes' => 'Untuk evaluasi SAKIP',
        ]);

        $response->assertRedirect(route('borrowings.index'));

        $item->refresh();
        $this->assertEquals($initialStock - 1, $item->quantity);

        $borrowing = Borrowing::where('borrower', 'Siti Nurhaliza, S.E')->latest()->first();
        $this->assertNotNull($borrowing);

        // 2. Return item
        $response = $this->actingAs($this->admin)->post(route('borrowings.return', $borrowing), [
            'return_date' => Carbon::now()->toDateString(),
            'notes' => 'Dikembalikan lengkap',
        ]);

        $response->assertRedirect(route('borrowings.index'));

        $item->refresh();
        $this->assertEquals($initialStock, $item->quantity);
        $borrowing->refresh();
        $this->assertEquals('returned', $borrowing->status);
    }
}
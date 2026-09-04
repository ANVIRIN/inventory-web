<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MasterDataAndSearchTest extends TestCase
{
    use DatabaseTransactions;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    public function test_categories_index_and_creation(): void
    {
        $response = $this->actingAs($this->admin)->get(route('categories.index'));
        $response->assertStatus(200);

        $createResponse = $this->actingAs($this->admin)->post(route('categories.store'), [
            'name' => 'Storage & Backup Devices',
            'code' => 'STG',
            'description' => 'Penyimpanan SAN dan NAS server TIK',
        ]);

        $createResponse->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', [
            'code' => 'STG',
            'name' => 'Storage & Backup Devices',
        ]);
    }

    public function test_category_cannot_be_deleted_if_linked_to_items(): void
    {
        $category = Category::create([
            'name' => 'Server & Cloud',
            'code' => 'SRV-TEST',
        ]);

        $location = Location::create([
            'name' => 'NOC TIK',
        ]);

        Item::create([
            'item_code' => 'TIK-IT-9999',
            'name' => 'Main Server',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'quantity' => 1,
            'unit' => 'unit',
            'condition' => 'baik',
            'status' => 'tersedia',
        ]);

        $deleteResponse = $this->actingAs($this->admin)->delete(route('categories.destroy', $category));
        $deleteResponse->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_locations_crud_and_protection(): void
    {
        $response = $this->actingAs($this->admin)->post(route('locations.store'), [
            'name' => 'Ruang Cyber Security Diskominfo',
            'building' => 'Gedung A',
            'floor' => '2',
            'room' => 'R-205',
        ]);

        $response->assertRedirect(route('locations.index'));
        $location = Location::where('name', 'Ruang Cyber Security Diskominfo')->first();
        $this->assertNotNull($location);

        // Update
        $this->actingAs($this->admin)->put(route('locations.update', $location), [
            'name' => 'Ruang CSIRT Diskominfo',
            'building' => 'Gedung A',
            'floor' => '2',
            'room' => 'R-205',
        ])->assertRedirect(route('locations.index'));

        $this->assertDatabaseHas('locations', ['name' => 'Ruang CSIRT Diskominfo']);

        // Delete empty location
        $this->actingAs($this->admin)->delete(route('locations.destroy', $location))
            ->assertRedirect(route('locations.index'));
        $this->assertDatabaseMissing('locations', ['id' => $location->id]);
    }

    public function test_suppliers_crud_and_protection(): void
    {
        $response = $this->actingAs($this->admin)->post(route('suppliers.store'), [
            'name' => 'PT Mitra Solusi Sidoarjo',
            'contact_person' => 'Ahmad',
            'phone' => '08123456789',
            'email' => 'contact@mitrasidoarjo.co.id',
            'address' => 'Jl. Pahlawan Sidoarjo',
        ]);

        $response->assertRedirect(route('suppliers.index'));
        $supplier = Supplier::where('name', 'PT Mitra Solusi Sidoarjo')->first();
        $this->assertNotNull($supplier);

        // Delete empty supplier
        $this->actingAs($this->admin)->delete(route('suppliers.destroy', $supplier))
            ->assertRedirect(route('suppliers.index'));
        $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
    }

    public function test_print_label_and_qr_code_download(): void
    {
        $category = Category::create(['name' => 'Switch Hub', 'code' => 'SWT']);
        $location = Location::create(['name' => 'Server Room']);

        $item = Item::create([
            'item_code' => 'TIK-IT-1234',
            'name' => 'Cisco Catalyst Switch 48 Port',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'serial_number' => 'CSCO-998877',
            'quantity' => 1,
            'unit' => 'unit',
            'condition' => 'baik',
            'status' => 'tersedia',
        ]);

        // Test Print Label View
        $printResponse = $this->actingAs($this->admin)->get(route('items.print-label', $item));
        $printResponse->assertStatus(200);
        $printResponse->assertSee('TIK-IT-1234');
        $printResponse->assertSee('Cisco Catalyst Switch 48 Port');
        $printResponse->assertSee('Pemerintah Kabupaten Sidoarjo', false);

        // Test QR SVG Download
        $qrResponse = $this->actingAs($this->admin)->get(route('items.download-qr', $item));
        $qrResponse->assertStatus(200);
        $qrResponse->assertHeader('Content-Type', 'image/svg+xml');
        $this->assertStringContainsString('<svg', $qrResponse->getContent());
    }

    public function test_global_search_modal_endpoint(): void
    {
        $category = Category::create(['name' => 'Access Point Wireless', 'code' => 'WIFI']);
        $location = Location::create(['name' => 'Command Center Sidoarjo', 'building' => 'Gedung B']);

        $item = Item::create([
            'item_code' => 'TIK-IT-7788',
            'name' => 'Ubiquiti UniFi AP WiFi 6',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'serial_number' => 'UBNT-WF6-4433',
            'quantity' => 2,
            'unit' => 'unit',
            'condition' => 'baik',
            'status' => 'tersedia',
        ]);

        // Search for item
        $searchItemResponse = $this->actingAs($this->admin)->getJson(route('global.search', ['q' => 'Ubiquiti']));
        $searchItemResponse->assertStatus(200);
        $searchItemResponse->assertJsonFragment(['title' => 'Ubiquiti UniFi AP WiFi 6']);

        // Search for serial number
        $searchSnResponse = $this->actingAs($this->admin)->getJson(route('global.search', ['q' => 'UBNT-WF6']));
        $searchSnResponse->assertStatus(200);
        $searchSnResponse->assertJsonFragment(['code' => 'TIK-IT-7788']);

        // Search for location
        $searchLocResponse = $this->actingAs($this->admin)->getJson(route('global.search', ['q' => 'Command Center']));
        $searchLocResponse->assertStatus(200);
        $searchLocResponse->assertJsonFragment(['title' => 'Command Center Sidoarjo']);

        // Search with 1 character should return empty
        $searchEmptyResponse = $this->actingAs($this->admin)->getJson(route('global.search', ['q' => 'U']));
        $searchEmptyResponse->assertStatus(200);
        $searchEmptyResponse->assertJsonPath('total_results', 0);
    }
}
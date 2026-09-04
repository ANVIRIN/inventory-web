<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\IncomingItem;
use App\Models\Item;
use App\Models\Location;
use App\Models\OutgoingItem;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DashboardAndReportingTest extends TestCase
{
    use DatabaseTransactions;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::where('email', 'superadmin@sidoarjokab.go.id')->first()
            ?? User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    public function test_dashboard_loads_with_analytics_and_charts(): void
    {
        $response = $this->actingAs($this->admin)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Analytics & Inventaris', false);
        $response->assertSee('Total Jenis Aset');
        $response->assertSee('Stok Tersedia');
        $response->assertSee('Sedang Dipinjam');
        $response->assertSee('Peringatan Stok Menipis');
        $response->assertSee('Riwayat Log Aktivitas Sistem');

        $response->assertViewHasAll([
            'stats',
            'trendChart',
            'conditionChart',
            'categoryChart',
            'lowStockItems',
            'recentActivities',
        ]);
    }

    public function test_reports_index_page_loads_with_all_report_types(): void
    {
        // 1. Inventory Report (Default)
        $invResponse = $this->actingAs($this->admin)->get(route('reports.index', ['type' => 'inventory']));
        $invResponse->assertStatus(200);
        $invResponse->assertSee('Laporan Rekapitulasi Stok & Inventaris Aset TIK');

        // 2. Incoming Report
        $inResponse = $this->actingAs($this->admin)->get(route('reports.index', ['type' => 'incoming']));
        $inResponse->assertStatus(200);
        $inResponse->assertSee('Laporan Pengadaan & Penerimaan Barang Masuk TIK');

        // 3. Outgoing Report
        $outResponse = $this->actingAs($this->admin)->get(route('reports.index', ['type' => 'outgoing']));
        $outResponse->assertStatus(200);
        $outResponse->assertSee('Laporan Distribusi & Pengeluaran Barang TIK');

        // 4. Borrowing Report
        $brwResponse = $this->actingAs($this->admin)->get(route('reports.index', ['type' => 'borrowing']));
        $brwResponse->assertStatus(200);
        $brwResponse->assertSee('Laporan Peminjaman & Sirkulasi Perangkat TIK');

        // 5. Maintenance Report
        $mntResponse = $this->actingAs($this->admin)->get(route('reports.index', ['type' => 'maintenance']));
        $mntResponse->assertStatus(200);
        $mntResponse->assertSee('Laporan Perangkat TIK Rusak, Servis & Non-Aktif');
    }

    public function test_reports_filtering_works_properly(): void
    {
        $category = Category::first();
        $this->assertNotNull($category);

        $response = $this->actingAs($this->admin)->get(route('reports.index', [
            'type' => 'inventory',
            'category_id' => $category->id,
            'status' => 'tersedia',
        ]));

        $response->assertStatus(200);
        $response->assertViewHas('report');
        $report = $response->viewData('report');
        $this->assertEquals('inventory', $report['type']);
    }

    public function test_export_pdf_generates_valid_pdf_download(): void
    {
        $response = $this->actingAs($this->admin)->get(route('reports.export.pdf', [
            'type' => 'inventory',
        ]));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'EXPORT_PDF',
            'module' => 'reports',
        ]);
    }

    public function test_export_excel_generates_valid_spreadsheet_download(): void
    {
        $response = $this->actingAs($this->admin)->get(route('reports.export.excel', [
            'type' => 'inventory',
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('.xlsx', $response->headers->get('content-disposition'));

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'EXPORT_EXCEL',
            'module' => 'reports',
        ]);
    }

    public function test_print_view_renders_with_official_letterhead(): void
    {
        $response = $this->actingAs($this->admin)->get(route('reports.print', [
            'type' => 'inventory',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Pemerintah Kabupaten Sidoarjo');
        $response->assertSee('Dinas Komunikasi dan Informatika');
        $response->assertSee('Bidang Tata Kelola Informatika & Persandian', false);
        $response->assertSee('Pengurus Barang Pengguna TIK');
    }
}
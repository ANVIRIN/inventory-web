<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\Category;
use App\Models\Location;
use App\Models\Supplier;
use App\Services\ActivityLogService;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService,
        protected ActivityLogService $activityLogService
    ) {}

    /**
     * Display the interactive reporting center with dynamic filtering.
     */
    public function index(Request $request): View
    {
        $filters = $request->only([
            'type',
            'date_from',
            'date_to',
            'category_id',
            'location_id',
            'supplier_id',
            'status',
            'condition',
            'search',
        ]);

        // Default to inventory report if type is empty
        if (empty($filters['type'])) {
            $filters['type'] = 'inventory';
        }

        $report = $this->reportService->generateReport($filters);

        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('reports.index', compact('report', 'categories', 'locations', 'suppliers', 'filters'));
    }

    /**
     * Export the filtered report to PDF with Diskominfo official letterhead.
     */
    public function exportPdf(Request $request): Response
    {
        $filters = $request->only([
            'type',
            'date_from',
            'date_to',
            'category_id',
            'location_id',
            'supplier_id',
            'status',
            'condition',
            'search',
        ]);

        if (empty($filters['type'])) {
            $filters['type'] = 'inventory';
        }

        $report = $this->reportService->generateReport($filters);

        $this->activityLogService->log(
            'EXPORT_PDF',
            'reports',
            "Mengekspor {$report['title']} ke format PDF"
        );

        $pdf = Pdf::loadView('reports.pdf.template', compact('report'))
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', true);

        $filename = 'Laporan-' . ucfirst($report['type']) . '-' . now()->format('Ymd-His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export the filtered report to formatted Excel spreadsheet.
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        $filters = $request->only([
            'type',
            'date_from',
            'date_to',
            'category_id',
            'location_id',
            'supplier_id',
            'status',
            'condition',
            'search',
        ]);

        if (empty($filters['type'])) {
            $filters['type'] = 'inventory';
        }

        $report = $this->reportService->generateReport($filters);

        $this->activityLogService->log(
            'EXPORT_EXCEL',
            'reports',
            "Mengekspor {$report['title']} ke format Excel"
        );

        $filename = 'Laporan-' . ucfirst($report['type']) . '-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(
            new ReportExport($report['type'], $report['records'], $report['title']),
            $filename
        );
    }

    /**
     * Display printable view for direct browser printing.
     */
    public function print(Request $request): View
    {
        $filters = $request->only([
            'type',
            'date_from',
            'date_to',
            'category_id',
            'location_id',
            'supplier_id',
            'status',
            'condition',
            'search',
        ]);

        if (empty($filters['type'])) {
            $filters['type'] = 'inventory';
        }

        $report = $this->reportService->generateReport($filters);

        $this->activityLogService->log(
            'PRINT',
            'reports',
            "Mencetak langsung {$report['title']}"
        );

        return view('reports.print', compact('report'));
    }
}
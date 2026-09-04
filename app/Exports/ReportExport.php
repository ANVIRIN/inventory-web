<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    protected int $rowIndex = 0;

    public function __construct(
        protected string $type,
        protected Collection $records,
        protected string $title
    ) {}

    public function collection(): Collection
    {
        return $this->records;
    }

    public function title(): string
    {
        return substr($this->title, 0, 31);
    }

    public function headings(): array
    {
        return match ($this->type) {
            'incoming' => [
                'No',
                'No Bukti Transaksi',
                'No Invoice',
                'Tanggal Masuk',
                'Kode Aset',
                'Nama Perangkat',
                'Kategori',
                'Penyedia / Vendor',
                'Jumlah Masuk',
                'Harga Satuan (Rp)',
                'Total Nilai (Rp)',
                'Diterima Oleh',
            ],
            'outgoing' => [
                'No',
                'No Bukti Transaksi',
                'Tanggal Keluar',
                'Kode Aset',
                'Nama Perangkat',
                'Kategori',
                'Jumlah Keluar',
                'Tujuan / OPD',
                'Penerima',
                'Keperluan',
                'Petugas Distribusi',
            ],
            'borrowing' => [
                'No',
                'Kode Peminjaman',
                'Tanggal Pinjam',
                'Estimasi Kembali',
                'Tanggal Pengembalian',
                'Kode Aset',
                'Nama Perangkat',
                'Peminjam',
                'Instansi / Bidang',
                'Jumlah Unit',
                'Status Peminjaman',
            ],
            'maintenance' => [
                'No',
                'Kode Aset',
                'Nama Perangkat',
                'Kategori',
                'Nomor Seri',
                'Lokasi Terakhir',
                'Jumlah',
                'Kondisi Fisik',
                'Status Aset',
                'Keterangan Kerusakan',
            ],
            default => [
                'No',
                'Kode Aset',
                'Nama Perangkat',
                'Kategori',
                'Merk / Model',
                'Nomor Seri',
                'Jumlah',
                'Satuan',
                'Kondisi',
                'Status',
                'Lokasi Ruangan',
                'Tgl Perolehan',
                'Nilai Aset (Rp)',
            ],
        };
    }

    public function map($row): array
    {
        $this->rowIndex++;

        return match ($this->type) {
            'incoming' => [
                $this->rowIndex,
                $row->transaction_code,
                $row->invoice_number ?? '-',
                $row->transaction_date ? $row->transaction_date->format('d/m/Y') : '-',
                $row->item->item_code ?? '-',
                $row->item->name ?? '-',
                $row->item->category->name ?? '-',
                $row->supplier->name ?? '-',
                $row->quantity,
                $row->unit_price,
                $row->total_price,
                $row->received_by ?? '-',
            ],
            'outgoing' => [
                $this->rowIndex,
                $row->transaction_code,
                $row->transaction_date ? $row->transaction_date->format('d/m/Y') : '-',
                $row->item->item_code ?? '-',
                $row->item->name ?? '-',
                $row->item->category->name ?? '-',
                $row->quantity,
                $row->destination,
                $row->recipient,
                $row->purpose ?? '-',
                $row->issued_by ?? '-',
            ],
            'borrowing' => [
                $this->rowIndex,
                $row->borrowing_code,
                $row->borrow_date ? $row->borrow_date->format('d/m/Y') : '-',
                $row->expected_return_date ? $row->expected_return_date->format('d/m/Y') : '-',
                $row->return_date ? $row->return_date->format('d/m/Y') : 'Belum Kembali',
                $row->item->item_code ?? '-',
                $row->item->name ?? '-',
                $row->borrower,
                $row->department,
                $row->quantity,
                $row->status_label,
            ],
            'maintenance' => [
                $this->rowIndex,
                $row->item_code,
                $row->name,
                $row->category->name ?? '-',
                $row->serial_number ?? '-',
                $row->location->name ?? '-',
                $row->quantity,
                $row->condition_label,
                $row->status_label,
                $row->description ?? '-',
            ],
            default => [
                $this->rowIndex,
                $row->item_code,
                $row->name,
                $row->category->name ?? '-',
                ($row->brand ? $row->brand . ' ' : '') . ($row->model ?? '-'),
                $row->serial_number ?? '-',
                $row->quantity,
                $row->unit,
                $row->condition_label,
                $row->status_label,
                $row->location->name ?? '-',
                $row->acquisition_date ? $row->acquisition_date->format('d/m/Y') : '-',
                (float) $row->acquisition_price,
            ],
        };
    }

    public function styles(Worksheet $sheet): array
    {
        $highestColumn = $sheet->getHighestColumn();
        $highestRow = $sheet->getHighestRow();

        // Style the header row (Row 1)
        $sheet->getStyle("A1:{$highestColumn}1")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E3A8A'], // Diskominfo Navy
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Borders for all data cells
        $sheet->getStyle("A1:{$highestColumn}{$highestRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CBD5E1'],
                ],
            ],
        ]);

        // Auto height
        $sheet->getRowDimension(1)->setRowHeight(28);

        return [];
    }
}
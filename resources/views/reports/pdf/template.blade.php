<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $report['title'] }}</title>
    <style>
        @page {
            margin: 12mm 10mm 15mm 10mm;
            size: a4 landscape;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 8.5pt;
            line-height: 1.3;
            color: #0f172a;
            margin: 0;
            padding: 0;
        }

        /* Kop Surat Resmi */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2px;
        }

        .kop-table td {
            vertical-align: middle;
        }

        .kop-text {
            text-align: center;
        }

        .kop-text .instansi-1 {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
        }

        .kop-text .instansi-2 {
            font-size: 13pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #1e3a8a;
            margin: 2px 0;
        }

        .kop-text .bidang {
            font-size: 9.5pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #334155;
            margin-bottom: 2px;
        }

        .kop-text .alamat {
            font-size: 7.5pt;
            color: #475569;
        }

        /* Garis Pemisah Kop Ganda */
        .kop-divider-thick {
            border-bottom: 2.5px solid #000000;
            margin-top: 5px;
        }

        .kop-divider-thin {
            border-bottom: 0.8px solid #000000;
            margin-top: 1.5px;
            margin-bottom: 12px;
        }

        /* Header Laporan */
        .report-header {
            text-align: center;
            margin-bottom: 12px;
        }

        .report-title {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #1e293b;
            margin-bottom: 3px;
        }

        .report-meta {
            font-size: 7.5pt;
            color: #64748b;
        }

        /* Table Data */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .data-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            font-size: 7.5pt;
            text-transform: uppercase;
            padding: 5px 6px;
            border: 1px solid #1e3a8a;
            text-align: left;
        }

        .data-table td {
            padding: 4.5px 6px;
            border: 0.5px solid #cbd5e1;
            font-size: 7.5pt;
            vertical-align: middle;
        }

        .data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-mono { font-family: monospace; font-weight: bold; }
        .font-bold { font-weight: bold; }

        .badge {
            display: inline-block;
            padding: 1px 4px;
            border-radius: 3px;
            font-size: 6.5pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-success { background-color: #dcfce7; color: #166534; }
        .badge-warning { background-color: #fef3c7; color: #92400e; }
        .badge-danger { background-color: #fee2e2; color: #991b1b; }
        .badge-info { background-color: #e0f2fe; color: #075985; }
        .badge-gray { background-color: #f1f5f9; color: #475569; }

        /* Summary Bar */
        .summary-box {
            margin-bottom: 15px;
            padding: 6px 10px;
            background-color: #f1f5f9;
            border-left: 3px solid #1e3a8a;
            font-size: 8pt;
        }

        /* Lembar Tanda Tangan */
        .signature-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        .signature-table td {
            width: 50%;
            vertical-align: top;
            text-align: center;
            font-size: 8pt;
        }

        .signature-space {
            height: 50px;
        }

        .signature-name {
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .signature-nip {
            color: #475569;
            font-size: 7.5pt;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT RESMI DISKOMINFO KABUPATEN SIDOARJO -->
    <table class="kop-table">
        <tr>
            <td class="kop-text">
                <div class="instansi-1">Pemerintah Kabupaten Sidoarjo</div>
                <div class="instansi-2">Dinas Komunikasi dan Informatika</div>
                <div class="bidang">Bidang Tata Kelola Informatika & Persandian</div>
                <div class="alamat">
                    Jl. Diponegoro No. 139, Lemahputro, Kec. Sidoarjo, Kabupaten Sidoarjo, Jawa Timur 61213<br>
                    Telepon: (031) 8951111 &bull; Pos-el: diskominfo@sidoarjokab.go.id &bull; Laman: kominfo.sidoarjokab.go.id
                </div>
            </td>
        </tr>
    </table>

    <div class="kop-divider-thick"></div>
    <div class="kop-divider-thin"></div>

    <!-- JUDUL LAPORAN & METADATA -->
    <div class="report-header">
        <div class="report-title">{{ $report['title'] }}</div>
        <div class="report-meta">
            Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB &bull; 
            Oleh: {{ auth()->user()->name ?? 'Administrator TIK' }} &bull;
            Total Catatan: {{ $report['summary']['total_records'] }} Data
        </div>
    </div>

    <!-- REKAPITULASI RINGKAS -->
    <div class="summary-box">
        <strong>Ringkasan Eksekutif:</strong>
        @if ($report['type'] === 'inventory')
            Total Perangkat: {{ $report['summary']['total_records'] }} Jenis | 
            Total Unit Fisik: {{ $report['summary']['total_units'] }} Unit | 
            Stok Tersedia: {{ $report['summary']['available_units'] }} Unit | 
            Sedang Dipinjam: {{ $report['summary']['borrowed_units'] }} Unit | 
            Estimasi Nilai Aset: Rp {{ number_format($report['summary']['total_value'], 0, ',', '.') }}
        @elseif ($report['type'] === 'incoming')
            Total Transaksi: {{ $report['summary']['total_records'] }} Pengadaan | 
            Total Unit Masuk: {{ $report['summary']['total_units'] }} Unit | 
            Total Nilai Pengadaan: Rp {{ number_format($report['summary']['total_value'], 0, ',', '.') }}
        @elseif ($report['type'] === 'outgoing')
            Total Transaksi: {{ $report['summary']['total_records'] }} Distribusi | 
            Total Unit Disalurkan: {{ $report['summary']['total_units'] }} Unit
        @elseif ($report['type'] === 'borrowing')
            Total Transaksi: {{ $report['summary']['total_records'] }} Peminjaman | 
            Aktif Dipinjam: {{ $report['summary']['active_count'] }} | 
            Telah Kembali: {{ $report['summary']['returned_count'] }} | 
            Terlambat (Overdue): {{ $report['summary']['overdue_count'] }} Kasus
        @elseif ($report['type'] === 'maintenance')
            Total Perangkat Terkendala: {{ $report['summary']['total_records'] }} Jenis | 
            Rusak Ringan: {{ $report['summary']['minor_damage'] }} | 
            Rusak Berat: {{ $report['summary']['major_damage'] }} | 
            Dalam Perbaikan: {{ $report['summary']['under_repair'] }} | 
            Hilang: {{ $report['summary']['lost_count'] }}
        @endif
    </div>

    <!-- TABEL DATA LAPORAN -->
    <table class="data-table">
        <thead>
            @if ($report['type'] === 'incoming')
                <tr>
                    <th class="text-center" style="width: 25px;">No</th>
                    <th>No Bukti / Invoice</th>
                    <th>Tanggal</th>
                    <th>Kode Aset</th>
                    <th>Nama Perangkat TIK</th>
                    <th>Vendor / Rekanan</th>
                    <th class="text-center">Jml</th>
                    <th class="text-right">Harga Satuan</th>
                    <th class="text-right">Total Nilai</th>
                    <th>Penerima</th>
                </tr>
            @elseif ($report['type'] === 'outgoing')
                <tr>
                    <th class="text-center" style="width: 25px;">No</th>
                    <th>No Transaksi</th>
                    <th>Tanggal</th>
                    <th>Kode Aset</th>
                    <th>Nama Perangkat TIK</th>
                    <th>Tujuan / OPD</th>
                    <th>Penerima</th>
                    <th class="text-center">Jml</th>
                    <th>Keperluan</th>
                    <th>Petugas</th>
                </tr>
            @elseif ($report['type'] === 'borrowing')
                <tr>
                    <th class="text-center" style="width: 25px;">No</th>
                    <th>Kode Pinjam</th>
                    <th>Tgl Pinjam</th>
                    <th>Tenggat</th>
                    <th>Tgl Kembali</th>
                    <th>Perangkat TIK</th>
                    <th>Peminjam & Instansi</th>
                    <th class="text-center">Jml</th>
                    <th class="text-center">Status</th>
                </tr>
            @elseif ($report['type'] === 'maintenance')
                <tr>
                    <th class="text-center" style="width: 25px;">No</th>
                    <th>Kode Aset</th>
                    <th>Nama Perangkat TIK</th>
                    <th>Kategori</th>
                    <th>Nomor Seri</th>
                    <th>Lokasi Ruangan</th>
                    <th class="text-center">Jml</th>
                    <th class="text-center">Kondisi</th>
                    <th>Keterangan Kerusakan</th>
                </tr>
            @else
                <!-- Default: Inventory Stock -->
                <tr>
                    <th class="text-center" style="width: 25px;">No</th>
                    <th>Kode Aset</th>
                    <th>Nama Perangkat TIK</th>
                    <th>Kategori</th>
                    <th>Merk / Model</th>
                    <th>Nomor Seri</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Kondisi</th>
                    <th class="text-center">Status</th>
                    <th>Lokasi Ruangan</th>
                    <th class="text-right">Harga Perolehan</th>
                </tr>
            @endif
        </thead>
        <tbody>
            @forelse ($report['records'] as $index => $row)
                @if ($report['type'] === 'incoming')
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            <span class="font-mono">{{ $row->transaction_code }}</span><br>
                            <span style="color: #64748b; font-size: 6.5pt;">Inv: {{ $row->invoice_number ?? '-' }}</span>
                        </td>
                        <td>{{ $row->transaction_date ? $row->transaction_date->format('d/m/Y') : '-' }}</td>
                        <td class="font-mono">{{ $row->item->item_code ?? '-' }}</td>
                        <td class="font-bold">{{ $row->item->name ?? '-' }}</td>
                        <td>{{ $row->supplier->name ?? '-' }}</td>
                        <td class="text-center font-bold">{{ $row->quantity }}</td>
                        <td class="text-right">Rp {{ number_format((float)$row->unit_price, 0, ',', '.') }}</td>
                        <td class="text-right font-bold">Rp {{ number_format((float)$row->total_price, 0, ',', '.') }}</td>
                        <td>{{ $row->received_by ?? '-' }}</td>
                    </tr>
                @elseif ($report['type'] === 'outgoing')
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="font-mono">{{ $row->transaction_code }}</td>
                        <td>{{ $row->transaction_date ? $row->transaction_date->format('d/m/Y') : '-' }}</td>
                        <td class="font-mono">{{ $row->item->item_code ?? '-' }}</td>
                        <td class="font-bold">{{ $row->item->name ?? '-' }}</td>
                        <td>{{ $row->destination }}</td>
                        <td>{{ $row->recipient }}</td>
                        <td class="text-center font-bold">{{ $row->quantity }}</td>
                        <td>{{ $row->purpose ?? '-' }}</td>
                        <td>{{ $row->issued_by ?? '-' }}</td>
                    </tr>
                @elseif ($report['type'] === 'borrowing')
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="font-mono">{{ $row->borrowing_code }}</td>
                        <td>{{ $row->borrow_date ? $row->borrow_date->format('d/m/Y') : '-' }}</td>
                        <td>{{ $row->expected_return_date ? $row->expected_return_date->format('d/m/Y') : '-' }}</td>
                        <td>{{ $row->return_date ? $row->return_date->format('d/m/Y') : '-' }}</td>
                        <td>
                            <span class="font-bold">{{ $row->item->name ?? '-' }}</span><br>
                            <span class="font-mono" style="font-size: 6.5pt; color: #64748b;">{{ $row->item->item_code ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="font-bold">{{ $row->borrower }}</span><br>
                            <span style="font-size: 6.5pt; color: #64748b;">{{ $row->department }}</span>
                        </td>
                        <td class="text-center font-bold">{{ $row->quantity }}</td>
                        <td class="text-center">
                            @if ($row->status === 'returned')
                                <span class="badge badge-success">Dikembalikan</span>
                            @elseif ($row->status === 'overdue')
                                <span class="badge badge-danger">Terlambat</span>
                            @else
                                <span class="badge badge-warning">Dipinjam</span>
                            @endif
                        </td>
                    </tr>
                @elseif ($report['type'] === 'maintenance')
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="font-mono">{{ $row->item_code }}</td>
                        <td class="font-bold">{{ $row->name }}</td>
                        <td>{{ $row->category->name ?? '-' }}</td>
                        <td>{{ $row->serial_number ?? '-' }}</td>
                        <td>{{ $row->location->name ?? '-' }}</td>
                        <td class="text-center font-bold">{{ $row->quantity }} {{ $row->unit }}</td>
                        <td class="text-center">
                            @if ($row->condition === 'rusak_berat' || $row->condition === 'hilang')
                                <span class="badge badge-danger">{{ $row->condition_label }}</span>
                            @elseif ($row->condition === 'dalam_perbaikan')
                                <span class="badge badge-info">{{ $row->condition_label }}</span>
                            @else
                                <span class="badge badge-warning">{{ $row->condition_label }}</span>
                            @endif
                        </td>
                        <td>{{ $row->description ?? '-' }}</td>
                    </tr>
                @else
                    <!-- Default: Inventory Stock -->
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="font-mono">{{ $row->item_code }}</td>
                        <td class="font-bold">{{ $row->name }}</td>
                        <td>{{ $row->category->name ?? '-' }}</td>
                        <td>{{ ($row->brand ? $row->brand . ' ' : '') . ($row->model ?? '-') }}</td>
                        <td>{{ $row->serial_number ?? '-' }}</td>
                        <td class="text-center font-bold">{{ $row->quantity }} {{ $row->unit }}</td>
                        <td class="text-center">
                            <span class="badge {{ $row->condition === 'baik' ? 'badge-success' : 'badge-warning' }}">
                                {{ $row->condition_label }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $row->status === 'tersedia' ? 'badge-info' : 'badge-gray' }}">
                                {{ $row->status_label }}
                            </span>
                        </td>
                        <td>{{ $row->location->name ?? '-' }}</td>
                        <td class="text-right">Rp {{ number_format((float)$row->acquisition_price, 0, ',', '.') }}</td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td colspan="11" class="text-center" style="padding: 20px; color: #64748b;">
                        Tidak ada data yang sesuai dengan filter yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- LEMBAR PENGESAHAN LAPORAN RESMI -->
    <table class="signature-table">
        <tr>
            <td>
                Mengetahui,<br>
                <strong>Kepala Bidang Tata Kelola Informatika & Persandian</strong>
                <div class="signature-space"></div>
                <div class="signature-name">( ........................................................... )</div>
                <div class="signature-nip">NIP. .....................................................</div>
            </td>
            <td>
                Sidoarjo, {{ now()->translatedFormat('d F Y') }}<br>
                <strong>Pengurus Barang Pengguna TIK</strong>
                <div class="signature-space"></div>
                <div class="signature-name">{{ auth()->user()->name ?? '( ........................................................... )' }}</div>
                <div class="signature-nip">NIP. .....................................................</div>
            </td>
        </tr>
    </table>

</body>
</html>
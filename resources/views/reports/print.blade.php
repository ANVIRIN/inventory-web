<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak - {{ $report['title'] }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f8fafc;
            color: #0f172a;
            padding: 20px;
        }

        .controls {
            max-width: 1100px;
            margin: 0 auto 20px auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 18px;
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .btn {
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            border: 1px solid #cbd5e1;
            background: white;
            color: #1e293b;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease-in-out;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
            border-color: #1d4ed8;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .paper {
            max-width: 1100px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        /* Kop Surat */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            margin-bottom: 4px;
        }

        .instansi-1 {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
        }

        .instansi-2 {
            font-size: 16px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #1e3a8a;
            margin: 2px 0;
        }

        .bidang {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #334155;
            margin-bottom: 2px;
        }

        .alamat {
            font-size: 9.5px;
            color: #64748b;
            line-height: 1.4;
        }

        .kop-divider-thick {
            border-bottom: 3px solid #000;
            margin-top: 6px;
        }

        .kop-divider-thin {
            border-bottom: 1px solid #000;
            margin-top: 2px;
            margin-bottom: 16px;
        }

        /* Header Laporan */
        .report-title-box {
            text-align: center;
            margin-bottom: 16px;
        }

        .report-title {
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            color: #0f172a;
        }

        .report-meta {
            font-size: 10px;
            color: #64748b;
            margin-top: 3px;
        }

        /* Summary Box */
        .summary-box {
            background-color: #f1f5f9;
            border-left: 4px solid #1e3a8a;
            padding: 8px 12px;
            font-size: 11px;
            margin-bottom: 16px;
            border-radius: 0 6px 6px 0;
        }

        /* Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin-bottom: 24px;
        }

        .data-table th {
            background-color: #1e3a8a;
            color: white;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 9.5px;
            padding: 8px 10px;
            border: 1px solid #1e3a8a;
            text-align: left;
        }

        .data-table td {
            padding: 7px 10px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-mono { font-family: monospace; font-weight: 700; }
        .font-bold { font-weight: 700; }

        /* Signature */
        .signature-grid {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            page-break-inside: avoid;
        }

        .signature-col {
            width: 40%;
            text-align: center;
            font-size: 11px;
        }

        .signature-space {
            height: 60px;
        }

        .signature-name {
            font-weight: 700;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .signature-nip {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .controls {
                display: none !important;
            }

            .paper {
                border: none;
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }

            @page {
                size: a4 landscape;
                margin: 12mm 10mm;
            }
        }
    </style>
</head>
<body>

    <!-- Controls (Hidden on Print) -->
    <div class="controls">
        <div class="flex items-center gap-2">
            <a href="{{ route('reports.index', request()->query()) }}" class="btn">
                &larr; Kembali ke Modul Laporan
            </a>
            <span style="font-size: 12px; color: #64748b;">Pratinjau Tata Letak Dokumen Resmi</span>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-primary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Cetak Dokumen Sekarang (Print)
        </button>
    </div>

    <!-- Printable Paper Area -->
    <div class="paper">
        <!-- KOP SURAT -->
        <table class="kop-table">
            <tr>
                <td>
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

        <!-- TITLE -->
        <div class="report-title-box">
            <div class="report-title">{{ $report['title'] }}</div>
            <div class="report-meta">
                Tanggal Cetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB &bull; 
                Petugas: {{ auth()->user()->name ?? 'Administrator TIK' }} &bull;
                Total Data: {{ $report['summary']['total_records'] }} Catatan
            </div>
        </div>

        <!-- SUMMARY -->
        <div class="summary-box">
            <strong>Ringkasan Eksekutif:</strong>
            @if ($report['type'] === 'inventory')
                Total Perangkat: {{ $report['summary']['total_records'] }} Jenis | 
                Total Fisik: {{ $report['summary']['total_units'] }} Unit | 
                Tersedia: {{ $report['summary']['available_units'] }} Unit | 
                Dipinjam: {{ $report['summary']['borrowed_units'] }} Unit | 
                Nilai Aset: Rp {{ number_format($report['summary']['total_value'], 0, ',', '.') }}
            @elseif ($report['type'] === 'incoming')
                Total Pengadaan: {{ $report['summary']['total_records'] }} Transaksi | 
                Total Unit Masuk: {{ $report['summary']['total_units'] }} Unit | 
                Total Nilai: Rp {{ number_format($report['summary']['total_value'], 0, ',', '.') }}
            @elseif ($report['type'] === 'outgoing')
                Total Distribusi: {{ $report['summary']['total_records'] }} Transaksi | 
                Total Unit Disalurkan: {{ $report['summary']['total_units'] }} Unit
            @elseif ($report['type'] === 'borrowing')
                Total Peminjaman: {{ $report['summary']['total_records'] }} | 
                Aktif: {{ $report['summary']['active_count'] }} | 
                Kembali: {{ $report['summary']['returned_count'] }} | 
                Overdue: {{ $report['summary']['overdue_count'] }} Kasus
            @elseif ($report['type'] === 'maintenance')
                Total Perangkat Terkendala: {{ $report['summary']['total_records'] }} Jenis | 
                Rusak Ringan: {{ $report['summary']['minor_damage'] }} | 
                Rusak Berat: {{ $report['summary']['major_damage'] }} | 
                Dalam Servis: {{ $report['summary']['under_repair'] }} | 
                Hilang: {{ $report['summary']['lost_count'] }}
            @endif
        </div>

        <!-- TABLE -->
        <table class="data-table">
            <thead>
                @if ($report['type'] === 'incoming')
                    <tr>
                        <th class="text-center" style="width: 35px;">No</th>
                        <th>No Bukti Transaksi</th>
                        <th>No Invoice</th>
                        <th>Tanggal</th>
                        <th>Kode Aset</th>
                        <th>Nama Perangkat TIK</th>
                        <th>Vendor / Rekanan</th>
                        <th class="text-center">Jml</th>
                        <th class="text-right">Harga Satuan</th>
                        <th class="text-right">Total Nilai</th>
                    </tr>
                @elseif ($report['type'] === 'outgoing')
                    <tr>
                        <th class="text-center" style="width: 35px;">No</th>
                        <th>No Bukti Transaksi</th>
                        <th>Tanggal</th>
                        <th>Kode Aset</th>
                        <th>Nama Perangkat TIK</th>
                        <th>Tujuan / OPD</th>
                        <th>Penerima</th>
                        <th class="text-center">Jml</th>
                        <th>Keperluan</th>
                    </tr>
                @elseif ($report['type'] === 'borrowing')
                    <tr>
                        <th class="text-center" style="width: 35px;">No</th>
                        <th>Kode Pinjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Estimasi Kembali</th>
                        <th>Tgl Kembali</th>
                        <th>Perangkat TIK</th>
                        <th>Peminjam & Instansi</th>
                        <th class="text-center">Jml</th>
                        <th class="text-center">Status</th>
                    </tr>
                @elseif ($report['type'] === 'maintenance')
                    <tr>
                        <th class="text-center" style="width: 35px;">No</th>
                        <th>Kode Aset</th>
                        <th>Nama Perangkat TIK</th>
                        <th>Kategori</th>
                        <th>Nomor Seri</th>
                        <th>Lokasi Terakhir</th>
                        <th class="text-center">Jml</th>
                        <th class="text-center">Kondisi</th>
                        <th>Keterangan</th>
                    </tr>
                @else
                    <tr>
                        <th class="text-center" style="width: 35px;">No</th>
                        <th>Kode Aset</th>
                        <th>Nama Perangkat TIK</th>
                        <th>Kategori</th>
                        <th>Merk / Model</th>
                        <th>Nomor Seri</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Kondisi</th>
                        <th class="text-center">Status</th>
                        <th>Lokasi</th>
                        <th class="text-right">Nilai Satuan</th>
                    </tr>
                @endif
            </thead>
            <tbody>
                @forelse ($report['records'] as $index => $row)
                    @if ($report['type'] === 'incoming')
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="font-mono">{{ $row->transaction_code }}</td>
                            <td>{{ $row->invoice_number ?? '-' }}</td>
                            <td>{{ $row->transaction_date ? $row->transaction_date->format('d/m/Y') : '-' }}</td>
                            <td class="font-mono">{{ $row->item->item_code ?? '-' }}</td>
                            <td class="font-bold">{{ $row->item->name ?? '-' }}</td>
                            <td>{{ $row->supplier->name ?? '-' }}</td>
                            <td class="text-center font-bold">{{ $row->quantity }}</td>
                            <td class="text-right">Rp {{ number_format((float)$row->unit_price, 0, ',', '.') }}</td>
                            <td class="text-right font-bold">Rp {{ number_format((float)$row->total_price, 0, ',', '.') }}</td>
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
                        </tr>
                    @elseif ($report['type'] === 'borrowing')
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="font-mono">{{ $row->borrowing_code }}</td>
                            <td>{{ $row->borrow_date ? $row->borrow_date->format('d/m/Y') : '-' }}</td>
                            <td>{{ $row->expected_return_date ? $row->expected_return_date->format('d/m/Y') : '-' }}</td>
                            <td>{{ $row->return_date ? $row->return_date->format('d/m/Y') : 'Belum Kembali' }}</td>
                            <td>
                                <span class="font-bold">{{ $row->item->name ?? '-' }}</span> ({{ $row->item->item_code ?? '-' }})
                            </td>
                            <td>{{ $row->borrower }} - {{ $row->department }}</td>
                            <td class="text-center font-bold">{{ $row->quantity }}</td>
                            <td class="text-center font-bold">{{ $row->status_label }}</td>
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
                            <td class="text-center font-bold">{{ $row->condition_label }}</td>
                            <td>{{ $row->description ?? '-' }}</td>
                        </tr>
                    @else
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="font-mono">{{ $row->item_code }}</td>
                            <td class="font-bold">{{ $row->name }}</td>
                            <td>{{ $row->category->name ?? '-' }}</td>
                            <td>{{ ($row->brand ? $row->brand . ' ' : '') . ($row->model ?? '-') }}</td>
                            <td>{{ $row->serial_number ?? '-' }}</td>
                            <td class="text-center font-bold">{{ $row->quantity }} {{ $row->unit }}</td>
                            <td class="text-center font-bold">{{ $row->condition_label }}</td>
                            <td class="text-center font-bold">{{ $row->status_label }}</td>
                            <td>{{ $row->location->name ?? '-' }}</td>
                            <td class="text-right">Rp {{ number_format((float)$row->acquisition_price, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="11" class="text-center" style="padding: 24px; color: #64748b;">
                            Tidak ada data yang sesuai dengan filter pencarian laporan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- SIGNATURES -->
        <div class="signature-grid">
            <div class="signature-col">
                Mengetahui,<br>
                <strong>Kepala Bidang Tata Kelola Informatika & Persandian</strong>
                <div class="signature-space"></div>
                <div class="signature-name">( ........................................................... )</div>
                <div class="signature-nip">NIP. .....................................................</div>
            </div>
            <div class="signature-col">
                Sidoarjo, {{ now()->translatedFormat('d F Y') }}<br>
                <strong>Pengurus Barang Pengguna TIK</strong>
                <div class="signature-space"></div>
                <div class="signature-name">{{ auth()->user()->name ?? '( ........................................................... )' }}</div>
                <div class="signature-nip">NIP. .....................................................</div>
            </div>
        </div>
    </div>

</body>
</html>
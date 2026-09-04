<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label Inventaris - {{ $item->item_code }} - Diskominfo Sidoarjo</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f1f5f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .controls {
            margin-bottom: 20px;
            display: flex;
            gap: 12px;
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
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            transition: all 0.2s;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
            border-color: #1d4ed8;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        /* The Asset Sticker Container */
        .sticker-card {
            width: 90mm;
            min-height: 54mm;
            background: #ffffff;
            border: 2px solid #0f172a;
            border-radius: 6px;
            padding: 3mm 4mm;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            position: relative;
            color: #0f172a;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sticker-header {
            text-align: center;
            border-bottom: 1.5px solid #0f172a;
            padding-bottom: 2mm;
            margin-bottom: 2mm;
        }

        .sticker-header h1 {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
            line-height: 1.2;
        }

        .sticker-header h2 {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            color: #1e40af;
            line-height: 1.2;
        }

        .sticker-header p {
            font-size: 7.5px;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .sticker-body {
            display: flex;
            align-items: center;
            gap: 3mm;
            flex: 1;
        }

        .info-col {
            flex: 1;
            font-size: 8px;
            line-height: 1.35;
        }

        .info-row {
            margin-bottom: 1.5mm;
        }

        .info-label {
            font-size: 7px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            display: block;
        }

        .info-value {
            font-size: 9px;
            font-weight: 700;
            color: #0f172a;
            word-break: break-word;
        }

        .info-code {
            font-size: 11px;
            font-weight: 800;
            font-family: monospace;
            color: #1e3a8a;
            background: #e0e7ff;
            padding: 1px 4px;
            border-radius: 3px;
            display: inline-block;
            margin-bottom: 2px;
        }

        .qr-col {
            width: 25mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .qr-wrapper {
            width: 23mm;
            height: 23mm;
            background: white;
            padding: 1mm;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-wrapper svg {
            width: 100%;
            height: 100%;
        }

        .qr-note {
            font-size: 6.5px;
            font-weight: 600;
            color: #64748b;
            margin-top: 1mm;
            text-align: center;
        }

        .sticker-footer {
            border-top: 1px dashed #94a3b8;
            padding-top: 1.5mm;
            margin-top: 1.5mm;
            text-align: center;
            font-size: 6.5px;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
        }

        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
                min-height: auto;
                display: block;
            }

            .controls {
                display: none !important;
            }

            .sticker-card {
                border: 1.5px solid #000;
                box-shadow: none;
                margin: 0;
                page-break-inside: avoid;
            }

            @page {
                size: 90mm 54mm;
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Print & Return Controls -->
    <div class="controls">
        <button type="button" onclick="window.print()" class="btn btn-primary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Cetak Label (Print)
        </button>
        <a href="{{ route('items.show', $item->id) }}" class="btn">
            &larr; Kembali ke Detail Aset
        </a>
    </div>

    <!-- Official Diskominfo Sidoarjo Asset Sticker -->
    <div class="sticker-card">
        <div class="sticker-header">
            <h1>Pemerintah Kabupaten Sidoarjo</h1>
            <h2>Dinas Komunikasi dan Informatika</h2>
            <p>Bidang Tata Kelola Informatika &bull; Label Inventaris Aset TIK</p>
        </div>

        <div class="sticker-body">
            <div class="info-col">
                <div class="info-row">
                    <span class="info-label">Kode Aset / Inventaris</span>
                    <span class="info-code">{{ $item->item_code }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Nama Perangkat</span>
                    <span class="info-value">{{ $item->name }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Merek & Tipe / SN</span>
                    <span class="info-value">
                        {{ $item->brand ?? '-' }} {{ $item->model ?? '' }} 
                        @if($item->serial_number) &bull; SN: {{ $item->serial_number }} @endif
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Lokasi Penempatan</span>
                    <span class="info-value">{{ $item->location->name ?? 'Gudang Inventaris TIK' }}</span>
                </div>
            </div>

            <div class="qr-col">
                <div class="qr-wrapper">
                    {!! $qrCodeSvg !!}
                </div>
                <div class="qr-note">
                    SCAN UNTUK DETAIL
                </div>
            </div>
        </div>

        <div class="sticker-footer">
            SI-TIK INVENTORY &bull; DILARANG MELEPAS/MERUSAK LABEL INI TANPA IZIN
        </div>
    </div>

</body>
</html>
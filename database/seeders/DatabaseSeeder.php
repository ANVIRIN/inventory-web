<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\IncomingItem;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Models\OutgoingItem;
use App\Models\Supplier;
use App\Models\SystemSetting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with realistic Sidoarjo Diskominfo ICT data.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. SYSTEM SETTINGS
            $settings = [
                ['key' => 'app_name', 'value' => 'SI-TIK INVENTORY'],
                ['key' => 'agency_name', 'value' => 'Dinas Komunikasi dan Informatika Kabupaten Sidoarjo'],
                ['key' => 'division_name', 'value' => 'Bidang Tata Kelola Informatika dan Komunikasi (TIK)'],
                ['key' => 'office_address', 'value' => 'Jl. Diponegoro No. 139, Lemahputro, Kec. Sidoarjo, Kabupaten Sidoarjo, Jawa Timur 61213'],
                ['key' => 'contact_email', 'value' => 'diskominfo@sidoarjokab.go.id'],
                ['key' => 'contact_phone', 'value' => '(031) 8941121'],
                ['key' => 'max_borrow_days', 'value' => '14'],
                ['key' => 'default_item_unit', 'value' => 'unit'],
                ['key' => 'currency_symbol', 'value' => 'Rp'],
            ];

            foreach ($settings as $setting) {
                SystemSetting::updateOrCreate(['key' => $setting['key']], $setting);
            }

            // 2. USERS (1 Super Admin & 3 Admins)
            $password = Hash::make('password123');

            $superAdmin = User::updateOrCreate(
                ['email' => 'superadmin@sidoarjokab.go.id'],
                [
                    'name' => 'Pratama Wicaksono, M.Kom',
                    'password' => $password,
                    'role' => 'super_admin',
                    'is_active' => true,
                    'last_login_at' => Carbon::now(),
                ]
            );

            $adminJaringan = User::updateOrCreate(
                ['email' => 'admin.jaringan@sidoarjokab.go.id'],
                [
                    'name' => 'Ahmad Fauzi, S.Kom',
                    'password' => $password,
                    'role' => 'admin',
                    'is_active' => true,
                    'last_login_at' => Carbon::now()->subHours(2),
                ]
            );

            $adminPerangkat = User::updateOrCreate(
                ['email' => 'admin.perangkat@sidoarjokab.go.id'],
                [
                    'name' => 'Budi Santoso, A.Md',
                    'password' => $password,
                    'role' => 'admin',
                    'is_active' => true,
                    'last_login_at' => Carbon::now()->subDays(1),
                ]
            );

            $adminLayanan = User::updateOrCreate(
                ['email' => 'admin.layanan@sidoarjokab.go.id'],
                [
                    'name' => 'Citra Dewi Rahayu, S.ST',
                    'password' => $password,
                    'role' => 'admin',
                    'is_active' => true,
                    'last_login_at' => Carbon::now()->subDays(2),
                ]
            );

            // 3. CATEGORIES
            $catNetwork = Category::create([
                'name' => 'Jaringan & Telekomunikasi',
                'code' => 'NET',
                'description' => 'Perangkat aktif & pasif jaringan, switch, router, firewall, dan access point fiber/wireless.',
            ]);

            $catServer = Category::create([
                'name' => 'Server & Storage',
                'code' => 'SRV',
                'description' => 'Server rackmount, storage NAS/SAN, blade system, dan komponen pendukung data center.',
            ]);

            $catComputer = Category::create([
                'name' => 'Komputer & Laptop',
                'code' => 'PC',
                'description' => 'Komputer kerja (PC Desktop/All-in-One) dan laptop operasional dinas.',
            ]);

            $catPeripheral = Category::create([
                'name' => 'Periferal & Multimedia',
                'code' => 'PER',
                'description' => 'Printer dinas, scanner, proyektor rapat, monitor display, dan audio-visual.',
            ]);

            $catPower = Category::create([
                'name' => 'Kelistrikan & Daya TIK',
                'code' => 'PWR',
                'description' => 'Uninterruptible Power Supply (UPS) online, Power Distribution Unit (PDU), dan inverter.',
            ]);

            $catCable = Category::create([
                'name' => 'Kabel & Aksesoris Rak',
                'code' => 'CBL',
                'description' => 'Patch panel, kabel LAN Cat6, patch cord, OTB Fiber Optik, dan cable management.',
            ]);

            // 4. LOCATIONS (Lingkungan Diskominfo Sidoarjo)
            $locDataCenter = Location::create([
                'name' => 'Data Center Utama',
                'building' => 'Gedung A (Kominfo Terpadu)',
                'floor' => 'Lantai 2',
                'room' => 'Ruang Server DC-201',
                'description' => 'Pusat server hosting OPD, rack server, core switch, dan gateway internet Pemkab Sidoarjo.',
            ]);

            $locNOC = Location::create([
                'name' => 'Ruang NOC (Network Operations Center)',
                'building' => 'Gedung A (Kominfo Terpadu)',
                'floor' => 'Lantai 2',
                'room' => 'Ruang NOC-202',
                'description' => 'Ruang kendali monitoring lalu lintas data, network troubleshooting, dan monitoring server.',
            ]);

            $locDRC = Location::create([
                'name' => 'Ruang Server Cadangan (DRC)',
                'building' => 'Gedung B (Pelayanan Publik)',
                'floor' => 'Lantai 1',
                'room' => 'Ruang DRC-103',
                'description' => 'Disaster Recovery Center untuk backup sistem kritis Pemkab Sidoarjo.',
            ]);

            $locStafTIK = Location::create([
                'name' => 'Ruang Kerja Staf Bidang TIK',
                'building' => 'Gedung A (Kominfo Terpadu)',
                'floor' => 'Lantai 3',
                'room' => 'Ruang 301',
                'description' => 'Ruang kerja operasional aparatur sipil negara dan tenaga teknis programmer/analis jaringan.',
            ]);

            $locGudang = Location::create([
                'name' => 'Gudang Logistik & Sparepart TIK',
                'building' => 'Gedung C (Penunjang)',
                'floor' => 'Lantai 1',
                'room' => 'Gudang TIK-G01',
                'description' => 'Tempat penyimpanan stok barang baru, sparepart cadangan, dan unit rotasi pemeliharaan.',
            ]);

            $locCommandCenter = Location::create([
                'name' => 'Ruang Sidoarjo Command Center',
                'building' => 'Gedung Utama Pemkab',
                'floor' => 'Lantai 2',
                'room' => 'Ruang Command Center',
                'description' => 'Pusat pantauan terpadu CCTV kota, visualisasi dashboard analitik bupati, dan video conference.',
            ]);

            $locRapat = Location::create([
                'name' => 'Ruang Rapat Bidang TIK Delta',
                'building' => 'Gedung A (Kominfo Terpadu)',
                'floor' => 'Lantai 2',
                'room' => 'Ruang Rapat 204',
                'description' => 'Ruang presentasi dan rapat koordinasi teknis TIK antar Organisasi Perangkat Daerah.',
            ]);

            // 5. SUPPLIERS (Vendor Terdaftar)
            $supTelkom = Supplier::create([
                'name' => 'PT. Telkom Indonesia (Witel Sidoarjo)',
                'contact_person' => 'Ir. Hendra Kusuma',
                'phone' => '031-8921000',
                'email' => 'enterprise.sidoarjo@telkom.co.id',
                'address' => 'Jl. A. Yani No. 11, Sidokumpul, Kec. Sidoarjo',
                'description' => 'Penyedia bandwidth Astinet, Metro-E antar OPD, dan perangkat router gateway.',
            ]);

            $supCisco = Supplier::create([
                'name' => 'PT. Mitra Integrasi Komputindo',
                'contact_person' => 'Denny Pratama',
                'phone' => '031-5478900',
                'email' => 'sales@mitraintegrik.co.id',
                'address' => 'Jl. Raya Darmo No. 45, Surabaya',
                'description' => 'Authorized Cisco Premier Partner & Dell Enterprise Partner Jawa Timur.',
            ]);

            $supDelta = Supplier::create([
                'name' => 'CV. Delta Computindo Sidoarjo',
                'contact_person' => 'Wahyu Hidayat',
                'phone' => '081234567890',
                'email' => 'deltacomputindo.sda@gmail.com',
                'address' => 'Jl. Pahlawan No. 88, Sidoarjo',
                'description' => 'Penyedia peripheral kantor, sparepart PC, UPS, dan kabel jaringan UTP/FO.',
            ]);

            $supMetrodata = Supplier::create([
                'name' => 'PT. Metrodata Electronics Tbk (Surabaya Branch)',
                'contact_person' => 'Maya Anggraini',
                'phone' => '031-5678899',
                'email' => 'commercial.sby@metrodata.co.id',
                'address' => 'Pakuwon Center Lt. 15, Surabaya',
                'description' => 'Distributor resmi laptop Lenovo ThinkPad, server HPE, dan Fortinet Firewall.',
            ]);

            // 6. ITEMS (Perangkat Nyata TIK Diskominfo Sidoarjo)
            $itemsData = [
                [
                    'item_code' => 'TIK-NET-2024-001',
                    'name' => 'MikroTik Cloud Core Router CCR1036-8G-2S+',
                    'category_id' => $catNetwork->id,
                    'brand' => 'MikroTik',
                    'model' => 'CCR1036-8G-2S+',
                    'serial_number' => 'MTK-CCR-99281726',
                    'specification' => 'Tilera Tile-Gx36 CPU (36-cores, 1.2Ghz), 8x Gigabit LAN, 2x SFP+ 10G ports, 4GB RAM, RouterOS v7 Level 6',
                    'quantity' => 2,
                    'unit' => 'unit',
                    'condition' => 'baik',
                    'status' => 'digunakan',
                    'location_id' => $locDataCenter->id,
                    'responsible_person' => 'Ahmad Fauzi, S.Kom',
                    'acquisition_date' => '2024-02-15',
                    'acquisition_price' => 17500000.00,
                    'source' => 'APBD Kabupaten Sidoarjo 2024 (e-Katalog)',
                    'image' => null,
                    'description' => 'Core routing BGP dan traffic shaper backbone antar OPD dan gateway internet Diskominfo.',
                ],
                [
                    'item_code' => 'TIK-NET-2024-002',
                    'name' => 'Cisco Catalyst Switch 2960X-48FPS-L Gigabit PoE+',
                    'category_id' => $catNetwork->id,
                    'brand' => 'Cisco',
                    'model' => 'WS-C2960X-48FPS-L',
                    'serial_number' => 'FCW2145L09B',
                    'specification' => '48-Port 10/100/1000 Gigabit Ethernet with PoE+ (740W PoE budget), 4x 1G SFP uplinks, LAN Base image, Cisco FlexStack-Plus support',
                    'quantity' => 3,
                    'unit' => 'unit',
                    'condition' => 'baik',
                    'status' => 'digunakan',
                    'location_id' => $locDataCenter->id,
                    'responsible_person' => 'Ahmad Fauzi, S.Kom',
                    'acquisition_date' => '2024-01-20',
                    'acquisition_price' => 32000000.00,
                    'source' => 'APBD Kabupaten Sidoarjo 2024',
                    'image' => null,
                    'description' => 'Distribusi switch PoE untuk menghubungkan access point dan IP Phone antar gedung.',
                ],
                [
                    'item_code' => 'TIK-NET-2024-003',
                    'name' => 'Ruijie Reyee RG-AP820-L(V2) Wi-Fi 6 Access Point',
                    'category_id' => $catNetwork->id,
                    'brand' => 'Ruijie',
                    'model' => 'RG-AP820-L(V2)',
                    'serial_number' => 'RJ-AP820-20240981',
                    'specification' => 'Wi-Fi 6 (802.11ax), Dual-Band Dual-Radio, concurrent speed up to 2.4Gbps, 1x Gigabit PoE Uplink, Cloud Managed Ruijie',
                    'quantity' => 8,
                    'unit' => 'unit',
                    'condition' => 'baik',
                    'status' => 'tersedia',
                    'location_id' => $locGudang->id,
                    'responsible_person' => 'Budi Santoso, A.Md',
                    'acquisition_date' => '2024-03-10',
                    'acquisition_price' => 3150000.00,
                    'source' => 'Pengadaan Rutin TIK 2024',
                    'image' => null,
                    'description' => 'Stok cadangan access point untuk pemasangan spot wifi publik di lingkungan kantor OPD.',
                ],
                [
                    'item_code' => 'TIK-NET-2023-004',
                    'name' => 'Fortinet FortiGate 100F Next-Gen Firewall',
                    'category_id' => $catNetwork->id,
                    'brand' => 'Fortinet',
                    'model' => 'FG-100F',
                    'serial_number' => 'FGT100FT23048911',
                    'specification' => 'Threat Protection Throughput: 1 Gbps, 22x GE RJ45 ports, 4x SFP ports, 2x 10GE SFP+ FortiLink, Dual power supply',
                    'quantity' => 1,
                    'unit' => 'unit',
                    'condition' => 'baik',
                    'status' => 'digunakan',
                    'location_id' => $locDataCenter->id,
                    'responsible_person' => 'Ahmad Fauzi, S.Kom',
                    'acquisition_date' => '2023-11-05',
                    'acquisition_price' => 89000000.00,
                    'source' => 'APBD Perubahan 2023',
                    'image' => null,
                    'description' => 'Firewall utama pengaman perimeter jaringan dan IPS/IDS pusat data pemerintahan.',
                ],
                [
                    'item_code' => 'TIK-SRV-2023-001',
                    'name' => 'Dell PowerEdge R750 2U Rack Server',
                    'category_id' => $catServer->id,
                    'brand' => 'Dell',
                    'model' => 'PowerEdge R750',
                    'serial_number' => 'DELL-R750-SRV-8821',
                    'specification' => '2x Intel Xeon Gold 5318Y (24C/48T 2.1GHz), 128GB DDR4 ECC RDIMM, 4x 1.92TB Enterprise SAS SSD (RAID 10), Dual 1100W Hot-Plug PSU, iDRAC9 Enterprise',
                    'quantity' => 2,
                    'unit' => 'unit',
                    'condition' => 'baik',
                    'status' => 'digunakan',
                    'location_id' => $locDataCenter->id,
                    'responsible_person' => 'Ahmad Fauzi, S.Kom',
                    'acquisition_date' => '2023-08-14',
                    'acquisition_price' => 165000000.00,
                    'source' => 'APBD Kabupaten Sidoarjo 2023',
                    'image' => null,
                    'description' => 'Node Virtualisasi VMware ESXi klaster aplikasi layanan publik dan database e-Government.',
                ],
                [
                    'item_code' => 'TIK-SRV-2024-002',
                    'name' => 'Synology DiskStation DS923+ 4-Bay NAS Storage',
                    'category_id' => $catServer->id,
                    'brand' => 'Synology',
                    'model' => 'DS923+',
                    'serial_number' => 'SYN-923P-883011',
                    'specification' => 'AMD Ryzen R1600 Dual-Core 2.6GHz, 32GB ECC DDR4, 4x 8TB Seagate IronWolf Pro (RAID 5 - Total 24TB Usable), 10GbE PCIe Card installed',
                    'quantity' => 2,
                    'unit' => 'unit',
                    'condition' => 'baik',
                    'status' => 'digunakan',
                    'location_id' => $locDRC->id,
                    'responsible_person' => 'Ahmad Fauzi, S.Kom',
                    'acquisition_date' => '2024-02-28',
                    'acquisition_price' => 28500000.00,
                    'source' => 'APBD 2024',
                    'image' => null,
                    'description' => 'Penyimpanan cadangan repositori file dan automated daily snapshot server.',
                ],
                [
                    'item_code' => 'TIK-PC-2024-001',
                    'name' => 'Lenovo ThinkPad L14 Gen 4 Business Laptop',
                    'category_id' => $catComputer->id,
                    'brand' => 'Lenovo',
                    'model' => 'ThinkPad L14 Gen 4 (21H1)',
                    'serial_number' => 'PF-4X9K82',
                    'specification' => 'Intel Core i7-1355U, 16GB DDR4 3200MHz, 512GB SSD NVMe Opal2, 14 Inch FHD IPS Anti-glare, Intel Iris Xe, Windows 11 Pro Edu',
                    'quantity' => 5,
                    'unit' => 'unit',
                    'condition' => 'baik',
                    'status' => 'tersedia',
                    'location_id' => $locGudang->id,
                    'responsible_person' => 'Citra Dewi Rahayu, S.ST',
                    'acquisition_date' => '2024-04-12',
                    'acquisition_price' => 16200000.00,
                    'source' => 'Pengadaan Sarana Kerja TIK 2024',
                    'image' => null,
                    'description' => 'Laptop kedinasan bidang TIK untuk pemeliharaan lapangan dan dukungan rapat eksekutif.',
                ],
                [
                    'item_code' => 'TIK-PC-2024-002',
                    'name' => 'Dell OptiPlex 7010 Micro Form Factor PC',
                    'category_id' => $catComputer->id,
                    'brand' => 'Dell',
                    'model' => 'OptiPlex 7010 MFF',
                    'serial_number' => 'DELL-MFF-77182',
                    'specification' => 'Intel Core i5-13500T (14-Cores), 16GB DDR4, 512GB SSD PCIe NVMe, Dell 24 Inch UltraSharp Monitor, Keyboard & Mouse wireless',
                    'quantity' => 4,
                    'unit' => 'unit',
                    'condition' => 'baik',
                    'status' => 'digunakan',
                    'location_id' => $locNOC->id,
                    'responsible_person' => 'Budi Santoso, A.Md',
                    'acquisition_date' => '2024-01-18',
                    'acquisition_price' => 14800000.00,
                    'source' => 'APBD 2024',
                    'image' => null,
                    'description' => 'Workstation monitoring NOC 24/7 untuk pemantauan grafana dan prometheus.',
                ],
                [
                    'item_code' => 'TIK-PWR-2023-001',
                    'name' => 'APC Smart-UPS RT 10000VA On-Line 230V',
                    'category_id' => $catPower->id,
                    'brand' => 'APC by Schneider Electric',
                    'model' => 'SRT10KXLI',
                    'serial_number' => 'APC-SRT10K-99201',
                    'specification' => '10kVA / 10kW On-Line Double Conversion, Rack/Tower 6U, High density double conversion online power protection with scalable runtime, NMC card included',
                    'quantity' => 2,
                    'unit' => 'unit',
                    'condition' => 'baik',
                    'status' => 'digunakan',
                    'location_id' => $locDataCenter->id,
                    'responsible_person' => 'Ahmad Fauzi, S.Kom',
                    'acquisition_date' => '2023-06-20',
                    'acquisition_price' => 98000000.00,
                    'source' => 'APBD 2023',
                    'image' => null,
                    'description' => 'UPS Sentral Data Center untuk menjaga kontinuitas daya rak server komputasi kritis.',
                ],
                [
                    'item_code' => 'TIK-PWR-2024-002',
                    'name' => 'Eaton 9SX 3000VA Rack/Tower UPS',
                    'category_id' => $catPower->id,
                    'brand' => 'Eaton',
                    'model' => '9SX3000IR',
                    'serial_number' => 'EATON-9SX-3K-1928',
                    'specification' => '3000VA / 2700W, Online double-conversion topology, 2U rackmount, LCD display, Network-M2 card support',
                    'quantity' => 2,
                    'unit' => 'unit',
                    'condition' => 'rusak_ringan',
                    'status' => 'disimpan',
                    'location_id' => $locGudang->id,
                    'responsible_person' => 'Budi Santoso, A.Md',
                    'acquisition_date' => '2022-10-10',
                    'acquisition_price' => 24500000.00,
                    'source' => 'APBD 2022',
                    'image' => null,
                    'description' => 'Baterai internal mulai drop, menunggu penggantian modul battery pack baru.',
                ],
                [
                    'item_code' => 'TIK-CBL-2023-001',
                    'name' => 'CommScope Systimax 24-Port Cat6 Patch Panel',
                    'category_id' => $catCable->id,
                    'brand' => 'CommScope',
                    'model' => '1100-U-Cat6-24',
                    'serial_number' => 'CMS-PP-24P-7721',
                    'specification' => '1U 24-Port Cat6 Unshielded Twisted Pair RJ45 Patch Panel with rear cable management bar, T568A/T568B universal wiring',
                    'quantity' => 6,
                    'unit' => 'unit',
                    'condition' => 'baik',
                    'status' => 'digunakan',
                    'location_id' => $locDataCenter->id,
                    'responsible_person' => 'Ahmad Fauzi, S.Kom',
                    'acquisition_date' => '2023-05-12',
                    'acquisition_price' => 1450000.00,
                    'source' => 'APBD 2023',
                    'image' => null,
                    'description' => 'Terminasi kabel data UTP dari meja kerja staf lantai 2 dan 3 menuju core switch.',
                ],
                [
                    'item_code' => 'TIK-PER-2023-001',
                    'name' => 'InFocus IN114x DLP Portable Projector',
                    'category_id' => $catPeripheral->id,
                    'brand' => 'InFocus',
                    'model' => 'IN114x',
                    'serial_number' => 'INF-PRJ-2023001',
                    'specification' => '3800 ANSI Lumens, XGA (1024 x 768), 26000:1 Contrast Ratio, HDMI/VGA Inputs, Portable with carry bag',
                    'quantity' => 3,
                    'unit' => 'unit',
                    'condition' => 'baik',
                    'status' => 'tersedia',
                    'location_id' => $locGudang->id,
                    'responsible_person' => 'Citra Dewi Rahayu, S.ST',
                    'acquisition_date' => '2023-04-10',
                    'acquisition_price' => 6750000.00,
                    'source' => 'Pengadaan Dinas 2023',
                    'image' => null,
                    'description' => 'Proyektor mobile yang dapat dipinjam untuk keperluan rapat dan paparan kegiatan OPD.',
                ],
                [
                    'item_code' => 'TIK-PER-2024-002',
                    'name' => 'Epson WorkForce Pro WF-C579R Multifunction Printer',
                    'category_id' => $catPeripheral->id,
                    'brand' => 'Epson',
                    'model' => 'WF-C579R',
                    'serial_number' => 'EP-WFC579R-99881',
                    'specification' => 'Print, Scan, Copy, Fax with Replaceable Ink Pack System (RIPS), up to 50.000 pages yield, Duplex printing, Gigabit LAN & Wi-Fi',
                    'quantity' => 2,
                    'unit' => 'unit',
                    'condition' => 'baik',
                    'status' => 'digunakan',
                    'location_id' => $locStafTIK->id,
                    'responsible_person' => 'Citra Dewi Rahayu, S.ST',
                    'acquisition_date' => '2024-01-25',
                    'acquisition_price' => 15800000.00,
                    'source' => 'APBD 2024',
                    'image' => null,
                    'description' => 'Printer cetak dokumen operasional administrasi persuratan dan laporan kinerja TIK.',
                ],
            ];

            $createdItems = [];
            foreach ($itemsData as $data) {
                $createdItems[$data['item_code']] = Item::create($data);
            }

            // 7. INCOMING ITEMS (Transaksi Pengadaan Masuk)
            $incoming1 = IncomingItem::create([
                'transaction_code' => 'TRX-IN-2024-0001',
                'item_id' => $createdItems['TIK-NET-2024-001']->id,
                'supplier_id' => $supTelkom->id,
                'quantity' => 2,
                'transaction_date' => '2024-02-15',
                'source' => 'APBD Sidoarjo TA 2024',
                'purchase_order' => 'PO/TIK/02/2024/008',
                'invoice_number' => 'INV/TLK/2024/02/114',
                'received_by' => 'Ahmad Fauzi, S.Kom',
                'notes' => 'Penerimaan router core MikroTik CCR1036 lengkap dengan kabel power dan rackmount kit.',
            ]);

            $incoming2 = IncomingItem::create([
                'transaction_code' => 'TRX-IN-2024-0002',
                'item_id' => $createdItems['TIK-PC-2024-001']->id,
                'supplier_id' => $supMetrodata->id,
                'quantity' => 5,
                'transaction_date' => '2024-04-12',
                'source' => 'Pengadaan Sarana Kerja TIK 2024',
                'purchase_order' => 'PO/TIK/04/2024/023',
                'invoice_number' => 'INV/MTD/2024/4910',
                'received_by' => 'Citra Dewi Rahayu, S.ST',
                'notes' => 'Penerimaan 5 unit Laptop Lenovo ThinkPad L14 Gen 4 dalam kondisi tersegel baik.',
            ]);

            // 8. OUTGOING ITEMS (Pengeluaran Barang)
            $outgoing1 = OutgoingItem::create([
                'transaction_code' => 'TRX-OUT-2024-0001',
                'item_id' => $createdItems['TIK-NET-2024-003']->id,
                'quantity' => 2,
                'transaction_date' => '2024-05-02',
                'destination' => 'Kantor Kecamatan Porong',
                'recipient' => 'Seksi Pelayanan Umum Kec. Porong',
                'purpose' => 'Penyediaan akses Wi-Fi pelayanan KTP dan administrasi kependudukan terpadu',
                'approved_by' => 'Pratama Wicaksono, M.Kom',
                'issued_by' => 'Budi Santoso, A.Md',
                'notes' => 'Pengeluaran 2 unit Ruijie AP untuk diinstalasi di loket pelayanan warga.',
            ]);

            // 9. ITEM MOVEMENTS (Mutasi / Perpindahan Lokasi)
            ItemMovement::create([
                'item_id' => $createdItems['TIK-NET-2024-002']->id,
                'quantity' => 2,
                'from_location_id' => $locGudang->id,
                'to_location_id' => $locDataCenter->id,
                'user_id' => $adminJaringan->id,
                'reference_number' => 'MUT/TIK/2024/001',
                'movement_date' => '2024-01-22',
                'notes' => 'Pemasangan Cisco Switch 2960X dari gudang ke Rak Rackmount #02 Data Center.',
            ]);

            ItemMovement::create([
                'item_id' => $createdItems['TIK-PC-2024-002']->id,
                'quantity' => 2,
                'from_location_id' => $locGudang->id,
                'to_location_id' => $locNOC->id,
                'user_id' => $adminPerangkat->id,
                'reference_number' => 'MUT/TIK/2024/002',
                'movement_date' => '2024-01-20',
                'notes' => 'Deployment Dell OptiPlex Micro ke desk monitoring ruang NOC.',
            ]);

            // 10. BORROWINGS (Peminjaman Perangkat TIK)
            Borrowing::create([
                'borrowing_code' => 'PINJAM-2024-0001',
                'item_id' => $createdItems['TIK-PER-2023-001']->id,
                'borrower' => 'Bambang Eko, S.Sos',
                'department' => 'Bagian Protokol & Komunikasi Pimpinan',
                'quantity' => 1,
                'borrow_date' => Carbon::now()->subDays(5)->toDateString(),
                'expected_return_date' => Carbon::now()->addDays(2)->toDateString(),
                'return_date' => null,
                'status' => 'borrowed',
                'approved_by' => 'Citra Dewi Rahayu, S.ST',
                'notes' => 'Dipinjam untuk kegiatan Rapat Koordinasi Forkopimda di Pendopo Delta Wibawa.',
            ]);

            Borrowing::create([
                'borrowing_code' => 'PINJAM-2024-0002',
                'item_id' => $createdItems['TIK-PC-2024-001']->id,
                'borrower' => 'Dra. Sri Wahyuni',
                'department' => 'Badan Kepegawaian Daerah (BKD) Sidoarjo',
                'quantity' => 1,
                'borrow_date' => Carbon::now()->subDays(12)->toDateString(),
                'expected_return_date' => Carbon::now()->subDays(2)->toDateString(),
                'return_date' => null,
                'status' => 'overdue',
                'approved_by' => 'Pratama Wicaksono, M.Kom',
                'notes' => 'Dipinjam untuk verifikasi berkas CAT CASN. Telah melewati estimasi pengembalian.',
            ]);

            Borrowing::create([
                'borrowing_code' => 'PINJAM-2024-0003',
                'item_id' => $createdItems['TIK-PER-2023-001']->id,
                'borrower' => 'Rahmat Kurnia, S.T',
                'department' => 'Dinas Lingkungan Hidup dan Kebersihan',
                'quantity' => 1,
                'borrow_date' => Carbon::now()->subDays(20)->toDateString(),
                'expected_return_date' => Carbon::now()->subDays(15)->toDateString(),
                'return_date' => Carbon::now()->subDays(15)->toDateString(),
                'status' => 'returned',
                'approved_by' => 'Citra Dewi Rahayu, S.ST',
                'notes' => 'Dikembalikan tepat waktu dalam kondisi fisik dan fungsi normal.',
            ]);

            // 11. ACTIVITY LOGS
            ActivityLog::create([
                'user_id' => $superAdmin->id,
                'action' => 'INIT_SYSTEM',
                'module' => 'system',
                'description' => 'Inisialisasi sistem database SI-TIK Inventory Diskominfo Kab. Sidoarjo.',
                'subject_type' => null,
                'subject_id' => null,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Seeder/1.0',
            ]);

            ActivityLog::create([
                'user_id' => $adminJaringan->id,
                'action' => 'MUTATION',
                'module' => 'movements',
                'description' => 'Memindahkan 2 unit Cisco Catalyst Switch 2960X ke Data Center Utama.',
                'subject_type' => Item::class,
                'subject_id' => $createdItems['TIK-NET-2024-002']->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Seeder/1.0',
            ]);

            ActivityLog::create([
                'user_id' => $adminLayanan->id,
                'action' => 'BORROW_APPROVE',
                'module' => 'borrowings',
                'description' => 'Menyetujui peminjaman proyektor InFocus untuk Bagian Prokopim Sidoarjo.',
                'subject_type' => Item::class,
                'subject_id' => $createdItems['TIK-PER-2023-001']->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Seeder/1.0',
            ]);
        });
    }
}

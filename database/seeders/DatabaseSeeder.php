<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\Ticket;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin ElectroCare',
            'email' => 'admin@service.com',
            'phone' => '0811111111',
            'role' => 'admin',
            'password' => Hash::make('password')
        ]);

        $tech1 = User::create([
            'name' => 'Budi Santoso (Spesialis Hardware)',
            'email' => 'budi@service.com',
            'phone' => '0822222222',
            'role' => 'technician',
            'password' => Hash::make('password')
        ]);

        $tech2 = User::create([
            'name' => 'Andi Pratama (Spesialis OS & Network)',
            'email' => 'andi@service.com',
            'phone' => '0833333333',
            'role' => 'technician',
            'password' => Hash::make('password')
        ]);

        $cust1 = User::create([
            'name' => 'Rizky Pratama',
            'email' => 'rizky@gmail.com',
            'phone' => '08123456789',
            'role' => 'customer',
            'password' => Hash::make('password')
        ]);

        $cust2 = User::create([
            'name' => 'Siti Nabila',
            'email' => 'siti@gmail.com',
            'phone' => '08987654321',
            'role' => 'customer',
            'password' => Hash::make('password')
        ]);

        $services = [
            // === LAPTOP ===
            ['device_type' => 'Laptop', 'damage_category' => 'Hardware - Screen', 'service_name' => 'Ganti Panel LCD Laptop Standar 14/15.6 Inch FHD', 'base_price' => 1100000, 'estimated_duration' => '2-3 Hari'],
            ['device_type' => 'Laptop', 'damage_category' => 'Hardware - Screen', 'service_name' => 'Ganti Layar Laptop Gaming 144Hz/165Hz IPS', 'base_price' => 1850000, 'estimated_duration' => '2-4 Hari'],
            ['device_type' => 'Laptop', 'damage_category' => 'Hardware - Screen', 'service_name' => 'Ganti Layar Liquid Retina MacBook Air / Pro', 'base_price' => 3400000, 'estimated_duration' => '3-5 Hari'],
            ['device_type' => 'Laptop', 'damage_category' => 'Hardware - Battery/Power', 'service_name' => 'Ganti Baterai Tanam Laptop Original (3-Cell/4-Cell)', 'base_price' => 750000, 'estimated_duration' => '1-2 Hari'],
            ['device_type' => 'Laptop', 'damage_category' => 'Hardware - Battery/Power', 'service_name' => 'Perbaikan IC Power & Korsleting Motherboard Laptop', 'base_price' => 850000, 'estimated_duration' => '3-5 Hari'],
            ['device_type' => 'Laptop', 'damage_category' => 'Software/OS', 'service_name' => 'Instal Ulang Windows 11/macOS + Driver & Optimasi', 'base_price' => 180000, 'estimated_duration' => '1 Hari'],
            ['device_type' => 'Laptop', 'damage_category' => 'Software/OS', 'service_name' => 'Recovery Data SSD/HDD Laptop Corrupt atau Terformat', 'base_price' => 550000, 'estimated_duration' => '2-4 Hari'],
            ['device_type' => 'Laptop', 'damage_category' => 'Networking', 'service_name' => 'Ganti Modul Wi-Fi & Bluetooth Card Laptop (Wi-Fi 6)', 'base_price' => 380000, 'estimated_duration' => '1-2 Hari'],
            ['device_type' => 'Laptop', 'damage_category' => 'Physical Damage', 'service_name' => 'Rekonstruksi Engsel Patah + Deep Cleaning Thermal Paste', 'base_price' => 350000, 'estimated_duration' => '1-2 Hari'],
            ['device_type' => 'Laptop', 'damage_category' => 'Physical Damage', 'service_name' => 'Ganti Keyboard Tanam Laptop Backlight / Non-Backlight', 'base_price' => 450000, 'estimated_duration' => '1-2 Hari'],

            // === SMARTPHONE ===
            ['device_type' => 'Smartphone', 'damage_category' => 'Hardware - Screen', 'service_name' => 'Ganti LCD + Touchscreen Smartphone Android', 'base_price' => 650000, 'estimated_duration' => '1-2 Hari'],
            ['device_type' => 'Smartphone', 'damage_category' => 'Hardware - Screen', 'service_name' => 'Ganti Modul Layar OLED iPhone Series + TrueTone', 'base_price' => 1750000, 'estimated_duration' => '1-2 Hari'],
            ['device_type' => 'Smartphone', 'damage_category' => 'Hardware - Battery/Power', 'service_name' => 'Ganti Baterai Smartphone + Kalibrasi Battery Health', 'base_price' => 300000, 'estimated_duration' => '1 Hari'],
            ['device_type' => 'Smartphone', 'damage_category' => 'Hardware - Battery/Power', 'service_name' => 'Ganti Konektor Charging USB Type-C / Lightning HP', 'base_price' => 250000, 'estimated_duration' => '1 Hari'],
            ['device_type' => 'Smartphone', 'damage_category' => 'Software/OS', 'service_name' => 'Flashing Firmware / Perbaikan Bootloop Android & iOS', 'base_price' => 200000, 'estimated_duration' => '1-2 Hari'],
            ['device_type' => 'Smartphone', 'damage_category' => 'Software/OS', 'service_name' => 'Backup & Pemulihan Data Memori Internal Smartphone', 'base_price' => 350000, 'estimated_duration' => '1-3 Hari'],
            ['device_type' => 'Smartphone', 'damage_category' => 'Networking', 'service_name' => 'Perbaikan IC Baseband / Masalah Tidak Ada Sinyal HP', 'base_price' => 550000, 'estimated_duration' => '2-4 Hari'],
            ['device_type' => 'Smartphone', 'damage_category' => 'Networking', 'service_name' => 'Reballing IC Wi-Fi & Bluetooth Smartphone', 'base_price' => 450000, 'estimated_duration' => '2-3 Hari'],
            ['device_type' => 'Smartphone', 'damage_category' => 'Physical Damage', 'service_name' => 'Water Damage Treatment (Cuci Ultrasonik HP Kena Air)', 'base_price' => 450000, 'estimated_duration' => '2-4 Hari'],
            ['device_type' => 'Smartphone', 'damage_category' => 'Physical Damage', 'service_name' => 'Ganti Backdoor / Housing Kaca Belakang Smartphone', 'base_price' => 280000, 'estimated_duration' => '1 Hari'],

            // === PC DESKTOP ===
            ['device_type' => 'PC Desktop', 'damage_category' => 'Hardware - Screen', 'service_name' => 'Perbaikan Artefak VGA Card / Port DisplayPort & HDMI PC', 'base_price' => 650000, 'estimated_duration' => '2-4 Hari'],
            ['device_type' => 'PC Desktop', 'damage_category' => 'Hardware - Battery/Power', 'service_name' => 'Ganti Power Supply Unit (PSU) 80+ Bronze/Gold PC', 'base_price' => 700000, 'estimated_duration' => '1 Hari'],
            ['device_type' => 'PC Desktop', 'damage_category' => 'Software/OS', 'service_name' => 'Instal Ulang OS Workstation + Setup Dual Boot & RAID', 'base_price' => 250000, 'estimated_duration' => '1-2 Hari'],
            ['device_type' => 'PC Desktop', 'damage_category' => 'Networking', 'service_name' => 'Pemasangan PCIe Wi-Fi 6E Adapter / Perbaikan Port LAN PC', 'base_price' => 350000, 'estimated_duration' => '1 Hari'],
            ['device_type' => 'PC Desktop', 'damage_category' => 'Physical Damage', 'service_name' => 'Full Cable Management + Deep Cleaning & Repaste AIO Cooler', 'base_price' => 250000, 'estimated_duration' => '1 Hari'],
            ['device_type' => 'PC Desktop', 'damage_category' => 'Physical Damage', 'service_name' => 'Perbaikan Pin Socket Processor Bengkok di Motherboard PC', 'base_price' => 400000, 'estimated_duration' => '2-3 Hari'],

            // === TABLET ===
            ['device_type' => 'Tablet', 'damage_category' => 'Hardware - Screen', 'service_name' => 'Ganti Glass Digitizer / LCD Layar iPad & Tablet Android', 'base_price' => 1250000, 'estimated_duration' => '2-3 Hari'],
            ['device_type' => 'Tablet', 'damage_category' => 'Hardware - Battery/Power', 'service_name' => 'Ganti Baterai Tanam Tablet / iPad Original', 'base_price' => 650000, 'estimated_duration' => '1-2 Hari'],
            ['device_type' => 'Tablet', 'damage_category' => 'Software/OS', 'service_name' => 'Restore iPadOS / Android Tablet Stuck Logo', 'base_price' => 220000, 'estimated_duration' => '1-2 Hari'],
            ['device_type' => 'Tablet', 'damage_category' => 'Networking', 'service_name' => 'Perbaikan Modul Antena Wi-Fi & Seluler Tablet', 'base_price' => 420000, 'estimated_duration' => '2-3 Hari'],
            ['device_type' => 'Tablet', 'damage_category' => 'Physical Damage', 'service_name' => 'Perbaikan Frame Casing Tablet Bengkok (Bent Frame)', 'base_price' => 380000, 'estimated_duration' => '2-3 Hari'],
            ['device_type' => 'Tablet', 'damage_category' => 'Physical Damage', 'service_name' => 'Ganti Konektor Magnetic Stylus / Port USB-C Tablet', 'base_price' => 320000, 'estimated_duration' => '1-2 Hari'],
        ];

        foreach ($services as $srv) {
            Service::create($srv);
        }

        // Sampel 1: Completed dengan Multi-Item Sparepart & Garansi 3 Bulan
        $srvBattery = Service::where('device_type', 'Laptop')->where('damage_category', 'Hardware - Battery/Power')->first();
        $parts1 = [
            ['name' => 'IC Charging Controller BQ24780S', 'qty' => 1, 'price' => 120000, 'subtotal' => 120000],
            ['name' => 'Thermal Pad Arctic 1.5mm VRM', 'qty' => 2, 'price' => 45000, 'subtotal' => 90000],
        ];
        Ticket::create([
            'ticket_code' => 'SRV-202611-1001',
            'customer_id' => $cust1->id,
            'technician_id' => $tech1->id,
            'service_id' => $srvBattery->id,
            'device_type' => 'Laptop',
            'brand_model' => 'ASUS ROG Zephyrus G14',
            'serial_number' => 'SN-ROG99812',
            'damage_category' => 'Hardware - Battery/Power',
            'problem_description' => 'Laptop mati total saat charger dicabut, butuh cepat untuk presentasi.',
            'priority' => 'High',
            'status' => 'Completed',
            'base_service_price' => $srvBattery->base_price,
            'priority_multiplier' => 1.70,
            'service_fee' => $srvBattery->base_price * 1.70,
            'internal_notes' => 'Baterai lama kembung, IC charging short. Sudah diganti baru dan lolos stress test 2 jam.',
            'customer_notes' => '1. Penggantian unit Baterai Original 4-Cell ASUS ROG.' . "\n" . '2. Penggantian IC Charging Controller pada jalur daya motherboard.' . "\n" . '3. Pemasangan Thermal Pad baru pada area VRM & pembersihan kipas pendingin.',
            'parts_list' => $parts1,
            'parts_detail' => 'IC Charging Controller BQ24780S (1x), Thermal Pad Arctic 1.5mm VRM (2x)',
            'parts_cost' => 210000,
            'total_cost' => ($srvBattery->base_price * 1.70) + 210000,
            'warranty_period' => '3 Bulan (90 Hari)',
            'warranty_terms' => 'Garansi mencakup unit Baterai Original dan IC Charging yang diganti. Garansi tidak berlaku apabila segel baut rusak, terkena cairan, atau akibat penggunaan adaptor non-original.',
            'created_at' => Carbon::now()->subDays(4),
            'completed_at' => Carbon::now()->subDays(1),
        ]);

        // Sampel 2: Waiting for Client Approval dengan 2 Sparepart Tambahan & Garansi
        $srvScreen = Service::where('device_type', 'Smartphone')->where('service_name', 'like', '%OLED%')->first();
        $parts2 = [
            ['name' => 'Seal Waterproof Adhesive iPhone 13 Pro', 'qty' => 1, 'price' => 85000, 'subtotal' => 85000],
            ['name' => 'Konektor Soket FPC Display Board', 'qty' => 1, 'price' => 115000, 'subtotal' => 115000],
        ];
        Ticket::create([
            'ticket_code' => 'SRV-202611-1002',
            'customer_id' => $cust1->id,
            'technician_id' => $tech1->id,
            'service_id' => $srvScreen->id,
            'device_type' => 'Smartphone',
            'brand_model' => 'iPhone 13 Pro',
            'serial_number' => 'SN-IP13P772',
            'damage_category' => 'Hardware - Screen',
            'problem_description' => 'Layar green screen setelah jatuh dari meja kerja.',
            'priority' => 'Urgent',
            'status' => 'Waiting for Client Approval',
            'base_service_price' => $srvScreen->base_price,
            'priority_multiplier' => 2.00,
            'service_fee' => $srvScreen->base_price * 2.00,
            'internal_notes' => 'Soket FPC ikut retak karena benturan, wajib ganti soket + pasang seal anti air baru.',
            'customer_notes' => '1. Penggantian modul layar OLED Original + kalibrasi TrueTone.' . "\n" . '2. Penggantian soket FPC display di mesin yang retak akibat benturan.' . "\n" . '3. Pemasangan ulang Seal Waterproof agar ketahanan air terjaga.',
            'parts_list' => $parts2,
            'parts_detail' => 'Seal Waterproof Adhesive iPhone 13 Pro (1x), Konektor Soket FPC Display Board (1x)',
            'parts_cost' => 200000,
            'total_cost' => ($srvScreen->base_price * 2.00) + 200000,
            'warranty_period' => '1 Bulan (30 Hari)',
            'warranty_terms' => 'Garansi mencakup fungsi Touchscreen dan panel OLED (dead pixel / green screen berulang). Tidak mencakup layar pecah/retak akibat terjatuh kembali.',
            'created_at' => Carbon::now()->subDays(1),
        ]);

        // Sampel 3: Submitted (Customer 2)
        $srvNet = Service::where('device_type', 'Laptop')->where('damage_category', 'Networking')->first();
        Ticket::create([
            'ticket_code' => 'SRV-202611-1003',
            'customer_id' => $cust2->id,
            'technician_id' => null,
            'service_id' => $srvNet->id,
            'device_type' => 'Laptop',
            'brand_model' => 'Lenovo Legion 5 Pro',
            'serial_number' => 'SN-LEG2025',
            'damage_category' => 'Networking',
            'problem_description' => 'Wi-Fi sering putus nyambung saat kuliah daring.',
            'priority' => 'Medium',
            'status' => 'Submitted',
            'base_service_price' => $srvNet->base_price,
            'priority_multiplier' => 1.50,
            'service_fee' => $srvNet->base_price * 1.50,
            'parts_cost' => 0,
            'total_cost' => $srvNet->base_price * 1.50,
            'created_at' => Carbon::now(),
        ]);
    }
}
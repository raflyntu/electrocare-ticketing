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

        // Tambahan 4 Teknisi
        $extraTechs = [
            ['name' => 'Dimas Saputra (Spesialis Motherboard)', 'email' => 'dimas@service.com', 'phone' => '081244556677'],
            ['name' => 'Fajar Nugroho (Spesialis Apple & Tablet)', 'email' => 'fajar@service.com', 'phone' => '081355667788'],
            ['name' => 'Hendra Wijaya (Spesialis PC & GPU)', 'email' => 'hendra@service.com', 'phone' => '085266778899'],
            ['name' => 'Rizki Kurniawan (Spesialis Data Recovery)', 'email' => 'rizki.tech@service.com', 'phone' => '087877889900'],
        ];
        $technicians = [$tech1, $tech2];
        foreach ($extraTechs as $t) {
            $technicians[] = User::create([
                'name' => $t['name'],
                'email' => $t['email'],
                'phone' => $t['phone'],
                'role' => 'technician',
                'password' => Hash::make('password'),
            ]);
        }

        // Tambahan 10 Customer
        $extraCustomers = [
            ['name' => 'Aulia Rahman', 'email' => 'aulia.rahman@gmail.com', 'phone' => '081211223344'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi.lestari@gmail.com', 'phone' => '081322334455'],
            ['name' => 'Bagus Santika', 'email' => 'bagus.santika@gmail.com', 'phone' => '085633445566'],
            ['name' => 'Nadia Putri', 'email' => 'nadia.putri@gmail.com', 'phone' => '087744556677'],
            ['name' => 'Reza Mahendra', 'email' => 'reza.mahendra@gmail.com', 'phone' => '081955667788'],
            ['name' => 'Tania Maharani', 'email' => 'tania.maharani@gmail.com', 'phone' => '082166778899'],
            ['name' => 'Ilham Pratama', 'email' => 'ilham.pratama@gmail.com', 'phone' => '085777889900'],
            ['name' => 'Putri Anggraini', 'email' => 'putri.anggraini@gmail.com', 'phone' => '081388990011'],
            ['name' => 'Yoga Permana', 'email' => 'yoga.permana@gmail.com', 'phone' => '089699001122'],
            ['name' => 'Clarissa Wijaya', 'email' => 'clarissa.wijaya@gmail.com', 'phone' => '081200112233'],
        ];
        $customers = [$cust1, $cust2];
        foreach ($extraCustomers as $c) {
            $customers[] = User::create([
                'name' => $c['name'],
                'email' => $c['email'],
                'phone' => $c['phone'],
                'role' => 'customer',
                'password' => Hash::make('password'),
            ]);
        }

        // Tambahan 35 Tiket Realistis selama 30 hari terakhir
        $allServices = Service::all();
        $statuses = [
            'Submitted',
            'In Diagnosis',
            'Waiting for Client Approval',
            'In Repair',
            'Cancelled',
            'Ready for Pickup',
            'Completed',
        ];
        $priorities = [
            'Low' => 1.00,
            'Medium' => 1.50,
            'High' => 1.70,
            'Urgent' => 2.00,
        ];
        $priorityKeys = array_keys($priorities);
        $brandsByType = [
            'Laptop' => ['ASUS Vivobook 14', 'Lenovo IdeaPad Slim 3', 'MacBook Air M2', 'Acer Predator Helios', 'HP Pavilion 15'],
            'Smartphone' => ['Samsung Galaxy S23', 'iPhone 14 Pro', 'Xiaomi 13T', 'OPPO Reno 11', 'vivo V29'],
            'PC Desktop' => ['Custom Gaming RTX 4060', 'Dell OptiPlex 7090', 'HP ProDesk 400', 'ASUS ROG Strix Desktop'],
            'Tablet' => ['iPad Air 5', 'Samsung Galaxy Tab S9', 'Xiaomi Pad 6', 'iPad Pro 11 M2'],
        ];
        $sampleParts = [
            ['name' => 'Thermal Paste Noctua NT-H1', 'qty' => 1, 'price' => 95000, 'subtotal' => 95000],
            ['name' => 'Kabel Flex Display Original', 'qty' => 1, 'price' => 125000, 'subtotal' => 125000],
            ['name' => 'Baut Casing & Seal Perekat', 'qty' => 1, 'price' => 50000, 'subtotal' => 50000],
        ];

        for ($i = 1; $i <= 35; $i++) {
            $srv = $allServices->random();
            $cust = $customers[array_rand($customers)];
            $status = $statuses[($i - 1) % count($statuses)];
            $priority = $priorityKeys[array_rand($priorityKeys)];
            $multiplier = $priorities[$priority];
            $basePrice = (float) $srv->base_price;
            $serviceFee = $basePrice * $multiplier;
            $createdAt = Carbon::now()->subDays(rand(0, 29))->subHours(rand(1, 20));
            $tech = $status === 'Submitted' ? null : $technicians[array_rand($technicians)];
            $hasParts = in_array($status, ['Waiting for Client Approval', 'In Repair', 'Ready for Pickup', 'Completed']);
            $part = $sampleParts[array_rand($sampleParts)];
            $partsList = $hasParts ? [$part] : [];
            $partsCost = $hasParts ? $part['subtotal'] : 0;

            Ticket::create([
                'ticket_code' => 'SRV-202611-' . (1003 + $i),
                'customer_id' => $cust->id,
                'technician_id' => $tech?->id,
                'service_id' => $srv->id,
                'device_type' => $srv->device_type,
                'brand_model' => $brandsByType[$srv->device_type][array_rand($brandsByType[$srv->device_type])],
                'serial_number' => 'SN-' . strtoupper(substr(md5((string) $i), 0, 8)),
                'damage_category' => $srv->damage_category,
                'problem_description' => 'Keluhan pada ' . strtolower($srv->damage_category) . ': perangkat perlu pengecekan dan ' . strtolower($srv->service_name) . '.',
                'priority' => $priority,
                'status' => $status,
                'base_service_price' => $basePrice,
                'priority_multiplier' => $multiplier,
                'service_fee' => $serviceFee,
                'internal_notes' => $tech ? 'Sudah ditangani oleh ' . $tech->name . '.' : null,
                'customer_notes' => $hasParts ? 'Estimasi perbaikan dan penggantian komponen telah dicatat.' : null,
                'parts_list' => $partsList,
                'parts_detail' => $hasParts ? ($part['name'] . ' (' . $part['qty'] . 'x)') : null,
                'parts_cost' => $partsCost,
                'total_cost' => $serviceFee + $partsCost,
                'warranty_period' => $status === 'Completed' ? '1 Bulan (30 Hari)' : null,
                'warranty_terms' => $status === 'Completed' ? 'Garansi servis resmi ElectroCare untuk kerusakan yang sama.' : null,
                'created_at' => $createdAt,
                'completed_at' => $status === 'Completed' ? (clone $createdAt)->addDays(rand(1, 3)) : null,
            ]);
        }
    }
}
@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <a href="{{ route('technician.index') }}" class="text-decoration-none small fw-bold text-primary d-inline-block mb-1">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Antrean Prioritas
        </a>
        <h3 class="fw-extrabold mb-0">Detail Pengerjaan Tiket <span class="font-mono text-primary">{{ $ticket->ticket_code }}</span></h3>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="prio-badge prio-{{ $ticket->priority }}">Prioritas {{ $ticket->priority }} ({{ $ticket->priority_multiplier }}x)</span>
        <span class="badge bg-dark fs-6 px-3 py-2 rounded-pill">{{ $ticket->status }}</span>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Data Perangkat & Live Kalkulasi Tagihan -->
    <div class="col-lg-4">
        <div class="bento-card mb-4">
            <div class="bento-header bg-light">
                <h6 class="fw-bold mb-0"><i class="bi bi-laptop text-primary me-2"></i>Data Perangkat & Keluhan</h6>
            </div>
            <div class="bento-body small">
                <div class="mb-2"><strong>Pelanggan:</strong> {{ $ticket->customer->name }} ({{ $ticket->customer->phone }})</div>
                <div class="mb-2"><strong>Perangkat:</strong> {{ $ticket->device_type }} — {{ $ticket->brand_model }}</div>
                <div class="mb-2"><strong>Serial Number:</strong> <span class="font-mono">{{ $ticket->serial_number ?? '-' }}</span></div>
                <div class="mb-2"><strong>Kategori Kerusakan:</strong> <span class="badge bg-secondary">{{ $ticket->damage_category }}</span></div>
                <div class="mb-3"><strong>Paket Layanan:</strong> <span class="text-primary fw-bold">{{ $ticket->service->service_name ?? '-' }}</span></div>
                <div class="p-3 rounded-3 bg-light border">
                    <strong class="d-block mb-1">Keluhan Awal Pelanggan:</strong>
                    "{{ $ticket->problem_description }}"
                </div>
            </div>
        </div>

        <div class="bento-card sticky-top" style="top: 90px;">
            <div class="bento-header bg-dark text-white rounded-top-4">
                <h6 class="fw-bold mb-0"><i class="bi bi-calculator text-info me-2"></i>Ringkasan Tagihan Real-Time</h6>
            </div>
            <div class="bento-body small">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Harga Dasar Layanan:</span>
                    <span class="font-mono">Rp {{ number_format($ticket->base_service_price, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Tarif Prioritas {{ $ticket->priority }} ({{ $ticket->priority_multiplier }}x):</span>
                    <span class="font-mono fw-bold" id="serviceFeeDisplay" data-fee="{{ $ticket->service_fee }}">
                        Rp {{ number_format($ticket->service_fee, 0, ',', '.') }}
                    </span>
                </div>
                <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                    <span class="text-muted">Total List Sparepart Tambahan:</span>
                    <span class="font-mono fw-bold text-warning-emphasis" id="livePartsTotal">
                        Rp {{ number_format($ticket->parts_cost, 0, ',', '.') }}
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-1">
                    <span class="fw-bold fs-6">Total Tagihan Akhir:</span>
                    <span class="fs-4 fw-extrabold text-primary font-mono" id="liveGrandTotal">
                        Rp {{ number_format($ticket->total_cost, 0, ',', '.') }}
                    </span>
                </div>

                @if(in_array($ticket->status, ['Ready for Pickup', 'Completed']))
                    <hr>
                    <a href="{{ route('ticket.receipt', $ticket->ticket_code) }}" target="_blank" class="btn btn-outline-dark btn-sm w-100 fw-bold rounded-3">
                        <i class="bi bi-printer me-1"></i> Preview Invoice & Garansi Pembeli
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Form Diagnosa, List Sparepart, Garansi, & Status -->
    <div class="col-lg-8">
        <form action="{{ route('technician.update', $ticket->id) }}" method="POST">
            @csrf

            <!-- Bagian 1: Catatan Internal & Detail Tindakan Perbaikan -->
            <div class="bento-card mb-4">
                <div class="bento-header">
                    <h6 class="fw-bold mb-0"><i class="bi bi-clipboard2-pulse-fill text-primary me-2"></i>1. Catatan Teknis & Detail Bagian yang Diperbaiki</h6>
                </div>
                <div class="bento-body">
                    <div class="mb-3">
                        <label class="form-label-custom text-secondary"><i class="bi bi-terminal me-1"></i> Internal Notes (Khusus Internal Teknisi & Admin)</label>
                        <textarea name="internal_notes" rows="2" class="form-control font-mono" style="background:#FFFBEB; border-color:#FDE68A; font-size:0.85rem;" placeholder="Contoh: Tegangan 19V rail normal, diganti kapasitor C210 & repaste...">{{ $ticket->internal_notes }}</textarea>
                    </div>
                    <div>
                        <label class="form-label-custom text-primary"><i class="bi bi-card-checklist me-1"></i> Rincian Bagian yang Diperbaiki & Diganti (Tampil di Invoice Pembeli)</label>
                        <textarea name="customer_notes" rows="3" class="form-control" placeholder="Tuliskan secara terperinci tindakan perbaikan yang dilakukan agar tercetak jelas di invoice pembeli...">{{ $ticket->customer_notes }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Bagian 2: Dynamic Multi-Item Spareparts List -->
            <div class="bento-card mb-4">
                <div class="bento-header">
                    <div>
                        <h6 class="fw-bold mb-0"><i class="bi bi-cpu-fill text-primary me-2"></i>2. Daftar Sparepart / Komponen Tambahan</h6>
                        <small class="text-muted">Tambahkan daftar komponen yang diganti di luar paket layanan utama</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary fw-bold rounded-3" onclick="addPartRow()">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Baris Sparepart
                    </button>
                </div>
                <div class="bento-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="partsTable">
                            <thead class="table-light small text-uppercase text-muted">
                                <tr>
                                    <th class="ps-4">Nama Sparepart / Komponen</th>
                                    <th style="width: 100px;">Qty</th>
                                    <th style="width: 180px;">Harga Satuan (Rp)</th>
                                    <th style="width: 160px;">Subtotal</th>
                                    <th class="pe-4 text-end" style="width: 60px;">Hapus</th>
                                </tr>
                            </thead>
                            <tbody id="partsTableBody">
                                @php
                                    $existingParts = $ticket->parts_list ?? [];
                                @endphp
                                @forelse($existingParts as $part)
                                <tr class="part-row">
                                    <td class="ps-4">
                                        <input type="text" name="part_names[]" value="{{ $part['name'] }}" class="form-control form-control-sm" placeholder="Contoh: IC Power / Thermal Pad">
                                    </td>
                                    <td>
                                        <input type="number" name="part_qtys[]" value="{{ $part['qty'] }}" min="1" class="form-control form-control-sm font-mono part-qty" oninput="recalculateParts()">
                                    </td>
                                    <td>
                                        <input type="number" name="part_prices[]" value="{{ $part['price'] }}" min="0" class="form-control form-control-sm font-mono part-price" oninput="recalculateParts()">
                                    </td>
                                    <td class="font-mono fw-bold small part-subtotal">
                                        Rp {{ number_format($part['subtotal'] ?? ($part['qty'] * $part['price']), 0, ',', '.') }}
                                    </td>
                                    <td class="pe-4 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-3" onclick="removePartRow(this)">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr class="part-row">
                                    <td class="ps-4">
                                        <input type="text" name="part_names[]" class="form-control form-control-sm" placeholder="Kosongkan jika tidak ada part tambahan">
                                    </td>
                                    <td>
                                        <input type="number" name="part_qtys[]" value="1" min="1" class="form-control form-control-sm font-mono part-qty" oninput="recalculateParts()">
                                    </td>
                                    <td>
                                        <input type="number" name="part_prices[]" value="0" min="0" class="form-control form-control-sm font-mono part-price" oninput="recalculateParts()">
                                    </td>
                                    <td class="font-mono fw-bold small part-subtotal">Rp 0</td>
                                    <td class="pe-4 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-3" onclick="removePartRow(this)">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Bagian 3: Informasi Garansi & Update Status -->
            <div class="bento-card">
                <div class="bento-header">
                    <h6 class="fw-bold mb-0"><i class="bi bi-shield-check text-success me-2"></i>3. Ketentuan Garansi & Status Pengerjaan</h6>
                </div>
                <div class="bento-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-5">
                            <label class="form-label-custom text-success">Masa Berlaku Garansi</label>
                            <select name="warranty_period" class="form-select fw-semibold">
                                @php
                                    $warranties = [
                                        'Tanpa Garansi (Layanan Non-Garansi)',
                                        '7 Hari (Garansi Cek Fungsi)',
                                        '1 Bulan (30 Hari)',
                                        '3 Bulan (90 Hari)',
                                        '6 Bulan (180 Hari)',
                                        '1 Tahun (365 Hari)'
                                    ];
                                @endphp
                                <option value="">-- Pilih Masa Garansi --</option>
                                @foreach($warranties as $w)
                                    <option value="{{ $w }}" {{ $ticket->warranty_period === $w ? 'selected' : '' }}>{{ $w }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label-custom">Detail Cakupan & Syarat Garansi (Tercetak di Invoice)</label>
                            <input type="text" name="warranty_terms" value="{{ $ticket->warranty_terms }}" class="form-control" placeholder="Contoh: Garansi berlaku untuk part LCD & IC yang diganti, segel utuh & bebas cairan.">
                        </div>
                    </div>

                    <div class="p-3 rounded-4 bg-light border mb-4">
                        <label class="form-label-custom text-primary mb-2">Tahap Status Pengerjaan Saat Ini</label>
                        <select name="status" class="form-select fw-bold" required>
                            @foreach(['In Diagnosis', 'Waiting for Client Approval', 'In Repair', 'Ready for Pickup', 'Completed'] as $st)
                                <option value="{{ $st }}" {{ $ticket->status == $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted d-block mt-1">
                            Ubah ke <strong>Waiting for Client Approval</strong> setelah mengisi daftar sparepart agar pelanggan dapat menyetujui estimasi biaya.
                        </small>
                    </div>

                    <button type="submit" class="btn btn-gradient w-100 py-3">
                        <i class="bi bi-floppy-fill me-2"></i> Simpan Rincian Perbaikan, Sparepart, & Garansi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function formatRupiah(num) {
        return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function addPartRow() {
        const tbody = document.getElementById('partsTableBody');
        const tr = document.createElement('tr');
        tr.className = 'part-row';
        tr.innerHTML = `
            <td class="ps-4">
                <input type="text" name="part_names[]" class="form-control form-control-sm" placeholder="Nama komponen / sparepart..." required>
            </td>
            <td>
                <input type="number" name="part_qtys[]" value="1" min="1" class="form-control form-control-sm font-mono part-qty" oninput="recalculateParts()">
            </td>
            <td>
                <input type="number" name="part_prices[]" value="0" min="0" class="form-control form-control-sm font-mono part-price" oninput="recalculateParts()">
            </td>
            <td class="font-mono fw-bold small part-subtotal">Rp 0</td>
            <td class="pe-4 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger rounded-3" onclick="removePartRow(this)">
                    <i class="bi bi-x-lg"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    }

    function removePartRow(btn) {
        const rows = document.querySelectorAll('#partsTableBody .part-row');
        if (rows.length > 1) {
            btn.closest('tr').remove();
        } else {
            const row = rows[0];
            row.querySelector('input[name="part_names[]"]').value = '';
            row.querySelector('.part-qty').value = 1;
            row.querySelector('.part-price').value = 0;
        }
        recalculateParts();
    }

    function recalculateParts() {
        const rows = document.querySelectorAll('#partsTableBody .part-row');
        let totalParts = 0;

        rows.forEach(row => {
            const qty = parseFloat(row.querySelector('.part-qty').value) || 0;
            const price = parseFloat(row.querySelector('.part-price').value) || 0;
            const sub = qty * price;
            totalParts += sub;
            row.querySelector('.part-subtotal').textContent = formatRupiah(sub);
        });

        const serviceFee = parseFloat(document.getElementById('serviceFeeDisplay').dataset.fee) || 0;
        document.getElementById('livePartsTotal').textContent = formatRupiah(totalParts);
        document.getElementById('liveGrandTotal').textContent = formatRupiah(serviceFee + totalParts);
    }
</script>
@endsection
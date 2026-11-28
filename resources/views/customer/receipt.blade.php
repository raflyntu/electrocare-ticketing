<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice & Kartu Garansi {{ $ticket->ticket_code }} — ElectroCare</title>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #E2E8F0;
            color: #0F172A;
        }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .invoice-card {
            max-width: 760px;
            margin: 0 auto;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
        }
        .invoice-header {
            background: linear-gradient(135deg, #0F172A, #1E1B4B);
            color: white;
            padding: 2rem 2.5rem;
        }
        .warranty-box {
            background: #F0FDF4;
            border: 1.5px dashed #16A34A;
            border-radius: 16px;
            padding: 1.25rem;
        }
        @media print {
            body { background: white; padding: 0 !important; }
            .invoice-card { box-shadow: none; border: 1px solid #CBD5E1; max-width: 100%; }
        }
    </style>
</head>
<body class="py-5">
    <div class="invoice-card">
        <!-- Header Invoice -->
        <div class="invoice-header d-flex justify-content-between align-items-center">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-cpu-fill text-info fs-3"></i>
                    <h4 class="fw-extrabold mb-0" style="letter-spacing: -0.02em;">ELECTROCARE SERVICE CENTER</h4>
                </div>
                <small class="text-white-50">Official Digital Repair Invoice & Warranty Certificate</small>
            </div>
            <div class="text-end">
                <span class="badge bg-success px-3 py-1 rounded-pill mb-1">{{ strtoupper($ticket->status) }}</span>
                <div class="font-mono fw-bold fs-5 text-info">{{ $ticket->ticket_code }}</div>
            </div>
        </div>

        <div class="p-4 p-md-5">
            <!-- Informasi Pelanggan & Teknisi -->
            <div class="row g-3 mb-4 pb-3 border-bottom small">
                <div class="col-sm-6">
                    <div class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Ditagihkan Kepada (Pelanggan)</div>
                    <div class="fw-bold fs-6">{{ $ticket->customer->name }}</div>
                    <div class="text-muted">{{ $ticket->customer->email }} • {{ $ticket->customer->phone }}</div>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <div class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Detail Penyelesaian Servis</div>
                    <div>Teknisi Pemeriksa: <strong>{{ $ticket->technician->name ?? '-' }}</strong></div>
                    <div class="text-muted">Tanggal Selesai: {{ $ticket->completed_at ? $ticket->completed_at->format('d M Y, H:i') : now()->format('d M Y') }}</div>
                </div>
            </div>

            <!-- Detail Perangkat & Laporan Bagian yang Diperbaiki -->
            <div class="p-3 rounded-4 mb-4 small" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Identitas Perangkat & SN:</span>
                        <strong class="fs-6">{{ $ticket->device_type }} — {{ $ticket->brand_model }}</strong>
                        <div class="font-mono text-secondary">SN: {{ $ticket->serial_number ?? 'N/A' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Kategori & Skala Prioritas:</span>
                        <strong>{{ $ticket->damage_category }}</strong><br>
                        <span class="badge bg-dark mt-1">Prioritas {{ $ticket->priority }} ({{ $ticket->priority_multiplier }}x)</span>
                    </div>
                    <div class="col-12 pt-2 border-top">
                        <span class="text-primary fw-bold d-block mb-1">
                            <i class="bi bi-tools me-1"></i> Detail Bagian yang Diperbaiki & Diganti oleh Teknisi:
                        </span>
                        <div class="p-2 bg-white rounded-3 border" style="white-space: pre-line;">{{ $ticket->customer_notes ?? 'Perangkat telah selesai diperbaiki dan lolos uji fungsi menyeluruh.' }}</div>
                    </div>
                </div>
            </div>

            <!-- Tabel Rincian Biaya Layanan & Itemized Spareparts -->
            <h6 class="fw-bold text-uppercase small text-muted mb-2">Rincian Tagihan Layanan & Komponen (Sparepart)</h6>
            <table class="table table-bordered align-middle small mb-4">
                <thead class="table-light text-uppercase text-muted" style="font-size: 0.73rem;">
                    <tr>
                        <th>Deskripsi Layanan / Nama Komponen</th>
                        <th class="text-center" style="width: 70px;">Qty</th>
                        <th class="text-end" style="width: 140px;">Harga Satuan</th>
                        <th class="text-end" style="width: 150px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Baris 1: Paket Layanan Utama & Multiplier Prioritas -->
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $ticket->service->service_name ?? 'Paket Layanan Servis' }}</div>
                            <small class="text-muted">
                                Harga Dasar: Rp {{ number_format($ticket->base_service_price, 0, ',', '.') }} •
                                Skala Prioritas {{ $ticket->priority }} ({{ $ticket->priority_multiplier }}x)
                            </small>
                        </td>
                        <td class="text-center font-mono">1x</td>
                        <td class="text-end font-mono">Rp {{ number_format($ticket->base_service_price, 0, ',', '.') }}</td>
                        <td class="text-end font-mono fw-bold">Rp {{ number_format($ticket->service_fee, 0, ',', '.') }}</td>
                    </tr>

                    <!-- Baris 2 dst: Daftar Sparepart Tambahan (Jika Ada) -->
                    @if(!empty($ticket->parts_list))
                        <tr class="table-light">
                            <td colspan="4" class="fw-bold text-secondary py-1" style="font-size: 0.75rem;">
                                <i class="bi bi-cpu me-1"></i> Rincian Komponen / Sparepart Tambahan yang Diganti:
                            </td>
                        </tr>
                        @foreach($ticket->parts_list as $part)
                        <tr>
                            <td class="ps-3">{{ $part['name'] }}</td>
                            <td class="text-center font-mono">{{ $part['qty'] }}x</td>
                            <td class="text-end font-mono">Rp {{ number_format($part['price'], 0, ',', '.') }}</td>
                            <td class="text-end font-mono fw-semibold">Rp {{ number_format($part['subtotal'], 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="3" class="text-muted fst-italic">Komponen / Sparepart Tambahan (Tidak ada penambahan di luar paket)</td>
                            <td class="text-end font-mono">Rp 0</td>
                        </tr>
                    @endif
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="3" class="fw-extrabold fs-6 text-end">TOTAL PEMBAYARAN AKHIR</td>
                        <td class="text-end font-mono fw-extrabold fs-5 text-success">Rp {{ number_format($ticket->total_cost, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>

            <!-- Sertifikat & Ketentuan Garansi Resmi -->
            <div class="warranty-box mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="fw-extrabold text-success d-flex align-items-center gap-2">
                        <i class="bi bi-patch-check-fill fs-5"></i>
                        <span>KARTU GARANSI SERVIS RESMI ELECTROCARE</span>
                    </div>
                    <span class="badge bg-success px-3 py-2 rounded-pill">
                        Masa Garansi: {{ $ticket->warranty_period ?? '7 Hari (Garansi Cek Fungsi)' }}
                    </span>
                </div>
                <p class="small text-dark mb-0">
                    <strong>Ketentuan & Cakupan Garansi:</strong>
                    {{ $ticket->warranty_terms ?? 'Garansi berlaku sejak tanggal selesai servis untuk kerusakan dan komponen yang sama. Garansi tidak berlaku apabila segel toko rusak, perangkat terjatuh, atau terkena cairan.' }}
                </p>
            </div>

            <!-- Tombol Navigasi & Print -->
            @if(empty($isPdf))
            <div class="d-flex justify-content-between align-items-center pt-3 border-top d-print-none">
                <div class="d-flex gap-2">
                    @if(auth()->user()->role === 'customer')
                        <a href="{{ route('customer.tickets') }}" class="btn btn-light btn-sm rounded-3 border">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Tiket Saya
                        </a>
                        <a href="{{ route('customer.track', $ticket->ticket_code) }}" class="btn btn-outline-primary btn-sm rounded-3">
                            <i class="bi bi-compass me-1"></i> Detail Progres
                        </a>
                    @elseif(auth()->user()->role === 'technician')
                        <a href="{{ route('technician.show', $ticket->id) }}" class="btn btn-light btn-sm rounded-3 border">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail Pengerjaan
                        </a>
                    @endif
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('ticket.receipt.pdf', $ticket->ticket_code) }}" class="btn btn-primary px-4 rounded-3 fw-bold">
                        <i class="bi bi-file-earmark-pdf-fill me-2"></i> Download PDF
                    </a>
                    <button onclick="window.print()" class="btn btn-dark px-4 rounded-3 fw-bold">
                        <i class="bi bi-printer-fill me-2"></i> Cetak Invoice
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>
</body>
</html>
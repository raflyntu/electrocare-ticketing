@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-extrabold mb-1">Daftar Tiket Servis Saya</h3>
        <p class="text-muted small mb-0">Menampilkan riwayat dan status perangkat milik <strong>{{ auth()->user()->name }}</strong></p>
    </div>
    <a href="{{ route('customer.create') }}" class="btn btn-gradient d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i> Tambah Booking Servis Baru
    </a>
</div>

<div class="row g-4">
    @foreach($myTickets as $ticket)
    <div class="col-md-6">
        <div class="bento-card h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="bento-header bg-light rounded-top-4">
                    <span class="font-mono fw-bold text-primary fs-6">{{ $ticket->ticket_code }}</span>
                    <div class="d-flex align-items-center gap-2">
                        <span class="prio-badge prio-{{ $ticket->priority }}">Prioritas {{ $ticket->priority }} ({{ $ticket->priority_multiplier }}x)</span>
                        <span class="badge bg-dark rounded-pill px-3 py-2">{{ $ticket->status }}</span>
                    </div>
                </div>
                <div class="bento-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h5 class="fw-bold mb-0">{{ $ticket->device_type }} — {{ $ticket->brand_model }}</h5>
                            <small class="text-muted">SN: <span class="font-mono">{{ $ticket->serial_number ?? '-' }}</span> • Dibuat {{ $ticket->created_at->format('d M Y') }}</small>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 bg-light border my-3 small">
                        <div class="mb-1"><strong>Layanan:</strong> {{ $ticket->service->service_name ?? '-' }}</div>
                        <div class="mb-1"><strong>Kategori:</strong> <span class="badge bg-secondary">{{ $ticket->damage_category }}</span></div>
                        <div><strong>Teknisi:</strong> {{ $ticket->technician->name ?? 'Menunggu Penugasan Admin' }}</div>
                    </div>

                    @if($ticket->status === 'Waiting for Client Approval')
                        <div class="alert alert-warning py-2 px-3 small rounded-3 mb-0">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> <strong>Menunggu Konfirmasi Anda:</strong> Teknisi telah mengirimkan rincian biaya perbaikan.
                        </div>
                    @endif
                </div>
            </div>

            <div class="px-4 pb-4 pt-2 border-top d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted d-block">Total Estimasi / Tagihan:</small>
                    <span class="fs-5 fw-extrabold text-primary font-mono">Rp {{ number_format($ticket->total_cost, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex gap-2">
                    @if(in_array($ticket->status, ['Ready for Pickup', 'Completed']))
                        <a href="{{ route('ticket.receipt', $ticket->ticket_code) }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-3 px-3 d-flex align-items-center gap-1">
                            <i class="bi bi-printer"></i> Struk
                        </a>
                    @endif
                    <a href="{{ route('customer.track', $ticket->ticket_code) }}" class="btn btn-primary btn-sm rounded-3 px-3 fw-bold d-flex align-items-center gap-1">
                        <i class="bi bi-compass"></i> Lacak Progres
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
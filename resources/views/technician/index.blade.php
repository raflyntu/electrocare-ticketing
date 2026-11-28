@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-extrabold mb-1">Antrean Tugas Perbaikan Saya</h3>
        <p class="text-muted small mb-0">Tiket yang telah disetujui Admin untuk <strong>{{ auth()->user()->name }}</strong>, diurutkan otomatis berdasarkan skala prioritas tertinggi.</p>
    </div>
    <span class="badge bg-dark px-3 py-2 rounded-pill">{{ $tickets->count() }} Tiket Ditugaskan</span>
</div>

<div class="bento-card">
    <div class="table-responsive">
        @include('partials.export-buttons', ['routePrefix' => 'export.tickets'])
        <div class="mt-3"></div>
        <table class="table table-hover align-middle mb-0 datatable">
            <thead class="table-light small text-uppercase text-muted">
                <tr>
                    <th class="ps-4">Skala Prioritas</th>
                    <th>Kode Tiket</th>
                    <th>Perangkat & Paket Layanan</th>
                    <th>Pelanggan</th>
                    <th>Status Saat Ini</th>
                    <th>Total Biaya</th>
                    <th class="text-end pe-4">Aksi Pengerjaan</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($tickets as $ticket)
                <tr>
                    <td class="ps-4">
                        <span class="prio-badge prio-{{ $ticket->priority }}">
                            <i class="bi bi-lightning-fill"></i> {{ $ticket->priority }} ({{ $ticket->priority_multiplier }}x)
                        </span>
                    </td>
                    <td class="font-mono fw-bold text-primary">{{ $ticket->ticket_code }}</td>
                    <td>
                        <div class="fw-bold text-dark">{{ $ticket->device_type }} — {{ $ticket->brand_model }}</div>
                        <div class="text-muted">{{ $ticket->service->service_name ?? '-' }}</div>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $ticket->customer->name }}</div>
                        <small class="text-muted">{{ $ticket->customer->phone }}</small>
                    </td>
                    <td>
                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-3 py-1">
                            {{ $ticket->status }}
                        </span>
                    </td>
                    <td class="font-mono fw-bold">Rp {{ number_format($ticket->total_cost, 0, ',', '.') }}</td>
                    <td class="text-end pe-4">
                        <a href="{{ route('technician.show', $ticket->id) }}" class="btn btn-sm btn-gradient px-3 py-2">
                            Buka Detail & Kerjakan <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">Belum ada tiket servis yang ditugaskan kepada Anda.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
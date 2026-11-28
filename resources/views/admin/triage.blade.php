@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-extrabold mb-1">Triage & Penugasan Teknisi</h3>
        <p class="text-muted small mb-0">Terima booking servis dari pelanggan dan tugaskan ke teknisi spesialis yang sesuai.</p>
    </div>

    <div class="btn-group shadow-sm rounded-3 overflow-hidden">
        <a href="{{ route('admin.triage', ['filter' => 'all']) }}" class="btn btn-sm {{ $filter === 'all' ? 'btn-dark fw-bold' : 'btn-light border' }}">Semua Tiket</a>
        <a href="{{ route('admin.triage', ['filter' => 'unassigned']) }}" class="btn btn-sm {{ $filter === 'unassigned' ? 'btn-dark fw-bold' : 'btn-light border' }}">Belum Ditugaskan</a>
        <a href="{{ route('admin.triage', ['filter' => 'assigned']) }}" class="btn btn-sm {{ $filter === 'assigned' ? 'btn-dark fw-bold' : 'btn-light border' }}">Sudah Ditugaskan</a>
    </div>
</div>

<div class="bento-card">
    <div class="table-responsive">
        @include('partials.export-buttons', ['routePrefix' => 'export.tickets'])
        <div class="mt-3"></div>
        <table class="table table-hover align-middle mb-0 datatable">
            <thead class="table-light small text-uppercase text-muted">
                <tr>
                    <th class="ps-4">Kode & Waktu</th>
                    <th>Pelanggan</th>
                    <th>Perangkat & Paket Layanan</th>
                    <th>Prioritas Pilihan Client</th>
                    <th>Status & Estimasi</th>
                    <th class="pe-4" style="min-width: 290px;">Terima Booking & Pilih Teknisi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($tickets as $ticket)
                <tr>
                    <td class="ps-4">
                        <div class="font-mono fw-bold text-primary">{{ $ticket->ticket_code }}</div>
                        <small class="text-muted">{{ $ticket->created_at->format('d M Y, H:i') }}</small>
                    </td>
                    <td>
                        <div class="fw-bold">{{ $ticket->customer->name }}</div>
                        <small class="text-muted">{{ $ticket->customer->phone }}</small>
                    </td>
                    <td>
                        <div class="fw-bold text-dark">{{ $ticket->device_type }} — {{ $ticket->brand_model }}</div>
                        <div class="text-primary fw-semibold">{{ $ticket->service->service_name ?? '-' }}</div>
                        <span class="badge bg-light text-secondary border mt-1">{{ $ticket->damage_category }}</span>
                    </td>
                    <td>
                        <span class="prio-badge prio-{{ $ticket->priority }}">
                            <i class="bi bi-lock-fill me-1"></i> {{ $ticket->priority }} ({{ $ticket->priority_multiplier }}x)
                        </span>
                    </td>
                    <td>
                        <div class="mb-1"><span class="badge bg-dark rounded-pill px-2 py-1">{{ $ticket->status }}</span></div>
                        <div class="font-mono fw-bold text-success">Rp {{ number_format($ticket->total_cost, 0, ',', '.') }}</div>
                    </td>
                    <td class="pe-4">
                        <form action="{{ route('admin.assign', $ticket->id) }}" method="POST" class="d-flex gap-2">
                            @csrf
                            <select name="technician_id" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Teknisi Spesialis --</option>
                                @foreach($technicians as $tech)
                                    <option value="{{ $tech->id }}" {{ $ticket->technician_id == $tech->id ? 'selected' : '' }}>
                                        {{ $tech->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary fw-bold px-3 rounded-3 text-nowrap">
                                {{ $ticket->technician_id ? 'Ubah' : 'Terima & Assign' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">Tidak ada tiket pada kategori filter ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
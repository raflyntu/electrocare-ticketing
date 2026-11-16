@extends('layouts.app')

@section('content')
<style>
    .kpi-card { border-radius: 20px; padding: 1.5rem; color: white; border: none; }
    .kpi-blue { background: linear-gradient(135deg, #2563EB, #4F46E5); }
    .kpi-emerald { background: linear-gradient(135deg, #059669, #10B981); }
    .kpi-slate { background: linear-gradient(135deg, #0F172A, #334155); }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-extrabold mb-1">Monitor Performa & Analitik Servis</h3>
        <p class="text-muted small mb-0">Pantauan real-time volume perbaikan, pendapatan bulanan, dan distribusi kategori kerusakan.</p>
    </div>
    @if(Route::has('admin.triage'))
        <a href="{{ route('admin.triage') }}" class="btn btn-gradient d-flex align-items-center gap-2">
            <i class="bi bi-person-check-fill"></i> Buka Halaman Triage & Penugasan
            @if(($unassignedCount ?? 0) > 0)
                <span class="badge bg-warning text-dark rounded-pill">{{ $unassignedCount }} Baru</span>
            @endif
        </a>
    @endif
</div>

<!-- 1. KARTU METRIK KPI -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="kpi-card kpi-blue shadow-sm">
            <div class="text-white-50 small fw-bold text-uppercase mb-1">Total Active Repairs</div>
            <h2 class="fw-extrabold mb-0 font-mono">{{ $activeRepairs ?? 0 }} Unit</h2>
            <small class="text-white-50">{{ $unassignedCount ?? 0 }} tiket baru menunggu penugasan</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card kpi-emerald shadow-sm">
            <div class="text-white-50 small fw-bold text-uppercase mb-1">Revenue Bulan Ini</div>
            <h2 class="fw-extrabold mb-0 font-mono">Rp {{ number_format($monthlyRevenue ?? 0, 0, ',', '.') }}</h2>
            <small class="text-white-50">Akumulasi tiket berstatus Completed</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="kpi-card kpi-slate shadow-sm">
            <div class="text-white-50 small fw-bold text-uppercase mb-1">Avg Turnaround Time</div>
            <h2 class="fw-extrabold mb-0 font-mono">{{ $avgTurnaroundDays ?? 0 }} Hari</h2>
            <small class="text-white-50">Rata-rata kecepatan penyelesaian servis</small>
        </div>
    </div>
</div>

<!-- 2. GRAFIK ANALITIK (Data disimpan di atribut data-* agar tidak merah di VS Code) -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="bento-card h-100">
            <div class="bento-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Ticket Velocity (Incoming vs Resolved)</h6>
            </div>
            <div class="bento-body">
                <canvas id="velocityChart" height="130"
                    data-months="{{ json_encode($months ?? []) }}"
                    data-incoming="{{ json_encode($incomingCounts ?? []) }}"
                    data-resolved="{{ json_encode($resolvedCounts ?? []) }}">
                </canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="bento-card h-100">
            <div class="bento-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Damage Category Breakdown</h6>
            </div>
            <div class="bento-body d-flex justify-content-center">
                <div style="max-width: 270px; width: 100%;">
                    <canvas id="categoryChart"
                        data-categories="{{ json_encode($categories ?? []) }}"
                        data-totals="{{ json_encode($categoryTotals ?? []) }}">
                    </canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. RINGKASAN BEBAN KERJA TEKNISI -->
<div class="bento-card">
    <div class="bento-header">
        <h6 class="fw-bold mb-0"><i class="bi bi-people-fill text-primary me-2"></i>Distribusi Beban Kerja Teknisi Saat Ini</h6>
    </div>
    <div class="bento-body">
        <div class="row g-3">
            @forelse($technicianStats ?? [] as $tech)
                <div class="col-md-6">
                    <div class="p-3 rounded-4 border bg-light d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-1">{{ $tech->name }}</h6>
                            <small class="text-muted">{{ $tech->email }} • {{ $tech->phone }}</small>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-primary px-3 py-2 rounded-pill">{{ $tech->active_count ?? 0 }} Aktif</span>
                            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">{{ $tech->completed_count ?? 0 }} Selesai</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted small py-3">
                    Data beban kerja teknisi belum tersedia.
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Inisialisasi Grafik Ticket Velocity
        const velocityEl = document.getElementById('velocityChart');
        if (velocityEl) {
            const months = JSON.parse(velocityEl.dataset.months || '[]');
            const incomingCounts = JSON.parse(velocityEl.dataset.incoming || '[]');
            const resolvedCounts = JSON.parse(velocityEl.dataset.resolved || '[]');

            new Chart(velocityEl, {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [
                        { label: 'Incoming Tickets', data: incomingCounts, backgroundColor: '#4F46E5', borderRadius: 8 },
                        { label: 'Resolved Tickets', data: resolvedCounts, backgroundColor: '#10B981', borderRadius: 8 }
                    ]
                },
                options: {
                    plugins: { legend: { position: 'top' } },
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        }

        // 2. Inisialisasi Grafik Damage Category
        const categoryEl = document.getElementById('categoryChart');
        if (categoryEl) {
            const categories = JSON.parse(categoryEl.dataset.categories || '[]');
            const categoryTotals = JSON.parse(categoryEl.dataset.totals || '[]');

            new Chart(categoryEl, {
                type: 'doughnut',
                data: {
                    labels: categories,
                    datasets: [{
                        data: categoryTotals,
                        backgroundColor: ['#4F46E5', '#06B6D4', '#10B981', '#F59E0B', '#EF4444']
                    }]
                },
                options: {
                    cutout: '65%',
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        }
    });
</script>
@endsection
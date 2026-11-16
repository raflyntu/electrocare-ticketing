@extends('layouts.app')

@section('content')
<style>
    .stepper-wrapper {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin: 1.5rem 0 2rem;
    }
    .stepper-wrapper::before {
        content: "";
        position: absolute;
        top: 20px;
        left: 8%;
        right: 8%;
        height: 3px;
        background: #E2E8F0;
        z-index: 1;
    }
    .step-item { position: relative; z-index: 2; text-align: center; flex: 1; }
    .step-circle {
        width: 42px; height: 42px; border-radius: 50%;
        background: #F1F5F9; border: 3px solid #E2E8F0; color: #94A3B8;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 0.5rem; font-weight: 700;
    }
    .step-item.active .step-circle { background: #4F46E5; border-color: #C7D2FE; color: white; }
    .step-item.done .step-circle { background: #10B981; border-color: #A7F3D0; color: white; }
    .step-label { font-size: 0.76rem; font-weight: 700; color: #64748B; }
    .step-item.active .step-label { color: #4F46E5; }
    .step-item.done .step-label { color: #10B981; }
</style>

<div class="bento-card p-4 mb-4">
    <div class="row align-items-center g-3">
        <div class="col-md-6">
            <h4 class="fw-extrabold mb-1"><i class="bi bi-compass text-primary me-2"></i>Pelacakan Progres & Rincian Servis</h4>
            <p class="text-muted small mb-0">Pilih tiket untuk melihat tahapan pengerjaan, daftar komponen diganti, dan garansi.</p>
        </div>
        <div class="col-md-6">
            <form action="{{ route('customer.track') }}" method="GET" class="d-flex gap-2">
                <select name="ticket_code" class="form-select font-mono" onchange="this.form.submit()">
                    <option value="">-- Pilih dari Tiket Saya --</option>
                    @foreach($userTickets as $ut)
                        <option value="{{ $ut->ticket_code }}" {{ $code == $ut->ticket_code ? 'selected' : '' }}>
                            {{ $ut->ticket_code }} — {{ $ut->brand_model }} ({{ $ut->status }})
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-gradient px-4">Lacak</button>
            </form>
        </div>
    </div>
</div>

@if($searchedTicket)
    @php
        $statusOrder = [
            'Submitted' => 1, 'In Diagnosis' => 2, 'Waiting for Client Approval' => 3,
            'In Repair' => 4, 'Ready for Pickup' => 5, 'Completed' => 5, 'Cancelled' => 0
        ];
        $currentStep = $statusOrder[$searchedTicket->status] ?? 1;
    @endphp

    <div class="bento-card">
        <div class="bento-header bg-light">
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-primary fs-6 font-mono px-3 py-2">{{ $searchedTicket->ticket_code }}</span>
                <div>
                    <h5 class="fw-bold mb-0">{{ $searchedTicket->device_type }} — {{ $searchedTicket->brand_model }}</h5>
                    <small class="text-muted">Paket: {{ $searchedTicket->service->service_name ?? '-' }}</small>
                </div>
            </div>
            <span class="prio-badge prio-{{ $searchedTicket->priority }}">Prioritas {{ $searchedTicket->priority }} ({{ $searchedTicket->priority_multiplier }}x)</span>
        </div>

        <div class="bento-body">
            @if($searchedTicket->status === 'Cancelled')
                <div class="alert alert-danger rounded-4">Tiket perbaikan ini telah dibatalkan.</div>
            @else
                <div class="stepper-wrapper">
                    <div class="step-item {{ $currentStep > 1 ? 'done' : ($currentStep == 1 ? 'active' : '') }}">
                        <div class="step-circle"><i class="bi bi-send-check"></i></div>
                        <div class="step-label">1. Submitted</div>
                    </div>
                    <div class="step-item {{ $currentStep > 2 ? 'done' : ($currentStep == 2 ? 'active' : '') }}">
                        <div class="step-circle"><i class="bi bi-search"></i></div>
                        <div class="step-label">2. In Diagnosis</div>
                    </div>
                    <div class="step-item {{ $currentStep > 3 ? 'done' : ($currentStep == 3 ? 'active' : '') }}">
                        <div class="step-circle"><i class="bi bi-cash-coin"></i></div>
                        <div class="step-label">3. Waiting Approval</div>
                    </div>
                    <div class="step-item {{ $currentStep > 4 ? 'done' : ($currentStep == 4 ? 'active' : '') }}">
                        <div class="step-circle"><i class="bi bi-tools"></i></div>
                        <div class="step-label">4. In Repair</div>
                    </div>
                    <div class="step-item {{ $searchedTicket->status == 'Completed' ? 'done' : ($currentStep == 5 ? 'active' : '') }}">
                        <div class="step-circle"><i class="bi bi-check2-all"></i></div>
                        <div class="step-label">5. {{ $searchedTicket->status == 'Completed' ? 'Completed' : 'Ready for Pickup' }}</div>
                    </div>
                </div>
            @endif

            <div class="row g-4">
                <!-- Detail Perbaikan & Garansi -->
                <div class="col-md-6">
                    <div class="p-4 rounded-4 bg-light border h-100">
                        <h6 class="fw-bold text-uppercase small text-muted mb-3"><i class="bi bi-wrench-adjustable me-1"></i> Detail Tindakan Perbaikan & Garansi</h6>
                        <p class="small mb-2"><strong>Teknisi Penanggung Jawab:</strong> {{ $searchedTicket->technician->name ?? 'Menunggu Penugasan Admin' }}</p>
                        <p class="small mb-3"><strong>Keluhan Awal:</strong> "{{ $searchedTicket->problem_description }}"</p>

                        <div class="p-3 bg-white rounded-3 border small mb-3">
                            <strong class="d-block text-primary mb-1">Bagian yang Diperbaiki / Diganti:</strong>
                            <div style="white-space: pre-line;">{{ $searchedTicket->customer_notes ?? 'Teknisi sedang melakukan pemeriksaan.' }}</div>
                        </div>

                        @if($searchedTicket->warranty_period)
                            <div class="p-3 rounded-3 small" style="background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46;">
                                <div class="fw-bold mb-1"><i class="bi bi-shield-fill-check me-1"></i> Garansi Servis: {{ $searchedTicket->warranty_period }}</div>
                                <div style="font-size: 0.78rem;">{{ $searchedTicket->warranty_terms ?? 'Sesuai syarat & ketentuan standar ElectroCare.' }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Rincian Harga & Tabel List Sparepart -->
                <div class="col-md-6">
                    <div class="p-4 rounded-4 h-100" style="background: #FFFBEB; border: 1px solid #FDE68A;">
                        <h6 class="fw-bold text-uppercase small text-warning-emphasis mb-3"><i class="bi bi-receipt me-1"></i> Rincian Biaya & Daftar Sparepart</h6>
                        <div class="d-flex justify-content-between small mb-2">
                            <span>Harga Dasar Layanan:</span>
                            <span class="font-mono">Rp {{ number_format($searchedTicket->base_service_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-3 pb-2 border-bottom">
                            <span>Tarif Layanan Prioritas {{ $searchedTicket->priority }} ({{ $searchedTicket->priority_multiplier }}x):</span>
                            <span class="font-mono fw-bold">Rp {{ number_format($searchedTicket->service_fee, 0, ',', '.') }}</span>
                        </div>

                        <!-- List Sparepart Tambahan -->
                        <div class="small fw-bold mb-2">Daftar Komponen / Sparepart Tambahan:</div>
                        @if(!empty($searchedTicket->parts_list))
                            <div class="bg-white rounded-3 border p-2 mb-3">
                                <table class="table table-sm table-borderless small mb-0">
                                    <thead class="border-bottom text-muted" style="font-size: 0.72rem;">
                                        <tr>
                                            <th>Nama Part</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-end">Harga</th>
                                            <th class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($searchedTicket->parts_list as $part)
                                        <tr>
                                            <td>{{ $part['name'] }}</td>
                                            <td class="text-center font-mono">{{ $part['qty'] }}x</td>
                                            <td class="text-end font-mono">Rp {{ number_format($part['price'], 0, ',', '.') }}</td>
                                            <td class="text-end font-mono fw-bold">Rp {{ number_format($part['subtotal'], 0, ',', '.') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="small text-muted fst-italic mb-3">Tidak ada biaya sparepart tambahan di luar paket layanan.</p>
                        @endif

                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="fw-bold">Total Biaya Perbaikan:</span>
                            <span class="fs-4 fw-extrabold text-danger font-mono">Rp {{ number_format($searchedTicket->total_cost, 0, ',', '.') }}</span>
                        </div>

                        @if($searchedTicket->status === 'Waiting for Client Approval')
                            <div class="d-flex gap-2 mt-4">
                                <form action="{{ route('customer.decision', $searchedTicket->id) }}" method="POST" class="w-50">
                                    @csrf
                                    <input type="hidden" name="decision" value="approve">
                                    <button type="submit" class="btn btn-success w-100 fw-bold">✔ Setujui & Perbaiki</button>
                                </form>
                                <form action="{{ route('customer.decision', $searchedTicket->id) }}" method="POST" class="w-50">
                                    @csrf
                                    <input type="hidden" name="decision" value="cancel">
                                    <button type="submit" class="btn btn-outline-danger w-100 fw-bold">✖ Batalkan</button>
                                </form>
                            </div>
                        @endif

                        @if(in_array($searchedTicket->status, ['Ready for Pickup', 'Completed']))
                            <a href="{{ route('ticket.receipt', $searchedTicket->ticket_code) }}" target="_blank" class="btn btn-dark w-100 fw-bold mt-4">
                                <i class="bi bi-printer me-1"></i> Cetak Invoice & Kartu Garansi Resmi
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="bento-card p-5 text-center">
        <i class="bi bi-search text-muted" style="font-size: 2.5rem;"></i>
        <h6 class="fw-bold mt-3">Pilih Tiket dari Dropdown di Atas</h6>
        <p class="text-muted small mb-0">Anda akan melihat tahapan progres pengerjaan, rincian sparepart, dan informasi garansi.</p>
    </div>
@endif
@endsection
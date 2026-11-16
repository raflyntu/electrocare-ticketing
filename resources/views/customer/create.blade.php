@extends('layouts.app')

@section('content')
<style>
    .prio-card {
        border: 2px solid #E2E8F0;
        border-radius: 14px;
        padding: 0.9rem;
        cursor: pointer;
        background: #F8FAFC;
        transition: all 0.2s;
        height: 100%;
    }
    .prio-card.selected {
        border-color: #4F46E5;
        background: #EEF2FF;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.12);
    }
    .boarding-pass {
        background: #0F172A;
        color: white;
        border-radius: 20px;
        overflow: hidden;
        position: sticky;
        top: 90px;
    }
    .boarding-pass-top {
        background: linear-gradient(135deg, #4F46E5, #06B6D4);
        padding: 1.4rem;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-extrabold mb-1">Booking Layanan Servis Baru</h3>
        <p class="text-muted small mb-0">Pilih jenis perangkat dan kategori kerusakan untuk menampilkan katalog layanan yang sesuai.</p>
    </div>
    @if($hasTickets)
        <a href="{{ route('customer.tickets') }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Tiket Saya
        </a>
    @endif
</div>

<form action="{{ route('customer.store') }}" method="POST">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="bento-card mb-4">
                <div class="bento-header">
                    <h6 class="fw-bold mb-0"><i class="bi bi-1-circle-fill text-primary me-2"></i>Pilih Perangkat & Katalog Layanan</h6>
                    <span class="badge bg-primary-subtle text-primary">Pemfilteran Otomatis Sesuai Device</span>
                </div>
                <div class="bento-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label-custom text-primary">1. Jenis Perangkat</label>
                            <select name="device_type" id="deviceTypeSelect" class="form-select fw-bold" required>
                                <option value="Laptop">💻 Laptop</option>
                                <option value="Smartphone">📱 Smartphone</option>
                                <option value="PC Desktop">🖥️ PC Desktop</option>
                                <option value="Tablet">📟 Tablet</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label-custom">Brand & Tipe Model</label>
                            <input type="text" name="brand_model" id="brandModelInput" class="form-control" required placeholder="Contoh: iPhone 13 Pro / ROG G14">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label-custom">Serial Number</label>
                            <input type="text" name="serial_number" class="form-control font-mono" placeholder="SN-XXXXXX">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label-custom text-primary">2. Kategori Kerusakan</label>
                            <select id="categoryFilter" class="form-select fw-bold" required>
                                <option value="Hardware - Screen">Hardware - Screen</option>
                                <option value="Hardware - Battery/Power">Hardware - Battery/Power</option>
                                <option value="Software/OS">Software/OS</option>
                                <option value="Networking">Networking</option>
                                <option value="Physical Damage">Physical Damage</option>
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label-custom text-success">3. Layanan Tersedia (Khusus Device & Kategori Pilihan)</label>
                            <select name="service_id" id="serviceSelect" class="form-select" required>
                                <option value="" data-price="0" data-duration="-" data-name="Belum memilih layanan">-- Pilih Paket Layanan --</option>
                                @foreach($services as $srv)
                                    <option value="{{ $srv->id }}"
                                            data-device="{{ $srv->device_type }}"
                                            data-category="{{ $srv->damage_category }}"
                                            data-price="{{ $srv->base_price }}"
                                            data-duration="{{ $srv->estimated_duration }}"
                                            data-name="{{ $srv->service_name }}">
                                        {{ $srv->service_name }} — Rp {{ number_format($srv->base_price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bento-card">
                <div class="bento-header">
                    <h6 class="fw-bold mb-0"><i class="bi bi-2-circle-fill text-primary me-2"></i>Skala Prioritas & Detail Keluhan</h6>
                </div>
                <div class="bento-body">
                    <select name="priority" id="prioritySelect" class="d-none" required>
                        <option value="Low" data-multiplier="1.0" data-label="Harga Normal (+0%)" selected>Low</option>
                        <option value="Medium" data-multiplier="1.5" data-label="Tambahan +50%">Medium</option>
                        <option value="High" data-multiplier="1.7" data-label="Tambahan +70%">High</option>
                        <option value="Urgent" data-multiplier="2.0" data-label="2x Lipat Harga Asli">Urgent</option>
                    </select>

                    <div class="row g-2 mb-4">
                        <div class="col-6 col-md-3">
                            <div class="prio-card selected" onclick="selectPriority('Low', this)">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-bold">Low</span>
                                    <span class="badge bg-secondary">1.0x</span>
                                </div>
                                <small class="text-muted d-block" style="font-size:0.75rem;">Reguler (Harga Normal)</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="prio-card" onclick="selectPriority('Medium', this)">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-bold text-info-emphasis">Medium</span>
                                    <span class="badge bg-info text-dark">1.5x</span>
                                </div>
                                <small class="text-muted d-block" style="font-size:0.75rem;">Menengah (+50% Biaya)</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="prio-card" onclick="selectPriority('High', this)">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-bold text-warning-emphasis">High</span>
                                    <span class="badge bg-warning text-dark">1.7x</span>
                                </div>
                                <small class="text-muted d-block" style="font-size:0.75rem;">Prioritas (+70% Biaya)</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="prio-card" onclick="selectPriority('Urgent', this)">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-bold text-danger">Urgent</span>
                                    <span class="badge bg-danger">2.0x</span>
                                </div>
                                <small class="text-muted d-block" style="font-size:0.75rem;">Ekspres (2x Harga Asli)</small>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="form-label-custom">Deskripsi Lengkap Masalah Perangkat</label>
                        <textarea name="problem_description" rows="3" class="form-control" required placeholder="Ceritakan gejala kerusakan perangkat Anda secara spesifik..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview Harga Real-Time -->
        <div class="col-lg-4">
            <div class="boarding-pass shadow">
                <div class="boarding-pass-top">
                    <span class="badge bg-dark bg-opacity-50 font-mono mb-2">SIMULASI BIAYA SERVIS</span>
                    <h5 class="fw-bold mb-0" id="previewServiceName">Belum Memilih Layanan</h5>
                    <small class="text-white-50" id="previewDeviceText">Laptop • -</small>
                </div>
                <div class="p-4">
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-white-50">Pelanggan</span>
                        <span class="fw-semibold">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-white-50">Harga Dasar Layanan</span>
                        <span id="previewBasePrice" class="font-mono">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-white-50">Skala Prioritas</span>
                        <span id="previewPriorityLabel" class="badge bg-warning text-dark">Low (1.0x)</span>
                    </div>
                    <div class="d-flex justify-content-between small pb-3 mb-3 border-bottom border-secondary">
                        <span class="text-white-50">Estimasi Durasi Normal</span>
                        <span id="previewDuration" class="text-info fw-bold">-</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-baseline mb-4">
                        <span class="small text-uppercase fw-bold text-white-50">Estimasi Awal</span>
                        <span id="previewTotalPrice" class="fs-3 fw-extrabold text-warning font-mono">Rp 0</span>
                    </div>
                    <button type="submit" class="btn btn-gradient w-100 py-3">
                        <i class="bi bi-check2-circle me-1"></i> Kirim Booking Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    const deviceTypeSelect = document.getElementById('deviceTypeSelect');
    const categoryFilter = document.getElementById('categoryFilter');
    const serviceSelect = document.getElementById('serviceSelect');
    const prioritySelect = document.getElementById('prioritySelect');
    const brandModelInput = document.getElementById('brandModelInput');

    function formatRupiah(num) {
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    // Filter ganda: Hanya tampilkan layanan yang cocok dengan Device Type DAN Damage Category
    function filterServicesByDeviceAndCategory() {
        const chosenDevice = deviceTypeSelect.value;
        const chosenCategory = categoryFilter.value;
        const options = serviceSelect.querySelectorAll('option');

        let firstMatchValue = '';
        options.forEach(opt => {
            if (opt.value === '') return;
            const matchDevice = opt.getAttribute('data-device') === chosenDevice;
            const matchCategory = opt.getAttribute('data-category') === chosenCategory;

            if (matchDevice && matchCategory) {
                opt.style.display = '';
                if (!firstMatchValue) firstMatchValue = opt.value;
            } else {
                opt.style.display = 'none';
            }
        });

        serviceSelect.value = firstMatchValue;
        updatePreview();
    }

    function selectPriority(prio, el) {
        prioritySelect.value = prio;
        document.querySelectorAll('.prio-card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        updatePreview();
    }

    function updatePreview() {
        const srvOpt = serviceSelect.options[serviceSelect.selectedIndex];
        const prioOpt = prioritySelect.options[prioritySelect.selectedIndex];

        const basePrice = parseFloat(srvOpt?.getAttribute('data-price')) || 0;
        const duration = srvOpt?.getAttribute('data-duration') || '-';
        const srvName = srvOpt?.getAttribute('data-name') || 'Belum Memilih Layanan';
        const mult = parseFloat(prioOpt.getAttribute('data-multiplier')) || 1.0;

        document.getElementById('previewServiceName').textContent = srvName;
        document.getElementById('previewBasePrice').textContent = formatRupiah(basePrice);
        document.getElementById('previewPriorityLabel').textContent = prioOpt.value + ' (' + mult + 'x)';
        document.getElementById('previewDuration').textContent = duration;
        document.getElementById('previewTotalPrice').textContent = formatRupiah(basePrice * mult);
        document.getElementById('previewDeviceText').textContent = deviceTypeSelect.value + ' • ' + (brandModelInput.value || 'Model belum diisi');
    }

    deviceTypeSelect.addEventListener('change', filterServicesByDeviceAndCategory);
    categoryFilter.addEventListener('change', filterServicesByDeviceAndCategory);
    serviceSelect.addEventListener('change', updatePreview);
    brandModelInput.addEventListener('input', updatePreview);

    // Jalankan filter saat halaman pertama kali dibuka
    filterServicesByDeviceAndCategory();
</script>
@endsection
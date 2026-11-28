@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-extrabold mb-1">Kelola Katalog Layanan Servis</h3>
        <p class="text-muted small mb-0">Tambahkan layanan servis baru (seperti ganti thermal paste, upgrade SSD, dll), atur harga dasar, atau hapus layanan.</p>
    </div>

    <!-- Filter Cepat per Jenis Device -->
    <div class="btn-group shadow-sm rounded-3 overflow-hidden">
        @foreach(['ALL' => 'Semua Device', 'Laptop' => 'Laptop', 'Smartphone' => 'Smartphone', 'PC Desktop' => 'PC Desktop', 'Tablet' => 'Tablet'] as $key => $label)
            <a href="{{ route('admin.services', ['device_type' => $key]) }}"
               class="btn btn-sm {{ $deviceFilter === $key ? 'btn-dark fw-bold' : 'btn-light border' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger rounded-4 small py-2 mb-4">{{ $errors->first() }}</div>
@endif

<div class="row g-4">
    <!-- Kolom Kiri: Form Tambah Layanan Baru -->
    <div class="col-lg-4">
        <div class="bento-card sticky-top" style="top: 90px;">
            <div class="bento-header bg-light">
                <h6 class="fw-bold mb-0"><i class="bi bi-plus-square-fill text-primary me-2"></i>Tambah Layanan Baru</h6>
            </div>
            <div class="bento-body">
                <form action="{{ route('admin.services.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label-custom">Jenis Perangkat (Device)</label>
                        <select name="device_type" class="form-select fw-bold" required>
                            <option value="Laptop">💻 Laptop</option>
                            <option value="Smartphone">📱 Smartphone</option>
                            <option value="PC Desktop">🖥️ PC Desktop</option>
                            <option value="Tablet">📟 Tablet</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Kategori Kerusakan</label>
                        <select name="damage_category" class="form-select" required>
                            <option value="Hardware - Screen">Hardware - Screen</option>
                            <option value="Hardware - Battery/Power">Hardware - Battery/Power</option>
                            <option value="Software/OS">Software/OS</option>
                            <option value="Networking">Networking</option>
                            <option value="Physical Damage">Physical Damage</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Nama Layanan Service</label>
                        <input type="text" name="service_name" class="form-control" required placeholder="Contoh: Ganti Thermal Paste Grizzly Kryonaut">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Harga Dasar (Rp)</label>
                        <input type="number" name="base_price" class="form-control font-mono" required placeholder="Contoh: 175000" min="0">
                        <small class="text-muted" style="font-size: 0.72rem;">Harga normal (Low). Sistem otomatis menghitung tarif Medium (1.5x), High (1.7x), dan Urgent (2x).</small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label-custom">Estimasi Durasi Normal</label>
                        <input type="text" name="estimated_duration" class="form-control" required placeholder="Contoh: 1 Hari / 2-3 Hari">
                    </div>
                    <button type="submit" class="btn btn-gradient w-100 py-2">
                        <i class="bi bi-save2 me-1"></i> Tambahkan ke Katalog
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Tabel Katalog Layanan -->
    <div class="col-lg-8">
        <div class="bento-card">
            <div class="bento-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-tags-fill text-primary me-2"></i>Daftar Katalog Layanan ({{ $services->count() }} Layanan)</h6>
            </div>
            <div class="table-responsive">
                @include('partials.export-buttons', ['routePrefix' => 'export.services'])
                <div class="mt-3"></div>
                <table class="table table-hover align-middle mb-0 datatable">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="ps-4">Device & Kategori</th>
                            <th>Nama Layanan Service</th>
                            <th>Harga Dasar</th>
                            <th>Durasi</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($services as $srv)
                        <tr>
                            <td class="ps-4">
                                <span class="badge bg-dark mb-1">{{ $srv->device_type }}</span><br>
                                <span class="badge bg-light text-secondary border">{{ $srv->damage_category }}</span>
                            </td>
                            <td class="fw-bold text-dark">{{ $srv->service_name }}</td>
                            <td class="font-mono fw-bold text-primary">Rp {{ number_format($srv->base_price, 0, ',', '.') }}</td>
                            <td><span class="text-muted">{{ $srv->estimated_duration }}</span></td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-3"
                                            data-bs-toggle="modal" data-bs-target="#editSrvModal{{ $srv->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('admin.services.destroy', $srv->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus layanan {{ $srv->service_name }} dari katalog?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit Layanan -->
                        <div class="modal fade" id="editSrvModal{{ $srv->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0">
                                    <div class="modal-header border-bottom">
                                        <h6 class="modal-title fw-bold">Edit Katalog Layanan</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('admin.services.update', $srv->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="row g-2 mb-3">
                                                <div class="col-6">
                                                    <label class="form-label-custom">Jenis Device</label>
                                                    <select name="device_type" class="form-select" required>
                                                        @foreach(['Laptop', 'Smartphone', 'PC Desktop', 'Tablet'] as $dev)
                                                            <option value="{{ $dev }}" {{ $srv->device_type === $dev ? 'selected' : '' }}>{{ $dev }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label-custom">Kategori Kerusakan</label>
                                                    <select name="damage_category" class="form-select" required>
                                                        @foreach(['Hardware - Screen', 'Hardware - Battery/Power', 'Software/OS', 'Networking', 'Physical Damage'] as $cat)
                                                            <option value="{{ $cat }}" {{ $srv->damage_category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label-custom">Nama Layanan</label>
                                                <input type="text" name="service_name" value="{{ $srv->service_name }}" class="form-control" required>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-7">
                                                    <label class="form-label-custom">Harga Dasar (Rp)</label>
                                                    <input type="number" name="base_price" value="{{ $srv->base_price }}" class="form-control font-mono" required>
                                                </div>
                                                <div class="col-5">
                                                    <label class="form-label-custom">Estimasi Durasi</label>
                                                    <input type="text" name="estimated_duration" value="{{ $srv->estimated_duration }}" class="form-control" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top">
                                            <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary rounded-3 fw-bold">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Belum ada layanan pada kategori perangkat ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-extrabold mb-1">Manajemen Karyawan & Teknisi</h3>
        <p class="text-muted small mb-0">Tambahkan teknisi baru yang bergabung, perbarui informasi kontak, atau kelola akun pekerja.</p>
    </div>
    <span class="badge bg-primary px-3 py-2 rounded-pill">{{ $technicians->count() }} Teknisi Terdaftar</span>
</div>

@if($errors->any())
    <div class="alert alert-danger rounded-4 small py-2 mb-4">{{ $errors->first() }}</div>
@endif

<div class="row g-4">
    <!-- Kolom Kiri: Form Tambah Karyawan Teknisi Baru -->
    <div class="col-lg-4">
        <div class="bento-card">
            <div class="bento-header bg-light">
                <h6 class="fw-bold mb-0"><i class="bi bi-person-plus-fill text-primary me-2"></i>Tambah Teknisi Baru</h6>
            </div>
            <div class="bento-body">
                <form action="{{ route('admin.technicians.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label-custom">Nama Lengkap Teknisi</label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Hendra Wijaya">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Bidang Spesialisasi</label>
                        <input type="text" name="specialist" class="form-control" required placeholder="Contoh: Spesialis Motherboard & GPU">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Email Login Kerja</label>
                        <input type="email" name="email" class="form-control" required placeholder="hendra@service.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Nomor WhatsApp Aktif</label>
                        <input type="text" name="phone" class="form-control" required placeholder="0812xxxxxxxx">
                    </div>
                    <div class="mb-4">
                        <label class="form-label-custom">Password Akun Default</label>
                        <input type="text" name="password" class="form-control font-mono" value="password" required>
                        <small class="text-muted" style="font-size: 0.72rem;">Minimal 6 karakter untuk login ke Workspace Teknisi.</small>
                    </div>
                    <button type="submit" class="btn btn-gradient w-100 py-2">
                        <i class="bi bi-plus-circle me-1"></i> Daftarkan Teknisi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Tabel Daftar Teknisi -->
    <div class="col-lg-8">
        <div class="bento-card">
            <div class="bento-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-people-fill text-primary me-2"></i>Daftar Teknisi Aktif</h6>
            </div>
            <div class="table-responsive">
                @include('partials.export-buttons', ['routePrefix' => 'export.technicians'])
                <div class="mt-3"></div>
                <table class="table table-hover align-middle mb-0 datatable">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="ps-4">Nama & Spesialisasi</th>
                            <th>Kontak & Email Login</th>
                            <th>Performa Kerja</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($technicians as $tech)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark fs-6">{{ $tech->name }}</div>
                                <small class="text-muted">ID Pekerja: #TECH-{{ $tech->id }}</small>
                            </td>
                            <td>
                                <div class="font-mono text-primary">{{ $tech->email }}</div>
                                <small class="text-muted"><i class="bi bi-whatsapp text-success me-1"></i>{{ $tech->phone }}</small>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 me-1">{{ $tech->active_count }} Sedang Dikerjakan</span>
                                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">{{ $tech->completed_count }} Selesai</span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-3"
                                            data-bs-toggle="modal" data-bs-target="#editTechModal{{ $tech->id }}">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.technicians.destroy', $tech->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus teknisi {{ $tech->name }}? Tiket yang terkait akan menjadi Unassigned.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit Teknisi -->
                        <div class="modal fade" id="editTechModal{{ $tech->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0">
                                    <div class="modal-header border-bottom">
                                        <h6 class="modal-title fw-bold">Edit Data Teknisi</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('admin.technicians.update', $tech->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label-custom">Nama & Spesialisasi</label>
                                                <input type="text" name="name" value="{{ $tech->name }}" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label-custom">Email Login</label>
                                                <input type="email" name="email" value="{{ $tech->email }}" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label-custom">Nomor WhatsApp</label>
                                                <input type="text" name="phone" value="{{ $tech->phone }}" class="form-control" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label-custom">Password Baru (Kosongkan jika tidak diubah)</label>
                                                <input type="password" name="password" class="form-control" placeholder="••••••••">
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
                            <td colspan="4" class="text-center py-5 text-muted">Belum ada teknisi terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
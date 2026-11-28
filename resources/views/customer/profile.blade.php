@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="bento-card">
            <div class="bento-header">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-gear text-primary fs-4"></i>
                    <h5 class="fw-bold mb-0">Edit Profil Pelanggan</h5>
                </div>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">Customer</span>
            </div>
            <div class="bento-body">
                @if($errors->any())
                    <div class="alert alert-danger rounded-4 border-0 mb-4">
                        <ul class="mb-0 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('customer.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label-custom">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label-custom">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                    </div>

                    <hr class="my-4">
                    <p class="small text-muted mb-3">
                        <i class="bi bi-shield-lock me-1"></i> Kosongkan kolom password jika tidak ingin mengganti password.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label-custom">Password Baru (Opsional)</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('customer.tickets') }}" class="btn btn-light border rounded-3 px-4">Kembali</a>
                        <button type="submit" class="btn btn-primary rounded-3 px-4 fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

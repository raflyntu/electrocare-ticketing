@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="bento-card p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="brand-badge mx-auto mb-2" style="width: 50px; height: 50px; font-size: 1.5rem;">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <h4 class="fw-extrabold mb-1">Masuk ke ElectroCare</h4>
                <p class="text-muted small mb-0">Setiap pelanggan dan teknisi memiliki ruang kerja terpisah</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small py-2 rounded-3">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" id="loginForm">
                @csrf
                <div class="mb-3">
                    <label class="form-label-custom">Alamat Email</label>
                    <input type="email" name="email" id="emailInput" class="form-control" required placeholder="nama@email.com">
                </div>
                <div class="mb-4">
                    <label class="form-label-custom">Password</label>
                    <input type="password" name="password" id="passwordInput" class="form-control" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn-gradient w-100 py-2 mb-3">Masuk Sekarang</button>
            </form>

            <div class="text-center small mb-4">
                Pelanggan baru? <a href="{{ route('register') }}" class="fw-bold text-primary text-decoration-none">Daftar Akun Customer</a>
            </div>

            <!-- Panel Quick Testing untuk Kemudahan Demo -->
            <div class="p-3 rounded-4 bg-light border">
                <div class="small fw-bold text-muted text-uppercase mb-2" style="font-size: 0.7rem;">
                    <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Klik untuk Login Cepat (Mode Testing):
                </div>
                <div class="d-grid gap-2">
                    <button type="button" onclick="quickLogin('rizky@gmail.com')" class="btn btn-sm btn-outline-primary text-start">
                        <i class="bi bi-person me-1"></i> <strong>Customer 1:</strong> Rizky Pratama (Punya 2 Tiket)
                    </button>
                    <button type="button" onclick="quickLogin('siti@gmail.com')" class="btn btn-sm btn-outline-primary text-start">
                        <i class="bi bi-person me-1"></i> <strong>Customer 2:</strong> Siti Nabila (Punya 1 Tiket)
                    </button>
                    <button type="button" onclick="quickLogin('budi@service.com')" class="btn btn-sm btn-outline-dark text-start">
                        <i class="bi bi-tools me-1"></i> <strong>Teknisi 1:</strong> Budi Santoso (Hardware)
                    </button>
                    <button type="button" onclick="quickLogin('admin@service.com')" class="btn btn-sm btn-outline-success text-start">
                        <i class="bi bi-shield-check me-1"></i> <strong>Admin Toko:</strong> Admin ElectroCare
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function quickLogin(email) {
        document.getElementById('emailInput').value = email;
        document.getElementById('passwordInput').value = 'password';
        document.getElementById('loginForm').submit();
    }
</script>
@endsection
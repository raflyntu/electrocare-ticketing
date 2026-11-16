@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-3">
    <div class="col-md-5">
        <div class="bento-card p-4 p-md-5">
            <h4 class="fw-extrabold mb-1">Registrasi Pelanggan Baru</h4>
            <p class="text-muted small mb-4">Buat akun untuk memesan layanan servis dan memantau perangkat Anda.</p>

            @if($errors->any())
                <div class="alert alert-danger small py-2 rounded-3">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label-custom">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" required placeholder="Contoh: Dimas Anggara">
                </div>
                <div class="mb-3">
                    <label class="form-label-custom">Alamat Email</label>
                    <input type="email" name="email" class="form-control" required placeholder="dimas@email.com">
                </div>
                <div class="mb-3">
                    <label class="form-label-custom">Nomor WhatsApp</label>
                    <input type="text" name="phone" class="form-control" required placeholder="0812xxxxxxxx">
                </div>
                <div class="row mb-4">
                    <div class="col">
                        <label class="form-label-custom">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col">
                        <label class="form-label-custom">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-gradient w-100 py-2 mb-3">Daftar & Mulai Booking</button>
                <div class="text-center small">
                    Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none">Masuk di sini</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
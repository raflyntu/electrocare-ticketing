<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroCare — Smart Service Ticketing</title>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --bg-body: #F4F7FE;
            --surface: #FFFFFF;
            --primary: #4F46E5;
            --border-color: #E2E8F0;
            --text-main: #1E293B;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
        }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .navbar-custom {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(12px);
            padding: 0.85rem 0;
        }
        .brand-badge {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #4F46E5, #06B6D4);
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }
        .nav-pill-link {
            color: #94A3B8;
            font-weight: 600;
            font-size: 0.88rem;
            padding: 0.5rem 1.1rem;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            transition: all 0.2s;
        }
        .nav-pill-link:hover { color: #FFF; background: rgba(255,255,255,0.08); }
        .nav-pill-link.active {
            color: #FFF;
            background: linear-gradient(135deg, #4F46E5, #6366F1);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.35);
        }
        .bento-card {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: 18px;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04);
        }
        .bento-header {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .bento-body { padding: 1.5rem; }
        .form-label-custom {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            margin-bottom: 0.4rem;
        }
        .form-control, .form-select {
            border-radius: 12px;
            border: 1.5px solid #CBD5E1;
            padding: 0.65rem 1rem;
            font-size: 0.92rem;
            background-color: #F8FAFC;
        }
        .form-control:focus, .form-select:focus {
            background-color: #FFF;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.12);
        }
        .prio-badge {
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            font-size: 0.76rem;
            font-weight: 700;
            display: inline-block;
        }
        .prio-Low { background: #F1F5F9; color: #475569; }
        .prio-Medium { background: #E0F2FE; color: #0284C7; }
        .prio-High { background: #FFEDD5; color: #C2410C; }
        .prio-Urgent { background: #FEE2E2; color: #DC2626; }
        .btn-gradient {
            background: linear-gradient(135deg, #4F46E5, #6366F1);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0.7rem 1.4rem;
            font-weight: 700;
        }
        .btn-gradient:hover { color: white; opacity: 0.95; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-white fw-bold m-0" href="#">
                <span class="brand-badge"><i class="bi bi-cpu-fill"></i></span>
                <div>
                    <div class="lh-1" style="font-size: 1.05rem;">ElectroCare</div>
                    <small class="text-white-50 fw-normal" style="font-size: 0.7rem;">Service Management Portal</small>
                </div>
            </a>

            @auth
                <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
                    @if(auth()->user()->role === 'customer')
                        <a class="nav-pill-link {{ request()->routeIs('customer.tickets') ? 'active' : '' }}" href="{{ route('customer.tickets') }}">
                            <i class="bi bi-ticket-detailed"></i> Tiket Saya
                        </a>
                        <a class="nav-pill-link {{ request()->routeIs('customer.create') ? 'active' : '' }}" href="{{ route('customer.create') }}">
                            <i class="bi bi-plus-circle"></i> Booking Servis Baru
                        </a>
                        <a class="nav-pill-link {{ request()->routeIs('customer.track') ? 'active' : '' }}" href="{{ route('customer.track') }}">
                            <i class="bi bi-compass"></i> Lacak Progres
                        </a>
                    @elseif(auth()->user()->role === 'technician')
                        <a class="nav-pill-link {{ request()->routeIs('technician.*') ? 'active' : '' }}" href="{{ route('technician.index') }}">
                            <i class="bi bi-list-task"></i> Antrean Tiket Teknisi
                        </a>
                    @elseif(auth()->user()->role === 'admin')
                        <a class="nav-pill-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-graph-up-arrow"></i> Monitor Performa
                        </a>
                        <a class="nav-pill-link {{ request()->routeIs('admin.triage') ? 'active' : '' }}" href="{{ route('admin.triage') }}">
                            <i class="bi bi-person-check"></i> Triage Tiket
                        </a>
                        <a class="nav-pill-link {{ request()->routeIs('admin.technicians*') ? 'active' : '' }}" href="{{ route('admin.technicians') }}">
                            <i class="bi bi-people-fill"></i> Kelola Teknisi
                        </a>
                        <a class="nav-pill-link {{ request()->routeIs('admin.services*') ? 'active' : '' }}" href="{{ route('admin.services') }}">
                            <i class="bi bi-tags-fill"></i> Katalog Layanan
                        </a>
                    @endif

                    <div class="vr bg-secondary mx-2 opacity-50"></div>
                    @if(auth()->user()->role === 'customer')
                        <a class="nav-pill-link {{ request()->routeIs('customer.profile*') ? 'active' : '' }}" href="{{ route('customer.profile') }}">
                            <i class="bi bi-person-gear"></i> Profil Saya
                        </a>
                    @endif
                    <span class="text-white-50 small me-2">
                        <i class="bi bi-person-circle text-info me-1"></i>{{ auth()->user()->name }}
                        <span class="badge bg-secondary ms-1 text-uppercase" style="font-size: 0.65rem;">{{ auth()->user()->role }}</span>
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light rounded-3 px-3">Logout</button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>

    <div class="container pb-5">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-center gap-3 p-3 mb-4" style="background: #DCFCE7; color: #166534;">
                <i class="bi bi-check-circle-fill fs-4"></i>
                <div class="fw-semibold flex-grow-1">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <style>
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border-radius: 10px;
            border: 1.5px solid #CBD5E1;
            background-color: #F8FAFC;
            padding: 0.35rem 0.75rem;
            font-size: 0.85rem;
        }
        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            background-color: #FFF;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
            outline: none;
        }
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            font-size: 0.85rem;
            color: #64748B;
            padding: 0.75rem 1.25rem;
        }
        .dataTables_wrapper .dataTables_paginate {
            padding: 0.5rem 1.25rem;
        }
        .dataTables_wrapper .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        .dataTables_wrapper .page-link {
            border-radius: 8px;
            margin: 0 2px;
            color: #475569;
            font-size: 0.85rem;
        }
    </style>
    <script>
        $(document).ready(function () {
            $('.datatable').each(function () {
                if (!$.fn.DataTable.isDataTable(this)) {
                    $(this).DataTable({
                        pageLength: 10,
                        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Semua']],
                        order: [],
                        language: {
                            search: 'Cari:',
                            lengthMenu: 'Tampilkan _MENU_ data',
                            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                            infoEmpty: 'Tidak ada data',
                            zeroRecords: 'Data tidak ditemukan',
                            paginate: { previous: '‹', next: '›' }
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>
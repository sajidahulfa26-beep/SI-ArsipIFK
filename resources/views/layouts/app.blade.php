<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Arsip IFK')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: #f0f4f8; }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 220px;
            height: 100vh;
            background: #0f172a;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            text-decoration: none;
        }

        .sidebar-brand .brand-icon {
            width: 36px; height: 36px;
            background: #1a56db;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: white;
            font-size: 18px;
            flex-shrink: 0;
        }

        .sidebar-brand .brand-text {
            color: white;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.3;
        }

        .sidebar-brand .brand-sub {
            color: rgba(255,255,255,.4);
            font-size: 10px;
            font-weight: 400;
        }

        .sidebar-nav {
            flex: 1;
            padding: 12px 10px;
        }

        .nav-item-wrap { margin-bottom: 2px; }

        .nav-link-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            color: rgba(255,255,255,.6);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all .15s;
        }

        .nav-link-item:hover {
            background: rgba(255,255,255,.07);
            color: rgba(255,255,255,.9);
        }

        .nav-link-item.active {
            background: #1a56db;
            color: white;
            font-weight: 600;
        }

        .nav-link-item.logout {
            color: #f87171;
        }

        .nav-link-item.logout:hover {
            background: rgba(248,113,113,.1);
            color: #fca5a5;
        }

        .nav-link-item i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        .user-info { display: flex; align-items: center; gap: 10px; }

        .user-avatar {
            width: 34px; height: 34px;
            background: #1a56db;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .user-name {
            font-size: 13px;
            font-weight: 600;
            color: white;
            line-height: 1.3;
        }

        .user-role {
            font-size: 10px;
            color: rgba(255,255,255,.4);
        }

        /* MAIN */
        .main-wrapper {
            margin-left: 220px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            border-bottom: 1px solid #e5e7eb;
            padding: 0 24px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #374151;
            font-weight: 500;
            cursor: pointer;
        }

        /* CONTENT */
        .content-area { padding: 24px; flex: 1; }

        /* FLASH */
        .flash-wrap {
            position: fixed;
            top: 16px; right: 16px;
            z-index: 9999;
            width: 320px;
        }

        /* SCROLLBAR */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 4px; }
    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<nav class="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-archive-fill"></i></div>
        <div>
            <div class="brand-text">Sistem Informasi Arsip</div>
            <div class="brand-sub">Dinkes Kab. Malang</div>
        </div>
    </a>

    <div class="sidebar-nav">
        <div class="nav-item-wrap">
            <a href="{{ route('dashboard') }}"
               class="nav-link-item @yield('menu_dashboard')">
                <i class="bi bi-house-fill"></i> Dashboard
            </a>
        </div>
        <div class="nav-item-wrap">
            <a href="{{ route('arsip.index') }}"
               class="nav-link-item @yield('menu_arsip')">
                <i class="bi bi-folder2-open"></i> Arsip
            </a>
        </div>
        <div class="nav-item-wrap">
            <a href="{{ route('kategori.index') }}"
               class="nav-link-item @yield('menu_kategori')">
                <i class="bi bi-tags-fill"></i> Kategori
            </a>
        </div>
        @if(Auth::user()->isAdmin())
        <div class="nav-item-wrap">
            <a href="{{ route('backup.index') }}"
                class="nav-link-item @yield('menu_backup')">
                 <i class="bi bi-archive-fill"></i> Backup
             </a>
        </div>
        @endif
        <div class="nav-item-wrap" style="margin-top: 12px;">
            <form method="POST" action="{{ route('logout') }}" id="formLogout">
                @csrf
                {{-- Tombol Logout --}}
            <button type="button"
                    class="btn btn-sm btn-outline-light w-100"
                    data-bs-toggle="modal"
                    data-bs-target="#modalLogout">
                <i class="bi bi-box-arrow-left me-1"></i>Logout
            </button>

    {{-- Form logout (tersembunyi) --}}
            <form method="POST" action="{{ route('logout') }}" id="formLogout">
                @csrf
            </form>
        </div>
    </div>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <div>
                <div class="user-name">{{ Auth::user()->name }}</div>
                <div class="user-role">
                    {{ Auth::user()->role === 'admin' ? 'Administrator' : 'Staf IFK' }}
                </div>
            </div>
        </div>
    </div>
</nav>

{{-- MAIN --}}
<div class="main-wrapper">
    {{-- TOPBAR --}}
    <div class="topbar">
        <div class="topbar-title">@yield('page_title', 'Dashboard')</div>
        <div class="topbar-right">
            <div class="topbar-user">
                <i class="bi bi-person-circle" style="font-size:20px;"></i>
                {{ Auth::user()->name }}
                <span class="badge bg-primary" style="font-size:10px;">
                    {{ ucfirst(Auth::user()->role) }}
                </span>
            </div>
        </div>
    </div>

    {{-- FLASH MESSAGES --}}
    <div class="flash-wrap">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible d-flex align-items-center shadow-sm" role="alert" id="flash-msg">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible d-flex align-items-center shadow-sm" role="alert" id="flash-msg">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif
    </div>

    {{-- CONTENT --}}
    <div class="content-area">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto dismiss flash
    setTimeout(() => {
        const flash = document.getElementById('flash-msg');
        if (flash) {
            const alert = bootstrap.Alert.getOrCreateInstance(flash);
            alert.close();
        }
    }, 4000);
</script>
@stack('scripts')

{{-- Modal Konfirmasi Logout --}}
<div class="modal fade" id="modalLogout" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>

            {{-- Body --}}
            <div class="modal-body text-center px-4 pb-2">
                <div class="mb-3">
                    <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex
                                align-items-center justify-content-center"
                         style="width:70px; height:70px">
                        <i class="bi bi-box-arrow-left text-danger"
                           style="font-size:2rem"></i>
                    </div>
                </div>
                <h5 class="fw-bold text-dark mb-2">Konfirmasi Logout</h5>
                <p class="text-muted mb-0">
                    Apakah Anda yakin ingin keluar dari sistem?<br>
                    <small>Sesi Anda akan diakhiri.</small>
                </p>
            </div>

            {{-- Footer --}}
            <div class="modal-footer border-0 justify-content-center gap-2 pt-2 pb-4">
                <button type="button"
                        class="btn btn-outline-secondary px-4"
                        data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Batal
                </button>
                <button type="button"
                        class="btn btn-danger px-4"
                        onclick="document.getElementById('formLogout').submit()">
                    <i class="bi bi-box-arrow-left me-1"></i>Ya, Logout
                </button>
            </div>

        </div>
    </div>
</div>
</body>
</html>
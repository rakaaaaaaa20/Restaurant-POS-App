<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shoto Restaurant POS System</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">

</head>

<body>

<!-- SIDEBAR -->
<div id="sidebar">

    <div class="sidebar-header">
        @auth
            <div class="sidebar-role-badge {{ auth()->user()->role }}">
                {{ auth()->user()->role === 'admin' ? '👑 Admin' : '🧾 Kasir' }}
            </div>
        @endauth
        <div style="padding:12px 20px;font-weight:600;border-bottom:1px solid #eee;">
            Menu
        </div>
    </div>

    <div class="menu">

        {{-- ===== MENU SEMUA ROLE ===== --}}
        <a href="/dashboard">🏠 Dashboard</a>
        <a href="/products">📦 Produk</a>

        @auth

        {{-- ===== MENU ADMIN ONLY ===== --}}
        @if(auth()->user()->role === 'admin')
    <div class="menu-section">Produk</div>
    <a href="/products">📦 Lihat Produk</a>
    <a href="/admin/products">⚙️ Kelola Produk</a>
    <a href="/products/add">➕ Tambah Produk</a>
    <div class="menu-section">Karyawan</div>
    <a href="/employees">👥 Data Karyawan</a>
    <a href="/login-history">🕐 Riwayat Login</a>
    <div class="menu-section">Pengaturan</div>
    <a href="/payment-methods">💳 Metode Pembayaran</a>
    <div class="menu-section">Laporan</div>
    <a href="/reports">📋 Riwayat Transaksi</a>
    <a href="/salesreport">📊 Laporan Penjualan</a>
@endif

        {{-- ===== MENU KASIR ONLY ===== --}}
        @if(auth()->user()->role === 'kasir')

            <div class="menu-section">Transaksi</div>
            <a href="/transactions">🧾 Transaksi Baru</a>
            <a href="/reports">📋 Riwayat Transaksi</a>
            <a href="/salesreport">📊 Laporan Penjualan</a>

        @endif

        @endauth

        <div class="menu-section"></div>
        <a href="/logout" class="menu-logout">🚪 Logout</a>

    </div>

</div>


<!-- MAIN -->
<div id="main">

    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="nav-left">
            <button onclick="toggleSidebar()"
                style="font-size:22px;border:none;background:none;cursor:pointer;color:white;">
                ☰
            </button>
            <img src="{{ asset('storage/logo/logo.png') }}" class="logo-img">
            <span class="logo">Shoto Restaurant Cafe</span>
        </div>

        <div class="nav-right">

            <a href="/dashboard">Dashboard</a>

            @auth
            <div class="user-dropdown">

                <button class="user-btn" onclick="toggleDropdown()">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="user-info">
                        <span class="user-name">{{ auth()->user()->name }}</span>
                        <span class="user-role">
                            {{ auth()->user()->role === 'admin' ? 'Admin' : 'Kasir' }}
                        </span>
                    </div>
                    <span class="dropdown-arrow">▾</span>
                </button>

                <div class="dropdown-menu" id="dropdownMenu">

                    <div class="dropdown-header">
                        <div class="dropdown-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="dropdown-name">{{ auth()->user()->name }}</div>
                            <div class="dropdown-username">{{ auth()->user()->username }}</div>
                            <div class="dropdown-role-badge {{ auth()->user()->role }}">
                                {{ auth()->user()->role === 'admin' ? '👑 Admin' : '🧾 Kasir' }}
                            </div>
                        </div>
                    </div>

                    <div class="dropdown-divider"></div>

                    <a href="/logout" class="dropdown-item logout">
                        🚪 Logout
                    </a>

                </div>

            </div>
            @endauth

            @guest
            <a href="/login" style="color:white;">Login</a>
            @endguest

        </div>

    </nav>

    {{-- Alert error akses --}}
    @if(session('error'))
    <div class="alert-error">
        ⚠️ {{ session('error') }}
    </div>
    @endif

    {{-- Alert success --}}
    @if(session('success'))
    <div class="alert-success">
        ✅ {{ session('success') }}
    </div>
    @endif

    <!-- CONTENT -->
    <div class="page-content">
        @yield('content')
    </div>

</div>


<script>

function toggleSidebar(){
    const sidebar = document.getElementById("sidebar")
    const main    = document.getElementById("main")
    sidebar.classList.toggle("active")
    main.classList.toggle("shift")
}

function toggleDropdown(){
    const menu = document.getElementById("dropdownMenu")
    menu.classList.toggle("show")
}

document.addEventListener("click", function(e){
    const dropdown = document.querySelector(".user-dropdown")
    if(dropdown && !dropdown.contains(e.target)){
        const menu = document.getElementById("dropdownMenu")
        if(menu) menu.classList.remove("show")
    }
})

// Auto hide alert setelah 3 detik
setTimeout(function(){
    const alerts = document.querySelectorAll('.alert-error, .alert-success')
    alerts.forEach(function(a){ a.style.display = 'none' })
}, 3000)

</script>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard GoGreen')</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

        :root {
            --dark: #052e16;
            --green: #166534;
            --lime: #22c55e;
            --light: #dcfce7;
            --bg: #f5f8f5;
            --text: #1f2937;
            --muted: #718096;
            --sidebar-width: 260px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 13px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input {
            font-family: inherit;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-width);
            padding: 27px 18px;
            color: white;
            background: linear-gradient(180deg, #052e16, #14532d);
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform .3s ease;
        }

        .sidebar-brand {
            padding: 0 12px 30px;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .sidebar-brand span {
            color: #86efac;
        }

        .sidebar-caption {
            margin: 8px 12px 13px;
            color: #a7f3d0;
            font-size: 10px;
            letter-spacing: 1.5px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .sidebar-nav {
            display: grid;
            gap: 7px;
            list-style: none;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 12px;
            color: #d1fae5;
            font-size: 12px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            color: white;
            background: rgba(134,239,172,.17);
        }

        .sidebar-link.active {
            box-shadow: inset 3px 0 #86efac;
        }

        .nav-icon {
            width: 23px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 15px 8px;
            margin-bottom: 10px;
            border-top: 1px solid rgba(255,255,255,.15);
        }

        .avatar {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 14px;
            color: var(--dark);
            background: #bbf7d0;
            font-weight: 800;
            font-size: 17px;
        }

        .profile-info {
            min-width: 0;
        }

        .profile-info strong,
        .profile-info span {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .profile-info strong {
            font-size: 11px;
        }

        .profile-info span {
            margin-top: 3px;
            color: #bbf7d0;
            font-size: 10px;
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 12px;
            color: #fee2e2;
            background: rgba(255,255,255,.04);
            cursor: pointer;
            font-size: 12px;
            text-align: left;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,.12);
        }

        .main-area {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
        }

        .topbar {
            min-height: 82px;
            padding: 16px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            background: white;
            border-bottom: 1px solid #e7eee8;
        }

        .topbar h1 {
            color: var(--dark);
            font-size: 21px;
        }

        .topbar p {
            margin-top: 3px;
            color: var(--muted);
            font-size: 11px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .welcome-chip {
            padding: 10px 14px;
            border-radius: 30px;
            background: var(--light);
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
        }

        .mobile-menu {
            display: none;
            border: 0;
            border-radius: 10px;
            padding: 8px 12px;
            color: var(--green);
            background: var(--light);
            font-size: 22px;
            cursor: pointer;
        }

        .dashboard-content {
            max-width: 1500px;
            margin: 0 auto;
            padding: 32px 35px;
        }

        .flash {
            padding: 13px 16px;
            margin-bottom: 22px;
            border-radius: 12px;
            background: var(--light);
            color: var(--green);
            font-size: 12px;
        }

        .flash.error {
            background: #fee2e2;
            color: #b91c1c;
        }

        .page-title {
            margin-bottom: 24px;
        }

        .page-title h2 {
            color: var(--dark);
            font-size: 24px;
        }

        .page-title p {
            margin-top: 6px;
            color: var(--muted);
            line-height: 1.8;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            padding: 22px;
            background: white;
            border: 1px solid #e7eee8;
            border-radius: 19px;
            transition: .25s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(20,83,45,.07);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: var(--light);
            font-size: 21px;
        }

        .stat-card h3 {
            margin-top: 20px;
            color: var(--dark);
            font-size: 27px;
        }

        .stat-card p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(250px, .8fr);
            gap: 22px;
        }

        .panel {
            padding: 25px;
            background: white;
            border: 1px solid #e7eee8;
            border-radius: 20px;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 23px;
        }

        .panel-heading h3 {
            color: var(--dark);
            font-size: 15px;
        }

        .panel-heading p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
        }

        .activity {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 15px 0;
            border-bottom: 1px solid #edf2ed;
        }

        .activity:last-child {
            border-bottom: 0;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: var(--light);
            font-size: 19px;
        }

        .activity h4 {
            color: var(--dark);
            font-size: 12px;
        }

        .activity p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        .green-banner {
            position: relative;
            overflow: hidden;
            padding: 27px;
            margin-bottom: 22px;
            border-radius: 20px;
            color: white;
            background: linear-gradient(115deg, #14532d, #22a447);
        }

        .green-banner h2 {
            max-width: 500px;
            font-size: 24px;
            line-height: 1.4;
        }

        .green-banner p {
            max-width: 500px;
            margin-top: 10px;
            color: #dcfce7;
            font-size: 12px;
            line-height: 1.9;
        }

        .green-banner .leaf {
            position: absolute;
            right: 25px;
            bottom: -18px;
            opacity: .18;
            font-size: 130px;
        }

        .quick-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 0;
            border-bottom: 1px solid #edf2ed;
            color: var(--green);
            font-weight: 600;
            font-size: 12px;
        }

        .quick-link:last-child {
            border-bottom: 0;
        }

        .form-panel {
            max-width: 750px;
        }

        .field {
            margin-bottom: 20px;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-weight: 600;
            font-size: 12px;
        }

        .field input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dbe5dc;
            border-radius: 11px;
            outline: none;
            font-size: 12px;
        }

        .field input:focus {
            border-color: var(--lime);
            box-shadow: 0 0 0 3px rgba(34,197,94,.12);
        }

        .save-btn {
            padding: 12px 20px;
            border: 0;
            border-radius: 11px;
            color: white;
            background: var(--green);
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
        }

        .save-btn:hover {
            background: #15803d;
        }

        .site-footer {
            padding: 25px 35px;
            color: var(--muted);
            font-size: 10px;
        }

        .sidebar-overlay {
            display: none;
        }

        @media(max-width: 1150px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 760px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 90;
                background: rgba(0,0,0,.45);
            }

            .main-area {
                margin-left: 0;
            }

            .topbar {
                padding: 14px 18px;
            }

            .mobile-menu {
                display: block;
            }

            .topbar h1 {
                font-size: 17px;
            }

            .welcome-chip {
                display: none;
            }

            .dashboard-content {
                padding: 24px 17px;
            }

            .stats-grid {
                gap: 12px;
            }

            .stat-card {
                padding: 17px;
            }

            .stat-card h3 {
                font-size: 23px;
            }

            .panel {
                padding: 19px;
            }

            .site-footer {
                padding: 20px 17px;
            }
        }

        @media(max-width: 400px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
        /* ===== Produk / Tabel / Tombol ===== */
.toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.search-form {
    display: flex;
    gap: 8px;
    flex: 1;
    max-width: 380px;
}

.search-form input {
    flex: 1;
    min-width: 0;
    padding: 11px 14px;
    border: 1px solid #dbe5dc;
    border-radius: 11px;
    outline: none;
    font-size: 12px;
}

.search-form input:focus {
    border-color: var(--lime);
    box-shadow: 0 0 0 3px rgba(34,197,94,.12);
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 11px 17px;
    border: 0;
    border-radius: 11px;
    color: white;
    background: var(--green);
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
    transition: .2s;
}

.btn:hover { background: #15803d; }
.btn-light { color: var(--green); background: var(--light); }
.btn-light:hover { background: #bbf7d0; }
.btn-danger { color: #b91c1c; background: #fee2e2; }
.btn-danger:hover { background: #fecaca; }
.btn-sm { padding: 7px 12px; font-size: 11px; }

.table-wrap { overflow-x: auto; }

.table {
    width: 100%;
    border-collapse: collapse;
    min-width: 700px;
}

.table th {
    padding: 12px 14px;
    text-align: left;
    color: var(--muted);
    font-size: 10px;
    letter-spacing: 1px;
    text-transform: uppercase;
    border-bottom: 1px solid #e7eee8;
}

.table td {
    padding: 14px;
    border-bottom: 1px solid #edf2ed;
    vertical-align: middle;
    font-size: 12px;
}

.table tr:last-child td { border-bottom: 0; }

.product-cell {
    display: flex;
    align-items: center;
    gap: 12px;
}

.product-thumb {
    width: 46px;
    height: 46px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    overflow: hidden;
    border-radius: 12px;
    background: var(--light);
    font-size: 20px;
}

.product-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-cell strong { color: var(--dark); display: block; }
.product-cell small { color: var(--muted); font-size: 10px; }

.badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    background: var(--light);
    color: var(--green);
    font-size: 10px;
    font-weight: 600;
}

.badge.low { background: #fee2e2; color: #b91c1c; }

.actions { display: flex; gap: 6px; }
.actions form { display: inline; }

.empty-state {
    padding: 40px 10px;
    text-align: center;
    color: var(--muted);
}

.empty-state .emoji { font-size: 40px; display: block; margin-bottom: 10px; }

.pagination-simple {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-top: 20px;
    color: var(--muted);
    font-size: 11px;
}

.pagination-simple .btn.disabled { opacity: .4; pointer-events: none; }

.field textarea,
.field select {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #dbe5dc;
    border-radius: 11px;
    outline: none;
    font-family: inherit;
    font-size: 12px;
    resize: vertical;
}

.field textarea:focus,
.field select:focus {
    border-color: var(--lime);
    box-shadow: 0 0 0 3px rgba(34,197,94,.12);
}

.field .hint { margin-top: 6px; color: var(--muted); font-size: 10px; }
.field .error-text { margin-top: 6px; color: #b91c1c; font-size: 11px; }

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.form-actions { display: flex; gap: 10px; margin-top: 8px; }

.image-preview {
    width: 110px;
    height: 110px;
    margin-bottom: 10px;
    object-fit: cover;
    border-radius: 14px;
    border: 1px solid #dbe5dc;
}

@media(max-width: 760px) {
    .form-row { grid-template-columns: 1fr; }
    .search-form { max-width: 100%; }
}
    </style>
</head>

<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            🌿 Go<span>Green</span>
        </a>

        <div class="sidebar-caption">Menu Utama</div>

        <ul class="sidebar-nav">
            <li>
                <a href="{{ route('dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">▦</span>
                    Dashboard
                </a>
            </li>
<li>
    <a href="{{ route('dashboard.products.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.products.*') ? 'active' : '' }}">
        <span class="nav-icon">🛒</span>
        Produk
    </a>
</li>
            <li>
                <a href="{{ route('dashboard.profile') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.profile') ? 'active' : '' }}">
                    <span class="nav-icon">♙</span>
                    Profil Saya
                </a>
            </li>
<li>
    <a href="{{ route('dashboard.users.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.users.*') ? 'active' : '' }}">
        <span class="nav-icon">👥</span>
        Pengguna
    </a>
</li>
            <li>
                <a href="{{ route('home') }}" class="sidebar-link">
                    <span class="nav-icon">⌂</span>
                    Kembali ke Website
                </a>
            </li>
        </ul>

        <div class="sidebar-bottom">
            <div class="sidebar-profile">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->email }}</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="get">
                @csrf

                <button type="submit" class="logout-btn">
                    <span class="nav-icon">↪</span>
                    Keluar dari Akun
                </button>
            </form>
        </div>
    </aside>

    <div class="main-area">

        <header class="topbar">
            <div style="display:flex;align-items:center;gap:13px;">
                <button
                    class="mobile-menu"
                    type="button"
                    id="mobileMenu"
                    aria-label="Buka sidebar"
                    aria-expanded="false">
                    ☰
                </button>

                <div>
                    <h1>@yield('heading', 'Dashboard')</h1>
                    <p>Kelola aktivitas hijau Anda bersama GoGreen.</p>
                </div>
            </div>

            <div class="topbar-right">
                <span class="welcome-chip">
                    🌱 Go Green, Live Better
                </span>
            </div>
        </header>

        <main class="dashboard-content">

            @if (session('success'))
                <div class="flash">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="flash error">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')

        </main>

        <footer class="site-footer">
            🌿 GoGreen &copy; {{ date('Y') }}.
            Small Actions, Big Impact.
        </footer>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const mobileMenu = document.getElementById('mobileMenu');

        function setSidebar(open) {
            sidebar.classList.toggle('open', open);
            overlay.classList.toggle('show', open);
            mobileMenu.setAttribute('aria-expanded', String(open));
            mobileMenu.textContent = open ? '✕' : '☰';
        }

        mobileMenu.addEventListener('click', function () {
            setSidebar(!sidebar.classList.contains('open'));
        });

        overlay.addEventListener('click', function () {
            setSidebar(false);
        });

        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                setSidebar(false);
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 760) {
                setSidebar(false);
            }
        });
    </script>

</body>
</html>

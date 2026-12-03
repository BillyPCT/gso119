<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'GoGreen')</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

        :root {
            --green-dark: #14532d;
            --green: #166534;
            --green-main: #22c55e;
            --green-light: #dcfce7;
            --text: #1f2937;
            --muted: #64748b;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 95px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            background: #f7fcf7;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR TEMPLATE */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
            background: rgba(255,255,255,.96);
            border-bottom: 1px solid #e5f0e7;
            backdrop-filter: blur(14px);
        }

        .nav-container {
            max-width: 1200px;
            min-height: 76px;
            margin: auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .brand {
            color: var(--green-dark);
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.8px;
            white-space: nowrap;
        }

        .brand span {
            color: var(--green-main);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }

        .nav-links a {
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            transition: .25s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--green);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* JAM DAN HARI (API) */

        .nav-clock {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            line-height: 1.25;
            padding-right: 6px;
        }

        .nav-clock strong {
            color: var(--green-dark);
            font-size: 15px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .nav-clock span {
            color: var(--muted);
            font-size: 10px;
            font-weight: 500;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            border: none;
            border-radius: 12px;
            padding: 12px 22px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .25s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            color: white;
            background: linear-gradient(135deg, var(--green), var(--green-main));
            box-shadow: 0 7px 18px rgba(22,101,52,.15);
        }

        .btn-outline {
            color: var(--green);
            background: white;
            border: 1px solid #bbf7d0;
        }

        .menu-toggle {
            display: none;
            background: var(--green-light);
            border: none;
            border-radius: 10px;
            padding: 9px 12px;
            color: var(--green-dark);
            font-size: 23px;
            cursor: pointer;
        }

        /* LOGOUT & USER DI NAVBAR */

        .nav-links li {
            list-style: none;
        }

        .nav-logout-form {
            display: inline;
            margin: 0;
        }

        .nav-logout {
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            transition: .25s;
        }

        .nav-logout:hover {
            color: #b91c1c;
        }

        .nav-user {
            display: inline-flex;
            align-items: center;
            padding: 9px 14px;
            border-radius: 12px;
            background: var(--green-light);
            color: var(--green-dark);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* GENERAL */

        .container {
            width: min(1120px, 90%);
            margin: auto;
        }

        .section {
            padding: 90px 0;
        }

        .section-heading {
            max-width: 650px;
            margin: 0 auto 45px;
            text-align: center;
        }

        .eyebrow {
            display: inline-block;
            padding: 7px 13px;
            margin-bottom: 16px;
            border-radius: 30px;
            background: var(--green-light);
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            color: var(--green-dark);
            font-size: clamp(28px, 4vw, 40px);
            line-height: 1.25;
            margin-bottom: 14px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
        }

        /* LANDING PAGE */

        .hero {
            position: relative;
            overflow: hidden;
            min-height: 610px;
            display: flex;
            align-items: center;
            color: white;
            background:
                linear-gradient(90deg, rgba(5,46,22,.94), rgba(20,83,45,.76), rgba(20,83,45,.22)),
                url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=2000&q=85')
                center/cover;
        }

        .hero-content {
            max-width: 700px;
            padding: 95px 0;
        }

        .hero-label {
            display: inline-block;
            padding: 9px 15px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 30px;
            background: rgba(255,255,255,.10);
            font-size: 12px;
            margin-bottom: 24px;
        }

        .hero h1 {
            font-size: clamp(38px, 6vw, 67px);
            line-height: 1.13;
            letter-spacing: -2px;
            margin-bottom: 24px;
        }

        .hero h1 span {
            color: #86efac;
        }

        .hero p {
            max-width: 570px;
            color: #e2fbe8;
            font-size: 15px;
            line-height: 1.9;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            gap: 13px;
            flex-wrap: wrap;
        }

        .hero .btn-primary {
            background: #22c55e;
            color: #052e16;
        }

        .hero .btn-outline {
            color: white;
            background: rgba(255,255,255,.1);
            border-color: rgba(255,255,255,.45);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 55px;
            max-width: 580px;
        }

        .stat {
            border-left: 2px solid #86efac;
            padding-left: 15px;
        }

        .stat strong {
            display: block;
            font-size: 23px;
            color: #bbf7d0;
        }

        .stat span {
            font-size: 11px;
            color: #e2fbe8;
        }

        /* PRODUCT CARDS */

        .products {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .product-card {
            overflow: hidden;
            background: white;
            border: 1px solid #e5eee6;
            border-radius: 22px;
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 18px 45px rgba(20,83,45,.10);
        }

        .product-image {
            height: 200px;
            display: grid;
            place-items: center;
            font-size: 70px;
            background: linear-gradient(135deg, #dcfce7, #f0fdf4);
        }

        .product-body {
            padding: 25px;
        }

        .product-body h3 {
            color: var(--green-dark);
            font-size: 19px;
            margin-bottom: 10px;
        }

        .product-body p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .text-link {
            color: var(--green);
            font-weight: 700;
            font-size: 13px;
        }

        /* CTA */

        .cta {
            padding: 65px 30px;
            text-align: center;
            border-radius: 28px;
            color: white;
            background: linear-gradient(135deg, #14532d, #15803d);
        }

        .cta h2 {
            font-size: clamp(27px, 4vw, 38px);
            margin-bottom: 15px;
        }

        .cta p {
            max-width: 600px;
            margin: 0 auto 25px;
            color: #dcfce7;
            font-size: 14px;
        }

        /* LOGIN AND REGISTER */

        .auth-page {
            min-height: calc(100vh - 76px);
            padding: 55px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                linear-gradient(rgba(5,46,22,.80), rgba(5,46,22,.80)),
                url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1600&q=80')
                center/cover fixed;
        }

        .auth-card {
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            overflow: hidden;
            background: white;
            border-radius: 26px;
            box-shadow: 0 30px 80px rgba(0,0,0,.25);
            animation: fadeIn .6s ease;
        }

        .auth-info {
            padding: 45px 38px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(145deg, #14532d, #166534, #15803d);
        }

        .auth-info .brand {
            color: white;
            margin-bottom: 50px;
        }

        .auth-info .brand span {
            color: #86efac;
        }

        .auth-info h1 {
            font-size: 37px;
            line-height: 1.25;
            margin-bottom: 18px;
        }

        .auth-info h1 span {
            color: #86efac;
        }

        .auth-info p {
            color: #dcfce7;
            font-size: 13px;
            line-height: 1.9;
        }

        .auth-features {
            display: grid;
            gap: 15px;
            margin-top: 30px;
        }

        .auth-feature {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 12px;
        }

        .feature-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: rgba(255,255,255,.14);
            font-size: 19px;
        }

        .auth-form {
            padding: 42px 45px;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .auth-icon {
            width: 57px;
            height: 57px;
            display: grid;
            place-items: center;
            margin: 0 auto 13px;
            border-radius: 18px;
            background: var(--green-light);
            font-size: 27px;
        }

        .auth-header h2 {
            color: var(--green-dark);
            font-size: 26px;
        }

        .auth-header p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 12px;
        }

        .form-message {
            display: none;
            padding: 12px 14px;
            border-radius: 10px;
            background: var(--green-light);
            color: var(--green);
            font-size: 12px;
            margin-bottom: 17px;
        }

        .form-message.show {
            display: block;
        }

        .form-message.error {
            background: #fee2e2;
            color: #b91c1c;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap input {
            width: 100%;
            padding: 13px 62px 13px 14px;
            border: 1px solid #d1d5db;
            border-radius: 11px;
            outline: none;
            background: #fff;
            font: inherit;
            font-size: 12px;
            transition: .25s;
        }

        .input-wrap input:focus {
            border-color: var(--green-main);
            box-shadow: 0 0 0 4px rgba(34,197,94,.12);
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--green);
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 11px;
            color: var(--muted);
            margin: 5px 0 22px;
        }

        .form-options label {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-options input,
        .terms input {
            accent-color: var(--green);
        }

        .form-options a,
        .auth-switch a,
        .terms a {
            color: var(--green);
            font-weight: 700;
        }

        .auth-submit {
            width: 100%;
        }

        .terms {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin: 18px 0;
            font-size: 10px;
            line-height: 1.8;
            color: var(--muted);
        }

        .terms input {
            margin-top: 5px;
        }

        .auth-switch {
            text-align: center;
            margin-top: 23px;
            font-size: 11px;
            color: var(--muted);
        }

        .auth-bottom {
            margin-top: 20px;
            text-align: center;
            color: #94a3b8;
            font-size: 10px;
        }

        /* FOOTER */

        .site-footer {
            padding: 30px 20px;
            text-align: center;
            color: #dcfce7;
            background: #052e16;
            font-size: 12px;
        }

        /* ANIMATION */

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .nav-container {
                min-height: 70px;
                flex-wrap: wrap;
            }

            .menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                order: 3;
                flex-basis: 100%;
                align-items: stretch;
                flex-direction: column;
                gap: 0;
                padding-bottom: 12px;
            }

            .nav-links.open {
                display: flex;
            }

            .nav-links a {
                display: block;
                padding: 12px 5px;
            }

            .nav-logout-form {
                display: block;
            }

            .nav-logout {
                display: block;
                width: 100%;
                text-align: left;
                padding: 12px 5px;
            }

            .nav-actions {
                margin-left: auto;
            }

            .nav-actions .btn {
                padding: 10px 13px;
                font-size: 11px;
            }

            .products {
                grid-template-columns: repeat(2, 1fr);
            }

            .auth-card {
                max-width: 540px;
                grid-template-columns: 1fr;
            }

            .auth-info {
                padding: 30px;
            }

            .auth-info .brand {
                margin-bottom: 22px;
            }

            .auth-info h1 {
                font-size: 30px;
            }

            .auth-features {
                grid-template-columns: repeat(3, 1fr);
                gap: 8px;
            }

            .auth-feature {
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
            }
        }

        @media (max-width: 520px) {
            .nav-container {
                padding: 0 15px;
                gap: 10px;
            }

            .brand {
                font-size: 21px;
            }

            .nav-actions {
                gap: 6px;
            }

            .nav-actions .btn {
                padding: 9px 10px;
            }

            .nav-user {
                padding: 8px 10px;
                font-size: 11px;
            }

            .nav-clock strong {
                font-size: 12px;
            }

            .nav-clock span {
                display: none;
            }

            .hero {
                min-height: 570px;
            }

            .hero-content {
                padding: 65px 0;
            }

            .hero h1 {
                letter-spacing: -1px;
            }

            .stats {
                gap: 10px;
            }

            .stat strong {
                font-size: 19px;
            }

            .stat span {
                font-size: 9px;
            }

            .section {
                padding: 65px 0;
            }

            .products {
                grid-template-columns: 1fr;
            }

            .auth-page {
                padding: 25px 12px;
            }

            .auth-info {
                padding: 25px;
            }

            .auth-info h1 {
                font-size: 27px;
            }

            .auth-features {
                grid-template-columns: 1fr;
            }

            .auth-feature {
                flex-direction: row;
                align-items: center;
            }

            .auth-form {
                padding: 28px 22px;
            }

            .auth-header h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR TEMPLATE: DIPAKAI SEMUA HALAMAN -->

    <nav class="navbar">
        <div class="nav-container">

            <a href="{{ route('home') }}" class="brand">
                🌿 Go<span>Green</span>
            </a>

            <button
                type="button"
                class="menu-toggle"
                id="menuToggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="navLinks">
                ☰
            </button>

            <ul class="nav-links" id="navLinks">
                <li>
                    <a href="{{ route('home') }}"
                       class="{{ request()->routeIs('home') ? 'active' : '' }}">
                        Home
                    </a>
                </li>

               <li>
    <a href="{{ route('products.index') }}"
       class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
        Produk
    </a>
</li>

                @guest
                    <li>
                        <a href="{{ route('buyer.login') }}"
                           class="{{ request()->routeIs('buyer.login') ? 'active' : '' }}">
                            Masuk
                        </a>
                    </li>
                @endguest

                @auth
                    @if (auth()->user()->role === 'buyer')
                        <li>
                            <a href="{{ route('orders.index') }}"
                               class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">
                                Riwayat Transaksi
                            </a>
                        </li>
                    @endif

                    <li>
                        <form method="get" action="{{ route('logout') }}" class="nav-logout-form">
                            @csrf
                            <button type="submit" class="nav-logout">Logout</button>
                        </form>
                    </li>
                @endauth
            </ul>

            <div class="nav-actions">

                <!-- JAM DAN HARI DARI API -->
                <div class="nav-clock" id="navClock" title="Waktu WIB">
                    <strong id="clockTime">--:--:--</strong>
                    <span id="clockDate">Memuat...</span>
                </div>

                @guest
                    <a href="{{ route('buyer.register') }}" class="btn btn-primary">
                        Daftar →
                    </a>
                @endguest

                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">
                            Dashboard →
                        </a>
                    @else
                        <span class="nav-user" title="{{ auth()->user()->email }}">
                            👤 {{ \Illuminate\Support\Str::limit(auth()->user()->name, 14) }}
                        </span>
                    @endif
                @endauth
            </div>

        </div>
    </nav>

    <!-- KONTEN SETIAP HALAMAN -->

    <main>
        @yield('content')
    </main>

    @yield('footer')

    <script>
        // Menu responsif untuk perangkat mobile
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', function () {
            const isOpen = navLinks.classList.toggle('open');

            menuToggle.setAttribute('aria-expanded', isOpen);
            menuToggle.textContent = isOpen ? '✕' : '☰';
        });

        // Tutup menu setelah salah satu link dipilih
        navLinks.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                navLinks.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.textContent = '☰';
            });
        });

        // Tampilkan atau sembunyikan password
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);

            if (!input) return;

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.textContent = show ? 'Sembunyikan' : 'Lihat';
        }

        // ================================
        // JAM DAN HARI DARI API (WIB)
        // Fallback ke jam perangkat jika API gagal
        // ================================
        const TIMEZONE = 'Asia/Jakarta';

        // Pilihan 1: API publik
        const TIME_API = 'https://worldtimeapi.org/api/timezone/' + TIMEZONE;

        // Pilihan 2 (lebih stabil): pakai route Laravel sendiri, lalu ganti baris di atas dengan:
        // const TIME_API = '{{ url("/api/waktu") }}';

        let timeOffset = 0; // selisih waktu server dengan perangkat (ms)

        async function syncTime() {
            try {
                const response = await fetch(TIME_API);
                if (!response.ok) throw new Error('Gagal mengambil waktu');

                const data = await response.json();
                timeOffset = data.unixtime * 1000 - Date.now();
            } catch (error) {
                console.warn('API waktu gagal, memakai jam perangkat.', error);
                timeOffset = 0;
            }
        }

        function renderClock() {
            const clockTime = document.getElementById('clockTime');
            const clockDate = document.getElementById('clockDate');

            if (!clockTime || !clockDate) return;

            const now = new Date(Date.now() + timeOffset);

            const time = now.toLocaleTimeString('id-ID', {
                timeZone: TIMEZONE,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            }).replace(/\./g, ':');

            const date = now.toLocaleDateString('id-ID', {
                timeZone: TIMEZONE,
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });

            clockTime.textContent = time + ' WIB';
            clockDate.textContent = date;
        }

        (async function initClock() {
            await syncTime();
            renderClock();
            setInterval(renderClock, 1000);        // update tiap detik
            setInterval(syncTime, 5 * 60 * 1000);  // sinkron ulang tiap 5 menit
        })();
    </script>

    @stack('scripts')

</body>
</html>
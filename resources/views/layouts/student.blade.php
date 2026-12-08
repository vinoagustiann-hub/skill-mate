
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | SkillMate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7f7;
            color: #263238;
        }

        .student-container {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            flex-shrink: 0;
            background: #ffffff;
            border-right: 1px solid #e5eaea;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 23px;
            font-weight: bold;
            color: #087f70;
            margin-bottom: 35px;
            padding-left: 10px;
        }

        .logo-icon {
            width: 38px;
            height: 38px;
            background: #e8f5f2;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-label {
            font-size: 11px;
            font-weight: bold;
            color: #9aa5a5;
            margin: 20px 10px 10px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            text-decoration: none;
            color: #657373;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar a i {
            width: 18px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #e8f5f2;
            color: #087f70;
        }

        .sidebar a.active {
            font-weight: 600;
        }

        .sidebar a.disabled-menu {
            opacity: .55;
            cursor: default;
        }

        .sidebar a.disabled-menu:hover {
            background: transparent;
            color: #657373;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
        }

        .logout-button {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            border: none;
            background: transparent;
            color: #d9534f;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 14px;
            text-align: left;
        }

        .logout-button:hover {
            background: #fff0ef;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            min-width: 0;
        }

        .header {
            min-height: 75px;
            background: #ffffff;
            border-bottom: 1px solid #e5eaea;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 30px;
        }

        .header h2 {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
        }

        .student-info {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: #657373;
        }

        .student-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e8f5f2;
            color: #087f70;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .student-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .content {
            padding: 30px;
        }

        .sidebar { background: #ffffff; border-right-color: #e3eceb; padding: 28px 18px; }
        .logo { color: #006f66; letter-spacing: -.03em; }
        .logo-icon, .student-avatar { background: #e5f2f0; color: #006f66; }
        .sidebar a { color: #647477; border-radius: 9px; }
        .sidebar a:hover, .sidebar a.active { background: #e5f2f0; color: #006f66; }
        .header { background: #fff; border-bottom-color: #e3eceb; padding: 16px 30px; }
        .header h2 { color: #172326; letter-spacing: -.03em; }
        .content { background: #f4f7f7; min-height: calc(100vh - 75px); }

        @media (max-width: 768px) {
            .sidebar {
                width: 220px;
                padding: 20px 12px;
            }

            .header {
                padding: 15px 18px;
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .logo {
                justify-content: center;
                padding: 0;
                font-size: 0;
            }

            .logo-icon {
                font-size: 18px;
            }

            .menu-label,
            .sidebar a span,
            .logout-button span {
                display: none;
            }

            .sidebar a,
            .logout-button {
                justify-content: center;
                padding: 14px 5px;
            }

            .sidebar a i,
            .logout-button i {
                font-size: 17px;
            }

            .student-info .student-name {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="student-container">

    <aside class="sidebar">

        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-graduation-cap"></i>
            </div>
            SkillMate
        </div>

        <div class="menu-label">Menu Utama</div>

        <div class="sidebar-menu">

            <a href="{{ route('student.dashboard') }}"
               class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>

        </div>

        <div class="menu-label">Eksplorasi</div>

        <div class="sidebar-menu">

            <a href="{{ route('student.explore-skills.index') }}"
            class="{{ request()->routeIs('student.explore-skills') ? 'active' : '' }}">
                <i class="fas fa-compass"></i>
                <span>Jelajahi Keahlian</span>
            </a>

            <a href="{{ route('student.study-partners.index') }}"
            class="{{ request()->routeIs('student.study-partners') ? 'active' : '' }}" title="Segera tersedia">
                <i class="fas fa-users"></i>
                <span>Cari Teman Belajar</span>
            </a>

        </div>

        <div class="menu-label">Aktivitas Belajar</div>

        <div class="sidebar-menu">

            <a href="{{ route('student.learning-requests.my-requests') }}"
            class="{{ request()->routeIs('student.learning-requests') ? 'active' : '' }}">
                <i class="fas fa-paper-plane"></i>
                <span>Permintaan Saya</span>
            </a>

        <a href="{{ route('student.learning-requests.incoming') }}"
        class="{{ request()->routeIs('student.learning-requests') ? 'active' : '' }}">
            <i class="fas fa-inbox"></i>
            <span>Permintaan Masuk</span>
        </a>

            <a href="{{ route('student.sessions.index') }}"
               class="{{ request()->routeIs('student.sessions') ? 'active' : '' }}">
                <i class="fas fa-calendar-days"></i>
                <span>Sesi Mentoring</span>
            </a>

            <a href="{{ route('student.learning-history.index') }}"
            class="{{ request()->routeIs('student.learning-history') ? 'active' : '' }}">
                <i class="fas fa-clock-rotate-left"></i>
                <span>Riwayat Belajar</span>
            </a>

        </div>

        <div class="menu-label">Pengembangan Diri</div>

        <div class="sidebar-menu">

            <a href="{{ route('student.my-skills.index') }}"
               class="{{ request()->routeIs('student.my-skills') ? 'active' : '' }}">
                <i class="fas fa-lightbulb"></i>
                <span>Keahlian Saya</span>
            </a>

            <a href="{{ route('student.reviews.index') }}"
            class="{{ request()->routeIs('student.reviews') ? 'active' : '' }}" title="Segera tersedia">
                <i class="fas fa-star"></i>
                <span>Ulasan Saya</span>
            </a>

        </div>

        <div class="menu-label">Akun</div>

        <div class="sidebar-menu">
            <a href="{{ route('student.profile.index') }}"
            class="{{ request()->routeIs('student.profile') }}" title="Segera tersedia">
                <i class="fas fa-user"></i>
                <span>Profil Saya</span>
            </a>
        </div>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    <i class="fas fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>

    </aside>

    <main class="main-content">

        <header class="header">
            <h2>@yield('page-heading', 'Dashboard')</h2>

            <div class="student-info">
                <div class="student-avatar">
                    @if (Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Foto Profil">
                    @else
                        <i class="fas fa-user"></i>
                    @endif
                </div>
                <span class="student-name">
                    {{ Auth::user()->name ?? 'Siswa' }}
                </span>
            </div>
        </header>
        <section class="content">
            @yield('content')
        </section>
    </main>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

@stack('scripts')

</body>
</html>

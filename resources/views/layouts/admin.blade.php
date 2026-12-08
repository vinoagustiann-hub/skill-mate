<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | SkillMate Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #ffffff;
            border-right: 1px solid #e5eaea;
            padding: 25px 18px;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
            color: #087f70;
            margin-bottom: 35px;
            padding-left: 10px;
        }

        .menu-label {
            font-size: 11px;
            color: #9aa5a5;
            margin: 22px 10px 10px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #657373;
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 7px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #e8f5f2;
            color: #087f70;
        }

        .main-content {
            flex: 1;
            min-width: 0;
        }

        .header {
            height: 75px;
            background: #ffffff;
            border-bottom: 1px solid #e5eaea;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .header h2 {
            font-size: 18px;
        }

        .admin-info {
            font-size: 14px;
            color: #657373;
        }

        .content {
            padding: 30px;
        }

        .sidebar { background: #fff; border-right-color: #e3eceb; padding: 28px 18px; }
        .logo { color: #006f66; letter-spacing: -.03em; }
        .sidebar a { color: #647477; border-radius: 9px; transition: background .2s, color .2s; }
        .sidebar a:hover, .sidebar a.active { background: #e5f2f0; color: #006f66; }
        .header { background: #fff; border-bottom-color: #e3eceb; }
        .header h2 { color: #172326; letter-spacing: -.03em; }
        .content { background: #f4f7f7; min-height: calc(100vh - 75px); }

        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .header {
                padding: 0 18px;
            }

            .content {
                padding: 20px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <div class="admin-container">

        <aside class="sidebar">
            <div class="logo">SkillMate</div>

            <div class="menu-label">Menu Utama</div>
            <a href="{{ route('admin.dashboard') }}"
            class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <div class="menu-label">Manajemen</div>
            <a href="{{ route('admin.users.index') }}"
            class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                Pengguna
            </a>
            <a href="{{ route('admin.roles.index') }}"
            class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                Role & Akses
            </a>
            <a href="{{ route('admin.categories.index') }}"
            class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                Kategori Skill
            </a>
            <a href="{{ route('admin.skills.index') }}"
            class="{{ request()->routeIs('admin.skills.*') ? 'active' : '' }}">Data Skill</a>

            <div class="menu-label">Aktivitas</div>
            <a href="{{ route('admin.learning-requests.index') }}"
            class="{{ request()->routeIs('admin.learning-requests.*') ? 'active' : '' }}">
                Permintaan Belajar
            </a>
            <a href="{{ route('admin.sessions.index') }}"
            class="{{ request()->routeIs('admin.sessions.*') ? 'active' : '' }}">
                Sesi Mentoring
            </a>
            <a href="{{ route('admin.reviews.index') }}"
            class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                Ulasan
            </a>

            <div class="menu-label">Lainnya</div>
            <a href="{{ route('admin.reports.index') }}"
            class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                Laporan
            </a>
        <a href="{{ route('admin.settings.index') }}"
        class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            Pengaturan
        </a>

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

                <div class="admin-info">
                    {{ Auth::user()->name ?? 'Administrator' }}
                </div>
            </header>

            <section class="content">
                @yield('content')
            </section>

        </main>

    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

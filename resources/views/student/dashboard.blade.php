
@extends('layouts.student')

@section('title', 'Dashboard Siswa')
@section('page-heading', 'Dashboard')

@section('content')
    <style>
        .notion-workspace {
            display: none !important;
        }

        .notion-workspace {
            max-width: 1180px;
            margin: 0 auto;
            color: #37352f;
        }

        .notion-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #9b9a97;
            font-size: 12px;
            margin-bottom: 30px;
        }

        .notion-breadcrumb strong {
            color: #787774;
            font-weight: 600;
        }

        .notion-title-row {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            margin-bottom: 10px;
        }

        .notion-page-icon {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            background: #f1f0ed;
            border-radius: 10px;
            font-size: 29px;
            flex-shrink: 0;
        }

        .notion-title {
            margin: 0;
            font-size: clamp(30px, 5vw, 44px);
            font-weight: 700;
            letter-spacing: -1.8px;
            line-height: 1.1;
        }

        .notion-description {
            max-width: 760px;
            color: #787774;
            font-size: 14px;
            line-height: 1.7;
            margin: 0 0 24px 72px;
        }

        .notion-callout {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            background: #f7f6f2;
            border-radius: 6px;
            padding: 17px 18px;
            margin-bottom: 30px;
            font-size: 13px;
        }

        .notion-callout-icon {
            font-size: 19px;
            line-height: 1;
        }

        .notion-callout strong {
            display: block;
            margin-bottom: 4px;
        }

        .notion-callout p {
            color: #787774;
            margin: 0;
            line-height: 1.6;
        }

        .notion-callout a,
        .notion-task a {
            color: #2383e2;
            text-decoration: none;
        }

        .notion-tabs {
            display: flex;
            align-items: center;
            gap: 22px;
            border-bottom: 1px solid #e9e9e7;
            margin-bottom: 18px;
        }

        .notion-tab {
            color: #9b9a97;
            font-size: 13px;
            padding: 0 0 11px;
        }

        .notion-tab.active {
            color: #37352f;
            font-weight: 600;
            border-bottom: 2px solid #37352f;
        }

        .notion-board {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            overflow-x: auto;
        }

        .notion-column {
            min-width: 250px;
            background: #f7f6f2;
            border-radius: 7px;
            padding: 12px;
        }

        .notion-column-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 2px 4px 12px;
            color: #787774;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .notion-column-header span:last-child {
            color: #9b9a97;
            font-weight: 500;
            letter-spacing: 0;
        }

        .notion-task-list {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .notion-task {
            display: block;
            background: #fff;
            border: 1px solid #e9e9e7;
            border-radius: 6px;
            padding: 14px;
            color: #37352f;
            box-shadow: 0 1px 1px rgba(0, 0, 0, .02);
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .notion-task:hover {
            color: #37352f;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .06);
        }

        .notion-task-title {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .notion-task-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            color: #9b9a97;
            font-size: 11px;
        }

        .notion-progress {
            display: block;
            height: 4px;
            background: #e9e9e7;
            border-radius: 99px;
            overflow: hidden;
            margin-top: 10px;
        }

        .notion-progress span {
            display: block;
            height: 100%;
            background: #4dab9a;
            border-radius: inherit;
        }

        .notion-pill {
            border-radius: 4px;
            padding: 3px 7px;
            font-weight: 600;
        }

        .notion-pill.high {
            color: #d44c47;
            background: #fbe4e4;
        }

        .notion-pill.medium {
            color: #cb912f;
            background: #fbebd2;
        }

        .notion-pill.low {
            color: #448361;
            background: #dbeddb;
        }

        .notion-empty {
            color: #9b9a97;
            font-size: 12px;
            padding: 14px 4px;
        }

        @media (max-width: 800px) {
            .notion-description {
                margin-left: 0;
            }

            .notion-board {
                grid-template-columns: repeat(3, 260px);
            }
        }
    </style>

    @php
        $notionTasks = [
            'not-started' => [
                [
                    'title' => 'Jelajahi Keahlian',
                    'meta' => 'Eksplorasi',
                    'progress' => 0,
                    'priority' => 'medium',
                    'url' => route('student.explore-skills.index')
                ],
                [
                    'title' => 'Keahlian Saya',
                    'meta' => 'Pengembangan diri',
                    'progress' => 0,
                    'priority' => 'low',
                    'url' => route('student.my-skills.index')
                ],
            ],
            'in-progress' => [
                [
                    'title' => 'Permintaan Belajar',
                    'meta' => 'Aktivitas belajar',
                    'progress' => 50,
                    'priority' => 'high',
                    'url' => route('student.learning-requests.my-requests')
                ],
            ],
            'done' => [
                [
                    'title' => 'Sesi Mentoring',
                    'meta' => 'Aktivitas belajar',
                    'progress' => 100,
                    'priority' => 'high',
                    'url' => route('student.sessions.index')
                ],
                [
                    'title' => 'Riwayat Belajar',
                    'meta' => 'Aktivitas belajar',
                    'progress' => 100,
                    'priority' => 'low',
                    'url' => route('student.learning-history.index')
                ],
            ],
        ];

        $notionColumns = [
            'not-started' => [
                'label' => 'Belum dimulai',
                'color' => '#9b9a97'
            ],
            'in-progress' => [
                'label' => 'Sedang berjalan',
                'color' => '#cb912f'
            ],
            'done' => [
                'label' => 'Selesai',
                'color' => '#448361'
            ],
        ];
    @endphp

    <div class="notion-workspace">
        <div class="notion-breadcrumb">
            <span>SkillMate</span>
            <span>›</span>
            <strong>Workspace</strong>
        </div>

        <div class="notion-title-row">
            <div class="notion-page-icon">📚</div>
            <h1 class="notion-title">SkillMate</h1>
        </div>

        <p class="notion-description">
            Halo, {{ Auth::user()->name }}. Kelola perjalanan belajar, temukan mentor,
            dan kembangkan keahlianmu dalam satu workspace.
        </p>

        <div class="notion-callout">
            <div class="notion-callout-icon">💡</div>
            <div>
                <strong>Mulai dari sini</strong>
                <p>
                    Jelajahi keahlian yang tersedia atau tambahkan keahlianmu sendiri
                    agar bisa berbagi dengan siswa lain.
                </p>
            </div>
        </div>

        <div class="notion-tabs">
            <div class="notion-tab active">By Status</div>
            <div class="notion-tab">Semua Aktivitas</div>
            <div class="notion-tab">Progress</div>
        </div>

        <div class="notion-board">
            @foreach ($notionColumns as $status => $column)
                <section class="notion-column">
                    <div class="notion-column-header">
                        <span>
                            <span style="color: {{ $column['color'] }};">●</span>
                            {{ $column['label'] }}
                        </span>
                        <span>{{ count($notionTasks[$status]) }}</span>
                    </div>

                    <div class="notion-task-list">
                        @foreach ($notionTasks[$status] as $task)
                            <a href="{{ $task['url'] }}" class="notion-task">
                                <span class="notion-task-title">
                                    {{ $task['title'] }}
                                </span>

                                <span class="notion-task-meta">
                                    <span>{{ $task['meta'] }}</span>
                                    <span class="notion-pill {{ $task['priority'] }}">
                                        {{ ucfirst($task['priority']) }}
                                    </span>
                                </span>

                                <span class="notion-progress">
                                    <span style="width: {{ $task['progress'] }}%;"></span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>

    <style>
        .welcome-card {
            background: linear-gradient(120deg, #087f70, #10a58e);
            color: white;
            border-radius: 13px;
            padding: 28px;
            margin-bottom: 25px;
        }

        .welcome-card h2 {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .welcome-card p {
            font-size: 14px;
            margin: 0;
            opacity: .9;
        }

        .dashboard-section-title {
            font-size: 18px;
            font-weight: 700;
            color: #263838;
            margin-bottom: 15px;
        }

        .dashboard-card {
            background: white;
            border: 1px solid #edf0f0;
            border-radius: 11px;
            padding: 22px;
            height: 100%;
            transition: .2s;
        }

        .dashboard-card:hover {
            border-color: #b8dcd5;
            box-shadow: 0 5px 18px rgba(0, 0, 0, .04);
            transform: translateY(-2px);
        }

        .dashboard-icon {
            width: 43px;
            height: 43px;
            background: #e8f5f2;
            color: #087f70;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 16px;
        }

        .dashboard-card h5 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #263838;
        }

        .dashboard-card p {
            font-size: 13px;
            color: #829090;
            line-height: 1.6;
            margin-bottom: 17px;
        }

        .dashboard-link {
            color: #087f70;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .dashboard-link:hover {
            color: #066b5e;
        }

        .dashboard-info {
            background: white;
            border: 1px solid #edf0f0;
            border-radius: 11px;
            padding: 20px;
            margin-top: 25px;
        }

        .dashboard-info p {
            color: #829090;
            font-size: 13px;
            margin: 0;
            line-height: 1.7;
        }

        .welcome-card {
            background: linear-gradient(135deg, #006f66 0%, #0b8d80 100%);
            border-radius: 16px;
            padding: 32px 34px;
            margin-bottom: 32px;
            box-shadow: 0 14px 28px rgba(0, 111, 102, .14);
        }

        .welcome-card h2 {
            font-size: clamp(24px, 2vw, 32px);
            letter-spacing: -.04em;
            margin-bottom: 10px;
        }

        .welcome-card p {
            font-size: 15px;
            line-height: 1.6;
        }

        .dashboard-section-title {
            font-size: 22px;
            letter-spacing: -.035em;
            margin-bottom: 18px;
        }

        .dashboard-card {
            border-color: #e2ebea;
            border-radius: 14px;
            padding: 26px;
            min-height: 225px;
            box-shadow: 0 5px 18px rgba(28, 73, 70, .035);
        }

        .dashboard-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #e5f2f0;
            color: #006f66;
            font-size: 21px;
            margin-bottom: 20px;
        }

        .dashboard-card h5 {
            font-size: 17px;
            letter-spacing: -.02em;
            margin-bottom: 9px;
        }

        .dashboard-card p {
            font-size: 14px;
            line-height: 1.65;
            margin-bottom: 18px;
        }

        .dashboard-link {
            color: #006f66;
            font-size: 14px;
            font-weight: 700;
        }

        .dashboard-info {
            border-color: #e2ebea;
            border-radius: 14px;
            padding: 24px;
            margin-top: 30px;
        }

        .dashboard-info h5 {
            font-size: 17px !important;
            letter-spacing: -.02em;
        }

        .dashboard-info p {
            font-size: 14px;
            line-height: 1.7;
        }
    </style>

    {{-- Welcome --}}
    <div class="welcome-card">
        <h2>
            Selamat datang, {{ Auth::user()->name }}!
        </h2>

        <p>
            Selamat datang di SkillMate. Kembangkan keahlianmu dan temukan teman belajar bersama.
        </p>
    </div>

    {{-- Menu Utama --}}
    <h4 class="dashboard-section-title">Aktivitas Belajar</h4>

    <div class="row g-3">
        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card">
                <div class="dashboard-icon">
                    <i class="fas fa-compass"></i>
                </div>

                <h5>Jelajahi Keahlian</h5>

                <p>
                    Temukan berbagai keahlian yang ditawarkan oleh siswa lain dan cari mentor yang sesuai.
                </p>

                <a href="{{ route('student.explore-skills.index') }}"
                   class="dashboard-link">
                    Jelajahi Keahlian &rarr;
                </a>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card">
                <div class="dashboard-icon">
                    <i class="fas fa-paper-plane"></i>
                </div>

                <h5>Permintaan Belajar</h5>

                <p>
                    Pantau permintaan belajar yang kamu kirim dan
                    lihat permintaan dari siswa lain yang ingin belajar bersamamu.
                </p>

                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('student.learning-requests.my-requests') }}"
                       class="dashboard-link">
                        Lihat Permintaan Saya &rarr;
                    </a>

                    <a href="{{ route('student.learning-requests.incoming') }}"
                       class="dashboard-link">
                        Lihat Permintaan Masuk &rarr;
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card">
                <div class="dashboard-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>

                <h5>Sesi Mentoring</h5>

                <p>
                    Kelola sesi mentoring yang kamu buat sebagai mentor.
                </p>

                <a href="{{ route('student.sessions.index') }}"
                   class="dashboard-link">
                    Lihat Sesi Mentoring &rarr;
                </a>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card">
                <div class="dashboard-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>

                <h5>Keahlian Saya</h5>

                <p>
                    Tambahkan dan kelola keahlian yang bisa kamu bagikan kepada siswa lain.
                </p>

                <a href="{{ route('student.my-skills.index') }}"
                   class="dashboard-link">
                    Kelola Keahlian &rarr;
                </a>
            </div>
        </div>
    </div>

    {{-- Informasi --}}
    <div class="dashboard-info">
        <h5 class="fw-bold mb-2" style="font-size:15px;">
            Tentang SkillMate
        </h5>

        <p>
            SkillMate merupakan platform belajar bersama yang memungkinkan siswa
            saling berbagi keahlian, menjadi mentor, dan mengembangkan kemampuan
            melalui kegiatan mentoring.
        </p>
    </div>
@endsection

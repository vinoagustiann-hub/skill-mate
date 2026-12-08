
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

    @php
        $totalStatusRequests = array_sum($requestStatuses);

        $maxSessions = max(
            $monthlySessions->pluck('total')->max() ?? 0,
            1
        );

        $pendingPercentage = $totalStatusRequests > 0
            ? ($requestStatuses['pending'] / $totalStatusRequests) * 100
            : 0;

        $acceptedPercentage = $totalStatusRequests > 0
            ? ($requestStatuses['accepted'] / $totalStatusRequests) * 100
            : 0;

        $rejectedPercentage = $totalStatusRequests > 0
            ? ($requestStatuses['rejected'] / $totalStatusRequests) * 100
            : 0;
    @endphp

    <!-- Sambutan -->
    <div style="margin-bottom: 25px;">
        <h2 style="font-size: 22px; margin-bottom: 8px;">
            Selamat Datang, {{ Auth::user()->name }}!
        </h2>

        <p style="color: #849191; font-size: 14px;">
            Berikut ringkasan aktivitas platform SkillMate.
        </p>
    </div>

    <!-- Statistik Utama -->
    <div style="
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    ">

        <div style="background: white; padding: 22px; border-radius: 10px; border: 1px solid #e5eaea;">
            <p style="font-size: 13px; color: #849191; margin-bottom: 12px;">
                Total Pengguna
            </p>
            <h2 style="font-size: 28px; color: #263238;">
                {{ $totalPengguna }}
            </h2>
            <p style="font-size: 12px; color: #087f70; margin-top: 8px;">
                Pengguna terdaftar
            </p>
        </div>

        <div style="background: white; padding: 22px; border-radius: 10px; border: 1px solid #e5eaea;">
            <p style="font-size: 13px; color: #849191; margin-bottom: 12px;">
                Total Skill
            </p>
            <h2 style="font-size: 28px; color: #263238;">
                {{ $totalSkill }}
            </h2>
            <p style="font-size: 12px; color: #087f70; margin-top: 8px;">
                Skill tersedia
            </p>
        </div>

        <div style="background: white; padding: 22px; border-radius: 10px; border: 1px solid #e5eaea;">
            <p style="font-size: 13px; color: #849191; margin-bottom: 12px;">
                Sesi Mentoring
            </p>
            <h2 style="font-size: 28px; color: #263238;">
                {{ $totalSesi }}
            </h2>
            <p style="font-size: 12px; color: #087f70; margin-top: 8px;">
                Total sesi dibuat
            </p>
        </div>

        <div style="background: white; padding: 22px; border-radius: 10px; border: 1px solid #e5eaea;">
            <p style="font-size: 13px; color: #849191; margin-bottom: 12px;">
                Permintaan Belajar
            </p>
            <h2 style="font-size: 28px; color: #263238;">
                {{ $totalPermintaan }}
            </h2>
            <p style="font-size: 12px; color: #087f70; margin-top: 8px;">
                Total permintaan
            </p>
        </div>

    </div>

    <!-- Aktivitas Mentoring dan Permintaan Belajar -->
    <div style="
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-top: 25px;
    ">

        <!-- Aktivitas Mentoring -->
        <div style="
            background: white;
            padding: 22px;
            border-radius: 10px;
            border: 1px solid #e5eaea;
        ">
            <h3 style="font-size: 16px; margin-bottom: 20px;">
                Aktivitas Mentoring
            </h3>

            @forelse ($recentSessions as $session)
                <div style="
                    padding: 13px 0;
                    border-bottom: 1px solid #edf0f0;
                ">
                    <p style="font-size: 14px; font-weight: bold;">
                        {{ $session->title }}
                    </p>

                    <p style="font-size: 12px; color: #849191; margin-top: 6px;">
                        {{ $session->userSkill?->user?->name ?? '-' }}
                        ·
                        {{ $session->starts_at
                            ? \Carbon\Carbon::parse($session->starts_at)->format('H.i') . ' WIB'
                            : '-' }}
                    </p>

                    <span style="font-size: 12px; color: #087f70;">
                        @switch($session->status)
                            @case('upcoming')
                                Sesi Mendatang
                                @break
                            @case('ongoing')
                                Sedang Berlangsung
                                @break
                            @case('completed')
                                Selesai
                                @break
                            @case('cancelled')
                                Dibatalkan
                                @break
                            @default
                                {{ ucfirst($session->status) }}
                        @endswitch
                    </span>
                </div>
            @empty
                <p style="font-size: 13px; color: #849191;">
                    Belum ada sesi mentoring.
                </p>
            @endforelse
        </div>

        <!-- Permintaan Belajar -->
        <div style="
            background: white;
            padding: 22px;
            border-radius: 10px;
            border: 1px solid #e5eaea;
        ">
            <h3 style="font-size: 16px; margin-bottom: 20px;">
                Permintaan Belajar
            </h3>

            @forelse ($recentRequests as $request)
                <div style="
                    padding: 13px 0;
                    border-bottom: 1px solid #edf0f0;
                ">
                    <p style="font-size: 14px; font-weight: bold;">
                        {{ $request->userSkill?->skill?->name ?? 'Skill tidak tersedia' }}
                    </p>

                    <p style="font-size: 12px; color: #849191; margin-top: 6px;">
                        {{ $request->requester?->name ?? '-' }}
                    </p>

                    <span style="
                        font-size: 12px;
                        color: {{ $request->status === 'accepted'
                            ? '#087f70'
                            : ($request->status === 'rejected' ? '#d98282' : '#d69a28') }};
                    ">
                        @switch($request->status)
                            @case('pending')
                                Menunggu
                                @break
                            @case('accepted')
                                Diterima
                                @break
                            @case('rejected')
                                Ditolak
                                @break
                            @case('cancelled')
                                Dibatalkan
                                @break
                            @default
                                {{ ucfirst($request->status) }}
                        @endswitch
                    </span>
                </div>
            @empty
                <p style="font-size: 13px; color: #849191;">
                    Belum ada permintaan belajar.
                </p>
            @endforelse
        </div>

    </div>

    <!-- Grafik dan Ringkasan -->
    <div style="
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-top: 25px;
    ">

        <!-- Grafik Aktivitas Mentoring -->
        <div style="
            background: white;
            padding: 22px;
            border-radius: 10px;
            border: 1px solid #e5eaea;
        ">
            <h3 style="font-size: 16px; margin-bottom: 8px;">
                Aktivitas Mentoring
            </h3>

            <p style="font-size: 12px; color: #849191; margin-bottom: 25px;">
                Ringkasan sesi mentoring selama 6 bulan terakhir
            </p>

            <div style="
                display: flex;
                align-items: end;
                justify-content: space-around;
                height: 170px;
                border-bottom: 1px solid #e5eaea;
            ">

                @foreach ($monthlySessions as $month)
                    @php
                        $barHeight = ($month['total'] / $maxSessions) * 140;
                    @endphp

                    <div style="
                        text-align: center;
                        height: 100%;
                        display: flex;
                        flex-direction: column;
                        justify-content: end;
                        align-items: center;
                    ">
                        <span style="
                            font-size: 11px;
                            color: #657373;
                            margin-bottom: 5px;
                        ">
                            {{ $month['total'] }}
                        </span>

                        <div style="
                            height: {{ $barHeight }}px;
                            width: 25px;
                            background: #087f70;
                            border-radius: 5px 5px 0 0;
                        "></div>

                        <span style="
                            font-size: 11px;
                            color: #849191;
                            margin: 8px 0;
                        ">
                            {{ $month['month'] }}
                        </span>
                    </div>
                @endforeach

            </div>
        </div>

        <!-- Ringkasan Permintaan Belajar -->
        <div style="
            background: white;
            padding: 22px;
            border-radius: 10px;
            border: 1px solid #e5eaea;
        ">
            <h3 style="font-size: 16px; margin-bottom: 8px;">
                Status Permintaan Belajar
            </h3>

            <p style="font-size: 12px; color: #849191; margin-bottom: 25px;">
                Ringkasan seluruh permintaan belajar
            </p>

            <!-- Menunggu -->
            <div style="margin-bottom: 22px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 9px;">
                    <span style="font-size: 13px; color: #657373;">Menunggu</span>
                    <strong style="font-size: 13px;">
                        {{ $requestStatuses['pending'] }}
                    </strong>
                </div>

                <div style="height: 9px; background: #edf0f0; border-radius: 10px;">
                    <div style="
                        width: {{ $pendingPercentage }}%;
                        height: 100%;
                        background: #e6b75c;
                        border-radius: 10px;
                    "></div>
                </div>
            </div>

            <!-- Diterima -->
            <div style="margin-bottom: 22px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 9px;">
                    <span style="font-size: 13px; color: #657373;">Diterima</span>
                    <strong style="font-size: 13px;">
                        {{ $requestStatuses['accepted'] }}
                    </strong>
                </div>

                <div style="height: 9px; background: #edf0f0; border-radius: 10px;">
                    <div style="
                        width: {{ $acceptedPercentage }}%;
                        height: 100%;
                        background: #087f70;
                        border-radius: 10px;
                    "></div>
                </div>
            </div>

            <!-- Ditolak -->
            <div style="margin-bottom: 22px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 9px;">
                    <span style="font-size: 13px; color: #657373;">Ditolak</span>
                    <strong style="font-size: 13px;">
                        {{ $requestStatuses['rejected'] }}
                    </strong>
                </div>

                <div style="height: 9px; background: #edf0f0; border-radius: 10px;">
                    <div style="
                        width: {{ $rejectedPercentage }}%;
                        height: 100%;
                        background: #d98282;
                        border-radius: 10px;
                    "></div>
                </div>
            </div>

        </div>

    </div>

    <!-- Log Aktivitas Terbaru -->
    <div style="
        background: white;
        padding: 22px;
        border-radius: 10px;
        border: 1px solid #e5eaea;
        margin-top: 25px;
    ">

        <div style="
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        ">
            <div>
                <h3 style="font-size: 16px; margin-bottom: 6px;">
                    Log Aktivitas Terbaru
                </h3>

                <p style="font-size: 12px; color: #849191;">
                    Ringkasan aktivitas terbaru pada platform SkillMate
                </p>
            </div>
        </div>

        @forelse ($recentActivities as $activity)
            <div style="
                display: flex;
                align-items: center;
                padding: 15px 0;
                border-bottom: 1px solid #edf0f0;
            ">
                <div style="
                    width: 38px;
                    height: 38px;
                    border-radius: 50%;
                    background: #e8f5f2;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #087f70;
                    margin-right: 14px;
                    flex-shrink: 0;
                ">
                    <span>
                        @if (str_contains($activity['title'], 'Sesi'))
                            +
                        @elseif (str_contains($activity['title'], 'Permintaan'))
                            !
                        @else
                            ✓
                        @endif
                    </span>
                </div>

                <div style="flex: 1;">
                    <p style="font-size: 13px; font-weight: bold;">
                        {{ $activity['title'] }}
                    </p>

                    <p style="font-size: 12px; color: #849191; margin-top: 5px;">
                        {{ $activity['description'] }}
                    </p>
                </div>

                <span style="font-size: 11px; color: #849191; white-space: nowrap;">
                    {{ \Carbon\Carbon::parse($activity['created_at'])->diffForHumans() }}
                </span>
            </div>
        @empty
            <p style="font-size: 13px; color: #849191;">
                Belum ada aktivitas terbaru.
            </p>
        @endforelse

    </div>

@endsection

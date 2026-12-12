<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Statistik Antrian</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=DM+Mono:wght@500&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

    <style>
        :root {
            --ink:      #0f1117;
            --ink-2:    #3a3d4a;
            --ink-3:    #767b8a;
            --surface:  #f7f7f5;
            --panel:    #ffffff;
            --line:     #e8e7e3;
            --line-2:   #f0efeb;
            --lime:     #c9f53b;
            --lime-dim: #e8fba0;
            --red:      #f03e3e;
            --amber:    #f59f00;
            --blue:     #228be6;

            --r-sm: 10px;
            --r-md: 14px;
            --r-lg: 20px;

            --font-body: 'DM Sans', sans-serif;
            --font-mono: 'DM Mono', monospace;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-body);
            background: var(--surface);
            color: var(--ink);
            display: flex;
            min-height: 100vh;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
        }

        /* ─── SIDEBAR ─── */
        .sidebar {
            width: 232px;
            flex-shrink: 0;
            background: var(--ink);
            display: flex;
            flex-direction: column;
            padding: 20px 12px;
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 6px 10px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            margin-bottom: 8px;
        }

        .brand-mark {
            width: 30px;
            height: 30px;
            background: var(--lime);
            border-radius: 8px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .brand-mark i {
            color: var(--ink);
        }

        .brand-name {
            font-size: 15px;
            font-weight: 600;
            color: #fff;
            letter-spacing: -0.2px;
        }

        .nav-group-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.25);
            padding: 16px 10px 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 10px;
            border-radius: var(--r-sm);
            color: rgba(255,255,255,0.45);
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.15s, color 0.15s;
            text-decoration: none;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.06);
            color: rgba(255,255,255,0.75);
        }

        .nav-item.active {
            background: var(--lime);
            color: var(--ink);
        }

        .nav-item i {
            flex-shrink: 0;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 12px 10px;
            border-top: 1px solid rgba(255,255,255,0.07);
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            background: var(--lime);
            border-radius: 50%;
            flex-shrink: 0;
            box-shadow: 0 0 0 2px rgba(201,245,59,0.25);
            animation: blink 2s ease infinite;
        }

        @keyframes blink {
            0%,100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .status-text {
            font-size: 12px;
            color: rgba(255,255,255,0.35);
        }

        /* ─── MAIN ─── */
        .main {
            flex: 1;
            padding: 32px 36px;
            min-width: 0;
        }

        /* ─── TOPBAR ─── */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 28px;
        }

        .topbar-left h1 {
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -0.4px;
            color: var(--ink);
            line-height: 1.25;
        }

        .topbar-left p {
            margin-top: 4px;
            color: var(--ink-3);
            font-size: 13px;
        }

        /* ─── FILTER ─── */
        .filter-form {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .date-input-wrap {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--r-sm);
            padding: 8px 12px;
            color: var(--ink-3);
        }

        .date-input {
            border: none;
            background: transparent;
            font-family: var(--font-body);
            font-size: 13px;
            font-weight: 500;
            color: var(--ink);
            outline: none;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--lime);
            color: var(--ink);
            border: none;
            padding: 10px 16px;
            border-radius: var(--r-sm);
            font-weight: 600;
            font-size: 13px;
            font-family: var(--font-body);
            cursor: pointer;
            transition: opacity 0.15s, transform 0.1s;
            white-space: nowrap;
        }

        .btn-primary:hover {
            opacity: 0.88;
            transform: translateY(-1px);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--panel);
            color: var(--ink-2);
            border: 1px solid var(--line);
            padding: 9px 13px;
            border-radius: var(--r-sm);
            font-size: 13px;
            font-weight: 500;
            font-family: var(--font-body);
            text-decoration: none;
            transition: border-color 0.15s, background 0.15s;
            white-space: nowrap;
        }

        .btn-ghost:hover {
            border-color: #d4d3cf;
            background: var(--line-2);
        }

        /* ─── CARDS ─── */
        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--r-lg);
            padding: 20px 20px 18px;
        }

        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .card-title {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--ink);
        }

        .chip {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 500;
            color: var(--ink-3);
            background: var(--line-2);
            border: 1px solid var(--line);
            padding: 3px 9px;
            border-radius: 20px;
            white-space: nowrap;
        }

        /* ─── SUMMARY STATS ─── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .stat-label {
            font-size: 13px;
            font-weight: 500;
            color: var(--ink-3);
        }

        .stat-icon {
            width: 32px;
            height: 32px;
            border-radius: var(--r-sm);
            background: var(--line-2);
            border: 1px solid var(--line);
            display: grid;
            place-items: center;
            color: var(--ink-2);
            flex-shrink: 0;
        }

        .stat-icon.accent {
            background: var(--lime-dim);
            border-color: rgba(201, 245, 59, 0.55);
            color: var(--ink);
        }

        .stat-icon.late {
            background: rgba(245, 159, 0, 0.1);
            border-color: rgba(245, 159, 0, 0.25);
            color: var(--amber);
        }

        .stat-value {
            font-family: var(--font-mono);
            font-size: 36px;
            font-weight: 500;
            line-height: 1;
            letter-spacing: -1px;
            color: var(--ink);
        }

        .stat-sub {
            margin-top: 8px;
            font-size: 12px;
            color: var(--ink-3);
        }

        /* ─── WAIT TIME CARD ─── */
        .wait-card {
            margin-bottom: 20px;
        }

        .wait-body {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .wait-metric {
            display: flex;
            align-items: baseline;
            gap: 10px;
        }

        .wait-value {
            font-family: var(--font-mono);
            font-size: 40px;
            font-weight: 500;
            line-height: 1;
            letter-spacing: -1px;
            color: var(--ink);
        }

        .wait-unit {
            font-size: 14px;
            font-weight: 600;
            color: var(--ink-3);
        }

        .wait-desc {
            font-size: 12.5px;
            color: var(--ink-3);
            margin-top: 6px;
        }

        /* ─── HOURLY CHART ─── */
        .chart-wrap {
            padding-top: 8px;
        }

        .chart-bars {
            display: grid;
            grid-template-columns: repeat(9, minmax(0, 1fr));
            gap: 12px;
            align-items: end;
            padding: 12px 6px 4px;
        }

        .bar-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .bar-count {
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 500;
            color: var(--ink-2);
        }

        .bar-count.zero {
            color: var(--ink-3);
        }

        .bar-track {
            width: 100%;
            max-width: 48px;
            height: 168px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--r-sm);
            padding: 5px;
            display: flex;
            align-items: flex-end;
        }

        .bar-fill {
            width: 100%;
            background: var(--lime);
            border-radius: 6px;
            transition: height 0.25s ease;
        }

        .bar-fill.empty {
            height: 3px;
            background: var(--line);
            border-radius: 99px;
        }

        .bar-label {
            font-family: var(--font-mono);
            font-size: 11.5px;
            color: var(--ink-3);
        }

        .chart-empty-note {
            margin-top: 14px;
            padding: 12px 14px;
            border-radius: var(--r-md);
            background: var(--surface);
            border: 1px dashed var(--line);
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--ink-3);
            font-size: 12.5px;
        }

        /* ─── EMPTY ─── */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 6px;
            padding: 20px 16px;
            color: var(--ink-3);
            font-size: 13px;
            background: var(--surface);
            border: 1px dashed var(--line);
            border-radius: var(--r-md);
        }

        .empty-state i {
            color: var(--ink-3);
            opacity: 0.55;
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 860px) {
            .sidebar {
                display: none;
            }

            .main {
                padding: 20px 16px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .topbar {
                flex-direction: column;
                gap: 14px;
            }

            .chart-bars {
                gap: 6px;
            }

            .bar-label {
                font-size: 10px;
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-mark">
                <i data-lucide="ticket" size="15" stroke-width="2.5"></i>
            </div>
            <span class="brand-name">AntrianQ</span>
        </div>

        <span class="nav-group-label">Menu</span>

        <a class="nav-item" href="{{ route('admin') }}">
            <i data-lucide="layout-dashboard" size="15" stroke-width="2"></i>
            Dashboard
        </a>

        <a class="nav-item" href="#">
            <i data-lucide="users" size="15" stroke-width="2"></i>
            Antrian
        </a>

        <a class="nav-item active" href="{{ route('admin.statistik') }}">
            <i data-lucide="bar-chart-2" size="15" stroke-width="2"></i>
            Statistik
        </a>

        <a class="nav-item" href="#">
            <i data-lucide="settings" size="15" stroke-width="2"></i>
            Pengaturan
        </a>

        <div class="sidebar-footer">
            <div class="status-dot"></div>
            <span class="status-text">Sistem aktif</span>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main">

        <!-- TOPBAR & FILTER TANGGAL -->
        <div class="topbar">
            <div class="topbar-left">
                <h1>Statistik Antrian</h1>
                <p>
                    @if ($adalahHariIni)
                        Ringkasan tiket dan waktu layanan hari ini ({{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}).
                    @else
                        Ringkasan tiket dan waktu layanan tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}.
                    @endif
                </p>
            </div>

            <form class="filter-form" action="{{ route('admin.statistik') }}" method="GET">
                <label class="date-input-wrap" for="tanggal">
                    <i data-lucide="calendar" size="14" stroke-width="2"></i>
                    <input
                        class="date-input"
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="{{ $tanggal }}"
                    >
                </label>

                <button type="submit" class="btn-primary">
                    Tampilkan
                </button>

                @unless ($adalahHariIni)
                    <a href="{{ route('admin.statistik') }}" class="btn-ghost">
                        Hari Ini
                    </a>
                @endunless
            </form>
        </div>

        <!-- 1. KARTU RINGKAS -->
        <div class="stats-grid">
            <div class="card stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Tiket</span>
                    <div class="stat-icon">
                        <i data-lucide="ticket" size="15" stroke-width="2"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $totalTiket }}</div>
                <div class="stat-sub">
                    {{ $adalahHariIni ? 'Tiket diambil hari ini' : 'Tiket diambil pada tanggal dipilih' }}
                </div>
            </div>

            <div class="card stat-card">
                <div class="stat-top">
                    <span class="stat-label">Sudah Dilayani</span>
                    <div class="stat-icon accent">
                        <i data-lucide="check-circle" size="15" stroke-width="2"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $sudahDilayani }}</div>
                <div class="stat-sub">Status dipanggil dan selesai</div>
            </div>

            <div class="card stat-card">
                <div class="stat-top">
                    <span class="stat-label">Terlambat</span>
                    <div class="stat-icon late">
                        <i data-lucide="clock" size="15" stroke-width="2"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $terlambat }}</div>
                <div class="stat-sub">Tiket berstatus terlambat</div>
            </div>
        </div>

        <!-- 2. RATA-RATA WAKTU TUNGGU -->
        <div class="card wait-card">
            <div class="card-head">
                <span class="card-title">Rata-rata Waktu Tunggu</span>
                <span class="chip">{{ $jumlahSampelTunggu }} tiket dipanggil</span>
            </div>

            @if ($rataRataWaktuTunggu !== null)
                <div class="wait-body">
                    <div>
                        <div class="wait-metric">
                            <span class="wait-value">{{ number_format($rataRataWaktuTunggu, 1, ',', '.') }}</span>
                            <span class="wait-unit">menit</span>
                        </div>
                        <div class="wait-desc">
                            Dihitung dari selisih waktu ambil tiket hingga waktu panggil.
                        </div>
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i data-lucide="clock" size="24" stroke-width="1.5"></i>
                    Belum ada tiket yang dipanggil pada tanggal ini, sehingga rata-rata waktu tunggu belum tersedia.
                </div>
            @endif
        </div>

        <!-- 3. GRAFIK TIKET PER JAM (08.00 - 16.00) -->
        <div class="card">
            <div class="card-head">
                <span class="card-title">Grafik Tiket per Jam (08.00 – 16.00)</span>
                <span class="chip">Total jam operasional: {{ $totalJamOperasional }}</span>
            </div>

            <div class="chart-wrap">
                <div class="chart-bars">
                    @foreach ($tiketPerJam as $item)
                        @php
                            $persen = $maksPerJam > 0 ? round(($item['total'] / $maksPerJam) * 100) : 0;
                        @endphp
                        <div class="bar-col">
                            <span class="bar-count {{ $item['total'] === 0 ? 'zero' : '' }}">
                                {{ $item['total'] }}
                            </span>
                            <div class="bar-track" title="{{ $item['jam'] }}: {{ $item['total'] }} tiket">
                                @if ($item['total'] > 0)
                                    <div class="bar-fill" style="height: max({{ $persen }}%, 10px);"></div>
                                @else
                                    <div class="bar-fill empty"></div>
                                @endif
                            </div>
                            <span class="bar-label">{{ $item['jam'] }}</span>
                        </div>
                    @endforeach
                </div>

                @if ($totalJamOperasional === 0)
                    <div class="chart-empty-note">
                        <i data-lucide="info" size="14" stroke-width="2"></i>
                        Belum ada tiket yang diambil pada jam operasional (08.00 – 16.00) untuk tanggal ini.
                    </div>
                @endif
            </div>
        </div>

    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>

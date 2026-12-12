<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Antrian</title>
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

        /* ─── ALERT ─── */
        .alert {
            padding: 12px 16px;
            border-radius: var(--r-sm);
            margin-bottom: 18px;
            font-weight: 600;
            font-size: 13px;
        }

        .alert.success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert.error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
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

        .input-wrap {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--r-sm);
            padding: 8px 12px;
            color: var(--ink-3);
        }

        .filter-input,
        .filter-select {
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

        .btn-cancel {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: transparent;
            color: var(--red);
            border: 1px solid rgba(240, 62, 62, 0.3);
            padding: 6px 11px;
            border-radius: var(--r-sm);
            font-size: 12px;
            font-weight: 500;
            font-family: var(--font-body);
            cursor: pointer;
            transition: background 0.15s, border-color 0.15s;
            white-space: nowrap;
        }

        .btn-cancel:hover {
            background: rgba(240, 62, 62, 0.08);
            border-color: rgba(240, 62, 62, 0.45);
        }

        /* ─── CARD & TABLE ─── */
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

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .history-table th {
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: var(--ink-3);
            padding: 10px 12px;
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }

        .history-table td {
            padding: 12px;
            border-bottom: 1px solid var(--line-2);
            color: var(--ink);
            font-size: 13.5px;
            vertical-align: middle;
        }

        .history-table tbody tr:last-child td {
            border-bottom: none;
        }

        .history-table tbody tr:hover td {
            background: #fafaf8;
        }

        .badge-number {
            font-family: var(--font-mono);
            font-size: 12.5px;
            font-weight: 500;
            display: inline-grid;
            place-items: center;
            min-width: 44px;
            padding: 6px 8px;
            background: var(--surface);
            border: 1px solid var(--line);
            color: var(--ink);
            border-radius: var(--r-sm);
        }

        .q-name {
            font-weight: 600;
            color: var(--ink);
        }

        .mono-time {
            font-family: var(--font-mono);
            font-size: 12.5px;
            color: var(--ink-2);
            white-space: nowrap;
        }

        .muted-dash {
            color: var(--ink-3);
        }

        /* ─── STATUS PILL ─── */
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .status-menunggu {
            background: var(--line-2);
            border: 1px solid var(--line);
            color: var(--ink-2);
        }

        .status-dipanggil {
            background: var(--lime-dim);
            border: 1px solid rgba(201, 245, 59, 0.7);
            color: var(--ink);
        }

        .status-selesai {
            background: rgba(34, 139, 230, 0.1);
            border: 1px solid rgba(34, 139, 230, 0.25);
            color: #1864ab;
        }

        .status-terlambat {
            background: rgba(245, 159, 0, 0.1);
            border: 1px solid rgba(245, 159, 0, 0.25);
            color: #b45309;
        }

        .status-batal {
            background: rgba(240, 62, 62, 0.08);
            border: 1px solid rgba(240, 62, 62, 0.22);
            color: var(--red);
        }

        /* ─── EMPTY ─── */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 6px;
            padding: 28px 16px;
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

        /* ─── PAGINATION ─── */
        .pagination-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--line-2);
        }

        .pagination-info {
            font-size: 12.5px;
            color: var(--ink-3);
        }

        .pagination-links {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border-radius: var(--r-sm);
            border: 1px solid var(--line);
            background: var(--panel);
            color: var(--ink-2);
            font-family: var(--font-mono);
            font-size: 12.5px;
            text-decoration: none;
            transition: border-color 0.15s, background 0.15s;
        }

        .page-link:hover {
            border-color: #d4d3cf;
            background: var(--line-2);
        }

        .page-link.active {
            background: var(--lime);
            border-color: var(--lime);
            color: var(--ink);
            font-weight: 600;
        }

        .page-link.disabled {
            color: var(--ink-3);
            opacity: 0.45;
            pointer-events: none;
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 860px) {
            .sidebar {
                display: none;
            }

            .main {
                padding: 20px 16px;
            }
        }

        @media (max-width: 720px) {
            .topbar {
                flex-direction: column;
                gap: 14px;
            }
        }
    </style>
</head>
<body>

    @include('partials.admin-sidebar')

    <!-- MAIN -->
    <div class="main">

        @if (session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        <!-- TOPBAR & FILTER -->
        <div class="topbar">
            <div class="topbar-left">
                <h1>Riwayat Antrian</h1>
                <p>
                    @if ($adalahHariIni)
                        Daftar tiket antrian hari ini ({{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}).
                    @else
                        Daftar tiket antrian tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}.
                    @endif
                </p>
            </div>

            <form class="filter-form" action="{{ route('admin.riwayat') }}" method="GET">
                <label class="input-wrap" for="tanggal">
                    <i data-lucide="calendar" size="14" stroke-width="2"></i>
                    <input
                        class="filter-input"
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="{{ $tanggal }}"
                    >
                </label>

                <label class="input-wrap" for="status">
                    <i data-lucide="filter" size="14" stroke-width="2"></i>
                    <select class="filter-select" id="status" name="status">
                        <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Status</option>
                        <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="dipanggil" {{ $status === 'dipanggil' ? 'selected' : '' }}>Dilayani</option>
                        <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="terlambat" {{ $status === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="batal" {{ $status === 'batal' ? 'selected' : '' }}>Batal</option>
                    </select>
                </label>

                <button type="submit" class="btn-primary">
                    Tampilkan
                </button>

                @if (!$adalahHariIni || $status !== 'semua')
                    <a href="{{ route('admin.riwayat') }}" class="btn-ghost">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- TABEL RIWAYAT -->
        <div class="card">
            <div class="card-head">
                <span class="card-title">Daftar Tiket Antrian</span>
                <span class="chip">{{ $riwayat->total() }} tiket</span>
            </div>

            @if ($riwayat->isEmpty())
                <div class="empty-state">
                    <i data-lucide="inbox" size="28" stroke-width="1.5"></i>
                    Belum ada data antrian untuk filter tanggal dan status ini.
                </div>
            @else
                <div class="table-wrap">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>Nomor</th>
                                <th>Nama</th>
                                <th>Waktu Ambil</th>
                                <th>Waktu Panggil</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $statusLabels = [
                                    'menunggu' => 'Menunggu',
                                    'dipanggil' => 'Dilayani',
                                    'selesai' => 'Selesai',
                                    'terlambat' => 'Terlambat',
                                    'batal' => 'Batal',
                                ];
                            @endphp

                            @foreach ($riwayat as $item)
                                @php
                                    $nomorFormat = str_pad($item->nomor, 3, '0', STR_PAD_LEFT);
                                    $labelStatus = $statusLabels[$item->status] ?? ucfirst($item->status);
                                @endphp
                                <tr>
                                    <td>
                                        <span class="badge-number">{{ $nomorFormat }}</span>
                                    </td>
                                    <td>
                                        <div class="q-name">{{ $item->nama }}</div>
                                    </td>
                                    <td class="mono-time">
                                        {{ $item->created_at ? $item->created_at->format('H:i') : '-' }}
                                    </td>
                                    <td class="mono-time">
                                        {{ $item->called_at ? $item->called_at->format('H:i') : '-' }}
                                    </td>
                                    <td>
                                        <span class="status-pill status-{{ $item->status }}">
                                            {{ $labelStatus }}
                                        </span>
                                    </td>
                                    <td>
                                        @if (in_array($item->status, ['menunggu', 'terlambat'], true))
                                            <form
                                                action="{{ route('admin.riwayat.batal', $item->id) }}"
                                                method="POST"
                                                data-confirm="Yakin ingin membatalkan antrian nomor {{ $nomorFormat }} ({{ $item->nama }})?"
                                                onsubmit="return confirm(this.dataset.confirm);"
                                            >
                                                @csrf
                                                <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                                                <input type="hidden" name="status" value="{{ $status }}">
                                                <button type="submit" class="btn-cancel">
                                                    <i data-lucide="x-circle" size="12" stroke-width="2"></i>
                                                    Batalkan
                                                </button>
                                            </form>
                                        @else
                                            <span class="muted-dash">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($riwayat->hasPages())
                    <div class="pagination-bar">
                        <div class="pagination-info">
                            Menampilkan {{ $riwayat->firstItem() }}–{{ $riwayat->lastItem() }} dari {{ $riwayat->total() }} data
                        </div>

                        <div class="pagination-links">
                            @if ($riwayat->onFirstPage())
                                <span class="page-link disabled">&laquo;</span>
                            @else
                                <a class="page-link" href="{{ $riwayat->previousPageUrl() }}">&laquo;</a>
                            @endif

                            @foreach ($riwayat->getUrlRange(1, $riwayat->lastPage()) as $page => $url)
                                <a
                                    class="page-link {{ $page === $riwayat->currentPage() ? 'active' : '' }}"
                                    href="{{ $url }}"
                                >
                                    {{ $page }}
                                </a>
                            @endforeach

                            @if ($riwayat->hasMorePages())
                                <a class="page-link" href="{{ $riwayat->nextPageUrl() }}">&raquo;</a>
                            @else
                                <span class="page-link disabled">&raquo;</span>
                            @endif
                        </div>
                    </div>
                @endif
            @endif
        </div>

    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>

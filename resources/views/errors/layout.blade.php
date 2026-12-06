@php
    $statusCode = $code ?? '500';
    $pageTitle = $title ?? 'Terjadi Gangguan';
    $badgeBg = $badgeBg ?? '#FEE2E2';
    $badgeText = $badgeText ?? '#B91C1C';
    $referenceId = request()->header('X-Request-Id') ?: ('WMS-' . now()->format('Ymd-His'));
    $dashboardUrl = \Illuminate\Support\Facades\Route::has('dashboard.index')
        ? route('dashboard.index')
        : url('/dashboard');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $statusCode }} - {{ $pageTitle }} | Enterprise WMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
            background-color: #F6F7FB;
            color: #334155;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            line-height: 1.5;
        }
        .card {
            width: 100%;
            max-width: 34rem;
            background-color: #FFFFFF;
            border: 1px solid #EAECF2;
            border-radius: 1rem;
            padding: 2.25rem;
            box-shadow: 0 4px 20px -2px rgba(30, 37, 99, 0.06);
        }
        .brand-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.75rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid #EAECF2;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            font-weight: 800;
            font-size: 0.9375rem;
            color: #1E2563;
            letter-spacing: -0.01em;
        }
        .brand-dot {
            width: 2rem;
            height: 2rem;
            border-radius: 9999px;
            background-color: #1E2563;
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            font-weight: 800;
        }
        .status-badge {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            background-color: {{ $badgeBg }};
            color: {{ $badgeText }};
        }
        .icon-wrap {
            width: 3.25rem;
            height: 3.25rem;
            border-radius: 0.875rem;
            background-color: #F3F4F8;
            color: #1E2563;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
        }
        h1 {
            font-size: 1.375rem;
            font-weight: 800;
            color: #1E2563;
            letter-spacing: -0.01em;
            margin-bottom: 0.625rem;
        }
        .description {
            font-size: 0.9375rem;
            color: #475569;
            margin-bottom: 1.25rem;
        }
        .detail-box {
            background-color: #FAFBFD;
            border: 1px solid #EAECF2;
            border-radius: 0.75rem;
            padding: 0.875rem 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.8125rem;
            color: #334155;
        }
        .detail-label {
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748B;
            margin-bottom: 0.25rem;
        }
        .mono {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-weight: 600;
            color: #1E2563;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        .btn {
            min-height: 2.75rem;
            padding: 0.625rem 1.125rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 1px solid transparent;
            transition: background-color 0.15s ease;
        }
        .btn-primary {
            background-color: #1E2563;
            color: #FFFFFF;
        }
        .btn-primary:hover { background-color: #283085; }
        .btn-secondary {
            background-color: #FFFFFF;
            color: #334155;
            border-color: #EAECF2;
        }
        .btn-secondary:hover { background-color: #F6F7FB; }
    </style>
</head>
<body>
    <main class="card" role="main">
        <div class="brand-row">
            <div class="brand">
                <span class="brand-dot">W</span>
                <span>Enterprise WMS</span>
            </div>
            <span class="status-badge">HTTP {{ $statusCode }}</span>
        </div>

        <div class="icon-wrap" aria-hidden="true">
            @yield('icon')
        </div>

        <h1>{{ $pageTitle }}</h1>

        <p class="description">
            @yield('message')
        </p>

        <div class="detail-box">
            <div class="detail-label">Referensi Insiden &amp; Waktu</div>
            <div class="mono">{{ $referenceId }}</div>
            <div style="margin-top: 0.25rem; color: #475569;">{{ now()->format('d M Y, H:i:s T') }}</div>
        </div>

        <div class="actions">
            <button type="button" onclick="window.history.back()" class="btn btn-secondary">
                Kembali ke Halaman Sebelumnya
            </button>
            <a href="{{ $dashboardUrl }}" class="btn btn-primary">
                Ke Dashboard Utama
            </a>
        </div>
    </main>
</body>
</html>

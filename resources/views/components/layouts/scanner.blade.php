@props([
    'title' => 'Handheld Scanner',
    'warehouseCode' => 'WH-JKT-01',
    'backUrl' => '#',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | WMS Scanner</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas-bg text-slate-800 antialiased flex flex-col">
    <div class="w-full max-w-md mx-auto min-h-screen flex flex-col bg-canvas-bg shadow-sm">
        {{-- Compact Sticky Header --}}
        <header class="sticky top-0 z-30 bg-brand-navy text-white px-3.5 py-3 flex items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-2.5 min-w-0">
                <a
                    href="{{ $backUrl }}"
                    class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-lg bg-white/10 hover:bg-white/20 text-white focus-visible:outline-2 focus-visible:outline-white shrink-0"
                    aria-label="Back"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <h1 class="text-sm font-extrabold uppercase tracking-wide truncate">
                    {{ $title }}
                </h1>
            </div>
            <span class="px-2.5 py-1 rounded-md bg-white/15 font-mono text-xs font-bold shrink-0">
                {{ $warehouseCode }}
            </span>
        </header>

        {{-- Main Scanner Content --}}
        <main class="flex-1 p-4 space-y-4">
            @if (session('success'))
                <x-alert type="success" :message="session('success')" />
            @endif
            @if (session('error'))
                <x-alert type="error" :message="session('error')" />
            @endif

            {{ $slot }}
        </main>

        {{-- Optional Sticky Bottom Action Bar --}}
        @isset($footer)
            <footer class="sticky bottom-0 z-30 bg-white border-t border-border-subtle p-3.5">
                {{ $footer }}
            </footer>
        @endisset
    </div>
</body>
</html>

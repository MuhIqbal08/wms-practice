@props([
    'title' => 'Dashboard',
    'activeMenu' => 'dashboard',
    'currentWarehouse' => 'WH-JKT-01',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Enterprise WMS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas-bg text-slate-700 antialiased overflow-x-hidden">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex flex-col">
        {{-- Fixed / Sticky Topbar --}}
        @include('partials.topbar', [
            'currentWarehouse' => $currentWarehouse,
        ])

        {{-- Mobile Backdrop --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"
            aria-hidden="true"
        ></div>

        <div class="flex flex-1 min-h-0">
            {{-- Left Navy Sidebar --}}
            @include('partials.sidebar', [
                'activeMenu' => $activeMenu,
            ])

            {{-- Main Content Canvas --}}
            <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8">
                <div class="max-w-[1400px] mx-auto space-y-6">
                    {{-- Page Header --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h1 class="text-xl font-extrabold uppercase tracking-wide text-brand-navy">
                                {{ $title }}
                            </h1>
                            @isset($subtitle)
                                <p class="text-xs font-medium text-slate-600 mt-1">{{ $subtitle }}</p>
                            @endisset
                        </div>
                        @isset($actions)
                            <div class="flex flex-wrap items-center gap-2.5">
                                {{ $actions }}
                            </div>
                        @endisset
                    </div>

                    {{-- Flash Alerts --}}
                    @if (session('success'))
                        <x-alert type="success" :message="session('success')" />
                    @endif
                    @if (session('error'))
                        <x-alert type="error" :message="session('error')" />
                    @endif
                    @if (session('warning'))
                        <x-alert type="warning" :message="session('warning')" />
                    @endif

                    {{-- Page Body --}}
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>

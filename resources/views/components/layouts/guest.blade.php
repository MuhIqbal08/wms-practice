@props([
    'title' => 'Sign In',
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
<body class="min-h-screen bg-canvas-bg text-slate-700 antialiased flex flex-col justify-center items-center p-4">
    <div class="w-full max-w-md space-y-6">
        <div class="text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-brand-navy text-white font-extrabold text-xl shadow-xs">
                W
            </div>
            <h1 class="mt-4 text-xl font-extrabold uppercase tracking-wide text-brand-navy">
                Enterprise WMS
            </h1>
            <p class="mt-1 text-xs font-medium text-slate-600">
                Warehouse Management &amp; Inventory Control
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-border-subtle shadow-[0_4px_20px_-2px_rgba(30,36,104,0.06)] p-6 sm:p-8">
            {{ $slot }}
        </div>
    </div>
</body>
</html>

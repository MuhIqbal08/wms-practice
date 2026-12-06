@extends('errors.layout', [
    'code' => '429',
    'title' => 'Terlalu Banyak Permintaan',
    'badgeBg' => '#FFEDD5',
    'badgeText' => '#9A3412',
])

@section('icon')
    <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
    </svg>
@endsection

@section('message')
    Sistem menerima terlalu banyak permintaan dari perangkat Anda dalam waktu singkat. Mohon tunggu beberapa saat sebelum mencoba kembali.
@endsection

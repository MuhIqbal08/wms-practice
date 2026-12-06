@extends('errors.layout', [
    'code' => '403',
    'title' => 'Akses Ditolak / Segregation of Duties',
    'badgeBg' => '#FEE2E2',
    'badgeText' => '#B91C1C',
])

@section('icon')
    <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
    </svg>
@endsection

@section('message')
    @php
        $customMessage = isset($exception) && $exception->getMessage() !== ''
            ? $exception->getMessage()
            : null;
    @endphp
    {{ $customMessage ?? 'Peran (role) akun Anda atau akses gudang aktif tidak memiliki wewenang untuk membuka halaman ini atau mengeksekusi tindakan tersebut (termasuk aturan Segregation of Duties).' }}
@endsection

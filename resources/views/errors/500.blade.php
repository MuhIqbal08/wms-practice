@extends('errors.layout', [
    'code' => '500',
    'title' => 'Gangguan Sistem Internal',
    'badgeBg' => '#FEE2E2',
    'badgeText' => '#B91C1C',
])

@section('icon')
    <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
    </svg>
@endsection

@section('message')
    Terjadi gangguan internal pada server saat memproses permintaan Anda. Data transaksi aman dan tidak berubah sebagian. Silakan catat kode referensi insiden di bawah ini dan hubungi tim IT Support.
@endsection

@extends('errors.layout', [
    'code' => '419',
    'title' => 'Sesi Operasional Berakhir',
    'badgeBg' => '#FEF3C7',
    'badgeText' => '#92400E',
])

@section('icon')
    <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
@endsection

@section('message')
    Demi keamanan operasional gudang, sesi formulir Anda telah kedaluwarsa karena terlalu lama tidak aktif. Silakan segarkan halaman atau masuk kembali untuk melanjutkan pekerjaan Anda.
@endsection

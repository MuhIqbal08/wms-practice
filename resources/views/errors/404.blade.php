@extends('errors.layout', [
    'code' => '404',
    'title' => 'Data atau Halaman Tidak Ditemukan',
    'badgeBg' => '#E6E9F8',
    'badgeText' => '#1E2563',
])

@section('icon')
    <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
@endsection

@section('message')
    Nomor dokumen (PO, GRN, SO, SKU, atau Bin) maupun halaman yang Anda cari tidak tersedia di sistem atau sudah dihapus. Silakan periksa kembali tautan atau nomor referensi Anda.
@endsection

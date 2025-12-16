@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <h2 class="card-title mb-1">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin
                            </h2>
                            <p class="card-text mb-0">Selamat datang kembali! Berikut adalah ringkasan sistem POS Coffe Shop 21 Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-lg-4 col-md-6">
                            <a href="{{ route('admin.categories') }}" class="btn btn-outline-primary btn-lg w-100 h-100 d-flex align-items-center justify-content-center p-4">
                                <div class="text-center">
                                    <i class="fas fa-tags fa-4x mb-3 text-primary"></i>
                                    <div class="h5 mb-2">
                                        <i class="fas fa-tags me-2"></i>Kelola Kategori
                                    </div>
                                    <small class="text-muted">Tambah, edit, atau hapus kategori produk</small>
                                </div>
                            </a>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <a href="{{ route('admin.products') }}" class="btn btn-outline-success btn-lg w-100 h-100 d-flex align-items-center justify-content-center p-4">
                                <div class="text-center">
                                    <i class="fas fa-box fa-4x mb-3 text-success"></i>
                                    <div class="h5 mb-2">
                                        <i class="fas fa-box me-2"></i>Kelola Produk
                                    </div>
                                    <small class="text-muted">Kelola inventori dan detail produk</small>
                                </div>
                            </a>
                        </div>

                        {{-- <div class="col-lg-4 col-md-6">
                            <a href="{{ route('admin.users') }}" class="btn btn-outline-warning btn-lg w-100 h-100 d-flex align-items-center justify-content-center p-4">
                                <div class="text-center">
                                    <i class="fas fa-users fa-4x mb-3 text-warning"></i>
                                    <div class="h5 mb-2">
                                        <i class="fas fa-users me-2"></i>Kelola Pengguna
                                    </div>
                                    <small class="text-muted">Kontrol akun pengguna dan izin</small>
                                </div>
                            </a>
                        </div> --}}

                        <div class="col-lg-4 col-md-6">
                            <a href="{{ route('admin.transactions') }}" class="btn btn-outline-info btn-lg w-100 h-100 d-flex align-items-center justify-content-center p-4">
                                <div class="text-center">
                                    <i class="fas fa-receipt fa-4x mb-3 text-info"></i>
                                    <div class="h5 mb-2">
                                        <i class="fas fa-receipt me-2"></i>Lihat Transaksi
                                    </div>
                                    <small class="text-muted">Tinjau transaksi penjualan dan riwayat</small>
                                </div>
                            </a>
                        </div>

                        {{-- <div class="col-lg-4 col-md-6">
                            <a href="{{ route('admin.financial-reports') }}" class="btn btn-outline-secondary btn-lg w-100 h-100 d-flex align-items-center justify-content-center p-4">
                                <div class="text-center">
                                    <i class="fas fa-chart-line fa-4x mb-3 text-secondary"></i>
                                    <div class="h5 mb-2">
                                        <i class="fas fa-chart-line me-2"></i>Laporan Keuangan
                                    </div>
                                    <small class="text-muted">Analisis pendapatan dan data performa</small>
                                </div>
                            </a>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.text-primary {
    color: #5a5c69 !important;
}
.text-success {
    color: #1cc88a !important;
}
.text-warning {
    color: #f6c23e !important;
}
.text-info {
    color: #36b9cc !important;
}
.text-gray-800 {
    color: #5a5c69 !important;
}
.shadow {
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
}
</style>
@endsection

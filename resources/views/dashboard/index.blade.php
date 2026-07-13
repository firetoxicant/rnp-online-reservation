@extends('layout.app')
@section('title', 'Dashboard')
@section('content')
<div class="card-custom p-4 mb-4 bg-primary-custom text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #436600 0%, #293f00 100%);">
    <div class="position-relative z-1">
        <span class="badge bg-white text-primary-custom fw-bold mb-2">Sistem Operasional v1.0</span>
        <h3 class="fw-bold mb-1">Selamat Datang di Portal Operasional!</h3>
        <p class="text-white-50 small mb-0" style="max-width: 600px;">Kelola data master armada dan pantau reservasi tiket pelanggan dari agen dalam satu dasbor terpadu.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-custom p-3 d-flex align-items-center justify-content-between h-100">
            <div>
                <p class="text-secondary small fw-medium mb-1">Reservasi Hari Ini</p>
                <h3 class="fw-bold mb-0">142 <small class="fs-6 text-success fw-normal">+12%</small></h3>
            </div>
            <div class="bg-primary-light p-3 rounded-3">
                <span class="material-symbols-outlined fs-3">confirmation_number</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-custom p-3 d-flex align-items-center justify-content-between h-100">
            <div>
                <p class="text-secondary small fw-medium mb-1">Menunggu Konfirmasi</p>
                <h3 class="fw-bold mb-0 text-warning">18 <small class="fs-6 text-muted fw-normal">Tiket</small></h3>
            </div>
            <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3">
                <span class="material-symbols-outlined fs-3">pending_actions</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-custom p-3 d-flex align-items-center justify-content-between h-100">
            <div>
                <p class="text-secondary small fw-medium mb-1">Armada Beroperasi</p>
                <h3 class="fw-bold mb-0">34 <small class="fs-6 text-muted fw-normal">/ 40 Bus</small></h3>
            </div>
            <div class="bg-info bg-opacity-10 text-info p-3 rounded-3">
                <span class="material-symbols-outlined fs-3">directions_bus</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-custom p-3 d-flex align-items-center justify-content-between h-100">
            <div>
                <p class="text-secondary small fw-medium mb-1">Pendapatan (Bulan Ini)</p>
                <h3 class="fw-bold mb-0">Rp 48.5 <small class="fs-6 text-muted fw-normal">Jt</small></h3>
            </div>
            <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                <span class="material-symbols-outlined fs-3">account_balance_wallet</span>
            </div>
        </div>
    </div>
</div>
@endsection
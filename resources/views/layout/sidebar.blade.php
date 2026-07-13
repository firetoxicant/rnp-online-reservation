<div class="offcanvas-lg offcanvas-start sidebar-wrapper d-flex flex-column" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
    
    <div class="p-4 d-flex align-items-center justify-content-between border-bottom banner-logo rounded-bottom">
        <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-primary-custom fw-bold fs-4">
            <h1 class="text-white italic">RNP</h1><br>
            <span class="text-white fs-6">Online Reservation</span>
        </a>
        <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close"></button>
    </div>

    <div class="overflow-y-auto flex-grow-1 px-3 py-2">
        <a href="/dashboard" class="nav-link-custom @if(request()->is('dashboard')) active @endif">
            <span class="material-symbols-outlined">dashboard</span>
            <span>Dashboard</span>
        </a>

        <div class="sidebar-heading mt-3">Data Master (Admin)</div>
        <a href="{{ route('armada.index') }}" class="nav-link-custom @if(request()->is('armada')) active @endif">
            <span class="material-symbols-outlined">directions_car</span>
            <span>Armada</span>
        </a>
        <a href="" class="nav-link-custom">
            <span class="material-symbols-outlined">payments</span>
            <span>Tarif & Harga Tiket</span>
        </a>
        <a href="" class="nav-link-custom">
            <span class="material-symbols-outlined">real_estate_agent</span>
            <span>Kelola Agen & Mitra</span>
        </a>
        <a href="{{route('user.index')}}" class="nav-link-custom">
            <span class="material-symbols-outlined">manage_accounts</span>
            <span>Manajemen Pengguna</span>
        </a>

        <div class="sidebar-heading mt-3">Sistem</div>
        <a href="#" class="nav-link-custom">
            <span class="material-symbols-outlined">settings</span>
            <span>Pengaturan Aplikasi</span>
        </a>

        <div class="sidebar-heading mt-3">Portal Agent (Reservasi)</div>
        <a href="#" class="nav-link-custom d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <span class="material-symbols-outlined">confirmation_number</span>
                <span>Reservasi Masuk</span>
            </div>
            <span class="badge bg-danger rounded-pill">5</span>
        </a>
        <a href="#" class="nav-link-custom">
            <span class="material-symbols-outlined">calendar_month</span>
            <span>Jadwal Keberangkatan</span>
        </a>
        <a href="#" class="nav-link-custom">
            <span class="material-symbols-outlined">groups</span>
            <span>Daftar Pelanggan</span>
        </a>
    </div>

    <div class="p-3 border-top mt-auto">
        <a href="/logout" class="nav-link-custom text-danger mb-0">
            <span class="material-symbols-outlined">logout</span>
            <span>Keluar (Log Out)</span>
        </a>
    </div>
</div>
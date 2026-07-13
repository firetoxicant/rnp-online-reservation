<header class="navbar navbar-expand navbar-custom border-bottom px-3 px-lg-4 py-2 sticky-top">
    <div class="d-flex align-items-center w-100 justify-content-between gap-2">
        
        <button class="btn btn-light border d-lg-none d-flex align-items-center p-2 shadow-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
            <span class="material-symbols-outlined fs-5">menu</span>
        </button>

        <div class="d-none d-md-flex align-items-center bg-light border rounded-3 px-3 py-1 w-50" style="max-width: 400px;">
            <span class="material-symbols-outlined text-secondary me-2">search</span>
            <input type="text" class="form-control bg-transparent border-0 shadow-none ps-0 small" placeholder="Cari kode booking, nama armada...">
        </div>

        <div class="d-flex align-items-center gap-2 ms-auto">
            
            <div class="dropdown">
                <button class="btn btn-light border rounded-circle p-2 d-flex position-relative shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="material-symbols-outlined fs-5 text-secondary">notifications</span>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2 dropdown-menu-responsive">
                    <li><h6 class="dropdown-header fw-bold">Notifikasi Reservasi</h6></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item small py-2 text-wrap" href="#"><strong>#INV-9021</strong> memesan 2 tiket bus Jakarta - Bandung.</a></li>
                    <li><a class="dropdown-item small py-2 text-wrap" href="#"><strong>Mitra Aurum</strong> menambahkan armada baru.</a></li>
                </ul>
            </div>

            <div class="dropdown">
                <button class="btn btn-light border rounded-5 py-1 px-2 d-flex align-items-center gap-2 shadow-sm bg-white" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80" class="rounded-circle object-fit-cover" width="28" height="28" alt="Profile">
                    <span class="d-none d-sm-inline fw-semibold small text-dark me-1">{{auth()->user()->name}}</span>
                    <span class="material-symbols-outlined fs-6 text-secondary d-none d-sm-inline">expand_more</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2 dropdown-menu-responsive">
                    <li><a class="dropdown-item small d-flex align-items-center gap-2 py-2" href="#"><span class="material-symbols-outlined fs-6">person</span> Profil Saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item small text-danger d-flex align-items-center gap-2 py-2" href="/logout"><span class="material-symbols-outlined fs-6">logout</span> Log Out</a></li>
                </ul>
            </div>

        </div>

    </div>
</header>
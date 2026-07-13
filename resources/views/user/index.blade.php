@extends('layout.app')
@section('title', 'Manajemen User')
@section('content')

<div class="card-custom p-4 mb-4 bg-primary-custom text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #436600 0%, #293f00 100%);">
    <div class="position-relative z-1 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Pengguna (User)</h3>
            <p class="text-white-50 small mb-0" style="max-width: 600px;">Kelola data hak akses akun, informasi status, dan role pengguna sistem RNP Transport.</p>
        </div>
        <div>
            <button type="button" class="btn btn-light fw-bold text-primary-custom d-flex align-items-center gap-2 shadow-sm px-4 py-2" data-bs-toggle="modal" data-bs-target="#formTambah">
                <span class="material-symbols-outlined fw-bold">person_add</span>
                <span>Tambah User Baru</span>
            </button>
        </div>
    </div>
    <span class="material-symbols-outlined position-absolute end-0 bottom-0 text-white opacity-25 d-none d-sm-block" style="font-size: 160px; margin-right: -10px; margin-bottom: -30px; user-select: none;">manage_accounts</span>
</div>

<div class="card card-custom border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form action="{{ route('user.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><span class="material-symbols-outlined fs-6 text-muted">search</span></span>
                    <input type="text" name="search" class="form-control form-control-sm border-start-0" placeholder="Cari nama, email..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Semua Role --</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="sales" {{ request('role') == 'sales' ? 'selected' : '' }}>Sales</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                @if(request('search') || request('role'))
                    <a href="{{ route('user.index') }}" class="btn btn-sm btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-1">
                        <span class="material-symbols-outlined fs-6">refresh</span> Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card card-custom border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold m-0 d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-primary-custom">group</span>
            <span>Daftar Pengguna Sistem</span>
        </h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3 text-center" style="width: 50px;">No</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th class="text-center">Role Akses</th>
                    <th class="text-center">Status</th>
                    <th class="text-center" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $row)
                <tr>
                    <td class="ps-3 text-center text-muted small">{{ $users->firstItem() + $index }}</td>
                    <td class="fw-semibold">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary-custom bg-opacity-10 text-primary-custom rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                <span class="material-symbols-outlined fs-6">person</span>
                            </div>
                            <span>{{ $row->name }}</span>
                        </div>
                    </td>
                    <td class="text-secondary small">{{ $row->email }}</td>
                    <td class="text-center">
                        @php
                            $badgeColor = match($row->role) {
                                'admin' => 'bg-danger bg-opacity-10 text-danger border-danger',
                                'sales' => 'bg-warning bg-opacity-10 text-warning border-warning',
                            };
                        @endphp
                        <span class="badge border px-2 py-1 text-uppercase {{ $badgeColor }}" style="font-size: 0.75rem;">
                            {{ $row->role }}
                        </span>
                    </td>
                    <td class="text-center">
                        @php
                            $badgeColor = match($row->status) {
                                'active' => 'bg-success bg-opacity-10 text-success border-success',
                                'inactive' => 'bg-danger bg-opacity-10 text-danger border-danger',
                            };
                        @endphp
                        <span class="badge border px-2 py-1 text-uppercase {{ $badgeColor }}" style="font-size: 0.75rem;">
                            {{ $row->status }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="btn-group gap-1">
                            <button type="button" class="btn btn-sm btn-outline-primary p-1 px-2" title="Edit Data"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#formEdit"
                                    data-id="{{ $row->id }}"
                                    data-name="{{ $row->name }}"
                                    data-email="{{ $row->email }}"
                                    data-role="{{ $row->role }}"
                                    data-status="{{ $row->status }}">
                                <span class="material-symbols-outlined fs-6">edit</span>
                            </button>
                            
                            @if(auth()->id() !== $row->id)
                            <button type="button" class="btn btn-sm btn-outline-danger p-1 px-2" title="Hapus Data" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#formDelete"
                                    data-id="{{ $row->id }}">
                                <span class="material-symbols-outlined fs-6">delete</span>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <span class="material-symbols-outlined fs-1 d-block mb-1">person_off</span>
                        Data pengguna tidak ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="card-footer bg-white py-3">
        {{ $users->links() }}
    </div>
    @endif
</div>

@include('user.add')
@include('user.edit')
@include('user.delete')

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. KENDALI MODAL EDIT
    const modalEdit = document.getElementById('formEdit');
    if (modalEdit) {
        modalEdit.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            const email = button.getAttribute('data-email');
            const status = button.getAttribute('data-status');
            const role = button.getAttribute('data-role');
            
            // Ubah Action URL form edit
            const form = modalEdit.querySelector('form');
            let actionUrl = "{{ route('user.update', ':id') }}";
            form.action = actionUrl.replace(':id', id);
            
            // Isi field input di dalam modalEdit
            modalEdit.querySelector('.input-name').value = name || '';
            modalEdit.querySelector('.input-email').value = email || '';
            modalEdit.querySelector('.input-status').value = status || '';
            modalEdit.querySelector('.input-role').value = role || 'customer';
            
            // Kosongkan password saat edit dibuka (karena opsional)
            modalEdit.querySelector('.input-password').value = '';
        });
    }

    // 2. KENDALI MODAL TAMBAH
    const modalTambah = document.getElementById('formTambah');
    if (modalTambah) {
        modalTambah.addEventListener('show.bs.modal', function () {
            const form = modalTambah.querySelector('form');
            form.reset();
            modalTambah.querySelector('.input-role').value = 'customer'; // Default role
        });
    }

    // 3. KENDALI MODAL DELETE
    const modalDelete = document.getElementById('formDelete');
    if (modalDelete) {
        modalDelete.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            
            const form = modalDelete.querySelector('form');
            let actionUrl = "{{ route('user.destroy', ':id') }}";
            form.action = actionUrl.replace(':id', id);
        });
    }
});
</script>
@endsection
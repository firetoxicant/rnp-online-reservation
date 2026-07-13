@extends('layout.app')
@section('title', 'Armada')
@section('content')
<div class="card-custom p-4 mb-4 bg-primary-custom text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #436600 0%, #293f00 100%);">
    <div class="position-relative z-1 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Armada</h3>
            <p class="text-white-50 small mb-0" style="max-width: 600px;">Kelola ketersediaan mobil, kapasitas penumpang, status perawatan (maintenance), dan spesifikasi kendaraan rental/taxi.</p>
        </div>
        <div>
            <button type="button" class="btn btn-light fw-bold text-primary-custom d-flex align-items-center gap-2 shadow-sm px-4 py-2" data-bs-toggle="modal" data-bs-target="#formTambah">
                <span class="material-symbols-outlined fw-bold">add_circle</span>
                <span>Tambah Armada Baru</span>
            </button>
        </div>
    </div>
    <span class="material-symbols-outlined position-absolute end-0 bottom-0 text-white opacity-25 d-none d-sm-block" style="font-size: 160px; margin-right: -10px; margin-bottom: -35px; pointer-events: none;">directions_car</span>
</div>

<div class="card-custom p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-0">Daftar Unit Armada</h5>
            <p class="text-secondary small mb-0">Seluruh kendaraan yang terdaftar dalam sistem operasional</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <select class="form-select form-select-sm border-secondary-subtle" style="width: auto;">
                <option value="">Semua Status</option>
                <option value="available">Tersedia (Ready)</option>
                <option value="on_going">Beroperasi</option>
                <option value="maintenance">Maintenance</option>
            </select>
            <div class="input-group input-group-sm" style="width: 220px;">
                <span class="input-group-text bg-light border-secondary-subtle"><span class="material-symbols-outlined fs-6">search</span></span>
                <input type="text" class="form-control border-secondary-subtle" placeholder="Cari Plat / Model...">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-nowrap">
            <thead class="table-light text-secondary small uppercase">
                <tr>
                    <th class="py-3">No</th>
                    <th class="py-3">Kendaraan & Plat Nomor</th>
                    <th class="py-3">Nomor Lambung</th>
                    <th class="py-3">Kapasitas</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small border-top-0">
                @forelse($armadas as $index => $row)
                <tr>
                    <td class="py-3">{{$loop->iteration}}</td>
                    <td class="py-3">
                        <h6 class="fw-bold">{{$row->nama_mobil}}</h6>
                        <span class="badge bg-dark font-monospace">{{$row->plat_nomor}}</span>
                    </td>
                    <td class="py-3">{{$row->nomor_lambung}}</td>
                    <td class="py-3">{{$row->kapasitas_penumpang}} Penumpang</td>
                    <td class="py-3">
                        @if($row->status == 'tersedia')
                            <span class="badge bg-success-subtle text-success">Tersedia</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning">Tidak Tersedia</span>
                        @endif
                    </td>
                    <td class="py-3 text-end">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#formEdit"
                        data-id="{{ $row->id }}"
                        data-nama_mobil="{{ $row->nama_mobil }}"
                        data-plat_nomor="{{ $row->plat_nomor }}"
                        data-nomor_lambung="{{ $row->nomor_lambung }}"
                        data-kapasitas="{{ $row->kapasitas_penumpang }}"
                        data-status="{{ $row->status }}">
                            <span class="material-symbols-outlined fs-6">edit</span>
                        </button>
                        <button class="btn btn-sm btn-outline-danger p-1 px-2" title="Hapus Data" data-bs-toggle="modal" data-bs-target="#formDelete"
                        data-id="{{ $row->id }}">
                            <span class="material-symbols-outlined fs-6">delete</span>
                        </button>
                    </td>
                </tr>
                @empty
                 <tr>
                    <td colspan="5" class="border px-4 py-2 text-center text-gray-700 dark:text-gray-400">
                        Tidak ada data armada
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $armadas->links() }}
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. KENDALI MODAL EDIT
    const modalEdit = document.getElementById('formEdit');
    if (modalEdit) {
        modalEdit.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget; // Tombol Edit yang diklik
            
            // Ambil data dari atribut data-* tombol
            const id = button.getAttribute('data-id');
            const nama_mobil = button.getAttribute('data-nama_mobil');
            const plat = button.getAttribute('data-plat_nomor');
            const nomor_lambung = button.getAttribute('data-nomor_lambung');
            const kapasitas = button.getAttribute('data-kapasitas');
            const status = button.getAttribute('data-status');
            
            // Ubah Action URL: ganti string ":id" (atau angka ID sebelumnya) menjadi ID baru
            const form = modalEdit.querySelector('form');
            let actionUrl = "{{ route('armada.update', ':id') }}";
            form.action = actionUrl.replace(':id', id);
            
            // Isi field input (Hanya cari di DALAM modalEdit agar tidak bentrok dengan modalTambah)
            modalEdit.querySelector('.input-nama').value = nama_mobil || '';
            modalEdit.querySelector('.input-plat').value = plat || '';
            modalEdit.querySelector('.input-nomor-lambung').value = nomor_lambung || '';
            modalEdit.querySelector('.input-kapasitas').value = kapasitas || '';
            modalEdit.querySelector('.input-status').value = status || 'tersedia';
        });
    }

    // 2. KENDALI MODAL TAMBAH (Reset form setiap kali dibuka)
    const modalTambah = document.getElementById('formTambah');
    if (modalTambah) {
        modalTambah.addEventListener('show.bs.modal', function () {
            const form = modalTambah.querySelector('form');
            form.reset(); // Kosongkan seluruh isian input
            modalTambah.querySelector('.input-status').value = 'available'; // Default value
        });
    }

    //3. KENDALI MODAL DELETE
    const modalDelete = document.getElementById('formDelete');
    if (modalDelete) {
        modalDelete.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            
            const form = modalDelete.querySelector('form');
            let actionUrl = "{{ route('armada.destroy', ':id') }}";
            form.action = actionUrl.replace(':id', id);
        });
    }
});
</script>
@include('armada.delete')
@include('armada.add')
@include('armada.edit')
@endsection
<div class="modal fade" id="formDelete" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow text-center p-3 rounded-4">
            <div class="modal-body">
                <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex p-3 mb-3">
                    <span class="material-symbols-outlined fs-1">warning</span>
                </div>
                <h6 class="fw-bold mb-1">Hapus User Ini?</h6>
                <p class="text-secondary small mb-3">Akun yang dihapus tidak akan bisa login kembali ke dalam sistem.</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('user.destroy', ':id') }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger px-3">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
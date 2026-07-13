<div class="modal fade" id="formEdit" tabindex="-1" aria-labelledby="modalFormArmadaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-light border-bottom py-3">
                <h5 class="modal-title fw-bold fs-6 d-flex align-items-center gap-2" id="modalFormArmadaLabel">
                    <span class="material-symbols-outlined text-primary-custom">directions_car</span>
                    <span>Form Edit Armada</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('armada.update', ':id') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    @include('armada.form')
                </div>
                <div class="modal-footer bg-light border-top py-2">
                    <button type="button" class="btn btn-sm btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary-custom d-flex align-items-center gap-1">
                        <span class="material-symbols-outlined fs-6">save</span> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<input type="hidden" name="id" id="form_id" value="{{ $armada->id ?? '' }}">

<div class="row g-3">
    <div class="col-12">
        <label class="form-label small fw-semibold">Nama / Model Kendaraan <span class="text-danger">*</span></label>
        <input type="text" name="jenis_mobil" id="form_jenis_mobil" class="form-control input-nama" 
               value="{{ old('jenis_mobil', $armada->jenis_mobil ?? '') }}" 
               placeholder="Contoh: Toyota Innova Zenix" required>
    </div>
    
    <div class="col-6">
        <label class="form-label small fw-semibold">Plat Nomor <span class="text-danger">*</span></label>
        <input type="text" name="plat_nomor" id="form_plat_nomor" class="form-control text-uppercase font-monospace input-plat" 
               value="{{ old('plat_nomor', $armada->plat_nomor ?? '') }}" 
               placeholder="L 1234 AB" required>
    </div>
    <div class="col-6">
        <label class="form-label small fw-semibold">Nomor Lambung <span class="text-danger">*</span></label>
        <input type="text" name="nomor_lambung" id="form_nomor_lambung" class="form-control input-nomor-lambung" 
               value="{{ old('nomor_lambung', $armada->nomor_lambung ?? '') }}" 
               placeholder="Contoh: 123456789" required>
    </div>
    
    <div class="col-6">
        <label class="form-label small fw-semibold">Kapasitas Kursi <span class="text-danger">*</span></label>
        <div class="input-group">
            <input type="number" name="kapasitas" id="form_kapasitas" class="form-control input-kapasitas" 
                   value="{{ old('kapasitas', $armada->kapasitas ?? '') }}" 
                   placeholder="7" min="1" required>
            <span class="input-group-text small bg-light">Org</span>
        </div>
    </div>
    
    <div class="col-6">
        <label class="form-label small fw-semibold">Status Kendaraan <span class="text-danger">*</span></label>
        <select name="status" id="form_status" class="form-select input-status" required>
            <option value="tersedia" @selected(old('status', $armada->status ?? '') == 'tersedia')>Tersedia</option>
            <option value="tidak tersedia" @selected(old('status', $armada->status ?? '') == 'tidak tersedia')>Tidak Tersedia</option>
        </select>
    </div>
</div>
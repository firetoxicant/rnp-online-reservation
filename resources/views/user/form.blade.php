<input type="hidden" name="id" id="form_id" value="{{ $user->id ?? '' }}">

<div class="row g-3">
    <div class="col-12">
        <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control input-name" 
               value="{{ old('name', $user->name ?? '') }}" 
               placeholder="Contoh: Budi Santoso" required>
    </div>
    
    <div class="col-12 col-md-6">
        <label class="form-label small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control input-email" 
               value="{{ old('email', $user->email ?? '') }}" 
               placeholder="budi@example.com" required>
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label small fw-semibold">Role Akses <span class="text-danger">*</span></label>
        <select name="role" class="form-select input-role" required>
            <option value="admin" {{ old('role', $user->role ?? '') == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="sales" {{ old('role', $user->role ?? '') == 'sales' ? 'selected' : '' }}>Sales</option>
        </select>
    </div>
    
    <div class="col-12 col-md-6">
        <label class="form-label small fw-semibold">
            Password 
            <span class="text-danger password-mandatory">*</span>
        </label>
        <input type="password" name="password" class="form-control input-password" 
               placeholder="••••••••">
        <div class="form-text text-muted" style="font-size: 0.7rem;">
            *Minimal 8 karakter. <span class="text-info password-optional-hint d-none">Biarkan kosong jika tidak ingin mengubah password.</span>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select input-role" required>
            <option value="active" {{ old('role', $user->role ?? '') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('role', $user->role ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>
</div>
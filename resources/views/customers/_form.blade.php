{{--
    Form bersama untuk tambah & edit customer.
    Atribut novalidate sengaja dipakai agar pesan validasi yang tampil
    berasal dari respons 422 REST API, bukan dari validasi browser.
--}}
<form id="customer-form" novalidate>
    <div class="mb-3">
        <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="name" name="name" maxlength="255" autocomplete="off">
        <div class="invalid-feedback" data-error-for="name"></div>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" class="form-control" id="email" name="email" maxlength="255" autocomplete="off">
        <div class="invalid-feedback" data-error-for="email"></div>
    </div>

    <div class="mb-3">
        <label for="phone_number" class="form-label">No. HP <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="phone_number" name="phone_number" maxlength="20" autocomplete="off">
        <div class="invalid-feedback" data-error-for="phone_number"></div>
    </div>

    <div class="mb-3">
        <label for="address" class="form-label">Alamat</label>
        <textarea class="form-control" id="address" name="address" rows="3"></textarea>
        <div class="invalid-feedback" data-error-for="address"></div>
    </div>

    <p class="small text-muted">Kolom bertanda <span class="text-danger">*</span> wajib diisi.</p>

    <div class="d-flex gap-2">
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary" id="submit-btn">Simpan</button>
    </div>
</form>

@push('scripts')
<script>
    const form = document.getElementById('customer-form');
    const submitBtn = document.getElementById('submit-btn');

    function getFormData() {
        const data = Object.fromEntries(new FormData(form));
        // Alamat opsional: kirim null jika kosong.
        if (!data.address || !data.address.trim()) data.address = null;
        return data;
    }

    function clearErrors() {
        form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
        form.querySelectorAll('[data-error-for]').forEach((el) => (el.textContent = ''));
    }

    // Tampilkan error validasi (respons 422 dari API) di bawah masing-masing input.
    function showErrors(errors = {}) {
        Object.entries(errors).forEach(([field, messages]) => {
            form.elements[field]?.classList.add('is-invalid');
            const box = form.querySelector(`[data-error-for="${field}"]`);
            if (box) box.textContent = messages[0];
        });
        form.querySelector('.is-invalid')?.focus();
    }

    async function submitForm(url, method, redirectStatus) {
        clearErrors();
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';

        const { ok, status, body } = await api(url, { method, body: JSON.stringify(getFormData()) });

        if (ok) {
            location.href = `${WEB_URL}?status=${redirectStatus}`;
            return;
        }

        submitBtn.disabled = false;
        submitBtn.textContent = 'Simpan';

        if (status === 422) {
            showErrors(body.errors);
            showAlert('Periksa kembali isian form.', 'danger');
            return;
        }
        showAlert(body?.message || 'Terjadi kesalahan, silakan coba lagi.', 'danger');
    }
</script>
@endpush

@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-3">Edit Customer</h4>
                @include('customers._form')
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const customerId = @json($id);
    const customerUrl = `${API_URL}/${customerId}`;
    const fields = ['name', 'email', 'phone_number', 'address'];

    function setFormDisabled(disabled) {
        form.querySelectorAll('input, textarea, button').forEach((el) => (el.disabled = disabled));
    }

    // Isi form otomatis dengan data customer dari API.
    (async () => {
        setFormDisabled(true);
        const { ok, status, body } = await api(customerUrl);

        if (!ok) {
            showAlert(status === 404 ? 'Customer tidak ditemukan.' : (body?.message || 'Gagal memuat data customer.'), 'danger');
            return;
        }

        fields.forEach((field) => (form.elements[field].value = body.data[field] ?? ''));
        setFormDisabled(false);
    })();

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        submitForm(customerUrl, 'PUT', 'updated');
    });
</script>
@endpush

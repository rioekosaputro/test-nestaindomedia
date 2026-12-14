@extends('layouts.app')

@section('title', 'Tambah Customer')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-3">Tambah Customer</h4>
                @include('customers._form')
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        submitForm(API_URL, 'POST', 'created');
    });
</script>
@endpush

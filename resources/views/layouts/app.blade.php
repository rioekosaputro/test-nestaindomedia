<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Customer Management') | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('customers.index') }}">Customer Management</a>
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="{{ route('customers.index') }}">Daftar Customer</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('customers.create') }}">Tambah Customer</a></li>
        </ul>
    </div>
</nav>

<main class="container pb-5">
    <div id="alert-box"></div>
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const API_URL = '{{ url('/api/customers') }}';
    const WEB_URL = '{{ url('/customers') }}';

    // helper fetch ke api
    async function api(url, options = {}) {
        try {
            const res = await fetch(url, {
                ...options,
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    ...(options.headers || {}),
                },
            });
            const body = await res.json().catch(() => null);
            return { ok: res.ok, status: res.status, body };
        } catch (error) {
            return { ok: false, status: 0, body: { message: 'Tidak dapat terhubung ke server' } };
        }
    }

    // escape html
    function e(value) {
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };
        return String(value ?? '').replace(/[&<>"']/g, (char) => map[char]);
    }

    function showAlert(message, type = 'success') {
        document.getElementById('alert-box').innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${e(message)}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>`;
    }

    // flash message dari ?status=
    (() => {
        const flash = {
            created: 'Customer berhasil ditambahkan',
            updated: 'Customer berhasil diperbarui',
        };
        const params = new URLSearchParams(location.search);
        const status = params.get('status');
        if (flash[status]) {
            showAlert(flash[status]);
            params.delete('status');
            const query = params.toString();
            history.replaceState(null, '', location.pathname + (query ? `?${query}` : ''));
        }
    })();
</script>
@stack('scripts')
</body>
</html>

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
    // Endpoint REST API (Bagian 1). Semua data halaman ini diambil lewat endpoint ini.
    const API_URL = '{{ url('/api/customers') }}';
    const WEB_URL = '{{ url('/customers') }}';

    // Pembungkus fetch: selalu minta JSON, kembalikan { ok, status, body }.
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

    // Escape HTML untuk mencegah XSS saat merender data dari API.
    function e(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }

    function showAlert(message, type = 'success') {
        document.getElementById('alert-box').innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${e(message)}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>`;
    }

    // Pesan sukses setelah redirect, dibawa lewat query string ?status=created|updated.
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

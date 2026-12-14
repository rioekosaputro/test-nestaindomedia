@extends('layouts.app')

@section('title', 'Daftar Customer')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Daftar Customer</h4>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">+ Tambah Customer</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width: 60px">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th class="text-end" style="width: 150px">Aksi</th>
                </tr>
            </thead>
            <tbody id="customer-rows">
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">
                        <span class="spinner-border spinner-border-sm me-2"></span>Memuat data...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <small id="page-info" class="text-muted"></small>
        <nav aria-label="Navigasi halaman">
            <ul class="pagination pagination-sm mb-0" id="pagination"></ul>
        </nav>
    </div>
</div>

{{-- Modal konfirmasi hapus --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Yakin ingin menghapus customer <strong id="delete-name"></strong>?
                Data yang sudah dihapus tidak dapat dikembalikan.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirm-delete">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const PER_PAGE = 10;
    const tbody = document.getElementById('customer-rows');
    const pagination = document.getElementById('pagination');
    const pageInfo = document.getElementById('page-info');
    const deleteModal = new bootstrap.Modal('#deleteModal');
    const confirmDeleteBtn = document.getElementById('confirm-delete');

    let currentPage = Math.max(parseInt(new URLSearchParams(location.search).get('page'), 10) || 1, 1);
    let deleteId = null;

    function messageRow(html, cls = 'text-muted') {
        tbody.innerHTML = `<tr><td colspan="6" class="text-center py-4 ${cls}">${html}</td></tr>`;
    }

    async function loadCustomers(page = 1) {
        const { ok, body } = await api(`${API_URL}?page=${page}&per_page=${PER_PAGE}`);

        if (!ok) {
            messageRow(e(body?.message || 'Gagal memuat data customer'), 'text-danger');
            pagination.innerHTML = '';
            pageInfo.textContent = '';
            return;
        }

        const { data, meta } = body;

        // Halaman kosong (misalnya setelah menghapus data terakhir di halaman itu): mundur satu halaman.
        if (data.length === 0 && meta.current_page > 1) {
            return loadCustomers(Math.min(meta.current_page - 1, meta.last_page));
        }

        currentPage = meta.current_page;
        history.replaceState(null, '', currentPage > 1 ? `?page=${currentPage}` : location.pathname);

        if (data.length === 0) {
            messageRow('Belum ada data customer.');
        } else {
            tbody.innerHTML = data.map((c, i) => `
                <tr>
                    <td>${meta.from + i}</td>
                    <td>${e(c.name)}</td>
                    <td>${e(c.email)}</td>
                    <td>${e(c.phone_number)}</td>
                    <td>${c.address ? e(c.address) : '<span class="text-muted">-</span>'}</td>
                    <td class="text-end text-nowrap">
                        <a href="${WEB_URL}/${c.id}/edit" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger btn-delete"
                                data-id="${c.id}" data-name="${e(c.name)}">Hapus</button>
                    </td>
                </tr>`).join('');
        }

        pageInfo.textContent = meta.total
            ? `Menampilkan ${meta.from}–${meta.to} dari ${meta.total} data`
            : '';
        renderPagination(meta);
    }

    function renderPagination({ current_page: current, last_page: last }) {
        if (last <= 1) {
            pagination.innerHTML = '';
            return;
        }

        const item = (page, label, { disabled = false, active = false } = {}) => `
            <li class="page-item ${disabled ? 'disabled' : ''} ${active ? 'active' : ''}">
                <a class="page-link" href="#" ${disabled || active ? '' : `data-page="${page}"`}>${label}</a>
            </li>`;
        const ellipsis = '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>';

        // Tampilkan halaman pertama, terakhir, dan 2 halaman di sekitar halaman aktif.
        let html = item(current - 1, '&laquo; Sebelumnya', { disabled: current === 1 });
        let previous = 0;
        for (let p = 1; p <= last; p++) {
            if (p !== 1 && p !== last && Math.abs(p - current) > 2) continue;
            if (p - previous > 1) html += ellipsis;
            html += item(p, p, { active: p === current });
            previous = p;
        }
        html += item(current + 1, 'Berikutnya &raquo;', { disabled: current === last });

        pagination.innerHTML = html;
    }

    pagination.addEventListener('click', (event) => {
        const link = event.target.closest('a.page-link');
        if (!link) return;
        event.preventDefault();
        if (link.dataset.page) loadCustomers(Number(link.dataset.page));
    });

    tbody.addEventListener('click', (event) => {
        const button = event.target.closest('.btn-delete');
        if (!button) return;
        deleteId = button.dataset.id;
        document.getElementById('delete-name').textContent = button.dataset.name;
        deleteModal.show();
    });

    confirmDeleteBtn.addEventListener('click', async () => {
        confirmDeleteBtn.disabled = true;
        const { ok, body } = await api(`${API_URL}/${deleteId}`, { method: 'DELETE' });
        confirmDeleteBtn.disabled = false;
        deleteModal.hide();

        showAlert(ok ? body.message : (body?.message || 'Gagal menghapus customer'), ok ? 'success' : 'danger');
        loadCustomers(currentPage);
    });

    loadCustomers(currentPage);
</script>
@endpush

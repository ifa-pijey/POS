@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-3">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Daftar Customer</h4>
            <button onclick="openAddModal()" class="btn btn-primary btn-sm">
                <i class="ri-add-line"></i> Tambah Customer
            </button>
        </div>

        <div class="card-body">
            <div id="notification"></div>

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="customerTable">
                        @foreach($customers as $index => $customer)
                        <tr id="row-{{ $customer->id }}">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->category->name ?? '-' }}</td>
                            <td>
                                <button onclick="openEditModal({{ $customer->id }})" class="btn btn-warning btn-sm">
                                    <i class="ri-edit-line"></i>
                                </button>
                                <button onclick="deleteCustomer({{ $customer->id }})" class="btn btn-danger btn-sm">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal --}}
<div class="modal fade" id="customerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="customerForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah Customer</h5>
                    <button type="button" class="btn-close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="customer_id">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Telepon</label>
                        <input type="text" id="phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="customer_category_id" class="form-label">Kategori Customer</label>
                        <select id="customer_category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const modalEl = new bootstrap.Modal(document.getElementById('customerModal'));
    const form = document.getElementById('customerForm');
    const notification = document.getElementById('notification');

    // ✅ TAMBAHKAN FUNGSI INI
    function openAddModal() {
        document.getElementById('modalTitle').textContent = 'Tambah Customer';
        document.getElementById('customer_id').value = '';
        document.getElementById('name').value = '';
        document.getElementById('email').value = '';
        document.getElementById('phone').value = '';
        document.getElementById('customer_category_id').value = '';
        modalEl.show();
    }

    function openEditModal(id) {
        fetch(`/customers/${id}`)
            .then(res => {
                if (!res.ok) {
                    throw new Error(`HTTP error! status: ${res.status}`);
                }
                return res.json();
            })
            .then(data => {
                document.getElementById('modalTitle').textContent = 'Edit Customer';
                document.getElementById('customer_id').value = data.id;
                document.getElementById('name').value = data.name;
                document.getElementById('email').value = data.email;
                document.getElementById('phone').value = data.phone;
                document.getElementById('customer_category_id').value = data.customer_category_id;
                modalEl.show();
            })
            .catch(err => {
                console.error('Error:', err);
                showNotification('Gagal memuat data customer', 'danger');
            });
    }

    // ✅ TAMBAHKAN FUNGSI INI
    function closeModal() {
        modalEl.hide();
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('customer_id').value;
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const customer_category_id = document.getElementById('customer_category_id').value;

        const url = id ? `/customers/${id}` : '/customers';
        const method = id ? 'PUT' : 'POST';

        fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    name,
                    email,
                    phone,
                    customer_category_id
                })
            })
            .then(res => {
                if (!res.ok) {
                    throw new Error(`HTTP error! status: ${res.status}`);
                }
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    showNotification(data.success);
                    updateTableRow(data.customer, !!id);
                    closeModal();
                } else {
                    showNotification(data.error || 'Terjadi kesalahan', 'danger');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showNotification('Gagal menyimpan data', 'danger');
            });
    });

    function deleteCustomer(id) {
        if (!confirm('Yakin mau hapus customer ini?')) return;
        fetch(`/customers/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => {
                if (!res.ok) {
                    throw new Error(`HTTP error! status: ${res.status}`);
                }
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    showNotification(data.success);
                    document.getElementById('row-' + id).remove();
                } else {
                    showNotification(data.error || 'Terjadi kesalahan', 'danger');
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showNotification('Gagal menghapus customer', 'danger');
            });
    }

    function showNotification(message, type = 'success') {
        notification.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`;
        setTimeout(() => notification.innerHTML = '', 3000);
    }

    function updateTableRow(customer, isUpdate) {
        let table = document.getElementById('customerTable');
        let rowHtml = `
            <td>${customer.id}</td>
            <td>${customer.name}</td>
            <td>${customer.email || '-'}</td>
            <td>${customer.phone || '-'}</td>
            <td>${customer.category_name || '-'}</td>
            <td>
                <button onclick="openEditModal(${customer.id})" class="btn btn-warning btn-sm">
                    <i class="ri-edit-line"></i>
                </button>
                <button onclick="deleteCustomer(${customer.id})" class="btn btn-danger btn-sm">
                    <i class="ri-delete-bin-line"></i>
                </button>
            </td>
        `;
        if (isUpdate) {
            document.getElementById('row-' + customer.id).innerHTML = rowHtml;
        } else {
            let row = document.createElement('tr');
            row.id = 'row-' + customer.id;
            row.innerHTML = rowHtml;
            table.appendChild(row);
        }
    }
</script>
@endsection
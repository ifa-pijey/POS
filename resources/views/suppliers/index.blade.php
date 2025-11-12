@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-3">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Daftar Supplier</h4>
            <button onclick="openAddModal()" class="btn btn-primary btn-sm">
                <i class="ri-add-line"></i> Tambah Supplier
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
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="supplierTable">
                        @foreach($suppliers as $index => $supplier)
                        <tr id="row-{{ $supplier->id }}">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $supplier->name }}</td>
                            <td>{{ $supplier->email }}</td>
                            <td>{{ $supplier->phone }}</td>
                            <td>{{ $supplier->address }}</td>
                            <td>
                                <button onclick="openEditModal({{ $supplier->id }})" class="btn btn-warning btn-sm">
                                    <i class="ri-edit-line"></i>
                                </button>
                                <button onclick="deleteSupplier({{ $supplier->id }})" class="btn btn-danger btn-sm">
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
<div class="modal fade" id="supplierModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="supplierForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah Supplier</h5>
                    <button type="button" class="btn-close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="supplier_id">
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
                        <label for="address" class="form-label">Alamat</label>
                        <textarea id="address" class="form-control" rows="2"></textarea>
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
    const modalEl = new bootstrap.Modal(document.getElementById('supplierModal'));
    const form = document.getElementById('supplierForm');
    const notification = document.getElementById('notification');

    function openAddModal() {
        document.getElementById('modalTitle').textContent = 'Tambah Supplier';
        document.getElementById('supplier_id').value = '';
        document.getElementById('name').value = '';
        document.getElementById('email').value = '';
        document.getElementById('phone').value = '';
        document.getElementById('address').value = '';
        modalEl.show();
    }

    function openEditModal(id) {
        fetch(`/suppliers/${id}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('modalTitle').textContent = 'Edit Supplier';
                document.getElementById('supplier_id').value = data.id;
                document.getElementById('name').value = data.name;
                document.getElementById('email').value = data.email;
                document.getElementById('phone').value = data.phone;
                document.getElementById('address').value = data.address;
                modalEl.show();
            });
    }

    function closeModal() {
        modalEl.hide();
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('supplier_id').value;
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const address = document.getElementById('address').value;

        const url = id ? `/suppliers/${id}` : '/suppliers';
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
                    address
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.success);
                    updateTableRow(data.supplier, !!id);
                    closeModal();
                } else {
                    showNotification(data.error || 'Terjadi kesalahan', 'danger');
                }
            });
    });

    function deleteSupplier(id) {
        if (!confirm('Yakin mau hapus supplier ini?')) return;
        fetch(`/suppliers/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.success);
                    document.getElementById('row-' + id).remove();
                } else {
                    showNotification(data.error || 'Terjadi kesalahan', 'danger');
                }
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

    function updateTableRow(supplier, isUpdate) {
        let table = document.getElementById('supplierTable');
        let rowHtml = `
            <td>${supplier.id}</td>
            <td>${supplier.name}</td>
            <td>${supplier.email || '-'}</td>
            <td>${supplier.phone || '-'}</td>
            <td>${supplier.address || '-'}</td>
            <td>
                <button onclick="openEditModal(${supplier.id})" class="btn btn-warning btn-sm">
                    <i class="ri-edit-line"></i>
                </button>
                <button onclick="deleteSupplier(${supplier.id})" class="btn btn-danger btn-sm">
                    <i class="ri-delete-bin-line"></i>
                </button>
            </td>
        `;
        if (isUpdate) {
            document.getElementById('row-' + supplier.id).innerHTML = rowHtml;
        } else {
            let row = document.createElement('tr');
            row.id = 'row-' + supplier.id;
            row.innerHTML = rowHtml;
            table.appendChild(row);
        }
    }
</script>
@endsection
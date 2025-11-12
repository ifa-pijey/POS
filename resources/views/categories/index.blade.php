@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-3">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Daftar Kategori</h4>
            <button onclick="openAddModal()" class="btn btn-primary btn-sm">
                <i class="ri-add-line"></i> Tambah Kategori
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
                            <th>Slug</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="categoryTable">
                        @foreach($categories as $index => $category)
                        <tr id="row-{{ $category->id }}">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->slug }}</td>
                            <td>{{ $category->description }}</td>
                            <td>
                                <button onclick="openEditModal({{ $category->id }})" class="btn btn-warning btn-sm">
                                    <i class="ri-edit-line"></i>
                                </button>
                                <button onclick="deleteCategory({{ $category->id }})" class="btn btn-danger btn-sm">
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
<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="categoryForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah Kategori</h5>
                    <button type="button" class="btn-close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="category_id">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" id="slug" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea id="description" class="form-control"></textarea>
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
    const modalEl = new bootstrap.Modal(document.getElementById('categoryModal'));
    const form = document.getElementById('categoryForm');
    const notification = document.getElementById('notification');

    function openAddModal() {
        document.getElementById('modalTitle').textContent = 'Tambah Kategori';
        document.getElementById('category_id').value = '';
        document.getElementById('name').value = '';
        document.getElementById('slug').value = '';
        document.getElementById('description').value = '';
        modalEl.show();
    }

    function openEditModal(id) {
        fetch(`/categories/${id}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('modalTitle').textContent = 'Edit Kategori';
                document.getElementById('category_id').value = data.id;
                document.getElementById('name').value = data.name;
                document.getElementById('slug').value = data.slug;
                document.getElementById('description').value = data.description;
                modalEl.show();
            });
    }

    function closeModal() {
        modalEl.hide();
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('category_id').value;
        const name = document.getElementById('name').value;
        const slug = document.getElementById('slug').value;
        const description = document.getElementById('description').value;

        const url = id ? `/categories/${id}` : '/categories';
        const method = id ? 'PUT' : 'POST';

        fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    name,
                    slug,
                    description
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.success);
                    updateTableRow(data.category, !!id);
                    closeModal();
                } else {
                    showNotification(data.error || 'Terjadi kesalahan', 'danger');
                }
            });
    });

    function deleteCategory(id) {
        if (!confirm('Yakin mau hapus kategori ini?')) return;
        fetch(`/categories/${id}`, {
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

    function updateTableRow(category, isUpdate) {
        let table = document.getElementById('categoryTable');
        let rowHtml = `
            <td>${category.id}</td>
            <td>${category.name}</td>
            <td>${category.slug}</td>
            <td>${category.description}</td>
            <td>
                <button onclick="openEditModal(${category.id})" class="btn btn-warning btn-sm">
                    <i class="ri-edit-line"></i>
                </button>
                <button onclick="deleteCategory(${category.id})" class="btn btn-danger btn-sm">
                    <i class="ri-delete-bin-line"></i>
                </button>
            </td>
        `;
        if (isUpdate) {
            document.getElementById('row-' + category.id).innerHTML = rowHtml;
        } else {
            let row = document.createElement('tr');
            row.id = 'row-' + category.id;
            row.innerHTML = rowHtml;
            table.appendChild(row);
        }
    }
</script>
@endsection
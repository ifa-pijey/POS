@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Daftar Produk</h4>
            <button onclick="openAddModal()" class="btn btn-primary">
                <i class="ri-add-line"></i> Tambah Produk
            </button>
        </div>

        <div class="card-body">
            {{-- Notifikasi --}}
            <div id="notification"></div>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="productTable">
                        @foreach($products as $index => $product)
                        <tr id="row-{{ $product->id }}">
                            <td>{{ $index + 1 }}</td>

                            {{-- kolom gambar produk --}}
                            <td>
                                @if($product->mainImage && $product->mainImage->image)
                                <img src="{{ asset('image/' . $product->mainImage->image) }}" alt="Gambar Produk" width="60" class="rounded">
                                @else
                                <span class="text-muted">No image</span>
                                @endif
                            </td>

                            <td>{{ $product->product_code }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name ?? '-' }}</td>

                            {{-- kolom harga produk --}}
                            <td>
                                @if($product->baseUnit && $product->baseUnit->price_before_discount)
                                Rp{{ number_format($product->baseUnit->price_before_discount, 0, ',', '.') }}
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                <span class="badge {{ $product->status_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $product->status_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                            <td>
                                <button onclick="openEditModal({{ $product->id }})" class="btn btn-sm btn-warning me-1">
                                    <i class="ri-edit-2-line"></i>
                                </button>
                                <button onclick="deleteProduct({{ $product->id }})" class="btn btn-sm btn-danger">
                                    <i class="ri-delete-bin-6-line"></i>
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

{{-- Modal Add/Edit --}}
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel">Tambah Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="productForm" enctype="multipart/form-data">

                    @csrf
                    <input type="hidden" id="product_id">

                    <div class="mb-3">
                        <label for="image" class="form-label">Gambar Produk</label>
                        <input type="file" class="form-control" id="image" accept="image/*">
                        <div id="imagePreview" class="mt-2 text-center"></div>
                        <small class="text-muted">Format: JPG, PNG, JPEG. Max 2MB.</small>
                    </div>

                    <div class="mb-3">
                        <label for="product_code" class="form-label">Kode Produk</label>
                        <input type="text" class="form-control" id="product_code">
                    </div>

                    <div class="mb-3">
                        <label for="barcode" class="form-label">Barcode</label>
                        <input type="text" class="form-control" id="barcode">
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="name">
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" class="form-control" id="slug">
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select class="form-select" id="category_id">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description" rows="2"></textarea>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="status_active" checked>
                        <label class="form-check-label" for="status_active">Aktif</label>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Script CRUD --}}
<script>
    const modal = new bootstrap.Modal(document.getElementById('productModal'));
    const form = document.getElementById('productForm');
    const notification = document.getElementById('notification');
    const inputImage = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const submitBtn = document.querySelector('#productForm button[type="submit"]');

    function showNotification(message, type = 'success') {
        notification.innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;
        setTimeout(() => notification.innerHTML = '', 4000);
    }

    document.getElementById('name').addEventListener('input', function() {
        document.getElementById('slug').value = this.value
            .toLowerCase()
            .replace(/\s+/g, '-')
            .replace(/[^\w\-]+/g, '');
    });

    inputImage.addEventListener('change', function() {
        const file = this.files[0];
        if (!file) {
            imagePreview.innerHTML = '';
            return;
        }
        if (!file.type.startsWith('image/')) {
            imagePreview.innerHTML = '<span class="text-danger">File bukan gambar</span>';
            return;
        }
        const reader = new FileReader();
        reader.onload = e => {
            imagePreview.innerHTML = `<img src="${e.target.result}" width="120" class="rounded mt-2">`;
        };
        reader.readAsDataURL(file);
    });

    function openAddModal() {
        form.reset();
        document.getElementById('product_id').value = '';
        document.getElementById('productModalLabel').textContent = 'Tambah Produk';
        inputImage.value = '';
        imagePreview.innerHTML = '';
        modal.show();
    }

    function openEditModal(id) {
        fetch(`/products/${id}`)
            .then(res => {
                if (!res.ok) throw new Error('Gagal ambil data produk');
                return res.json();
            })
            .then(data => {
                document.getElementById('productModalLabel').textContent = 'Edit Produk';
                document.getElementById('product_id').value = data.id;
                document.getElementById('product_code').value = data.product_code || '';
                document.getElementById('barcode').value = data.barcode || '';
                document.getElementById('name').value = data.name || '';
                document.getElementById('slug').value = data.slug || '';
                document.getElementById('category_id').value = data.category_id || '';
                document.getElementById('description').value = data.description || '';
                document.getElementById('status_active').checked = !!data.status_active;

                const img = data.mainImage || data.main_image;
                if (img && img.image) {
                    imagePreview.innerHTML = `<img src="/image/${img.image}" width="120" class="rounded mt-2">`;
                } else {
                    imagePreview.innerHTML = '<span class="text-muted">No image</span>';
                }
                inputImage.value = '';
                modal.show();
            })
            .catch(err => {
                showNotification(err.message || 'Gagal ambil data produk', 'danger');
            });
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        submitBtn.setAttribute('disabled', 'disabled');
        submitBtn.innerHTML = 'Menyimpan...';

        const id = document.getElementById('product_id').value;
        const url = id ? `/products/${id}` : '/products';

        const formData = new FormData();
        if (id) formData.append('_method', 'PUT');

        formData.append('product_code', document.getElementById('product_code').value);
        formData.append('barcode', document.getElementById('barcode').value);
        formData.append('name', document.getElementById('name').value);
        formData.append('slug', document.getElementById('slug').value);
        formData.append('category_id', document.getElementById('category_id').value);
        formData.append('description', document.getElementById('description').value);
        formData.append('status_active', document.getElementById('status_active').checked ? 1 : 0);

        const file = inputImage.files[0];
        if (file) {
            formData.append('image', file);
        }

        fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(res => {
                if (res.status === 422) return res.json().then(j => Promise.reject({
                    type: 'validation',
                    data: j
                }));
                if (!res.ok) return res.json().then(j => Promise.reject({
                    type: 'server',
                    data: j
                }));
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    showNotification(data.success, 'success');
                    updateTableRow(data.product, !!id);
                    modal.hide();
                } else {
                    showNotification(data.error || 'Terjadi kesalahan', 'danger');
                }
            })
            .catch(err => {
                if (err && err.type === 'validation') {
                    const msgs = Object.values(err.data.errors || {}).flat().join('<br>');
                    showNotification(msgs || 'Validasi error', 'danger');
                } else if (err && err.type === 'server' && err.data && err.data.message) {
                    showNotification(err.data.message || 'Server error', 'danger');
                } else {
                    showNotification('Gagal terhubung ke server', 'danger');
                }
            })
            .finally(() => {
                submitBtn.removeAttribute('disabled');
                submitBtn.innerHTML = 'Simpan';
            });
    });

    function deleteProduct(id) {
        if (!confirm('Yakin mau hapus produk ini?')) return;
        fetch(`/products/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.success);
                    const row = document.getElementById('row-' + id);
                    if (row) row.remove();
                } else {
                    showNotification(data.error || 'Terjadi kesalahan', 'danger');
                }
            })
            .catch(() => showNotification('Gagal terhubung ke server', 'danger'));
    }

    function updateTableRow(product, isUpdate) {
        const mainImg = product.mainImage || product.main_image;
        const baseUnit = product.base_unit || product.baseUnit;

        const rows = document.querySelectorAll('#productTable tr');
        const no = rows.length + (isUpdate ? 0 : 1);

        const rowHtml = `
        <td>${no}</td>
        <td>${ mainImg && mainImg.image ? `<img src="/image/${mainImg.image}" width="60" class="rounded">` : '<span class="text-muted">No image</span>' }</td>
        <td>${product.product_code || ''}</td>
        <td>${product.name || ''}</td>
        <td>${(product.category && (product.category.name || product.category)) || '-'}</td>
        <td>${(baseUnit && baseUnit.price_before_discount) ? 'Rp' + Number(baseUnit.price_before_discount).toLocaleString('id-ID') : '<span class="text-muted">-</span>'}</td>
        <td><span class="badge ${product.status_active ? 'bg-success' : 'bg-danger'}">${product.status_active ? 'Aktif' : 'Tidak Aktif'}</span></td>
        <td>
            <button onclick="openEditModal(${product.id})" class="btn btn-sm btn-warning me-1"><i class="ri-edit-2-line"></i></button>
            <button onclick="deleteProduct(${product.id})" class="btn btn-sm btn-danger"><i class="ri-delete-bin-6-line"></i></button>
        </td>
    `;

        if (isUpdate) {
            const row = document.getElementById('row-' + product.id);
            if (row) row.innerHTML = rowHtml;
        } else {
            const row = document.createElement('tr');
            row.id = 'row-' + product.id;
            row.innerHTML = rowHtml;
            document.getElementById('productTable').appendChild(row);
        }
    }
</script>

@endsection
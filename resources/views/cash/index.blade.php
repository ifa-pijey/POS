@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-3">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Data Kas</h4>
            <button class="btn btn-primary btn-sm" id="btnAdd">+ Tambah</button>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="cashTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal" tabindex="-1" id="cashModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Data</h5>
                <button type="button" class="btn-close" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="cashId">
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" id="name" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Jumlah</label>
                    <input type="number" id="amount" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal()">Batal</button>
                <button class="btn btn-primary" id="btnSave">Simpan</button>
            </div>
        </div>
    </div>
</div>

<script>
    function loadData() {
        fetch("{{ route('cash.data') }}")
            .then(response => response.json())
            .then(data => {
                const tbody = document.querySelector("#cashTable tbody");
                tbody.innerHTML = "";
                data.forEach(item => {
                    tbody.innerHTML += `
                        <tr>
                            <td>${item.id}</td>
                            <td>${item.name}</td>
                            <td>${item.amount}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-warning me-1" title="Edit"
                                    onclick="editData(${item.id}, '${item.name}', ${item.amount})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" title="Hapus"
                                    onclick="deleteData(${item.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
            });
    }

    function openModal() {
        document.getElementById('cashModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('cashModal').style.display = 'none';
        document.getElementById('cashId').value = '';
        document.getElementById('name').value = '';
        document.getElementById('amount').value = '';
        document.getElementById('modalTitle').innerText = 'Tambah Data';
    }

    document.getElementById('btnAdd').addEventListener('click', openModal);

    document.getElementById('btnSave').addEventListener('click', () => {
        const id = document.getElementById('cashId').value;
        const name = document.getElementById('name').value;
        const amount = document.getElementById('amount').value;

        const url = id ? `/cash/update/${id}` : `{{ route('cash.store') }}`;
        const method = id ? 'PUT' : 'POST';

        fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    name,
                    amount
                })
            })
            .then(res => res.json())
            .then(() => {
                closeModal();
                loadData();
            });
    });

    function editData(id, name, amount) {
        document.getElementById('cashId').value = id;
        document.getElementById('name').value = name;
        document.getElementById('amount').value = amount;
        document.getElementById('modalTitle').innerText = 'Edit Data';
        openModal();
    }

    function deleteData(id) {
        if (confirm('Yakin mau hapus data ini?')) {
            fetch(`/cash/delete/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(res => res.json())
                .then(() => loadData());
        }
    }

    document.addEventListener('DOMContentLoaded', loadData);
</script>

<style>
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.4);
        justify-content: center;
        align-items: center;
    }

    .modal-dialog {
        background: white;
        border-radius: 8px;
        overflow: hidden;
    }
</style>
@endsection
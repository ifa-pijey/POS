@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-3">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Data Transaksi</h4>
            <button class="btn btn-primary btn-sm" id="btnAdd">
                <i class="fas fa-plus"></i>
            </button>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="transactionTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Transaksi</th>
                        <th>Kategori</th>
                        <th>Kas</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        loadData();
    });

    function loadData() {
        $.ajax({
            url: "{{ url('/transactions/data') }}",
            type: "GET",
            dataType: "json",
            success: function(response) {
                let rows = '';
                response.forEach((data, index) => {
                    rows += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${data.date}</td>
                        <td>${data.name}</td>
                        <td>${data.category}</td>
                        <td>${data.cash}</td>
                        <td>Rp ${parseFloat(data.amount).toLocaleString('id-ID')}</td>
                        <td>
                            <button class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                `;
                });
                $('#transactionTable tbody').html(rows);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                alert('Gagal memuat data!');
            }
        });
    }
</script>
@endpush
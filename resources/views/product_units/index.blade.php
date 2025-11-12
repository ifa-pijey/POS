@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Product Units</h4>
    <button class="btn btn-primary mb-3" id="btnAdd">+ Tambah Product Unit</button>

    <div class="table-responsive">
        <table id="productUnitTable" class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Product</th>
                    <th>Unit</th>
                    <th>Conversion</th>
                    <th>Purchase</th>
                    <th>Cost</th>
                    <th>Price</th>
                    <th>Base</th>
                    <th>Note</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="productUnitModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="productUnitForm">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Product Unit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id" name="id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Produk</label>
                            <select name="product_id" id="product_id" class="form-select">
                                @foreach(\App\Models\Product::all() as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Unit</label>
                            <select name="unit_id" id="unit_id" class="form-select">
                                @foreach(\App\Models\Unit::all() as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Conversion</label>
                            <input type="number" name="conversion_factor" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Purchase Price</label>
                            <input type="number" name="purchase_price" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Cost Price</label>
                            <input type="number" name="cost_price" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Price Before Discount</label>
                            <input type="number" name="price_before_discount" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Base Unit?</label>
                            <select name="is_base" class="form-select">
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label>Note</label>
                            <textarea name="note" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(function() {
        var table = $('#productUnitTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('product_units.data') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'product',
                    name: 'product'
                },
                {
                    data: 'unit',
                    name: 'unit'
                },
                {
                    data: 'conversion_factor',
                    name: 'conversion_factor'
                },
                {
                    data: 'purchase_price',
                    name: 'purchase_price'
                },
                {
                    data: 'cost_price',
                    name: 'cost_price'
                },
                {
                    data: 'price_before_discount',
                    name: 'price_before_discount'
                },
                {
                    data: 'is_base',
                    name: 'is_base'
                },
                {
                    data: 'note',
                    name: 'note'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
            ]
        });

        // Tambah data
        $('#btnAdd').click(function() {
            $('#productUnitForm')[0].reset();
            $('#id').val('');
            $('#productUnitModal .modal-title').text('Tambah Product Unit');
            $('#productUnitModal').modal('show');
        });

        // Simpan data
        $('#productUnitForm').submit(function(e) {
            e.preventDefault();
            var id = $('#id').val();
            var url = id ? `/product_units/${id}` : `{{ route('product_units.store') }}`;
            var method = id ? 'PUT' : 'POST';
            $.ajax({
                url: url,
                type: method,
                data: $(this).serialize(),
                success: function(res) {
                    $('#productUnitModal').modal('hide');
                    table.ajax.reload();
                    alert('Data berhasil disimpan!');
                },
                error: function(err) {
                    alert('Terjadi kesalahan, periksa kembali input!');
                }
            });
        });
    });

    function deleteData(id) {
        if (confirm('Yakin ingin hapus data ini?')) {
            $.ajax({
                url: `/product_units/${id}`,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function() {
                    $('#productUnitTable').DataTable().ajax.reload();
                    alert('Data berhasil dihapus!');
                }
            });
        }
    }
</script>
@endpush
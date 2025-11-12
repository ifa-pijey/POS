@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="card-title">Product Images</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addImageModal">
            <i class="bi bi-plus-circle me-1"></i> Add Image
        </button>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Image</th>
                        <th>Description</th>
                        <th>Sort Order</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($images as $img)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($img->product)
                            <a href="{{ route('products.show', $img->product->id) }}" class="text-decoration-none fw-semibold">
                                {{ $img->product->name }}
                            </a>
                            @else
                            <span class="text-muted fst-italic">No Product</span>
                            @endif
                        </td>
                        <td>
                            @if ($img->image && file_exists(public_path('image/' . $img->image)))
                            <img src="{{ asset('image/' . $img->image) }}" width="60" height="60" class="rounded">
                            @else
                            <span class="text-muted fst-italic">No Image</span>
                            @endif
                        </td>
                        <td>{{ $img->description }}</td>
                        <td>{{ $img->sort_order }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                {{-- EDIT ICON --}}
                                <button class="btn btn-sm btn-warning" title="Edit" data-bs-toggle="modal" data-bs-target="#editImageModal{{ $img->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                {{-- DELETE ICON --}}
                                <form action="{{ route('product-images.destroy', $img->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this image?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    {{-- MODAL EDIT --}}
                    <div class="modal fade" id="editImageModal{{ $img->id }}" tabindex="-1" aria-labelledby="editImageModalLabel{{ $img->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('product-images.update', $img->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editImageModalLabel{{ $img->id }}">Edit Product Image</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="product_id" class="form-label">Product</label>
                                        <select name="product_id" class="form-select">
                                            @foreach(App\Models\Product::all() as $product)
                                            <option value="{{ $product->id }}" {{ $img->product_id == $product->id ? 'selected' : '' }}>
                                                {{ $product->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="image" class="form-label">Image</label>
                                        <input type="file" class="form-control" name="image">
                                        <small class="text-muted">Leave blank if not changing image</small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea name="description" class="form-control">{{ $img->description }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="sort_order" class="form-label">Sort Order</label>
                                        <input type="number" class="form-control" name="sort_order" value="{{ $img->sort_order }}">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Add -->
<div class="modal fade" id="addImageModal" tabindex="-1" aria-labelledby="addImageModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('product-images.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="addImageModalLabel">Add Product Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="product_id" class="form-label">Product</label>
                    <select name="product_id" id="product_id" class="form-select">
                        @foreach(App\Models\Product::all() as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" class="form-control" name="image" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label for="sort_order" class="form-label">Sort Order</label>
                    <input type="number" class="form-control" name="sort_order" value="0">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection
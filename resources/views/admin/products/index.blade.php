@extends('admin.layout')

@section('admin-content')
<div class="card shadow-sm">
    <div class="card-header bg-light">
        <h4 class="mb-0"><i class="fas fa-boxes me-2"></i>Products Management</h4>
    </div>
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <form method="GET" action="{{ route('admin.products.index') }}" class="d-flex">
                <div class="input-group me-3">
                    <input type="text" class="form-control" name="search" placeholder="Search by name or SKU" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </form>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Product
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th><i class="fas fa-tag me-1"></i>Name</th>
                        <th><i class="fas fa-barcode me-1"></i>SKU</th>
                        <th><i class="fas fa-dollar-sign me-1"></i>Price</th>
                        <th><i class="fas fa-cubes me-1"></i>Stock</th>
                        <th><i class="fas fa-toggle-on me-1"></i>Status</th>
                        <th><i class="fas fa-cogs me-1"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td><code>{{ $product->sku }}</code></td>
                        <td class="fw-bold text-success">${{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }} fs-6">
                                <i class="fas {{ $product->is_active ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> 
                                </a>
                                <form method="POST" action="{{ route('admin.products.toggle', $product) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $product->is_active ? 'btn-outline-secondary' : 'btn-success' }}">
                                        <i class="fas {{ $product->is_active ? 'fa-toggle-off' : 'fa-toggle-on' }}"></i>
                                        {{ $product->is_active ? '' : '' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">
                                        <i class="fas fa-trash"></i> 
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="text-muted">
                Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} records
            </div>
            <div class="text-muted">
                Page {{ $products->currentPage() }} of {{ $products->lastPage() }}
            </div>
        </div>

        <div class="d-flex justify-content-center">
            @if($products->hasPages())
                <nav aria-label="Product pagination">
                    <ul class="pagination">
                        @if($products->onFirstPage())
                            <li class="page-item disabled"><span class="page-link">Previous</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}">Previous</a></li>
                        @endif

                        @if($products->hasMorePages())
                            <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}">Next</a></li>
                        @else
                            <li class="page-item disabled"><span class="page-link">Next</span></li>
                        @endif
                    </ul>
                </nav>
            @endif
        </div>
    </div>
</div>
@endsection
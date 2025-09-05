@extends('layouts.app')

@section('content')
@include('components.success-message')

<!-- Product Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 text-primary">
        <i class="fas fa-box"></i> {{ $product->name }}
    </h1>
    <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary shadow-sm">
        <i class="fas fa-edit"></i> Edit Product
    </a>
</div>

<!-- Product Info -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-left-primary mb-3">
            <div class="card-body">
                <h5 class="card-title text-primary">
                    <i class="fas fa-info-circle"></i> Product Details
                </h5>
                <hr>
                <p>
                    <strong><i class="fas fa-cubes"></i> Quantity:</strong> 
                    @if($product->quantity <= 0)
                        <span class="badge bg-danger">{{ $product->quantity }}</span>
                    @elseif($product->quantity <= 5)
                        <span class="badge bg-warning text-dark">{{ $product->quantity }}</span>
                    @else
                        <span class="badge bg-success">{{ $product->quantity }}</span>
                    @endif
                </p>
                <p><strong><i class="fas fa-dollar-sign"></i> Cost:</strong> <span class="text-success">{{ number_format($product->cost_price,2) }}</span></p>
                <p><strong><i class="fas fa-tags"></i> Price:</strong> <span class="text-primary">{{ number_format($product->selling_price,2) }}</span></p>
                @if($product->description)
                    <p><i class="fas fa-align-left text-secondary"></i> {{ $product->description }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Transactions Section -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="h5 text-primary">
        <i class="fas fa-exchange-alt"></i> Transactions
    </h3>
</div>

<div class="mb-3">
    <form action="{{ route('products.export-stock-range', $product) }}" method="GET" class="row g-2">
        @csrf
        <div class="col-md-3">
            <input type="date" name="start_date" class="form-control" required>
        </div>
        <div class="col-md-3">
            <input type="date" name="end_date" class="form-control" required>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100" type="submit">
                <i class="fas fa-file-excel"></i> Download Report
            </button>
        </div>
    </form>
</div>


<div class="table-responsive shadow-sm mb-4">
    <table class="table table-hover align-middle table-striped table-bordered">
        <thead class="table-dark text-white">
            <tr>
                <th><i class="fas fa-random"></i> Type</th>
                <th><i class="fas fa-sort-numeric-up"></i> Quantity</th>
                <th><i class="fas fa-dollar-sign"></i> Unit Cost</th>
                <th><i class="fas fa-tags"></i> Unit Price</th>
                <th><i class="fas fa-calendar-alt"></i> Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
            <tr class="@if($t->type === 'in') table-success @else table-danger @endif">
                <td>
                    @if($t->type === 'in')
                        <span class="badge bg-success">Stock In</span>
                    @else
                        <span class="badge bg-danger">Stock Out</span>
                    @endif
                </td>
                <td>{{ $t->quantity }}</td>
                <td>TSH {{ number_format($t->unit_cost,2) }}</td>
                <td>TSH {{ number_format($t->unit_price,2) }}</td>
                <td>{{ $t->created_at->format('d M Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted">
                    <i class="fas fa-inbox"></i> No transactions yet
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-end mt-3">
    {{ $transactions->links('pagination::bootstrap-5') }}
</div>

<!-- Custom Styles -->
<style>
    .border-left-primary { border-left: 0.25rem solid #4e73df !important; }
    .table-hover tbody tr:hover { background-color: rgba(78, 115, 223, 0.1); }
    .table-striped tbody tr:nth-of-type(odd) { background-color: rgba(0,0,0,.05); }
    .badge { font-size: 0.85em; padding: 0.35em 0.6em; }
</style>

@endsection

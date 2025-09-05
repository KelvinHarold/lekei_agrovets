@extends('layouts.app')

@section('page-title', 'Transaction History')

@section('content')
<div class="container-fluid">

    <!-- Stock In Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-2">
            <div class="card border-left-success shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Transactions</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stockIn->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card border-left-success shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Quantity</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stockIn->sum('quantity') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stock In Table -->
    <div class="card shadow-sm mb-4">
        <div class="card-header py-3 bg-success text-white">
            <h6 class="m-0 font-weight-bold">Stock In (Purchases)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>@ Selling Price</th>
                            <th>Notes</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stockIn as $transaction)
                        <tr>
                            <td>
                                <a href="{{ route('products.show', $transaction->product) }}" class="text-dark fw-bold text-decoration-none">
                                    {{ $transaction->product->name }}
                                </a>
                            </td>
                            <td>{{ $transaction->quantity }}</td>
                            <td>TSH {{ number_format($transaction->unit_price, 2) }}</td>
                            <td>{{ $transaction->notes ?? 'N/A' }}</td>
                            <td>{{ $transaction->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="fas fa-info-circle me-1"></i> No Stock In transactions found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="d-flex justify-content-end mt-3">
                    {{ $stockIn->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Stock Out Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-2">
            <div class="card border-left-danger shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Transactions</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stockOut->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card border-left-danger shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Quantity</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stockOut->sum('quantity') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card border-left-danger shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Discount</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">TSH {{ number_format($stockOut->sum('discount'),2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tag fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stock Out Table -->
    <div class="card shadow-sm mb-4">
        <div class="card-header py-3 bg-danger text-white">
            <h6 class="m-0 font-weight-bold">Stock Out (Sales)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>@ Selling Price</th>
                            <th>Discount</th>
                            <th>Notes</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stockOut as $transaction)
                        <tr>
                            <td>
                                <a href="{{ route('products.show', $transaction->product) }}" class="text-dark fw-bold text-decoration-none">
                                    {{ $transaction->product->name }}
                                </a>
                            </td>
                            <td>{{ $transaction->quantity }}</td>
                            <td>TSH {{ number_format($transaction->unit_price, 2) }}</td>
                            <td>TSH {{ number_format($transaction->discount, 2) }}</td>
                            <td>{{ $transaction->notes ?? 'N/A' }}</td>
                            <td>{{ $transaction->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-info-circle me-1"></i> No Stock Out transactions found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="d-flex justify-content-end mt-3">
                    {{ $stockOut->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Daily Sales Closures</h2>

    {{-- Filter Form --}}
    <form id="filterForm" method="GET" action="{{ route('daily-sales-closes.index') }}" class="mb-4 row g-2">
        <div class="col-auto">
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control" placeholder="Start Date" onchange="document.getElementById('filterForm').submit()">
        </div>
        <div class="col-auto">
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control" placeholder="End Date" onchange="document.getElementById('filterForm').submit()">
        </div>
        <div class="col-auto">
            <a href="{{ route('daily-sales-closes.export', request()->only('start_date', 'end_date')) }}" class="btn btn-success">
                <i class="fas fa-file-excel text-white"></i> Download Report
            </a>
        </div>
        <div class="col-auto">
            <a href="{{ route('daily-sales-closes.index') }}" class="btn btn-secondary">
                <i class="fas fa-redo text-white"></i> Reset
            </a>
        </div>
    </form>

    @forelse($closures as $close)
        <div class="card mb-4 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center bg-light">
                <h5 class="mb-0">{{ \Carbon\Carbon::parse($close->date)->format('d M Y') }}</h5>
                <span>
                    <i class="fas fa-exchange-alt text-primary"></i> Transactions: {{ $close->transactions_count }} |
                    <i class="fas fa-dollar-sign text-success"></i> Profit: {{ number_format($close->total_profit, 2) }} |
                    <i class="fas fa-tag text-warning"></i> Discount: {{ number_format($close->total_discount, 2) }}
                </span>
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th>#</th>
                            <th>Product</th>
                            <th>In Stock</th>
                            <th>Sold</th>
                            <th>Cost Price</th>
                            <th>Selling Price</th>
                            <th>Discount</th>
                            <th>Profit</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($close->details as $index => $detail)
                            <tr class="text-center">
                                <td>{{ $index + 1 }}</td>
                                <td class="text-start">{{ $detail->product_name }}</td>
                                <td>{{ $detail->in_stock }}</td>
                                <td>{{ $detail->sold }}</td>
                                <td>{{ number_format($detail->cost_price, 2) }}</td>
                                <td>{{ number_format($detail->selling_price, 2) }}</td>
                                <td>{{ number_format($detail->discount, 2) }}</td>
                                <td class="{{ $detail->profit >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($detail->profit, 2) }}
                                </td>
                                <td>
                                    <span class="badge {{ $detail->status === 'Closed' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        <i class="{{ $detail->status === 'Closed' ? 'fas fa-check-circle' : 'fas fa-hourglass-half' }}"></i> {{ $detail->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <p class="text-muted">No sales closures found for the selected date range.</p>
    @endforelse

    {{-- Pagination --}}
    <div class="d-flex justify-content-center">
        {{ $closures->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

@extends('layouts.app')

@section('page-title', 'Profit & Loss Analysis')

@section('content')
<div class="container-fluid">

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form class="row g-3 align-items-end" method="get" action="{{ route('reports.profit-loss') }}">
                <div class="col-md-4">
                    <label for="start" class="form-label">Start Date</label>
                    <input type="date" id="start" name="start" class="form-control" value="{{ request('start', $start->toDateString()) }}">
                </div>
                <div class="col-md-4">
                    <label for="end" class="form-label">End Date</label>
                    <input type="date" id="end" name="end" class="form-control" value="{{ request('end', $end->toDateString()) }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Load Totals</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Totals Cards -->
    <div class="row mb-4">
        <!-- Total Profit -->
        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body">
                    <h5>Total Profit (Sales)</h5>
                    <h3 class="text-success">{{ number_format($totals->total_profit ?? 0, 2) }} TSH</h3>
                </div>
            </div>
        </div>

        <!-- Total Discount -->
        <div class="col-md-4">
            <div class="card border-pink">
                <div class="card-body">
                    <h5>Total Discount</h5>
                    <h3 class="text-pink">{{ number_format($totals->total_discount ?? 0, 2) }} TSH</h3>
                </div>
            </div>
        </div>

        <!-- Total Expenses -->
        <div class="col-md-4">
            <div class="card border-warning">
                <div class="card-body">
                    <h5>Total Expenses</h5>
                    <h3 class="text-warning">{{ number_format($totalExpenses ?? 0, 2) }} TSH</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Calculate Net Profit/Loss -->
    <form method="post" action="{{ route('reports.profit-loss.calculate') }}">
        @csrf
        <input type="hidden" name="start" value="{{ $start->toDateString() }}">
        <input type="hidden" name="end" value="{{ $end->toDateString() }}">
        <button type="submit" class="btn btn-success mb-3">Calculate Net Profit / Loss</button>
    </form>

   @isset($netProfit)
<div class="mb-3">
    <div class="card">
    <div class="card-body">
        <h5>
            Net {{ $status }}: 
            <span class="{{ $status === 'Profit' ? 'text-success' : 'text-danger' }}">
                {{ number_format($netProfit, 2) }} TSH
            </span>
        </h5>
    </div>
</div>
<br>
    <form method="post" action="{{ route('reports.profit-loss.pdf') }}">
        @csrf
        <input type="hidden" name="start" value="{{ $start->toDateString() }}">
        <input type="hidden" name="end" value="{{ $end->toDateString() }}">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-file-pdf"></i> Download PDF Report
        </button>
    </form>
</div>
@endisset

</div>
@endsection

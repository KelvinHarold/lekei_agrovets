@extends('layouts.app')

@section('page-title', 'Expense Details')

@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 text-gray-800">Expense Details</h2>
        <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Expenses
        </a>
    </div>

    <!-- Expense Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title">{{ $expense->title }}</h5>
            <p><strong>Amount:</strong> {{ number_format($expense->amount, 2) }} TSH</p>
            <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($expense->expense_date)->format('d M, Y') }}</p>
            <p><strong>Notes:</strong> {{ $expense->notes ?? '-' }}</p>
        </div>
        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('expenses.destroy', $expense) }}" method="POST" onsubmit="return confirm('Delete this expense?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>

</div>
@endsection

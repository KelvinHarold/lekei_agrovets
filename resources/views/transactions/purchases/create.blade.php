@extends('layouts.app')

@section('page-title', 'Add Stock')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Add Stock / New Purchase</h1>
            <p class="mb-0">Select a product to record a purchase.</p>
        </div>
        <a href="{{ route('transactions.index') }}" class="btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Transactions
        </a>
    </div>

    <!-- Product Grid -->
    <div class="row g-3">
        @forelse($products as $p)
            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow-sm h-100 product-card">
                    <div class="position-relative">
                        @if($p->image)
                            <img src="{{ asset('storage/' . $p->image) }}" class="card-img-top" alt="{{ $p->name }}" style="height:150px; object-fit:cover;">
                        @else
                            <img src="{{ asset('images/default.png') }}" class="card-img-top" alt="No Image" style="height:150px; object-fit:cover;">
                        @endif

                        @if($p->quantity <= 5)
                            <span class="badge bg-warning position-absolute top-0 end-0 m-1">Low Stock</span>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column p-2">
                        <h6 class="card-title text-dark fw-bold mb-1">{{ $p->name }}</h6>
                        <small class="text-muted mb-1">Stock: {{ $p->quantity }} units</small>
                        <span class="fw-bold text-info mb-2">TSH {{ number_format($p->cost_price, 0) }}</span>

                        <button class="btn btn-sm btn-info mt-auto purchase-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#purchaseModal"
                                data-id="{{ $p->id }}"
                                data-name="{{ $p->name }}">
                            <i class="fas fa-plus me-1"></i> Add Stock
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-1"></i> No products available for purchase.
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $products->links() }}
        </div>
    @endif
</div>

<!-- Reusable Purchase Modal -->
<div class="modal fade" id="purchaseModal" tabindex="-1" aria-labelledby="purchaseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="{{ route('purchases.store') }}">
            @csrf
            <input type="hidden" name="product_id" id="modalProductId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="purchaseModalLabel">Add Stock</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" id="modalQuantity" class="form-control" value="1" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Save Purchase
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const purchaseModal = document.getElementById('purchaseModal');
    const modalTitle = purchaseModal.querySelector('.modal-title');
    const modalProductId = document.getElementById('modalProductId');

    document.querySelectorAll('.purchase-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const name = this.dataset.name;
            const id = this.dataset.id;

            modalTitle.textContent = `Add Stock for "${name}"`;
            modalProductId.value = id;
        });
    });
});
</script>

<style>
.product-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 0.4rem 0.8rem rgba(0,0,0,0.15) !important;
}
</style>
@endsection

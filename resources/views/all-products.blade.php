@extends('layout')
@section('content')
<div class="container py-5">

    <h2 class="display-4 mb-4">All Products</h2>

    <div class="row g-4">
        @foreach($products as $product)
        <div class="col-md-3 col-sm-6">
            <div class="card h-100">

                <img src="{{ asset('product_images/' . $product->image) }}"
                    class="card-img-top"
                    style="height: 250px; object-fit: cover;"
                    alt="{{ $product->name }}">

                <div class="card-body">
                    <h5>{{ $product->name }}</h5>

                    <p class="text-primary fw-bold">
                        ₹{{ number_format($product->price, 2) }}
                    </p>

                    <p class="text-muted mb-2">
                        Stock: {{ $product->stock_quantity }}
                    </p>

                    <form action="{{ route('add.to.cart', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-dark w-100">
                            Add to Cart
                        </button>
                    </form>

                </div>

            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-4 text-center">
        {{ $products->links() }}
    </div>

</div>

@endsection
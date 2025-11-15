@extends('layout')
@section('content')

<div class="container">
    <h1>Order Details: {{ $order->order_number }}</h1>
    <p>Status: {{ $order->status }}</p>
    <p>Payment Status: {{ $order->payment_status }}</p>
    <p>Total Amount: ₹{{ $order->total_amount }}</p>

    <h3>Items:</h3>
    <ul>
        @foreach($order->items as $item)
            <li>{{ $item->product->name }} - Quantity: {{ $item->quantity }} - Price: ₹{{ $item->price }}</li>
        @endforeach
    </ul>
</div>
@endsection

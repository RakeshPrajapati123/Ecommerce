@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow p-4">

        <div class="text-center">

            <h2 class="text-success">
                Order Placed Successfully
            </h2>

            <p class="mt-3">
                Thank you for your purchase.
            </p>

        </div>

        <hr>

        <h4>Order Information</h4>

        <table class="table table-bordered">

            <tr>
                <th>Order Number</th>
                <td>{{ $order->order_number }}</td>
            </tr>

            <tr>
                <th>Invoice Number</th>
                <td>{{ $order->invoice_number }}</td>
            </tr>

            <tr>
                <th>Payment Method</th>
                <td>{{ $order->payment_method }}</td>
            </tr>

            <tr>
                <th>Payment Status</th>
                <td>{{ $order->payment_status }}</td>
            </tr>

            <tr>
                <th>Order Status</th>
                <td>{{ $order->orderstatus }}</td>
            </tr>

            <tr>
                <th>Total Amount</th>
                <td>₹{{ $order->total_amount }}</td>
            </tr>

        </table>

        <hr>

        <h4>Shipping Address</h4>

        <p>
            <strong>{{ $order->name }}</strong><br>

            {{ $order->address }}<br>

            {{ $order->city }},
            {{ $order->state }} -
            {{ $order->pincode }}<br>

            Phone: {{ $order->phone }}
        </p>

        <hr>

        <h4>Ordered Items</h4>

        <table class="table table-bordered">

            <thead class="table-dark">

                <tr>
                    <th>Product ID</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>

            </thead>

            <tbody>

                @foreach($order->items as $item)

                <tr>

                    <td>{{ $item->product_id }}</td>

                    <td>₹{{ $item->price }}</td>

                    <td>{{ $item->quantity }}</td>

                    <td>₹{{ $item->subtotal }}</td>

                </tr>

                @endforeach

            </tbody>

        </table>

        <div class="text-center mt-4">

            <a href="{{ route('home') }}"
               class="btn btn-primary">

                Continue Shopping

            </a>

            <a href="{{ route('orders.my') }}"
               class="btn btn-success">

                My Orders

            </a>

        </div>

    </div>

</div>

@endsection
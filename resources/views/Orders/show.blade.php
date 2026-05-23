@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Order Details</h2>

    <h5>Order #: {{ $order->order_number }}</h5>

    <p>Status: {{ $order->status }}</p>
    <p>Payment: {{ $order->payment_status }}</p>

    <hr>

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

            @php $total = 0; @endphp

            @foreach($order->items as $item)

                @php $total += $item->subtotal; @endphp

                <tr>
                    <td>{{ $item->product_id }}</td>
                    <td>₹{{ $item->price }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₹{{ $item->subtotal }}</td>
                </tr>

            @endforeach

        </tbody>

    </table>

    <h4>Total: ₹{{ $total }}</h4>

</div>

@endsection
@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Order Details</h2>

    <h5>Order #: {{ $order->order_number }}</h5>

    <p>Status: {{ $order->status }}</p>

    <p>Payment Status: {{ $order->payment_status }}</p>

    <hr>

    <h4>Update Order Status</h4>

    <form action="{{ route('admin.orders.update', $order->id) }}"
          method="POST">

        @csrf

        <select name="status" class="form-control">

    <option value="pending"
        {{ $order->status == 'pending' ? 'selected' : '' }}>
        Pending
    </option>

    <option value="confirmed"
        {{ $order->status == 'confirmed' ? 'selected' : '' }}>
        Confirmed
    </option>

    <option value="shipped"
        {{ $order->status == 'shipped' ? 'selected' : '' }}>
        Shipped
    </option>

    <option value="delivered"
        {{ $order->status == 'delivered' ? 'selected' : '' }}>
        Delivered
    </option>

    <option value="cancelled"
        {{ $order->status == 'cancelled' ? 'selected' : '' }}>
        Cancelled
    </option>

</select>

        <br>

        <button type="submit"
                class="btn btn-success">

            Update Status

        </button>

    </form>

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

</div>

@endsection
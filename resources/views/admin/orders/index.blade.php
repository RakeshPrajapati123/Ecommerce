@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>All Orders</h2>

    <table class="table table-bordered">

        <thead class="table-dark">

            <tr>
                <th>ID</th>
                <th>Order Number</th>
                <th>User ID</th>
                <th>Total</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Action</th>
            </tr>

        </thead>

        <tbody>

            @foreach($orders as $order)

            <tr>

                <td>{{ $order->id }}</td>

                <td>{{ $order->order_number }}</td>

                <td>{{ $order->user_id }}</td>

                <td>₹{{ $order->total_amount }}</td>

                <td>{{ $order->status }}</td>

                <td>{{ $order->payment_status }}</td>

                <td>

                    <a href="{{ route('admin.orders.show', $order->id) }}"
                       class="btn btn-primary btn-sm">

                        View

                    </a>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection
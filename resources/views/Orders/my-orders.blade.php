@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>My Orders</h2>

    @if($orders->count() > 0)

        <table class="table table-bordered mt-3">

            <thead class="table-dark">
                <tr>
                    <th>Order Number</th>
                    <th>Total Amount</th>
                    <th>Payment Status</th>
                    <th>Order Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @foreach($orders as $order)

                    <tr>

                        <td>{{ $order->order_number }}</td>

                        <td>₹{{ $order->total_amount }}</td>

                        <td>{{ $order->payment_status }}</td>

                        <td>{{ $order->status }}</td>

                        <td>{{ $order->created_at->format('d-m-Y') }}</td>

                        <td>
                            <a href="{{ route('orders.show', $order->id) }}"
                               class="btn btn-primary btn-sm">

                                View

                            </a>
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    @else

        <div class="alert alert-warning">
            No orders found
        </div>

    @endif

</div>

@endsection
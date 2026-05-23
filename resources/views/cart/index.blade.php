@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Your Cart 🛒</h2>

      {{-- Success Message --}}
    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    {{-- Error Message --}}
    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif

    @if($cartItems->count() > 0)
    <table class="table table-bordered mt-3">
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Action</th>
        </tr>

        @php $grandTotal = 0; @endphp

        @foreach($cartItems as $item)
        @php
       
        $total = $item->product->price * $item->quantity;
       
        $grandTotal += $total;
        @endphp

        <tr>
            <td>{{ $item->product->name }}</td>
            <td>₹{{ $item->product->price }}</td>
            <td> {{ $item->quantity }}</td>
            <td>₹{{ $total }}</td>
            <td>

                <form action="{{ route('cart.remove', $item->product_id) }}"
                    method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm">
                        Remove
                    </button>

                </form>

               
            </td>
        </tr>
        @endforeach
    </table>

    <h4>Total: ₹{{ $grandTotal }}</h4>

   
</div>

{{-- Checkout Form --}}
        <div class="card p-4">

            <h3 class="mb-3">
                Checkout Details
            </h3>

            <form action="{{ route('checkout') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Phone
                    </label>

                    <input type="text"
                           name="phone"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Address
                    </label>

                    <textarea name="address"
                              class="form-control"
                              rows="3"
                              required></textarea>

                </div>

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            City
                        </label>

                        <input type="text"
                               name="city"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            State
                        </label>

                        <input type="text"
                               name="state"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Pincode
                        </label>

                        <input type="text"
                               name="pincode"
                               class="form-control"
                               required>

                    </div>

                </div>

                <button type="submit"
                        class="btn btn-success">

                    Place Order

                </button>

            </form>

        </div>

    @else

        <div class="alert alert-warning">

            Your cart is empty.

        </div>

    @endif

    </div>

@endsection
@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="row">

        <div class="col-md-6">

            <img src="{{ asset('storage/'.$product->image) }}"
                 class="img-fluid">

        </div>

        <div class="col-md-6">

            <h2>{{ $product->name }}</h2>
            <h4>₹{{ $product->price }}</h4>

            <p>{{ $product->description }}</p>

            <!-- <a href="/cart/add/{{ $product->id }}"
               class="btn btn-success">
                Add to Cart
            </a> -->

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf

                        <button type="submit" class="btn btn-success btn-sm">
                            Add to Cart
                        </button>
                    </form>

        </div>

    </div>

</div>

@endsection
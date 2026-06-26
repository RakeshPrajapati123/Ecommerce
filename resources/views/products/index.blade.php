@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2 class="mb-4">Our Products</h2>

    <div class="row">

        @foreach($products as $product)

        <div class="col-md-3 mb-4">

            <div class="card h-100">

                <img src="{{ asset('storage/'.$product->image) }}"
                    class="card-img-top"
                    style="height:200px; object-fit:cover;">

                <div class="card-body">

                    <h5>{{ $product->name }}</h5>

                    <p>{{ $product->description }}</p>

                    <p>₹{{ $product->price }}</p>

                    <div class="d-flex gap-2">
                <a href="{{ route('products.show', $product->id) }}"
                   class="btn btn-primary btn-sm">
                    View
                </a>

                <form action="{{ route('cart.add', $product->id) }}"
                      method="POST"
                      class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm">
                        Add to Cart
                    </button>
                </form>
            </div>
                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection
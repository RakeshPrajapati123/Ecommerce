@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Edit Product</h2>

    <form action="/admin/products/{{ $product->id }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Name</label>

            <input type="text"
                   name="name"
                   value="{{ $product->name }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>

            <textarea name="description"
                      class="form-control">{{ $product->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Price</label>

            <input type="number"
                   name="price"
                   value="{{ $product->price }}"
                   class="form-control">
        </div>

        <div class="mb-3">

            <img src="{{ asset('storage/'.$product->image) }}"
                 width="100"
                 class="mb-2">

            <input type="file"
                   name="image"
                   class="form-control">
        </div>

        <button class="btn btn-primary">
            Update Product
        </button>

    </form>

</div>

@endsection
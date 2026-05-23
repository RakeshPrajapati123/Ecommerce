@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Add Product</h2>

    <form action="/admin/products"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label>Name</label>

            <input type="text"
                   name="name"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>

            <textarea name="description"
                      class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Price</label>

            <input type="number"
                   name="price"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Product Image</label>

            <input type="file"
                   name="image"
                   class="form-control">
        </div>

        <button class="btn btn-success">
            Save Product
        </button>

    </form>

</div>

@endsection
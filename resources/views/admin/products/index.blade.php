@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h2>Manage Products</h2>

        <a href="/admin/products/create" class="btn btn-primary">  Add Product  </a>
    </div>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>

            @foreach($products as $product)

            <tr>

                <td width="120">
                    <img src="{{ asset('storage/'.$product->image) }}"
                         width="120"
                         height="120"
                         style="object-fit:cover;">
                </td>

                <td>{{ $product->name }}</td>

                <td>{{ $product->description }}</td>

                <td>₹{{ $product->price }}</td>

                <td>

                    <a href="/admin/products/{{ $product->id }}/edit"
                       class="btn btn-warning btn-sm me-1">
                        Edit
                    </a>

                    <!-- <form action="/admin/products/{{ $product->id }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button type="button" class="btn btn-danger delete-btn" data-id="{{ $product->id }}">  Delete </button>

                    </form> -->

                    <form id="delete-form" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

<button type="button" class="btn btn-danger btn-sm delete-btn" data-id="{{ $product->id }}">  Delete </button>


                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

    <script>
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function () {

        let id = this.getAttribute('data-id');

        Swal.fire({
            title: "Are you sure?",
            text: "This product will be permanently deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {

                let form = document.getElementById('delete-form');
                form.action = '/admin/products/' + id;
                form.submit();

            }
        });

    });
});
</script>

</div>

@endsection
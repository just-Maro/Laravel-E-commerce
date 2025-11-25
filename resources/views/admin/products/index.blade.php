@extends('admin.main')
@section('title', 'product')

@section('body')
    <div class="card">
        <div class="card-body">
            <a href="{{ route('create-product') }}"><button class="btn-primary py-2 px-5 mb-5">Add product</button></a>
            <h4 class="card-title">Products</h4>
            <div class="table-responsive">
                <table class="table text-white">
                    <thead>
                        <tr>
                            <th class="text-white">#</th>
                            <th class="text-white">Name</th>
                            <th class="text-white">Image</th>
                            <th class="text-white">Category</th>
                            <th class="text-white">Price</th>
                            <th class="text-white">Quantity</th>
                            <th class="text-white">Description</th>
                            <th class="text-white text-center">Edit</th>
                            <th class="text-white text-center">Delete</th>
                        </tr>
                    </thead>
                    @foreach ($products as $product)
                        <tbody>
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $product->name }}</td>
                                <td><img src="{{asset('storage/' . $product->image)}}" alt=""></td>
                                <td>{{ $product->category->name }}</td>
                                <td>{{ $product->price }}</td>
                                <td>{{ $product->quantity }}</td>
                                <td>{{ $product->description }}</td>
                                <td><a href="{{route('edit-product',$product->id)}}" style="margin-right:10px; color:blue;"><i
                                            class="d-flex justify-content-center fa-solid fa-pen-to-square"></i></a></td>
                                <td><a href="{{route('edit-product',$product->id)}}" style="margin-right:10px; color:red;"><i
                                            class="d-flex justify-content-center fa-solid fa-trash"></i></a></td>
                            </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

        @endsection

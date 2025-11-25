@extends('admin.main')
@section('title', 'category')

@section('body')
    <div class="card">
        <div class="card-body">
            <a href="{{ route('create-category') }}"><button class="btn-primary py-2 px-5 mb-5">Add Category</button></a>
            <h4 class="card-title">Categories</h4>
            <div class="table-responsive">
                <table class="table text-white">
                    <thead>
                        <tr>
                            <th class="text-white">#</th>
                            <th class="text-white">Name</th>
                            <th class="text-white">Created at</th>
                            <th class="text-white">Status</th>
                            <th class="text-white text-center">Edit</th>
                            <th class="text-white text-center">Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->created_at }}</td>
                                <td>{{ $category->status }}</td>
                                <td><a href="{{ route('edit-category',$category->id) }}" style="margin-right:10px; color:blue;"><i
                                            class="d-flex justify-content-center fa-solid fa-pen-to-square"></i></a></td>
                                <td><a href="{{ route('delete-category',$category->id) }}" style="margin-right:10px; color:red;"><i
                                            class="d-flex justify-content-center fa-solid fa-trash"></i></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endsection

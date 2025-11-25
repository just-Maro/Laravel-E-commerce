@extends('admin.main')
@section('title', 'orders')

@section('body')
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Orders</h4>
            <div class="table-responsive">
                <table class="table text-white">
                    <thead>
                        <tr>
                            <th class="text-white text-center">#</th>
                            <th class="text-white text-center">User Name</th>
                            <th class="text-white text-center">Total</th>
                            <th class="text-white text-center">status</th>
                            <th class="text-white text-center">Created</th>
                            {{-- <th class="text-white">Edit</th>
                            <th class="text-white">Delete</th> --}}
                        </tr>
                    </thead>
                    @foreach ($orders as $order)
                        <tbody>
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center">{{ $order->user->name }}</td>
                                <td class="text-center">{{ $order->total }}</td>
                                <td class="text-center">{{ $order->status }}</td>
                                <td class="text-center">{{ $order->created_at }}</td>
                                {{-- <td><a href="{{ route('edit-order', $order->id) }}" style="margin-right:10px; color:blue;"><i
                                            class="d-flex justify-content-center fa-solid fa-pen-to-square"></i></a></td>
                                <td><a href="{{ route('delete-order', $order->id) }}" style="margin-right:10px; color:red;"><i
                                            class="d-flex justify-content-center fa-solid fa-trash"></i></a></td> --}}
                            </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

        @endsection

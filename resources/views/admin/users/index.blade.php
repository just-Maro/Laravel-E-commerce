@extends('admin.main')
@section('title', 'user')

@section('body')
    <div class="card">
        <div class="card-body">
            <a href="{{ route('create-user') }}"><button class="btn-primary py-2 px-5 mb-5">Add User</button></a>
            <h4 class="card-title">Users</h4>
            <div class="table-responsive">
                <table class="table text-white">
                    <thead>
                        <tr>
                            <th class="text-white">#</th>
                            <th class="text-white">Name</th>
                            <th class="text-white">Image</th>
                            <th class="text-white">Email</th>
                            <th class="text-white">Role</th>
                            <th class="text-white text-center">Created</th>
                            <th class="text-white">Edit</th>
                            <th class="text-white">Delete</th>
                        </tr>
                    </thead>
                    @foreach ($users as $user)
                        <tbody>
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->name }}</td>
                                <td><img src="{{asset('storage/' . $user->image)}}" alt=""></td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role }}</td>
                                <td class="text-center">{{ $user->created_at }}</td>
                                <td><a href="{{route('edit-user',$user->id)}}" style="margin-right:10px; color:blue;"><i
                                            class="d-flex justify-content-center fa-solid fa-pen-to-square"></i></a></td>
                                <td><a href="{{route('delete-user',$user->id)}}" style="margin-right:10px; color:red;"><i
                                            class="d-flex justify-content-center fa-solid fa-trash"></i></a></td>
                            </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

        @endsection

@extends('admin.layouts.admin')

@section('content')
<div class="container">
    <h4>Permissions</h4>

    <form method="POST" action="{{ route('admin.permissions.store') }}">
        @csrf
        <div class="row mb-3">
            <div class="col-md-4">
                <input type="text" name="name" class="form-control" placeholder="Permission name">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary">Add</button>
            </div>
        </div>
    </form>

    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Action</th>
        </tr>
        @foreach($permissions as $permission)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $permission->name }}</td>
            <td>
                <form method="POST" action="{{ route('admin.permissions.destroy',$permission) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection

@extends('admin.layouts.admin')

@section('content')
<div class="row gx-4">
              <div class="col-sm-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h5 class="card-title">Roles</h5>
                  </div>
                <div class="card-body">

    <form method="POST" action="{{ route('admin.roles.store') }}">
        @csrf
        <div class="row mb-3">
            <div class="col-md-4">
                <input type="text" name="name" class="form-control" placeholder="Role name">
            </div>
            <div class="col-md-2">
                <button class="btn btn-success">Create Role</button>
            </div>
        </div>
    </form>

    @foreach($roles as $role)
    <div class="card mb-3">
        <div class="card-header">
            <strong>{{ $role->name }}</strong>
        </div>

        <form method="POST"
              action="{{ route('admin.roles.permissions.sync',$role) }}">
            @csrf
            <div class="card-body row">
                @foreach($permissions as $permission)
                <div class="col-md-3">
                    <label>
                        <input type="checkbox" name="permissions[]"
                               value="{{ $permission->name }}"
                               {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                       {{ ucwords(str_replace('.', ' ', $permission->name)) }}
                    </label>
                </div>
                @endforeach
            </div>

            <div class="card-footer">
                <button class="btn btn-primary btn-sm">Update Permissions</button>
            </div>
        </form>
    </div>
    @endforeach
</div>
</div>
</div>
</div>

@endsection

@extends('admin.layouts.admin')
@section('content')
<div class="row gx-4">
              <div class="col-sm-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h5 class="card-title">Users Create</h5>
                  </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.store') }}" class="ajax-form">
                @csrf

                <div class="row">
                    <!-- Name -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" >
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">UserName</label>
                        <input type="text" name="username" class="form-control" >
                    </div>

                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" >
                    </div>
                    <!-- Role -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Assign Role</label>
                        <select name="role" class="form-select" required>
                            <option value="">-- Select Role --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="text-end">
                    <button class="btn btn-success" type="submit">Create User</button>
                    <a href="{{ route('admin.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </form>
                </div>

            </div>
@endsection

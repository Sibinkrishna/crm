@extends('admin.layouts.admin')
@section('content')
<div class="row gx-4">
    <div class="col-sm-12">
        <div class="card mb-4">
            <div class="card-body">
                    <div class="card mb-3">
                        <div class="card-header d-flex align-content-center">
                            <h5 class="mb-0">{{ $role->name }}</h5>
                            <button
                    class="btn btn-sm btn-primary edit-role"
                    data-url="{{ route('admin.roles.edit.modal', $role) }}" style="all:unset; cursor: pointer; margin-left: 10px;">
                                <i class="bi bi-pencil"></i></button>
                        </div>
                        <form method="POST"
                            action="{{ route('admin.roles.permissions.sync',$role) }}">
                            @csrf
                            <div class="card-body row">
                                @foreach($permissions as $module => $modulePermissions)
                                <h6 class="mt-3 text-uppercase">{{ $module }}</h6>

                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Permission</th>
                                            <th class="text-center" style="width:100px">Allow</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($modulePermissions as $permission)
                                            <tr>
                                                <td>{{ ucwords(str_replace('.', ' ', $permission->name)) }}</td>
                                                <td class="text-center">
                                                    <input type="checkbox"
                                                        name="permissions[]"
                                                        value="{{ $permission->name }}"
                                                        {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endforeach


                            </div>

                            <div class="card-footer">
                                <button class="btn btn-primary btn-sm">Update Permissions</button>
                            </div>
                        </form>
                    </div>
            </div>
        </div>
    </div>
</div>
@section('scripts')
<script>
    $(document).on('click', '.edit-role', function () {

    let url = $(this).data('url');

    $.get(url, function (res) {

        $('#commonModal .modal-title').text(res.title);
        $('#commonModal .modal-body').html(res.html);
        $('#commonModal').modal('show');

    }).fail(function () {
        showToast('Error', 'Unable to load data', 'error');
    });

});
</script>
@endsection
@endsection

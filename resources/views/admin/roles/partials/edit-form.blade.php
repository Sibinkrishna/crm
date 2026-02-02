<form action="{{ route('admin.roles.update', $role->id) }}"
      method="POST"
      class="ajax-form">
    @csrf
    <div class="mb-3">
        <label>Role Name</label>
        <input type="text" name="name" class="form-control" value="{{ $role->name }}">
        <small class="text-danger error-name"></small>
    </div>

    <button class="btn btn-success" type="submit">Update</button>
</form>

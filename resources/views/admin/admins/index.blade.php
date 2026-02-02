@extends('admin.layouts.admin')
@section('content')
<div class="row gx-4">
              <div class="col-sm-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h5 class="card-title">Admin List</h5>
                    <a href="{{ route('admin.create') }}" class="btn btn-primary">Create</a>
                  </div>
                  <div class="card-body">
                      <div class="table-responsive">
                        <table class="table align-middle table-hover m-0 truncate" id="adminsTable">
                          <thead>
                            <tr>
                                <th scop="col" width="50">#</th>
                                <th scop="col">Name</th>
                                <th scop="col">Email</th>
                                <th scop="col" width="150">Action</th>
                            </tr>
                          </thead>
                        </table>
                      </div>
                    </div>
                  </div>
              </div>

            </div>


@endsection
@section('scripts')
<script>
$(function () {
    $('#adminsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.data') }}",
        buttons: true,
        searching:true,
        scrollX:false,
        screenY:false,
        pageLength: 10,
        lengthChange: true,
        ordering: true,
        responsive: true,
           language: {
            search: "Search:",
            processing: "Loading data..."
        },
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name' },
            { data: 'email' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });
});
</script>
@endsection


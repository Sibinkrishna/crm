@extends('admin.layouts.admin')

@section('content')
<div class="row gx-4">
              <div class="col-sm-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h5 class="card-title">Admin List</h5>
                    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">Create</a>
                  </div>
                  <div class="card-body">
                      <div class="table-responsive">
                        <table class="table align-middle table-hover m-0 truncate" id="rolesTable">
                          <thead>
                            <tr>
                                <th scop="col" width="50">#</th>
                                <th scop="col">Name</th>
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
    $('#rolesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.roles.roleViewdata') }}",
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
            { data: 'action', orderable: false, searchable: false }
        ]
    });
});
$(document).on('click', '.delete-role', function () {

    let url = $(this).data('url');

    if (!confirm('Are you sure you want to delete this role?')) return;

    $.ajax({
        url: url,
        type: 'DELETE',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (res) {
            showToast(res.title, res.message, 'success');
            $('.dataTable').DataTable().ajax.reload(null, false);
        },
        error: function () {
            showToast('Error', 'Unable to delete role', 'error');
        }
    });
});

// $(document).on('click', '.edit-role', function () {

//     let url = $(this).data('url');

//     $.get(url, function (res) {

//         $('#commonModal .modal-title').text(res.title);
//         $('#commonModal .modal-body').html(res.html);
//         $('#commonModal').modal('show');

//     }).fail(function () {
//         showToast('Error', 'Unable to load data', 'error');
//     });

// });



</script>
@endsection


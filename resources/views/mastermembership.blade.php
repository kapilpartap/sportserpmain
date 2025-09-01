<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Membership List</title>
  
@include('includes.header_script')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<style>
  p{
    margin-bottom: 0;
  }
  .fixed-table-toolbar .btn,
  .fixed-table-toolbar .dropdown-toggle {
    background-color: #1f9fd3 !important;
    color: white !important;
    border-color: white !important;
  }
  

</style>

<body>
  <div class="d-flex min-vh-100">



        <!--<div class="sidebar bg-primary d-flex flex-column position-fixed h-100 colapse_sidebar">-->
            @include('includes.sidebar')
        <!--</div>-->

    <div class="d-flex flex-column contect-area flex-grow-1 bg-danger w-100">
      @include('includes.header')

      <div class="sss d-flex flex-grow-1 w-100 justify-content-center w-100">
        <div class="main-content w-100">
          <div class="container-fluid pt-3">
           
            <div class="custom-wrapper">
              <div class="row">
               <div class="container-fluid pt-3">
  <div class="fixed-top-bar d-flex align-items-center mb-3">
    <span class="text-black fs-5 fw-medium">Membership List</span>
    <div class="divider mx-3"></div>
    <i class="bi bi-house fs-5 text-dark"></i>
  </div>
  
  <div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Membership List</h5>
      <a href="#" class="btn btn-light btn-sm " data-bs-toggle="modal" data-bs-target="#membershipModal">+ Add New</a>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table id="contact-table" class="table table-striped" data-toggle="table" data-toolbar="#toolbar" data-search="true" data-show-refresh="true" data-show-toggle="true" data-show-fullscreen="false" data-show-columns="true" data-show-columns-toggle-all="true" data-detail-view="false" data-show-export="true" data-click-to-select="true" data-detail-formatter="detailFormatter" data-minimum-count-columns="2" data-show-pagination-switch="true" data-pagination="true" data-id-field="id" data-page-list="[10, 25, 50, 100, 500, 1000 ,all]" data-show-footer="true" data-response-handler="responseHandler">
          <thead class="table-primary">
            <tr>
              <th>#</th>
              <th>MemberShip</th>
              <th>MemberShip Day</th>
              <th>MemberShip Amount</th>
              <th>Created By</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
      <tbody>
  @foreach ($memberships as $index => $membership)
    <tr>
      <td>{{ $index + 1 }}</td>
      <td>{{ $membership->membership_name }}</td>
      <td>{{ $membership->membership_day }}</td>
      <td>{{ $membership->membership_amount }}</td>
      <td>{{ $membership->created_by ?? 'N/A' }}</td>
        <td> 
        @if ($membership->status == 1)
          <span class="badge bg-success">Active</span>
        @else
          <span class="badge bg-danger">Inactive</span>
        @endif
      </td>
     <td>
    <!-- Edit Button -->
    <button class="btn btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $membership->id }}">
      <i class="fas fa-edit"></i>
    </button>

    <!-- Delete Button -->
    <form action="{{ route('membership_destroy', $membership->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
      @csrf
      @method('DELETE')
      <button class="btn btn-sm "><i class="fas fa-trash"></i></button>
    </form>
  </td>
    </tr>
    <div class="modal fade" id="editModal{{ $membership->id }}" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('membership_update', $membership->id) }}">
      @csrf
      @method('PUT')
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Membership</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Membership Name <span class="text-danger">*</span></label>
            <input type="text" name="membership_name" class="form-control" value="{{ $membership->membership_name }}" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Membership Day <span class="text-danger">*</span></label>
            <input type="number" name="membership_day" class="form-control" value="{{ $membership->membership_day }}" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Membership Amount <span class="text-danger">*</span></label>
            <input type="number" name="membership_amount" class="form-control" value="{{ $membership->membership_amount }}" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="1" {{ $membership->status == 1 ? 'selected' : '' }}>Active</option>
              <option value="0" {{ $membership->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
  @endforeach
</tbody>

        </table>
      </div>
    </div>
  </div>


</div>

</div>
</div>
</div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="membershipModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('membership_store') }}">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">New MemberShip</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label">MemberShip Name <span class="text-danger">*</span></label>
            <input type="text" name="membership_name" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label">MemberShip Day <span class="text-danger">*</span></label>
            <input type="number" name="membership_day" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label">MemberShip Amount <span class="text-danger">*</span></label>
            <input type="number" name="membership_amount" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

  

</div>
<!-- Edit Modal -->

@include('includes.footer_script')
<!--<script>
$(function () {
  const token = $('meta[name="csrf-token"]').attr('content');

  // ✅ ADD MEMBERSHIP
  $('#membershipForm').on('submit', function (e) {
    e.preventDefault();

    const formData = {
      membership_name: $(this).find('[name="membership_name"]').val(),
      membership_day: $(this).find('[name="membership_day"]').val(),
      membership_amount: $(this).find('[name="membership_amount"]').val(),
      _token: token
    };

    $.post({
      url: '/masterdata/membership/store', // ✅ your route here
      data: formData,
      success: function (response) {
        alert('Membership saved successfully!');
        $('#membershipModal').modal('hide');
        $('#membershipForm')[0].reset();
        location.reload(); // ✅ reload table if needed
      },
      error: function (xhr) {
        const errors = xhr.responseJSON?.errors || { error: ['Something went wrong.'] };
        alert(Object.values(errors).flat().join('\n'));
      }
    });
  });


});
$(function () {
  const token = $('meta[name="csrf-token"]').attr('content');

  // Edit Button Click
  $('.edit-btn').on('click', function () {
    $('#editForm [name="id"]').val($(this).data('id'));
    $('#editForm [name="membership_name"]').val($(this).data('title'));
    $('#editForm [name="membership_day"]').val($(this).data('day'));
    $('#editForm [name="membership_amount"]').val($(this).data('amount'));
    $('#editForm [name="status"]').val($(this).data('status'));
    $('#editModal').modal('show');
  });

  // Submit Edit Form
  $('#editForm').on('submit', function (e) {
    e.preventDefault();
    const form = $(this);
    const id = form.find('[name="id"]').val();
    const data = {
      membership_name: form.find('[name="membership_name"]').val(),
      membership_day: form.find('[name="membership_day"]').val(),
      membership_amount: form.find('[name="membership_amount"]').val(),
      status: form.find('[name="status"]').val(),
      _token: token,
      _method: 'PUT'
    };

    $.ajax({
      url: `/masterdata/membership/${id}`,
      method: 'POST',
      data: data,
      success: function () {
        alert('Membership updated successfully!');
        $('#editModal').modal('hide');
        location.reload();
      },
      error: function (xhr) {
        const errors = xhr.responseJSON?.errors || { error: ['Something went wrong.'] };
        alert(Object.values(errors).flat().join('\n'));
      }
    });
  });

  // Delete Button
  $('.delete-btn').on('click', function () {
    if (!confirm('Are you sure you want to delete this membership?')) return;

    const id = $(this).data('id');
    $.ajax({
      url: `/masterdata/membership/${id}`,
      type: 'POST',
      data: {
        _method: 'DELETE',
        _token: token
      },
      success: function () {
        alert('Membership deleted successfully!');
        location.reload();
      },
      error: function () {
        alert('Failed to delete. Try again.');
      }
    });
  });
});

</script>
-->

</body>
</html>
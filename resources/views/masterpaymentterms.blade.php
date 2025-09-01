<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Terms</title>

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
    <span class="text-black fs-5 fw-medium">Payment Terms</span>
    <div class="divider mx-3"></div>
    <i class="bi bi-house fs-5 text-dark"></i>
  </div>
  
  <div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Payment Terms</h5>
      <a href="#" class="btn btn-light btn-sm " data-bs-toggle="modal" data-bs-target="#addModal">+ Add New</a>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table id="contact-table" class="table table-striped" data-toggle="table" data-toolbar="#toolbar" data-search="true" data-show-refresh="true" data-show-toggle="true" data-show-fullscreen="false" data-show-columns="true" data-show-columns-toggle-all="true" data-detail-view="false" data-show-export="true" data-click-to-select="true" data-detail-formatter="detailFormatter" data-minimum-count-columns="2" data-show-pagination-switch="true" data-pagination="true" data-id-field="id" data-page-list="[10, 25, 50, 100, 500, 1000 ,all]" data-show-footer="true" data-response-handler="responseHandler">
          <thead class="table-primary">
            <tr>
              <th>#</th>
              <th>Payment Term</th>
              <th>Payment Term Day</th>
              <th>Created By</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
  @foreach ($paymentterms as $index => $term)
    <tr>
      <td>{{ $index + 1 }}</td>
      <td>{{ $term->payment_term }}</td>
      <td>{{ $term->payment_term_day}}</td>
      <td>{{ $term->created_by ?? 'N/A' }}</td>
      <td> 
        @if ($term->status == 1)
          <span class="badge bg-success">Active</span>
        @else
          <span class="badge bg-danger">Inactive</span>
        @endif
      </td>
      <td>
          <button class="btn btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $term->id }}">
    <i class="fas fa-edit"></i>
</button>

            <form action="{{ route('paymentterms_destroy', $term->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this term?');">
  @csrf
  @method('DELETE')
  <button type="submit" class="btn btn-sm">
    <i class="fas fa-trash"></i>
  </button>
</form>
</td>
    </tr>
    <div class="modal fade" id="editModal{{ $term->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $term->id }}" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('paymentterms_update', $term->id) }}">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Payment Term</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Payment Term</label>
            <input type="text" name="payment_term" class="form-control" value="{{ $term->payment_term }}" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Payment Term Day</label>
            <input type="number" name="payment_term_day" class="form-control" value="{{ $term->payment_term_day }}" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="1" {{ $term->status == 1 ? 'selected' : '' }}>Active</option>
              <option value="0" {{ $term->status == 0 ? 'selected' : '' }}>Inactive</option>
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
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog">
   <form action="{{ route('paymentterms_store') }}" method="POST">
  @csrf
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title">Add Payment Term</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body">
      <div class="mb-3">
        <label class="form-label">Payment Term <span class="text-danger">*</span></label>
        <input type="text" name="payment_term" class="form-control" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Payment Term Day <span class="text-danger">*</span></label>
        <input type="number" name="payment_term_day" class="form-control" required />
      </div>
    </div>
    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">Add</button>
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    </div>
  </div>
</form>

  </div>
</div>

</div>


<!-- Edit Modal -->

@include('includes.footer_script')

<script>
/*$(function () {
  const token = $('meta[name="csrf-token"]').attr('content');

  $('#addGroupForm').on('submit', function (e) {
    e.preventDefault();
    const title = $(this).find('[name="title"]').val();
const day = $(this).find('[name="day"]').val();

$.post({
  url: '/masterdata/paymentterms', // change this to your correct route
  data: { title, day, _token: token },
  success: () => location.reload()
});

  }); */

  $('.edit-btn').on('click', function () {
    const id = $(this).data('id');
    const title = $(this).data('title');
    const day = $(this).data('day');
    const status = $(this).data('status');
    $('#editForm [name="id"]').val(id);
    $('#editForm [name="title"]').val(title);
    $('#editForm [name="day"]').val(day);
    $('#editForm [name="status"]').val(status);
    $('#editModal').modal('show');
  });

 /* $('#editForm').on('submit', function (e) {
    e.preventDefault();
    const id = $(this).find('[name="id"]').val();
    const title = $(this).find('[name="title"]').val();
    const day= $(this).find('[name="day"]').val();
    const status = $(this).find('[name="status"]').val();
    $.ajax({
     url: `/masterdata/paymentterms/${id}`,  // ✅ Correct
      method: 'PUT',
      data: { title, day, status, _token: token },
      success: () => location.reload()
    });
  });

  $('.delete-btn').on('click', function () {
    if (confirm('Are you sure?')) {
      const id = $(this).data('id');
      $.ajax({
        url: `/masterdata/paymentterms/${id}`,
        method: 'DELETE',
        data: { _token: token },
        success: () => location.reload()
      });
    }
  });*/

</script>

</body>
</html>
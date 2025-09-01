<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taxes</title>
     @include('includes.header_script')
     <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<style>
    p {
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
                                        <span class="text-black fs-5 fw-medium">Taxes List</span>
                                        <div class="divider mx-3"></div>
                                        <i class="bi bi-house fs-5 text-dark"></i>
                                    </div>

                                    <div class="card">
                                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">Taxes List</h5>
                                            <a href="#" class="btn btn-light btn-sm " data-bs-toggle="modal"
                                                data-bs-target="#taxModal">+ Add New</a>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table id="contact-table" class="table table-striped"
                                                    data-toggle="table" data-toolbar="#toolbar" data-search="true"
                                                    data-show-refresh="true" data-show-toggle="true"
                                                    data-show-fullscreen="false" data-show-columns="true"
                                                    data-show-columns-toggle-all="true" data-detail-view="false"
                                                    data-show-export="true" data-click-to-select="true"
                                                    data-detail-formatter="detailFormatter"
                                                    data-minimum-count-columns="2" data-show-pagination-switch="true"
                                                    data-pagination="true" data-id-field="id"
                                                    data-page-list="[10, 25, 50, 100, 500, 1000 ,'all']"
                                                    data-show-footer="true" data-response-handler="responseHandler">

                                                    <thead class="table-primary">
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Name</th>
                                                            <th>Rate</th>
                                                            <th>Created By</th>
                                                            <th>Status</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                      @foreach ($taxes as $index => $tax)
                                                            <tr>
                                                                <td>{{ $index + 1 }}</td>
                                                                <td>{{ $tax->name }}</td>
                                                                <td>{{ $tax->rate }}</td>
                                                                <td>{{ $tax->created_by ?? 'N/A' }}</td>
                                                                <td>
                                                                    @if ($tax->status == 1)
                                                                        <span class="badge bg-success">Active</span>
                                                                    @else
                                                                        <span class="badge bg-danger">Inactive</span>
                                                                    @endif
                                                                </td>
                                                                <td>
<button class="btn" data-bs-toggle="modal" data-bs-target="#editTaxModal{{ $tax->id }}">
      <i class="fas fa-edit"></i>
    </button>
<form action="{{ route('taxes_delete', $tax->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this tax?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm ">
        <i class="fas fa-trash"></i>
    </button>
</form>

                                                                </td>
                                                            </tr>
                                                      
<div class="modal fade" id="editTaxModal{{ $tax->id }}">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('taxes_update', $tax->id) }}">
      @csrf
     
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Tax</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Tax Name <span class="text-danger">*</span></label>
            <input type="text" name="tax_name" class="form-control" value="{{ $tax->name }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Tax Rate <span class="text-danger">*</span></label>
            <input type="number" name="tax_rate" class="form-control" value="{{ $tax->rate }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="1" {{ $tax->status == 1 ? 'selected' : '' }}>Active</option>
              <option value="0" {{ $tax->status == 0 ? 'selected' : '' }}>Inactive</option>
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
            </div>
            <!-- Add Modal -->
            <div class="modal fade" id="taxModal" tabindex="-1">
                <div class="modal-dialog">
                    <form id="taxForm" action="{{ route('taxes_store') }}" method="POST">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">New Tax</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-2">
                                    <label class="form-label">Tax Name <span class="text-danger">*</span></label>
                                    <input type="text" name="tax_name" class="form-control"
                                        placeholder="Enter Tax Name" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Tax Rate <span class="text-danger">*</span></label>
                                    <input type="number" name="tax_rate" class="form-control"
                                        placeholder="Enter Tax Rate" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


        </div>
        <!-- Edit Modal -->
@include('includes.footer_script')
      

       <!-- <script>
            $(function() {
                const token = $('meta[name="csrf-token"]').attr('content');

                // ADD MEMBERSHIP
                $('#taxForm').on('submit', function(e) {
                    e.preventDefault();

                    const formData = {
                        tax_name: $(this).find('[name="tax_name"]').val(),
                        tax_rate: $(this).find('[name="tax_rate"]').val(),
                        _token: token
                    };

                    $.post({
                        url: '/masterdata/taxes', 
                        data: formData,
                        success: function(response) {
                            alert('Tax saved successfully!');
                            $('#taxModal').modal('hide');
                            $('#taxForm')[0].reset();
                            location.reload(); //  reload table if needed
                        },
                        error: function(xhr) {
                            const errors = xhr.responseJSON?.errors || {
                                error: ['Something went wrong.']
                            };
                            alert(Object.values(errors).flat().join('\n'));
                        }
                    });
                });


            });
        </script>-->



</body>

</html>

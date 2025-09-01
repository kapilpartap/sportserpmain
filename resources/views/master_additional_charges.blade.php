<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('includes.header_script')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Additional Charges</title>
</head>

<style>
    .fa-edit , .fa-trash{
        cursor: pointer;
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

            <div class="sss d-flex flex-grow-1 w-100">
                <div class="main-content w-100">
                    <div class="container-fluid pt-3">
                        <div class="fixed-top-bar d-flex align-items-center">
                            <span class="text-black fs-5 fw-medium"> Additional Charges</span>
                            <div class="divider"></div>
                            <i class="bi bi-house fs-5 text-dark"></i>
                        </div>
                        <div class="custom-wrapper">
                            <div class="container my-3 p-0">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 impbtns" style="margin-bottom: 8px;">
                                    <!-- Left Side: Import Export Dropdown -->
                                    <div>


                                    </div>
                                    <!-- Right Side: Other Buttons -->
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <!-- Icon + Select -->




                                        <!-- Search Input -->
                                      <!--  <div class="input-group search-input">
                                            <input type="text" class="form-control border-end-0"
                                                placeholder="Search List..." />
                                            <span class="input-group-text bg-white border-start-0">
                                                <i class="bi bi-search text-muted"></i>
                                            </span>
                                        </div>-->

                                       <button class="btn btn-primary bg-primary-custom" data-bs-toggle="modal" data-bs-target="#createChargeModal">Create New</button>

                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table id="categoryTable" class="table table-striped" data-toggle="table" data-toolbar="#toolbar" data-search="true" data-show-refresh="true" data-show-toggle="true" data-show-fullscreen="false" data-show-columns="true" data-show-columns-toggle-all="true" data-detail-view="false" data-show-export="true" data-click-to-select="true" data-detail-formatter="detailFormatter" data-minimum-count-columns="2" data-show-pagination-switch="true" data-pagination="true" data-id-field="id" data-page-list="[10, 25, 50, 100, 500, 1000 ,all]" data-show-footer="true" data-response-handler="responseHandler">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Additional Charge</th>
                                                    <th>Default Value</th>
                                                    <th>	Tax</th>
                                                    <th>Account Group	</th>
                                                    <th>HSN Code</th>
                                                    <th>Created By 	</th>
                                                    <th>Actions 	</th>
                                                </tr>
                                            </thead>
                                         <tbody>
            @forelse($charges as $charge)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $charge->charge_name }}</td>
                <td>₹ {{ number_format($charge->default_value,2) }}</td>
                <td>
                  {{ $charge->tax->name ?? '—' }}
                  @if($charge->tax) ({{ $charge->tax->rate }}%) @endif
                </td>
                <td>{{ $charge->group->name ?? $charge->group->title ?? '—' }}</td>
                <td>{{ $charge->hsn_sac ?? '—' }}</td>
                <td>{{ $charge->created_by ?? 'N/A' }}</td>
                <td class="d-flex justify-content-center gap-2">
      <form method="GET" action="{{ route('additionalcharges') }}">
  <input type="hidden" name="edit_id" value="{{ $charge->id }}">
  <button type="submit" class="btn btn-link text-secondary p-0">
    <i class="fas fa-edit"></i>
  </button>
</form>

<form action="{{ route('additional-charges_destroy', $charge->id) }}"
      method="POST"
      onsubmit="return confirm('Delete this charge?')">
  @csrf
  @method('DELETE')
  <button class="btn btn-link p-0 m-0 text-secondary">
    <i class="fas fa-trash"></i>
  </button>
</form>

                </td>
              </tr>
              @if(isset($editCharge))
<div class="modal fade show" id="editChargeModal" tabindex="-1" aria-labelledby="editChargeModalLabel" style="display:block;" aria-modal="true" role="dialog">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <form method="POST" action="{{ route('additional-charges_update', $editCharge->id) }}">
        @csrf
        @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title">Edit Additional Charge</h5>
          <a href="{{ route('additionalcharges') }}" class="btn-close"></a>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Charge Name</label>
            <input type="text" class="form-control" name="charge_name" value="{{ $editCharge->charge_name }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Default Value</label>
            <input type="number" class="form-control" name="default_value" value="{{ $editCharge->default_value }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Select Tax</label>
            <select name="tax_id" class="form-select" required>
              @foreach($tax as $item)
                <option value="{{ $item->id }}" {{ $item->id == $editCharge->tax_id ? 'selected' : '' }}>
                  {{ $item->name }} ({{ $item->rate }}%)
                </option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Account Group</label>
            <select name="group_id" class="form-select" required>
              @foreach($groups as $group)
                <option value="{{ $group->id }}" {{ $group->id == $editCharge->group_id ? 'selected' : '' }}>
                  {{ $group->title }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">HSN/SAC</label>
            <input type="text" class="form-control" name="hsn_sac" value="{{ $editCharge->hsn_sac }}">
          </div>
        </div>
        <div class="modal-footer">
          <a href="{{ route('additionalcharges') }}" class="btn btn-secondary">Cancel</a>
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif
            @endforeach

          </tbody>
                                        </table>


                                    </div>
                                </div>
                            </div>
                         <!--   <div
                                class="p-3 d-flex justify-content-between align-items-center flex-wrap paginationpartstock">
                                <small>Showing 1 to 15 of 213 entries</small>
                                <nav aria-label="Page navigation">
                                    <ul class="pagination pagination-sm mb-0"> -->
                                        <!-- Previous Arrow -->
                                     <!--   <li class="page-item disabled">
                                            <a class="page-link" href="#" tabindex="-1" aria-disabled="true">‹</a>
                                        </li>-->

                                        <!-- Page Numbers -->
                                     <!--   <li class="page-item active">
                                            <a class="page-link bg-primary-custom" href="#">1</a>
                                        </li>
                                        <li class="page-item"><a class="page-link furtherlink" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link furtherlink" href="#">3</a></li>
                                        <li class="page-item"><a class="page-link furtherlink" href="#">4</a></li>
                                        <li class="page-item"><a class="page-link furtherlink" href="#">5</a></li>-->

                                        <!-- Ellipsis -->
                                      <!--  <li class="page-item disabled">
                                            <a class="page-link" href="#">...</a>
                                        </li>-->

                                        <!-- Last Page -->
                                      <!--  <li class="page-item"><a class="page-link furtherlink" href="#">205</a></li>-->

                                        <!-- Next Arrow -->
                                        <!--<li class="page-item">
                                            <a class="page-link" href="#">›</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>-->
                    </div>
                </div>
            </div>
        </div>





    </div>
    </div>

   
<!-- New Additional Charge Modal -->
{{-- Add New Modal --}}
<div class="modal fade" id="createChargeModal" tabindex="-1" aria-labelledby="createChargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <form method="POST" action="{{ route('additional-charges_store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">New Additional Charge</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Charge Name</label>
            <input type="text" class="form-control" name="charge_name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Default Value</label>
            <input type="number" class="form-control" name="default_value" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Select Tax</label>
            <select name="tax_id" class="form-select" required>
              <option disabled selected>Select Tax</option>
              @foreach($tax as $item)
                <option value="{{ $item->id }}">{{ $item->name }} ({{ $item->rate }}%)</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Account Group</label>
            <select name="group_id" class="form-select" required>
              <option disabled selected>Select Group</option>
              @foreach($groups as $group)
                <option value="{{ $group->id }}">{{ $group->title }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">HSN/SAC</label>
            <input type="text" class="form-control" name="hsn_sac">
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

@include('includes.footer_script') 
</body>

<!--<script>
  $(document).on('click', '.edit-charge-btn', function () {
    const chargeId = $(this).data('id');

    // Fill form
   $('#additionalChargeForm').attr('action', '/masterdata/additional-charges/update/' + chargeId);
$('#additionalChargeForm').find('input[name="_method"]').remove(); // Remove any existing spoof


    $('#additionalChargeModalLabel').text('Edit Additional Charge');
    $('#additionalChargeForm input[name=charge_name]').val($(this).data('charge_name'));
    $('#additionalChargeForm input[name=default_value]').val($(this).data('default_value'));
    $('#additionalChargeForm select[name=tax_id]').val($(this).data('tax_id'));
    $('#additionalChargeForm select[name=group_id]').val($(this).data('group_id'));
    $('#additionalChargeForm input[name=hsn_sac]').val($(this).data('hsn_sac'));

    // Open modal
    $('#additionalChargeModal').modal('show');
  });

  // Optional: Reset modal on close
  $('#additionalChargeModal').on('hidden.bs.modal', function () {
    $('#additionalChargeForm')[0].reset();
    $('#additionalChargeForm').find('input[name="_method"]').remove();
    $('#additionalChargeForm').attr('action', '{{ route("additional-charges_store") }}');
    $('#additionalChargeModalLabel').text('New Additional Charge');
  });
</script>-->


</html>
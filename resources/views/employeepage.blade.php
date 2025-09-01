<!DOCTYPE html>
<html lang="en">

<head>
@include('includes.header_script')
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employee Table</title>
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
             <div class="fixed-top-bar d-flex align-items-center">
              <span class="text-black fs-5 fw-medium">Employee</span>
              <div class="divider"></div>
              <i class="bi bi-house fs-5 text-dark"></i>
            </div>
            <div class="custom-wrapper">
              <div class="container my-3 p-0">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 impbtns">
                  <!-- Left Side: Import Export Dropdown -->
                <div class="dropdown">
 <!--<button class="btn btn-primary dropdown-toggle bg-primary-custom" type="button"
        onclick="openColumnsModal()">
  Columns
</button-->

</div>
      
                  <!-- Right Side: Other Buttons -->
                 <div class="d-flex flex-wrap align-items-center gap-2">
  <!-- Icon + Select -->
  <div class="d-flex gap-2">
    <!-- Import Button -->
    

    <!-- NEW Download/Export Icon Button -->
     <div class="dropdown">
    <button class="btn btn-light dropdown-toggle bg-primary-custom" type="button" data-bs-toggle="dropdown" aria-expanded="false">
      <i class="bi bi-box-arrow-down"></i>
    </button>
      <ul class="dropdown-menu">
    <li>
      <a class="dropdown-item d-flex align-items-center" href="#" onclick="exportTableToXLSX('employee-table')">
        <i class="bi bi-file-earmark-excel me-2 text-success"></i> Excel
      </a>
    </li>
    <li>
      <a class="dropdown-item d-flex align-items-center" href="#" onclick="exportPdf()">
        <i class="bi bi-file-earmark-pdf me-2 text-danger"></i> PDF
      </a>
    </li>
    <li>
      <a class="dropdown-item d-flex align-items-center" href="#" onclick="exportAllExcel()">
        <i class="bi bi-file-earmark-arrow-down me-2 text-primary"></i> All data excel
      </a>
    </li>
  </ul>
  </div>

    <!-- Select Dropdown -->
    <select id="rowLimitSelect" class="form-select custom-select border-primary">
      <option selected>10</option>
      <option>25</option>
      <option>50</option>
    </select>
  </div>

  <!-- Filter Button -->
 <!-- <button id="filterBtn"
          class="btn btn-primary bg-primary-custom"
          data-bs-toggle="collapse"
          data-bs-target="#filterPanel"
          aria-expanded="false">
    <i class="bi bi-funnel me-1"></i> Filter
  </button>-->

  <!-- Search Input -->
   <div class="input-group search-input">
    <input type="text" id="tableSearchInput" class="form-control border-end-0" placeholder="Search List..." />
    <span class="input-group-text bg-white border-start-0">
      <i class="bi bi-search text-muted"></i>
    </span>
  </div>


  <!-- Create New Button -->
  <button class="btn btn-primary bg-primary-custom" onclick="window.location.href='{{route('createemployee')}}'">
    Create New
  </button>
</div>

                </div>
              </div>
              <div class="collapse mt-3" id="filterPanel">
 
</div>
      
              <div class="card">
                <div class="card-body p-0">
                  <div class="table-responsive">
                  <table id="employee-table" class="table table-striped" data-toggle="table" data-toolbar="#toolbar" data-search="true" data-show-refresh="true" data-show-toggle="true" data-show-fullscreen="false" data-show-columns="true" data-show-columns-toggle-all="true" data-detail-view="false" data-show-export="true" data-click-to-select="true" data-detail-formatter="detailFormatter" data-minimum-count-columns="2" data-show-pagination-switch="true" data-pagination="true" data-id-field="id" data-page-list="[10, 25, 50, 100, 500, 1000 ,all]" data-show-footer="true" data-response-handler="responseHandler">
                      <thead class="table-light">
                        <tr>
                         
                          <th>#</th>
                          <th>Name</th>
                          <th>Mobile No.</th>
                          <th>Email</th>
                          <th data-visible="false">Pan No.</th>
                          <th data-visible="false">Address</th>
                          <th data-visible="false">Country</th>
                          <th data-visible="false">State</th>
                          <th data-visible="false">City</th>
                          <th data-visible="false">Zip Code</th>
                          <th data-visible="false">Branch Name</th>
                          <th data-visible="false">Bank Name</th>
                          <th data-visible="false">Account No.</th>
                          <th data-visible="false">Account Holder</th>
                          <th>Status</th>
                          <th>Actions</th>
                          
                        </tr>
                      </thead>
                      <tbody>
                      @forelse($employees as $key =>$employee)
        <tr>
            <td>{{ $key + 1 }}</td>
            <!--<td>{{ $employee->name }}</td>-->
                        <td>
                            <a href="{{ route('employees_show', $employee->id) }}"  title="View">
            {{ $employee->name }}
        </a>
                           
                            
                            </td>

            <td>{{ $employee->mobile_no }}</td>
            <td>{{ $employee->email ?? '-' }}</td>
            <td>{{ $employee->pan_no }}</td>
            <td>{{ $employee->address }}</td>
            <td>{{ $employee->city }}</td>
            <td>{{ $employee->state }}</td>
            <td>{{ $employee->country }}</td>
            <td>{{ $employee->zip_code }}</td>
            <td>{{ $employee->branch_name }}</td>
            <td>{{ $employee->bank_name }}</td>
            <td>{{ $employee->account_no }}</td>
            <td>{{ $employee->account_holder_name}}</td>
            <td>
                @if ($employee->status == 1)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
            </td>
            <td>
    <div class="btn-group" role="group">
        <!-- View -->
        <!--<a href="{{ route('employees_show', $employee->id) }}" class="btn btn-sm me-1" title="View">-->
        <!--    <i class="bi bi-eye"></i>-->
        <!--</a>-->

        <!-- Edit -->
        <a href="{{ route('employees_edit', $employee->id) }}" class="btn btn-sm me-1" title="Edit">
            <i class="fas fa-edit"></i>
        </a>

        <!-- Delete -->
        <!--<form action="{{ route('employees_destroy', $employee->id) }}" method="POST" onsubmit="return confirm('Are you sure?')" style="display:inline;">-->
        <!--    @csrf-->
        <!--    @method('DELETE')-->
        <!--    <button type="submit" class="btn btn-sm me-1" title="Delete">-->
        <!--        <i class="fas fa-trash"></i>-->
        <!--    </button>-->
        <!--</form>-->
         <button type="submit" class="dropdown-item text-dark" id="{{ $employee->id }}" onclick="employees_delete(this.id)"> <i class="fa fa-trash"></i></button>
    </div>
</td>

        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center">No employees found.</td>
        </tr>
    @endforelse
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
  </div>

  <!-- column modal -->
    <div class="modal fade" id="importcolModal" tabindex="-1" aria-labelledby="columnsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content rounded-0">
      <div class="modal-header">
        <h5 class="modal-title" id="columnsModalLabel">Select Columns</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="container">
          <div class="row">
            <!-- Column 1 -->
            <div class="col">
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Sr.No.</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Name</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">First Name</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Last Name</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Company Name</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Contact No.</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Whatsapp No.</button>
            </div>

            <!-- Column 2 -->
            <div class="col">
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Email Id</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Telephone No.</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 f-bold d-flex justify-content-start px-3">GST Type</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">GSTIN</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">PAN No.</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Customer Type</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Bank Name</button>
            </div>

            <!-- Column 3 -->
            <div class="col">
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Branch Name</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Bank Account No</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">IFSC Code</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Address Line 1</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Address Line 2</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Pin Code</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">DOB</button>
            </div>

            <!-- Column 4 -->
            <div class="col">
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Opening Balance</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">CR/DR</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">City</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">State</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Country</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Created By</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Mobile No status</button>
            </div>

            <!-- Column 5 -->
            <div class="col">
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Customer Segment</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Membership Type</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Status</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Actions</button>
              <button class="btn btn-secondary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" disabled>Restore visibility</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
   
  <!-- modal code -->
  <div class="modal fade" id="importModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header py-2">
        <h6 class="modal-title">Upload Sheet</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p class="mb-2">
          Download <a href="#" class="fw-semibold text-decoration-none" style="color: #1F95D3;">Demo</a> File.
        </p>

        <div class="input-group mb-3">
          <input type="text" class="form-control" readonly>
          <button class="border-0 px-4" style="background-color: #F4F5F8;">
            <i class="bi bi-clipboard fs-5"></i>
          </button>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-3">
          <button class="btn btn-warning text-white" style="background-color: #FFB822;">Verify</button>
          <button class="btn btn-light border" data-bs-dismiss="modal" style="background-color: #E4E6EF;">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>

@include('includes.footer_script')

</body>
<script>
      
function employees_delete(contactid) {
  Swal.fire({
    title: 'Are you sure?',
    text: 'You won’t be able to revert this!',
    icon: 'warning',
    width: 340, 
    showCancelButton: true,
    confirmButtonColor: 'rgb(40, 167, 69)',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!',
    cancelButtonText: 'Cancel',
    customClass: {
       popup: 'custom-swal-popup',
        title: 'custom-swal-title',
        content: 'custom-swal-content',
        confirmButton: 'custom-swal-confirm-btn',
        cancelButton: 'custom-swal-cancel-btn',
        footer: 'custom-swal-footer'
    }
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: "{{ route('employees_destroy') }}",
        method:"POST",
        data: {
            _token: '{{ csrf_token() }}',  
            id: contactid
        },
        success: function(response) {
            // alert(response.mssg);
             Swal.fire({
                icon: 'success',
                title: 'Deactivated!',
                text: 'Your Contact has been deactivated.',
                confirmButtonColor: 'rgb(40, 167, 69)',
                customClass: {
                    popup: 'custom-swal-popup',
                    title: 'custom-swal-title',
                    content: 'custom-swal-content',
                    confirmButton: 'custom-swal-confirm-btn',
                    footer: 'custom-swal-footer'
                }
    });
          window.location.reload();
          
        },
        error: function(xhr) {
            Swal.fire('Error', 'Something went wrong!', 'error');
        console.error(err);
        }
    });
    }
  });
}
</script>
</html>
<!DOCTYPE html>

<html lang="en">



<head>

  <meta charset="UTF-8">

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Contact Table</title>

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

  

      /* Remove green background and set clean active style */

.custom-tabs .tableagen {

  padding: 6px 10px;

  border-radius: 4px;

  color: #000;

  text-decoration: none;

  position: relative;

}



.custom-tabs .tableagen.active {

  background-color: transparent !important;

  color: #1f95d3; /* Bootstrap's primary color */

  border-bottom: 2px solid #1f95d3;

  font-weight: 500;

}

.tab-icons .btn {

  height: 32px;

  min-width: 32px;

  padding: 0.375rem 0.75rem;

  display: flex;

  align-items: center;

  justify-content: center;

}



.custom-swal-popup {

      width: 300px !important;

      min-height: 200px; /* minimum height */

      padding: 1rem 1.2rem !important;

      box-sizing: border-box;

      display: flex;

      flex-direction: column;

      justify-content: space-between; /* distribute content vertically */

      font-family: Arial, sans-serif;

      font-size: 0.9rem;

    }



    /* Title styles */

    .custom-swal-title {

      font-size: 1.15rem !important;

      font-weight: 500;

      text-transform: capitalize;

      margin: 0 0 0.3rem 0 !important;

      text-align: center;

      flex-shrink: 0;

    }



    /* Content text */

    .custom-swal-content {

      font-size: 0.8rem !important;

      text-transform: capitalize;

      text-align: center;

      /*flex-grow: 1; */

      margin-bottom: 1rem !important;

      display: flex;

      align-items: center;

      justify-content: center;

      padding: 0 0.5rem;

      color: #6f727d;

    }



    /* Buttons row */

    .custom-swal-footer {

      display: flex !important;

      justify-content: center;

      /*gap: 10px;*/

      flex-shrink: 0;

    }



    /* Button styles */

    .custom-swal-confirm-btn,

    .custom-swal-cancel-btn {

      font-size: 0.85rem !important;

      padding: 0.3rem 0.9rem !important;

      min-width: 90px;

    }



    /* Smaller icon, centered */

    .swal2-icon.swal2-warning {

      font-size: 10px !important;

      line-height: 10px !important;

      width: 3.5em !important;        /* Optional: reduce width */

      height: 3.5em !important; 

      margin: 0 auto 10px auto;

      display: block;

    }

    

    .custom-wrapper{

        padding:0.5rem 1rem;

    }

    

    .table th,

    .table td{

        font-size:0.875rem;

        padding: .25rem .45rem;

    }

    

    

    





</style>



<body>

  <div class="d-flex min-vh-100">



        <!--<div class="sidebar bg-primary d-flex flex-column position-fixed h-100 colapse_sidebar">-->

            @include('includes.sidebar')

        <!--</div>-->



    <div class="d-flex flex-column contect-area flex-grow-1 bg-danger w-100">

      @include('includes.header')



      <div class="sss d-flex flex-grow-1 w-100 justify-content-center">

        <div class="main-content w-100">

          <div class="container-fluid pt-3">

            <div class="fixed-top-bar d-flex align-items-center">

              <span class="text-black fs-5 fw-medium">Contacts</span>

              <div class="divider"></div>

              <i class="bi bi-house fs-5 text-dark"></i>

            </div>

            <div class="custom-wrapper">

              <div class="container my-3 p-0 mt-2">

                <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">

                  <!-- Left Side: Import Export Dropdown -->

                 <!--<div class="dropdown">-->

                     <!--<button class="btn btn-primary dropdown-toggle bg-primary-custom" type="button"

                            onclick="openColumnsModal()">

                      Columns

                    </button>-->

                    

                    <!--</div>-->



                <div>

                    <div class="d-flex align-items-center gap-4 mb-2">

                      <div class="form-check">

                        <input class="form-check-input" type="radio" name="userType" id="customer" checked>

                        <label class="form-check-label" for="customer">Customer</label>

                      </div>

                      <div class="form-check">

                        <input class="form-check-input" type="radio" name="userType" id="supplier">

                        <label class="form-check-label" for="supplier">Supplier/Vendorr</label>

                      </div>

                      <!--<div class="form-check">-->

                      <!--  <input class="form-check-input" type="radio" name="userType" id="transport">-->

                      <!--  <label class="form-check-label" for="transport">Transport</label>-->

                      <!--</div>-->

                    </div>

 

 

 

                    <div class="dropdown">

                      <button class="btn btn-primary dropdown-toggle bg-primary-custom p-1 px-3 rounded-3" type="button"

                        onclick="openColumnsModal()">

                        Columns

                      </button>

 

                    </div>

                  </div>

      

                  <!-- Right Side: Other Buttons -->

                 <div class="d-flex flex-wrap align-items-center gap-2">

                  <!-- Icon + Select -->

                  <div class="d-flex gap-2">

                    <!-- Import Button -->

                    <!--<button class="btn btn-primary dropdown-toggle bg-primary-custom"

                            type="button"

                            onclick="openImportModal()">

                      <i class="bi bi-file-earmark-arrow-down me-1"></i> Import

                    </button>-->

                

                    <!-- NEW Download/Export Icon Button -->

                     <div class="dropdown">

                   <!-- <button class="btn btn-light dropdown-toggle bg-primary-custom" type="button" data-bs-toggle="dropdown" aria-expanded="false">

                      <i class="bi bi-box-arrow-down"></i>

                    </button>

                      <ul class="dropdown-menu">

                    <li>

                      <a class="dropdown-item d-flex align-items-center" href="#" onclick="exportTableToXLSX('contact-table')">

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

                  </ul>-->

                  </div>

                

                    <!-- Select Dropdown -->

                <!--    <select id="rowLimitSelect" class="form-select custom-select border-primary">-->

                <!--  <option value="10" selected>10</option>-->

                <!--  <option value="25">25</option>-->

                <!--  <option value="50">50</option>-->

                <!--  <option value="100">100</option>-->

                <!--  <option value="500">500</option>-->

                <!--  <option value="1000">1000</option>-->

                <!--</select>-->

                

                  </div>

                

                  <!-- Filter Button -->

                  <button id="filterBtn"

                          class="btn btn-primary bg-primary-custom"

                          data-bs-toggle="collapse"

                          data-bs-target="#filterPanel"

                          aria-expanded="false">

                    <i class="bi bi-funnel me-1"></i> Filter

                  </button>

                

                  <!-- Search Input -->

                  <div class="input-group search-input">

                    <input type="text" id="tableSearchInput" class="form-control border-end-0" placeholder="Search List..." />

                    <span class="input-group-text bg-white border-start-0">

                      <i class="bi bi-search text-muted"></i>

                    </span>

                  </div>

                

                  <!-- Create New Button -->

                  <a href="{{route('createcontactpage')}}"><button class="btn btn-primary bg-primary-custom">

                    Create New

                  </button>

                </a>

                </div>

                

                                </div>

                              </div>

                <!--              <div class="collapse mt-3" id="filterPanel">-->

                <!--  <div class="collapse mt-3 mb-3" id="filterPanel">-->

                <!--  <div class="row g-3 align-items-center">-->

                    

    <!--  Select Location -->

<!--    <div class="col-md-2">-->

<!--  <label class="form-label">Select Location</label>-->

<!--  <div class="position-relative">-->

<!--    <input type="text" id="locationInput" class="form-control form-control-sm" placeholder="Select Location" />-->

<!--    <i class="bi bi-x-circle clear-select position-absolute top-50 end-0 translate-middle-y me-2"-->

<!--       role="button" onclick="clearLocationInput()"></i>-->

<!--  </div>-->

<!--</div>-->





    <!-- 👥 Customer Segment -->

<!--    <div class="col-md-2">-->

<!--      <label class="form-label">Select Customer Segment</label>-->

<!--      <select class="form-select form-select-sm">-->

<!--        <option selected>All</option>-->

<!--        <option>Retail</option>-->

<!--        <option>Wholesaler</option>-->

<!--        <option>Merchant</option>-->

<!--        <option>Other</option>-->

<!--      </select>-->

<!--    </div>-->



    <!-- ✅ Verification Status -->

<!--    <div class="col-md-2">-->

<!--      <label class="form-label">Verification Status</label>-->

<!--      <select  id="verificationFilter" class="form-select form-select-sm">-->

<!--        <option selected>All</option>-->

<!--        <option>Verified</option>-->

<!--        <option>Pending</option>-->

<!--      </select>-->

<!--    </div>-->



    <!-- 🏅 Membership Type -->

<!--    <div class="col-md-2">-->

<!--  <label class="form-label">Membership Type</label>-->

<!--  <div class="position-relative">-->

<!--    <input list="membershipOptions" id="membershipInput" class="form-control form-control-sm" placeholder="Select Membership">-->

<!--    <datalist id="membershipOptions">-->

<!--      <option value="Gold">-->

<!--      <option value="Silver">-->

<!--      <option value="Platinum">-->

<!--    </datalist>-->

<!--    <i class="bi bi-x-circle clear-select position-absolute top-50 end-0 translate-middle-y me-2" role="button" onclick="clearMembershipInput()"></i>-->

<!--  </div>-->

<!--</div>-->



<!--  </div>-->

<!--</div>-->

<!--</div>-->

      

              <div class="card">

                <div class="card-body p-0">

                  <div class="table-responsive">

                    <table id="contact-table" class="table table-striped" data-toggle="table" data-toolbar="#toolbar" data-search="true" data-show-refresh="true" data-show-toggle="true" data-show-fullscreen="false" data-show-columns="true" data-show-columns-toggle-all="true" data-detail-view="false" data-show-export="true" data-click-to-select="true" data-detail-formatter="detailFormatter" data-minimum-count-columns="2" data-show-pagination-switch="true" data-pagination="true" data-id-field="id" data-page-size="10" data-page-list="[10, 25, 50, 100, 500, 1000, 'All']" data-show-footer="true" data-response-handler="responseHandler">

                      <thead class="table-light">

                        <tr>

                          <th><input type="checkbox" /></th>

                          <th class="col-srno">Sr. No.</th>

                          <th class="col-name" >Name</th>

                          <th class="col-contact">Contact No.</th>

                          <th class="col-whatsapp">Whatsapp No.</th>

                          <th class="col-gstin">GSTIN</th>

                          <th class="col-createdby">Created By</th>

                          <th class="col-mobilestatus">Mobile No status</th>

                          <th class="col-status">Status</th>

                          <th class="col-actions" >Actions</th>

                        </tr>

                      </thead>

<!--                      <tbody>-->

<!--@foreach ($results as $key => $result)-->

    <!--<tr>-->

<!--    <tr data-contact-type="{{ $result->contact_type }}">-->



<!--        <td><input type="checkbox" /></td>-->

<!--        <td class="col-srno">{{ $key + 1 }}</td>-->

<!--        <td class="col-name"><a href="{{ route('contact_view', $result->id) }}" class="tablea">{{ $result->first_name . ' ' . $result->last_name }}</a></td>-->

<!--        <td class="col-contact">{{ $result->mobile_no ?? '-' }}</td>-->

<!--        <td class="col-whatsapp">{{ $result->whatsapp_no ?? '-' }}</td>-->

<!--        <td class="col-gstin">{{ $result->gstin}}</td>-->

<!--        <td class="col-createdby">{{ $result->company_name}}</td>-->

<!--        <td class="col-mobilestatus" data-verification="{{ $result->mobilenostatus == 1 ? 'Verified' : 'Pending' }}">-->

<!--    {{ $result->mobilenostatus == 1 ? 'Verified' : 'Pending' }}-->

<!--</td>-->

<!--    <td class="col-status">-->

<!--        {{-- Status badge for is_active --}}-->

<!--        <span class="{{ $result->status == 1 ? 'badge-active active' : 'badge-inactive inactive' }}">-->

<!--            {{ $result->status == 1 ? 'ACTIVE' : 'DEACTIVE' }}-->

<!--        </span>-->

<!--    </td>-->

<!--    <td class="col-actions">-->

<!--  <div class="dropdown">-->

<!--    <a class="btn btn-sm btn-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">-->

<!--      <i class="bi bi-three-dots"></i>-->

<!--    </a>-->



<!--    <ul class="dropdown-menu">-->

<!--      <li>-->

<!--        <a class="dropdown-item text-dark" href="{{ route('contacts_edit', $result->id) }}">-->

<!--          <i class="fas fa-edit"></i> Edit-->

<!--        </a>-->

<!--      </li>-->

<!--      <li>-->

<!--        <button type="submit" class="dropdown-item text-dark" id="{{ $result->id }}" onclick="contacts_delete(this.id)"> <i class="fa fa-trash"></i>Delete</button>-->

<!--      </li>-->

<!--      <li>-->

<!--          <button type="submit" class="dropdown-item text-dark" id="{{ $result->id }}" onclick="contacts_deactivate(this.id)"> <i class="fa fa-ban"></i>Deactivate</button>-->

<!--      </li>-->

<!--    </ul>-->

<!--  </div>-->

<!--</td>-->



<!--    </tr>-->

<!--@endforeach-->

<!--</tbody>-->

<tbody>

    @include('contact_rows')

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

  <!--</div>-->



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

              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-srno" >Sr.No.</button>

              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-name" >Name</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-firstname">First Name</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-lastname">Last Name</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-companyname">Company Name</button>

              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-contact">Contact No.</button>

              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-whatsapp">Whatsapp No.</button>

            </div>



            <!-- Column 2 -->

            <div class="col">

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-email">Email Id</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-telephone">Telephone No.</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 f-bold d-flex justify-content-start px-3 column-toggle" data-column="col-gsttype">GST Type</button>

              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-gstin">GSTIN</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-panno">PAN No.</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-customertype">Customer Type</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-bankname">Bank Name</button>

            </div>



            <!-- Column 3 -->

            <div class="col">

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-branchbname">Branch Name</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-bankacc">Bank Account No</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-ifsc">IFSC Code</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-line1">Address Line 1</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-line2">Address Line 2</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-pincode">Pin Code</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-dob">DOB</button>

            </div>



            <!-- Column 4 -->

            <div class="col">

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-  column-toggle" data-column="col-openingbalance">Opening Balance</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-cr/dr">CR/DR</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-city">City</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-state">State</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-country">Country</button>

              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-createdby">Created By</button>

              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-mobilestatus">Mobile No status</button>

            </div>



            <!-- Column 5 -->

            <div class="col">

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-segment">Customer Segment</button>

              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="col-membershiptype">Membership Type</button>

              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3  column-toggle" data-column="col-status">Status</button>

              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3 column-toggle" data-column="actions">Actions</button>

              <button class="btn btn-secondary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" disabled>Restore visibility</button>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

</div>

   

<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">

  <div class="modal-dialog">

    <div class="modal-content">

      <form id="importForm" enctype="multipart/form-data">

        <div class="modal-header">

          <h5 class="modal-title">Import Data</h5>

          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

        </div>

        <div class="modal-body">

          <input type="file" name="file" id="importFile" class="form-control" required>

        </div>

        <div class="modal-footer">

          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

          <button type="submit" class="btn btn-primary">Upload</button>

        </div>

      </form>

    </div>

  </div>

</div>



@include('includes.footer_script')





</body>

<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script> -->

<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> -->

<script src="{{ asset('js/dashboard.js') }}"></script>



<script>

    

function contacts_active(contactid) {

  Swal.fire({

    title: 'Are you sure?',

    text: 'You won’t be able to revert this!',

    icon: 'warning',

    width: 340, 

    showCancelButton: true,

    confirmButtonColor: 'rgb(40, 167, 69)',

    cancelButtonColor: '#d33',

    confirmButtonText: 'Yes, activate it!',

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

        url: "{{ route('contacts_activate') }}",

        method:"POST",

        data: {

            _token: '{{ csrf_token() }}',  

            id: contactid

        },

        success: function(response) {

            // alert(response.mssg);

             Swal.fire({

                icon: 'success',

                title: 'Activated!',

                text: 'Your Contact has been activated.',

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



   

function contacts_deactivate(contactid) {

  Swal.fire({

    title: 'Are you sure?',

    text: 'You won’t be able to revert this!',

    icon: 'warning',

    width: 340, 

    showCancelButton: true,

    confirmButtonColor: 'rgb(40, 167, 69)',

    cancelButtonColor: '#d33',

    confirmButtonText: 'Yes, deactivate it!',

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

        url: "{{ route('contacts_deactivate') }}",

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

  

function contacts_delete(contactid) {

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

        url: "{{ route('contacts_destroy') }}",

        method:"POST",

        data: {

            _token: '{{ csrf_token() }}',  

            id: contactid

        },

        success: function(response) {

            // alert(response.mssg);

             Swal.fire({

                icon: 'success',

                title: 'Deleted!',

                text: 'Your Contact has been Deleted.',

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

<script>

    document.addEventListener('DOMContentLoaded', function () {

        const radioButtons = document.querySelectorAll('input[name="userType"]');

        const rows = document.querySelectorAll('#contact-table tbody tr');



        function filterRows(typeValue) {

            rows.forEach(row => {

                const rowType = row.getAttribute('data-contact-type');

                if (typeValue === 'all') {

                    row.style.display = '';

                } else {

                    row.style.display = rowType === typeValue ? '' : 'none';

                }

            });

        }



        radioButtons.forEach(radio => {

            radio.addEventListener('change', function () {

                let selectedId = this.id;

                let typeValue = '1'; // Default Customer



                if (selectedId === 'customer') typeValue = '1';

                else if (selectedId === 'supplier') typeValue = '2';

                else if (selectedId === 'transport') typeValue = '3';



                filterRows(typeValue);

            });

        });



        // Trigger filter on page load (show Customer by default)

        filterRows('all');



    });

</script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const radioButtons = document.querySelectorAll('input[name="userType"]');



    radioButtons.forEach(radio => {

        radio.addEventListener('change', function () {

            let typeValue = this.id === 'customer' ? 1 : (this.id === 'supplier' ? 2 : 3);



            $.ajax({

                url: "{{ route('contactpage') }}",

                type: "GET",

                data: { type: typeValue },

                success: function (response) {

                    // Replace tbody with new rows

                    $('#contact-table tbody').html(response);



                    // ✅ Recalculate rows count after switching

                    let total = $('#contact-table tbody tr').length;



                    // ✅ Tell bootstrapTable to reset pagination according to new data

                    $('#contact-table').bootstrapTable('refreshOptions', {

                        pageNumber: 1,

                        totalRows: total

                    });

                },

                error: function () {

                    Swal.fire('Error', 'Unable to load contacts!', 'error');

                }

            });

        });

    });

});



</script>









</html>




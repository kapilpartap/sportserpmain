<!DOCTYPE html>
<html lang="en">

<head>
  @include('includes.header_script')
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Contact Page</title>
  
<style>
  p {
    margin-bottom: 0;
  }

  .bg-group {
    background: #e6e6e6;
  }

  .variant-table td:first-child,
  .variant-table th:first-child {
    width: 42px;
  }

  .table th {
    /* font-size: 12px; */
    /* display: flex; */
    align-items: flex-end;
  }

  .nav-tabs .nav-link {
    color: #2e2e2e;
    padding: 5px unset;
  }
  
  .nav-tabs .nav-link:hover{
      color:black;
  }

  .nav-tabs .nav-link.active {
    border: 0;
    border-radius: 0;
    border-bottom: 2px solid #1f95d3;
    color: #1f95d3;
  }

  .tab-icons .btn {
    margin-left: 4px;
  }

  .custom-table tbody tr:nth-child(odd) td {
    background: unset;
  }

  .add_dropdown.dropdown-toggle::after {
    display: none !important;
  }
</style>
</head>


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
              <span class="text-blue fw-medium fs-7">{{ $contact->first_name }} {{ $contact->last_name }}</span>
              <div class="divider"></div>
              <a href="dashboard.html"><img src="assets\images\home_icon.png" alt="" class="pb-1"></a>
              <a href="contactpage.html" class="fs-7 text-secondary text-decoration-none ms-3"> - Customer</a>
            </div>




            <div class="custom-wrapper bg-white py-0 pb-1">
              <div class="row">
                <!-- Bootstrap Nav Tabs -->
                <div class="col-12 col-md d-flex flex-wrap align-items-center custom-tabs mb-2 mb-md-0">
                  <ul class="nav nav-tabs border-0" id="contactTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                      <button class="nav-link active fs-7 fw-medium" id="general-tab" data-bs-toggle="tab"
                        data-bs-target="#general" type="button" role="tab" aria-controls="general" aria-selected="true">
                        General Details
                      </button>
                    </li>
                    <li class="nav-item" role="presentation">
                      <button class="nav-link fs-7 fw-medium" id="address-tab" data-bs-toggle="tab" data-bs-target="#address"
                        type="button" role="tab" aria-controls="address" aria-selected="false">
                        Address Ledger
                      </button>
                    </li>
                    <li class="nav-item" role="presentation">
                      <button class="nav-link fs-7 fw-medium" id="invoice-tab" data-bs-toggle="tab" data-bs-target="#invoice"
                        type="button" role="tab" aria-controls="invoice" aria-selected="false">
                        Invoice
                      </button>
                    </li>
                    <li class="nav-item" role="presentation">
                      <button class="nav-link fs-7 fw-medium" id="credit-tab" data-bs-toggle="tab" data-bs-target="#credit"
                        type="button" role="tab" aria-controls="credit" aria-selected="false">
                        Credit Note
                      </button>
                    </li>
                    <li class="nav-item" role="presentation">
                      <button class="nav-link fs-7 fw-medium" id="receipt-tab" data-bs-toggle="tab" data-bs-target="#receipt"
                        type="button" role="tab" aria-controls="receipt" aria-selected="false">
                        Receipt
                      </button>
                    </li>
                    <li class="nav-item" role="presentation">
                      <button class="nav-link fs-7 fw-medium" id="payment-tab" data-bs-toggle="tab" data-bs-target="#payment"
                        type="button" role="tab" aria-controls="payment" aria-selected="false">
                        Payment
                      </button>
                    </li>
                  </ul>
                </div>

                <!-- Action Icons -->
                <div class="col-12 col-md-auto d-flex justify-content-md-end tab-icons py-2">
                  <button class="btn btn-outline-info btn-sm rounded-3 border-secondary">
                    <i class="fa-solid fa-book text-black"></i>
                  </button>
                  <button class="btn btn-sm bg-success rounded-3" data-bs-toggle="modal" data-bs-target="#uploadModal">
                    <i class="fa-solid fa-upload text-white"></i>
                  </button>
                  <button class="btn bg-warning btn-sm trash text-white rounded-3">
                    <img src="assets/images/pdf_icon.png" alt="" height="14px" width="11px">
                  </button>
                  <button class="btn btn-outline-info btn-sm bg-primary-custom rounded-3">
                    <i class="bi bi-pencil-square"></i>
                  </button>
                  <button class="btn btn-outline-danger btn-sm trash text-white rounded-3" data-bs-toggle="modal"
                    data-bs-target="#deleteModal">
                    <i class="bi bi-trash"></i>
                  </button>
                  <div class="dropdown">
                    <button
                      class="btn btn-outline-primary btn-sm rounded-3 bg-primary dropdown-toggle text-white add_dropdown"
                      type="button" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="fa-solid fa-plus text-white"></i>
                    </button>

                    <ul class="dropdown-menu shadow">
                      <li><a class="dropdown-item" href="#">Invoice</a></li>
                      <li><a class="dropdown-item" href="Recipe_create_new.html">Receive Payment</a></li>
                      <li><a class="dropdown-item" href="#">Make Credit Note</a></li>
                      <!-- credit note pages are pending-->
                    </ul>
                  </div>
                </div>
              </div>

              <div class="tab-line m-0 mb-3"></div>

              <!-- Bootstrap Tab Content -->
              <div class="tab-content" id="contactTabsContent">
                <!-- General Details Tab -->
                <div class="tab-pane fade show active bg-white" id="general" role="tabpanel"
                  aria-labelledby="general-tab">
                  <div class="table-responsive variant-table mb-4 bg-white">
                    <div class="w-100 row justify-content-start">
                      <div class="col-sm-6 col-md-5 col-lg-4 ms-3 rounded-3 border-0 overflow-hidden">
                        <table class="table table-bordered mb-0 hover">
                          <thead>
                            <tr>
                              <td colspan="2" class="text-start fw-bold">
                                Since <span class="text-primary">{{ \Carbon\Carbon::parse($contact->created_at)->format('d/m/Y H:i A') }}</span>
                              </td>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="text-start" style="width: 40%; font-weight: 600;">Name</td>
                              <td class="text-start text-secondary" style="width: 60%;">{{ $contact->first_name }} {{ $contact->last_name }}</td>
                            </tr>
                            <tr>
                              <td class="text-start" style="font-weight: 600;">Company Name</td>
                              <td class="text-start text-secondary">{{ $contact->company_name ?? 'No Company Name is provided' }}</td>
                            </tr>
                            <tr>
                              <td class="text-start" style="font-weight: 600;">Type</td>
                              <td class="text-start text-secondary"> @php
                                               $types = [
                                               1 => 'Customer',
                                               2 => 'Supplier',
                                               3 => 'Transporter',
                                               4 => 'Other',
                                             ];
                                              @endphp
                                             {{ $types[$contact->contact_type] ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                              <td class="text-start" style="font-weight: 600;">Code</td>
                              <td class="text-start text-secondary">{{ $contact->code }}</td>
                            </tr>
                            <tr>
                              <td class="text-start" style="font-weight: 600;">Contact No.</td>
                              <td class="text-start text-secondary">@if($contact->mobile_no) <a href="tel:{{ $contact->mobile_no }}">{{ $contact->mobile_no }}</a>@else Mobile No. is Not provided @endif</td>
                            </tr>
                            <tr>
                              <td class="text-start" style="font-weight: 600;">Whatsapp No.</td>
                              <td class="text-start text-secondary">{{ $contact->whatsapp_no ?? $contact->mobile_no }}</td>
                            </tr>
                            <tr>
                              <td class="text-start" style="font-weight: 600;">Email</td>
                              <td class="text-start text-secondary">{{ $contact->email ?? 'Email is Not Provided' }}</td>
                            </tr>
                            <tr>
                              <td class="text-start" style="font-weight: 600;">PAN No.</td>
                              <td class="text-start text-secondary">{{ $contact->pan_no ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                              <td class="text-start" style="font-weight: 600;">Membership</td>
                              <td class="text-start text-secondary">@php
                                                    $memberships = [
                                                    1 => 'Basic',
                                                    2 => 'Silver',
                                                    3 => 'Gold',
                                                 ];
                                                   @endphp
                                             {{ $memberships[$contact->membership ?? 0] ?? '-' }}
                            </td>
                            </tr>
                            <tr>
                              <td class="text-start" style="font-weight: 600;">Due Payment</td>
                              <td class="text-start text-secondary">{{ number_format($contact->due_payment ?? 0, 2) }}</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>

                      <div class="col-sm-6 col-md-5 col-lg-4 ms-1 rounded">
                        <table class="table table-bordered mb-0">
                          <tbody>
                            <tr>
                              <td class="text-start" style="width: 40%; font-weight: 600;">Telephone No.</td>
                              <td class="text-start text-secondary" style="width: 60%;">{{ $contact->telephone_no ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                              <td class="text-start" style="font-weight: 600;">Date Of Birth</td>
                              <td class="text-start text-secondary">{{ $contact->dob ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                              <td class="text-start" style="font-weight: 600;">Anniversary Date</td>
                              <td class="text-start text-secondary">{{ $contact->anniversary_date ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                              <td class="text-start" style="font-weight: 600;">Remarks</td>
                              <td class="text-start text-secondary">{{ $contact->remarks ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                              <td class="text-start" style="font-weight: 600;">Account Group Name</td>
                              <td class="text-start text-secondary">{{ $contact->accountGroup->name ?? 'N/A' }}</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Address Ledger Tab -->
                <div class="tab-pane fade" id="address" role="tabpanel" aria-labelledby="address-tab">
                  <!-- Add your Address Ledger content here -->
                  <!-- <p class="p-3">Address Ledger content goes here...</p> -->
                  <div class="table-responsive mb-4 bg-white">
                    <div class="w-100 row justify-content-start">
                      <div class="col-sm-6 col-md-5 col-lg-4 ms-3 p-0">
                        <div class="">
                          <table class="table table-bordered mb-0">
                            <thead>
                              <tr>
                                <td colspan="2" class="text-start bg-light fw-bold text-dark rounded-top">
                                  Default Address
                                </td>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td class="text-start fw-medium">First Name</td>
                                <td class="text-start">{{ $contact->first_name }}</td>
                              </tr>
                              <tr>
                                <td class="text-start fw-medium">Last Name</td>
                                <td class="text-start">{{ $contact->last_name }}</td>
                              </tr>
                              <tr>
                                <td class="text-start fw-medium">Company Name</td>
                                <td class="text-start">{{ $contact->company_name }}</td>
                              </tr>
                              <tr>
                                <td class="text-start fw-medium">Mobile No.</td>
                                <td class="text-start">{{ $contact->mobile_no  }}</td>
                              </tr>
                              <tr>
                                <td class="text-start fw-medium">Email</td>
                                <td class="text-start">{{ $contact->email ?? 'Email is Not Provided' }}</td>
                              </tr>
                               @foreach($addresses as $address)
                              <tr>
                                <td class="text-start fw-medium">GST Type</td>
                                <td class="text-start">@if($address->gst_type == 1) UnRegistered @elseif($address->gst_type == 2) Registered Regular @else Registered Composition @endif</td>
                              </tr>
                              <tr>
                                <td class="text-start fw-medium">GSTIN</td>
                                <td class="text-start">@if($address->gst_type == 1) N/A @else {{ $address->gstin }} @endif</td>
                              </tr>
                              <tr>
                                <td class="text-start fw-medium">Address Line 1</td>
                                <td class="text-start">{{ $address->address_line1 }}</td>
                              </tr>
                              <tr>
                                <td class="text-start fw-medium">Address Line 2</td>
                                <td class="text-start">{{ $address->address_line2 }}</td>
                              </tr>
                              <tr>
                                <td class="text-start fw-medium">Country</td>
                                <td class="text-start">{{ $address->country }}</td>
                              </tr>
                              <tr>
                                <td class="text-start fw-medium">State</td>
                                <td class="text-start">{{ $address->state }}</td>
                              </tr>
                              <tr>
                                <td class="text-start fw-medium">City</td>
                                <td class="text-start">{{ $address->city }}</td>
                              </tr>
                              <tr>
                                <td class="text-start fw-medium">ZIP/Postal Code</td>
                                <td class="text-start">{{ $address->pincode }}</td>
                              </tr>
                                @endforeach
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Invoice Tab -->
                <div class="tab-pane fade bg-white" id="invoice" role="tabpanel" aria-labelledby="invoice-tab">
                  <!-- Add your Invoice content here -->
                  <!-- <p class="p-3">Invoice content goes here...</p> -->

                  <div class="card border-0">
                    <div class="card-body p-0">
                      <div class="table-responsive">
                        <table class="table table-bordered text-center mb-0 custom-table">
                          <thead class="table-light">
                            <tr>
                              <th>#</th>
                              <th>Invoice No.</th>
                              <th>Date</th>
                              <th>Total Amount</th>
                              <th>Paid Amount</th>
                              <th>Due Amount</th>
                              <th>Feedback</th>
                              <th>Branch Name</th>
                              <th>Created By</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td>1</td>
                              <td><a href="#" class="tablea text-primary">ORD1256</a></td>
                              <td>17/06/2025</td>
                              <td>200.00</td>
                              <td>200.00</td>
                              <td>0.00</td>
                              <td>-</td>
                              <td>Swimming Pool Kurukshetra</td>
                              <td>Swimming Pool Kurukshetra</td>
                              <td>
                                <div class="rounded-circle d-flex justify-content-center align-items-center"
                                  onclick="create_pdf()">
                                  <img src="assets/images/pdf_icon.png" alt="" height="14px" width="11px">
                                </div>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                  <div class="p-3 d-flex justify-content-between align-items-center flex-wrap paginationpartstock">
                    <small>Showing 1 to 10 of 697 entries</small>
                    <nav aria-label="Page navigation" style="min-height: unset;">
                      <ul class="pagination pagination-sm mb-0">
                        <!-- Previous Arrow -->
                        <li class="page-item disabled">
                          <a class="page-link" href="#" tabindex="-1" aria-disabled="true">‹</a>
                        </li>

                        <!-- Page Numbers -->
                        <li class="page-item active">
                          <a class="page-link bg-primary-custom" href="#">1</a>
                        </li>




                        <!-- Next Arrow -->
                        <li class="page-item">
                          <a class="page-link" href="#">›</a>
                        </li>
                      </ul>
                    </nav>
                  </div>
                </div>

                <!-- Credit Note Tab -->
                <div class="tab-pane fade bg-white" id="credit" role="tabpanel" aria-labelledby="credit-tab">
                  <!-- Add your Credit Note content here -->
                  <!-- <p class="p-3">Credit Note content goes here...</p> -->

                  <div class="card border-0">
                    <div class="card-body p-0">
                      <div class="table-responsive">
                        <table class="table table-bordered text-center mb-0 custom-table">
                          <thead class="table-light">
                            <tr>
                              <th>#</th>
                              <th>Credit Note No.</th>
                              <th>Date</th>
                              <th>Total Amount</th>
                              <th>Paid Amount</th>
                              <th>Due Amount</th>
                              <th>Created By</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td colspan="8">No table availabe in table</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>

                  <div class="p-3 d-flex justify-content-between align-items-center flex-wrap paginationpartstock">
                    <small>Showing 1 to 10 of 697 entries</small>
                    <nav aria-label="Page navigation" style="min-height: unset;">
                      <ul class="pagination pagination-sm mb-0">
                        <!-- Previous Arrow -->
                        <li class="page-item disabled">
                          <a class="page-link" href="#" tabindex="-1" aria-disabled="true">‹</a>
                        </li>

                        <!-- Page Numbers -->
                        <li class="page-item active">
                          <a class="page-link bg-primary-custom" href="#">1</a>
                        </li>




                        <!-- Next Arrow -->
                        <li class="page-item">
                          <a class="page-link" href="#">›</a>
                        </li>
                      </ul>
                    </nav>
                  </div>
                </div>

                <!-- Receipt Tab -->
                <div class="tab-pane fade bg-white" id="receipt" role="tabpanel" aria-labelledby="receipt-tab">
                  <!-- Add your Receipt content here -->
                  <!-- <p class="p-3">Receipt content goes here...</p> -->
                  <div class="card border-0">
                    <div class="card-body p-0">
                      <div class="table-responsive">
                        <table class="table table-bordered text-center mb-0 custom-table">
                          <thead class="table-light">
                            <tr>
                              <th>#</th>
                              <th>Recipt No.</th>
                              <th>Date</th>
                              <th>Pawment Mode</th>
                              <th>Amount</th>
                              <th>Created By</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="fw-normal">1</td>
                              <td class="text-primary fw-normal">Pay1415</td>
                              <td class="fw-normal">19/06/2025</td>
                              <td class="fw-normal">Cash</td>
                              <td class="fw-normal">400</td>
                              <td class="fw-normal">Swimming pool Kurukshetra</td>
                              <td class="fw-normal">
                                <i class="la la-edit"></i><!-- Recipt edit is pending-->
                                <img src="assets/images/pdf_icon.png" alt="" height="10px" width="8px">

                                <button class="btn p-0" data-bs-toggle="modal" data-bs-target="#deleteModal"><i
                                    class=" la la-trash"></i></button>


                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                  <div class="p-3 d-flex justify-content-between align-items-center flex-wrap paginationpartstock">
                    <small>Showing 1 to 10 of 697 entries</small>
                    <nav aria-label="Page navigation" style="min-height: unset;">
                      <ul class="pagination pagination-sm mb-0">
                        <!-- Previous Arrow -->
                        <li class="page-item disabled">
                          <a class="page-link" href="#" tabindex="-1" aria-disabled="true">‹</a>
                        </li>

                        <!-- Page Numbers -->
                        <li class="page-item active">
                          <a class="page-link bg-primary-custom" href="#">1</a>
                        </li>




                        <!-- Next Arrow -->
                        <li class="page-item">
                          <a class="page-link" href="#">›</a>
                        </li>
                      </ul>
                    </nav>
                  </div>
                </div>

                <!-- Payment Tab -->
                <div class="tab-pane fade bg-white" id="payment" role="tabpanel" aria-labelledby="payment-tab">
                  <!-- Add your Payment content here -->
                  <!-- <p class="p-3">Payment content goes here...</p> -->
                  <div class="card border-0">
                    <div class="card-body p-0">
                      <div class="table-responsive">
                        <table class="table table-bordered text-center mb-0 custom-table">
                          <thead class="table-light">
                            <tr>
                              <th>#</th>
                              <th>Recipt No.</th>
                              <th>Date</th>
                              <th>Pawment Mode</th>
                              <th>Amount</th>
                              <th>Created By</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="fw-normal" colspan="7">No data available in the table
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                  <div class="p-3 d-flex justify-content-between align-items-center flex-wrap paginationpartstock">
                    <small>Showing 0 of 0 entries</small>
                    <nav aria-label="Page navigation" style="min-height: unset;">
                      <ul class="pagination pagination-sm mb-0">
                        <!-- Previous Arrow -->
                        <li class="page-item disabled">
                          <a class="page-link" href="#" tabindex="-1" aria-disabled="true">‹</a>
                        </li>

                        <!-- Page Numbers -->
                        <li class="page-item active">
                          <a class="page-link bg-primary-custom" href="#">1</a>
                        </li>




                        <!-- Next Arrow -->
                        <li class="page-item">
                          <a class="page-link" href="#">›</a>
                        </li>
                      </ul>
                    </nav>
                  </div>
                </div>
              </div>
            </div>







          </div>
        </div>
      </div>

    </div>

</div>
<div class="modal fade modal-sm" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content text-center p-4 rounded-4">

        <!-- Warning Icon -->
        <div class="mx-auto mb-3"
          style="width: 60px; height: 60px; border-radius: 50%; border: 4px solid #f8bb86; display: flex; align-items: center; justify-content: center;">
          <i class="bi bi-exclamation-lg" style="color: #f8bb86; font-size: 28px;"></i>
        </div>

        <!-- Modal Body -->
        <h4 class="fw-bold text-secondary">Are You Sure?</h4>
        <p class="text-muted mb-4 text-secondary">You won’t be able to revert this!</p>

        <!-- Buttons -->
        <div class="d-flex justify-content-center gap-2">
          <button class="btn btn-success px-4 fw-semibold fs-7 rounded-3">Yes, Delete It!</button>
          <button class="btn btn-danger px-4 fw-semibold fs-7 rounded-3" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>





  <!-- modal code -->
  <div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered  modal-sm">
      <div class="modal-content   rounded-4">
        <div class="modal-header py-2">
          <h6 class="modal-title">Attachment Upload</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body py-2">



          <div class="input-group mb-2">
            <input type="text" class="form-control px-3 bg-light border" placeholder="No file selected"
              id="fileNameDisplay" readonly>
            <label class="input-group-text bg-light border-2" style="cursor: pointer; ">
              <input type="file" id="fileInput" hidden>
              <!-- <i class="bi bi-file-earmark"></i> -->
              Browse
            </label>
          </div>
          <p class="mb-2 text-danger fw-normal fs-7">
            No file chosen
            Accepted formats: JPG,JPEG,PNG,BMP,PDF
          </p>
          <div class="d-flex justify-content-end gap-2 mt-2">
            <button class="btn text-white" style="background-color: #FFB822;">Verify</button>
            <button class="btn text-dark" style="background-color: #E4E6EF;" data-bs-dismiss="modal">Cancel</button>
          </div>
        </div>
      </div>
    </div>
  </div>
@include('includes.footer_script')

</body>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.toggle-batch-btn');
    const rows = document.querySelectorAll('.batch-row');
    buttons.forEach((btn, i) => {
      btn.addEventListener('click', () => {
        const batch = rows[i];
        batch.style.display = batch.style.display === 'table-row' ? 'none' : 'table-row';
      });
    });
  });
</script>
</html>


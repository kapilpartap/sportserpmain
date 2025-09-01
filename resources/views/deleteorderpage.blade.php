<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Order</title>
  @includes('include.header_script')
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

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
              <span class="text-black fs-5 fw-medium">Delete Order List</span>
              <div class="divider"></div>
              <i class="bi bi-house fs-5 text-dark"></i>
            </div>
            <div class="custom-wrapper">
          <div class="container my-3 p-0">
            <div
              class="d-flex flex-wrap align-items-center justify-content-between gap-2 impbtns"
            >
              <!-- Left Side: Import Export Dropdown -->
                       <div class="dropdown">
 <button class="btn btn-primary dropdown-toggle bg-primary-custom" type="button"
        onclick="openColumnsModal()">
  Columns
</button>

</div>

              <!-- Right Side: Other Buttons -->
              <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Icon + Select -->
               <div class="dropdown">
    <button class="btn btn-light dropdown-toggle bg-primary-custom" type="button" data-bs-toggle="dropdown" aria-expanded="false">
      <i class="bi bi-box-arrow-down"></i>
    </button>
      <ul class="dropdown-menu">
    <li>
      <a class="dropdown-item d-flex align-items-center" href="#" onclick="exportExcel()">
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

                <!-- Filter Button -->
                <button class="btn btn-primary bg-primary-custom">
                  <i class="bi bi-funnel me-1"></i> Filter
                </button>

                <!-- Search Input -->
                <div class="input-group search-input">
                  <input
                    type="text"
                    class="form-control border-end-0"
                    placeholder="Search List..."
                  />
                  <span class="input-group-text bg-white border-start-0">
                    <i class="bi bi-search text-muted"></i>
                  </span>
                </div>

                <!-- Create New Button -->
              
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-body p-0">
              <div class="table-responsive">
                <table
                  class="table table-bordered text-center mb-0 custom-table"
                >
                  <thead class="table-light">
                    <tr>
                      <th>Sr. No.</th>
                      <th>Invoice No</th>
                      <th>Date</th>
                      <th>Created Date</th>
                      <th>Due Date</th>
                      <th>Customer Name</th>
                      <th>Total Amount</th>
                      <th>Due Amount</th>
                      <th>Payment Mode</th>
                      <th>Payment Status</th>
                      <th>Credit Applied Amt</th>
                      <th>Order Type</th>
                      <th>Feedback</th>
                      <th>Created By</th>
                      <th>Channel Name</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1</td>
                      <td>ORD10</td>
                      <td>09-04-2025</td>
                      <td>15:32:44</td>
                      <td>-</td>
                      <td class="tablea">Akash</td>
                      <td>750</td>
                      <td>750</td>
                      <td>Walkin</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>-</td>
                      <td>POS</td>
                      <td>-</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>08-04-2025 16:40:27</td>
                      <td>-</td>
                    </tr>
                    <tr>
                      <td>2</td>
                      <td>ORD9</td>
                      <td>09-04-2025</td>
                      <td>13:46:28</td>
                      <td>-</td>
                      <td class="tablea">Gaurav</td>
                      <td>250</td>
                      <td>250</td>
                      <td>Walkin</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>-</td>
                      <td>POS</td>
                      <td>-</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>08-04-2025 16:40:27</td>
                      <td>-</td>
                    </tr>
                    <tr>
                      <td>3</td>
                      <td>ORD8</td>
                      <td>09-04-2025</td>
                      <td>13:33:36</td>
                      <td>-</td>
                      <td class="tablea">Mahesh</td>
                      <td>1250</td>
                      <td>1250</td>
                      <td>Walkin</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>-</td>
                      <td>POS</td>
                      <td>-</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>08-04-2025 16:40:27</td>
                      <td>-</td>
                    </tr>
                    <tr>
                      <td>4</td>
                      <td>ORD7</td>
                      <td>08-04-2025</td>
                      <td>18:56:54</td>
                      <td>-</td>
                      <td class="tablea">Suraj</td>
                      <td>750</td>
                      <td>750</td>
                      <td>Walkin</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>-</td>
                      <td>POS</td>
                      <td>-</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>08-04-2025 16:40:27</td>
                      <td>-</td>
                    </tr>
                    <tr>
                      <td>5</td>
                      <td>ORD6</td>
                      <td>08-04-2025</td>
                      <td>18:03:00</td>
                      <td>-</td>
                      <td class="tablea">Vishal</td>
                      <td>500</td>
                      <td>500</td>
                      <td>Walkin</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>-</td>
                      <td>POS</td>
                      <td>-</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>08-04-2025 16:40:27</td>
                      <td>-</td>
                    </tr>
                    <tr>
                      <td>6</td>
                      <td>ORD5</td>
                      <td>09-04-2025</td>
                      <td>15:32:44</td>
                      <td>-</td>
                      <td class="tablea">Bhavye Verma</td>
                      <td>250</td>
                      <td>250</td>
                      <td>Walkin</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>-</td>
                      <td>POS</td>
                      <td>-</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>08-04-2025 16:40:27</td>
                      <td>-</td>
                    </tr>
                    <tr>
                      <td>7</td>
                      <td>ORD4</td>
                      <td>08-04-2025</td>
                      <td>15:02:44</td>
                      <td>-</td>
                      <td>-</td>
                      <td>450</td>
                      <td>450</td>
                      <td>Walkin</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>-</td>
                      <td>POS</td>
                      <td>-</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>08-04-2025 16:40:27</td>
                      <td>-</td>
                    </tr>
                    <tr>
                      <td>8</td>
                      <td>ORD3</td>
                      <td>08-04-2025</td>
                      <td>17:12:08</td>
                      <td>-</td>
                      <td class="tablea">Jashanpreet</td>
                      <td>250</td>
                      <td>250</td>
                      <td>Walkin</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>-</td>
                      <td>POS</td>
                      <td>-</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>08-04-2025 16:40:27</td>
                      <td>-</td>
                    </tr>
                    <tr>
                      <td>9</td>
                      <td>ORD2</td>
                      <td>08-04-2025</td>
                      <td>17:10:23</td>
                      <td>-</td>
                      <td class="tablea">Navdeep</td>
                      <td>480</td>
                      <td>480</td>
                      <td>Walkin</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>-</td>
                      <td>POS</td>
                      <td>-</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>08-04-2025 16:40:27</td>
                      <td>-</td>
                    </tr>
                    <tr>
                      <td>10</td>
                      <td>ORD1</td>
                      <td>27-05-2025</td>
                      <td>14:41:17</td>
                      <td>-</td>
                      <td class="tablea">Walk in Alam</td>
                      <td>750</td>
                      <td>750</td>
                      <td>Walkin</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>-</td>
                      <td>POS</td>
                      <td>-</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>08-04-2025 16:40:27</td>
                      <td>-</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <div
            class="p-3 d-flex justify-content-between align-items-center flex-wrap paginationpartstock"
          >
           <small>Showing 1 to 15 of 3064 entries</small>
                  <nav aria-label="Page navigation">
  <ul class="pagination pagination-sm mb-0">
    <!-- Previous Arrow -->
    <li class="page-item disabled">
      <a class="page-link" href="#" tabindex="-1" aria-disabled="true">‹</a>
    </li>

    <!-- Page Numbers -->
    <li class="page-item active">
      <a class="page-link bg-primary-custom" href="#">1</a>
    </li>
    <li class="page-item"><a class="page-link furtherlink" href="#">2</a></li>
    <li class="page-item"><a class="page-link furtherlink" href="#">3</a></li>
    <li class="page-item"><a class="page-link furtherlink" href="#">4</a></li>
    <li class="page-item"><a class="page-link furtherlink" href="#">5</a></li>

    <!-- Ellipsis -->
    <li class="page-item disabled">
      <a class="page-link" href="#">...</a>
    </li>

    <!-- Last Page -->
    <li class="page-item"><a class="page-link furtherlink" href="#">205</a></li>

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

  
  <!-- column modal -->
    <div class="modal fade" id="columnsModal" tabindex="-1" aria-labelledby="columnsModalLabel" aria-hidden="true">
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


</html>
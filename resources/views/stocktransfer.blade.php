<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Transfer</title>
    @include('includes.header_script')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<style>
    :root {
        --primary: #1f9fd3;
        --grey: rgba(161, 161, 161, 1);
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
              <span class="text-black fs-5 fw-medium">Stock Transfer</span>
              <div class="divider"></div>
              <i class="bi bi-house fs-5 text-dark"></i>
            </div>
            <div class="custom-wrapper">
              <div class="container my-3 p-0">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 impbtns">
                  <!-- Left Side: Import Export Dropdown -->
                  <div class="dropdown">
                  </div>

                  <!-- Right Side: Other Buttons -->
                  <div class="d-flex flex-wrap align-items-center gap-2">
                    <!-- Icon + Select -->
                    <div class="d-flex gap-2">
                      <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle bg-primary-custom" type="button"
                          data-bs-toggle="dropdown" aria-expanded="false">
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
                      <select class="form-select custom-select border-primary">
                        <option selected>10</option>
                        <option>25</option>
                        <option>50</option>
                      </select>
                    </div>

                    <!-- Filter Button -->
                    <button class="btn btn-primary bg-primary-custom" onclick="toggleFilters()">
                      <i class="bi bi-funnel me-1"></i> Filter
                    </button>

                    <!-- Search Input -->
                    <div class="input-group search-input">
                      <input type="text" class="form-control border-end-0" placeholder="Search List..." />
                      <span class="input-group-text bg-white border-start-0">
                        <i class="bi bi-search text-muted"></i>
                      </span>
                    </div>

                    <!-- Create New Button -->
                    <a class="btn btn-primary bg-primary-custom" href="{{route('stocktransfernew')}}">
                      Create New
                    </a>

                  </div>
                </div>
                <div class="container mt-3">
                  <div class="row g-3 align-items-end mb-3 d-none" id="filterSection">

                    <!-- Stock Transfer Date -->
                    <div class="col-md-3">
                      <label class="form-label">Stock Transfer Date</label>
                      <div class="input-group">
                        <input type="text" id="stockTransferDate" class="form-control" />
                        <span class="input-group-text" id="calender_range_icon">
                          <i class="bi bi-calendar3"></i>
                        </span>
                      </div>
                    </div>


                    <!-- From Location -->
                    <div class="col-md-3">
                      <label class="form-label">From Location</label>
                      <select class="form-select">
                        <option>All</option>
                      </select>
                    </div>

                    <!-- To Location -->
                    <div class="col-md-3">
                      <label class="form-label">To Location</label>
                      <select class="form-select">
                        <option>All</option>
                      </select>
                    </div>

                    <!-- Status -->
                    <div class="col-md-3">
                      <label class="form-label">Status</label>
                      <select class="form-select">
                        <option>Select Status</option>
                      </select>
                    </div>

                  </div>
                </div>



                <div class="card">
                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <table class="table table-bordered text-center mb-0 custom-table">
                        <thead class="table-light">
                          <tr>
                            <th>#</th>
                            <th>Transfer No</th>
                            <th>Transfer Date</th>
                            <th>From Location</th>
                            <th>To Location</th>
                            <th>Net Amount</th>
                            <th>Qty </th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td colspan="10" class="fw-light text-secondary">No data available in table</td>
                          </tr>

                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
                <div class="p-3 d-flex justify-content-between align-items-center flex-wrap paginationpartstock">
                  <small>Showing 0 of 0 entries</small>
                  <nav>
                    <ul class="pagination pagination-sm mb-0">
                      <li class="page-item disabled">
                        <a class="page-link" href="#">‹</a>
                      </li>
                      <li class="page-item active">
                        <a class="page-link bg-primary-custom" href="#">1</a>
                      </li>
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

@include('includes.footer_script')
       
</body>


</html>
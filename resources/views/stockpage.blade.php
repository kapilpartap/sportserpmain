<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stock</title> 
  @include('includes.header_script')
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
              <span class="text-black fs-5 fw-medium">Stock</span>
              <div class="divider"></div>
              <i class="bi bi-house fs-5 text-dark"></i>
            </div>
            <div class="custom-wrapper">
              <div class="container my-3 p-0">
                {{-- <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 impbtns">
                  <!-- Left Side: Import Export Dropdown -->
                  <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle bg-primary-custom" type="button"
                      data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="bi bi-file-earmark-arrow-down me-1"></i> Import
                      Export
                    </button>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="#">Import</a></li>
                      <li><a class="dropdown-item" href="#">Export</a></li>
                    </ul>
                  </div>

                  <!-- Right Side: Other Buttons -->
                  <div class="d-flex flex-wrap align-items-center gap-2">
                    <!-- Icon + Select -->
                    <div class="d-flex gap-2">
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
                      <select class="form-select custom-select border-primary">
                        <option selected>10</option>
                        <option>25</option>
                        <option>50</option>
                      </select>
                    </div>

                    <!-- Filter Button -->
                 <button
        class="btn btn-primary bg-primary-custom"
        onclick="toggleFilters()"
      >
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
                    
                </div>
              </div> --}}

               <div class="filter-section d-none mb-3" id="filterSection">
      <div class="row g-2">
        <div class="col-md-2">
          <label class="form-label">Category</label>
          <select class="form-select">
            <option>All</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Location</label>
          <select class="form-select">
            <option selected>Select Location</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Sub Category</label>
          <select class="form-select">
            <option>Select Sub Category</option>
          </select>
        </div>

        <div class="col-md-2">
          <label class="form-label">Brand</label>         
          <select class="form-select">
            <option>All</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Sub Brand</label>
          <select class="form-select">
            <option>Select Sub Brand</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">HSN Code</label>
          <select class="form-select">
            <option>All</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Purchase Tax</label>
          <select class="form-select">
            <option>All</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Sales Tax</label>
          <select class="form-select">
            <option>All</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Department</label>
          <select class="form-select">
            <option>All</option>
          </select>
        </div>
       <div class="col-md-2">
  <label class="form-label d-flex align-items-center">
    Stock Quantity Level
    <i class="bi bi-info-circle ms-1 text-primary tablea" title="Tooltip info"></i>
  </label>
  <div class="d-flex align-items-center gap-2">
    <input type="number" class="form-control" placeholder="From" />
    <span class="mx-1">-</span>
    <input type="number" class="form-control" placeholder="To" />
  </div>
</div>

      </div>
    </div>
              <div class="card">
                <div class="card-body p-0">
                  <div class="table-responsive">
                    <table class="table table-bordered text-center mb-0 custom-table">
                      <thead class="table-light">
                        <tr>
                          <th>Sr. No.</th>
                          <th>Item Code</th>
                          <th>Product Name</th>
                          <th>Department Name</th>
                          <th>Category Name</th>
                          <th>Sub Category Name</th>
                          <th>Brand Name</th>
                          <th>Sub Brand Name</th>
                          <th>Available Qty</th>
                          <th>MRP</th>
                          <th>Stock Value</th>
                          <th>Landing Stock Value</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>1</td>
                          <td>1</td>
                          <td class="tablea">Membership 1Month Membership</td>
                          <td>Other</td>
                          <td>Membership</td>
                          <td></td>
                          <td>Swimkuk</td>
                          <td></td>
                          <td>0</td>
                          <td>200.00</td>
                          <td>0.00</td>
                          <td>0.00</td>
                        </tr>
                        <tr>
                          <td>2</td>
                          <td>7</td>
                          <td class="tablea">Membership Group Coaching</td>
                          <td>Other</td>
                          <td>Membership</td>
                          <td></td>
                          <td>Swimkuk</td>
                          <td></td>
                          <td>0</td>
                          <td>1999.00</td>
                          <td>0.00</td>
                          <td>0.00</td>
                        </tr>
                        <tr>
                          <td>3</td>
                          <td>2</td>
                          <td class="tablea">Membership 2 Month Membership</td>
                          <td>Other</td>
                          <td>Membership</td>
                          <td></td>
                          <td>Swimkuk</td>
                          <td></td>
                          <td>0</td>
                          <td>100.00</td>
                          <td>0.00</td>
                          <td>0.00</td>
                        </tr>
                        <tr>
                          <td>4</td>
                          <td>3</td>
                          <td class="tablea">Membership 3 Month Membership</td>
                          <td>Other</td>
                          <td>Membership</td>
                          <td></td>
                          <td>Swimkuk</td>
                          <td></td>
                          <td>0</td>
                          <td>1000.00</td>
                          <td>0.00</td>
                          <td>0.00</td>
                        </tr>
                        <tr>
                          <td>5</td>
                          <td>4</td>
                          <td class="tablea">Membership 4 Month Membership</td>
                          <td>Other</td>
                          <td>Membership</td>
                          <td></td>
                          <td>Swimkuk</td>
                          <td></td>
                          <td>0</td>
                          <td>250.00</td>
                          <td>0.00</td>
                          <td>0.00</td>
                        </tr>
                        <tr>
                          <td>6</td>
                          <td>5</td>
                          <td class="tablea">Membership 5 Month Membership</td>
                          <td>Other</td>
                          <td>Membership</td>
                          <td></td>
                          <td>Swimkuk</td>
                          <td></td>
                          <td>0</td>
                          <td>3999.00</td>
                          <td>0.00</td>
                          <td>0.00</td>
                        </tr>
                        <tr>
                          <td>7</td>
                          <td>6</td>
                          <td class="tablea">Membership Form Fee</td>
                          <td>Other</td>
                          <td>Membership</td>
                          <td></td>
                          <td>Swimkuk</td>
                          <td></td>
                          <td>0</td>
                          <td>3500.00</td>
                          <td>0.00</td>
                          <td>0.00</td>
                        </tr>
                        <tr>
                          <td>8</td>
                          <td>10</td>
                          <td class="tablea">Membership Guest Entry200</td>
                          <td>Other</td>
                          <td>Guest Entry</td>
                          <td></td>
                          <td>Swimkuk</td>
                          <td></td>
                          <td>0</td>
                          <td>4999.00</td>
                          <td>0.00</td>
                          <td>0.00</td>
                        </tr>
                        <tr>
                          <td>9</td>
                          <td>11</td>
                          <td class="tablea">Membership Guest Entry250</td>
                          <td>Other</td>
                          <td>Guest Entry</td>
                          <td></td>
                          <td>Swimkuk</td>
                          <td></td>
                          <td>0</td>
                          <td>5499.00</td>
                          <td>0.00</td>
                          <td>0.00</td>
                        </tr>
                        <tr>
                          <td>10</td>
                          <td>12</td>
                          <td class="tablea">Membership Guest Entry300</td>
                          <td>Other</td>
                          <td>Guest Entry</td>
                          <td></td>
                          <td>Swimkuk</td>
                          <td></td>
                          <td>0</td>
                          <td>300.00</td>
                          <td>0.00</td>
                          <td>0.00</td>
                        </tr>
                        <tr>
                          <td colspan="9" class="text-end">
                            <strong>Total</strong>
                          </td>
                          <td><strong>21846.00</strong></td>
                          <td>0.00</td>
                          <td>0.00</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <div class="p-3 d-flex justify-content-between align-items-center flex-wrap paginationpartstock">
                <small>Showing 1 to 10 of 12 entries</small>
                <nav>
                  <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled">
                      <a class="page-link" href="#">‹</a>
                    </li>
                    <li class="page-item active">
                      <a class="page-link bg-primary-custom" href="#">1</a>
                    </li>
                    <li class="page-item active">
                      <a class="page-link bg-primary-custom" href="#">2</a>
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
  </div>
  
     <script>
      function toggleFilters() {
        document.getElementById("filterSection").classList.toggle("d-none");
      }
    </script>

@include('includes.footer_script')
</body>

</html>
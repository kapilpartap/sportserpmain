<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
@include('includes.header_script')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <title>Recipe</title> 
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
              <span class="text-black fs-5 fw-medium">Recipe</span>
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
 <a class="btn btn-primary bg-primary-custom" href="{{route('recipenew')}}">
                      Create New
                    </a>
                  </div>
                </div>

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
                            <th>#</th>
                            <th>RecipeNo.</th>
                            <th>RecipeDate</th>
                            <th>Recipe Name</th>
                            <th>Location</th>
                            <th>Created By</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td colspan="7" class="fw-light text-secondary">No data available in table</td>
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
  </div>

  <script>
    function toggleFilters() {
      document.getElementById("filterSection").classList.toggle("d-none");
    }
  </script>


@include('includes.footer_script')
</body>
</html>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Table</title>
  @include('includes.header_script')
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <style>
     .fixed-table-toolbar .btn,
  .fixed-table-toolbar .dropdown-toggle {
    background-color: #1f9fd3 !important;
    color: white !important;
    border-color: white !important;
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
      <div class="sss d-flex flex-grow-1 w-100">
        <div class="main-content w-100">
          <div class="container-fluid pt-3">
            <div class=" fixed-top-bar d-flex align-items-center">
              <span class="text-black fs-5 fw-medium">Product Table</span>
              <div class="divider"></div>
              <i class="bi bi-house fs-5 text-dark"></i>
            </div>
            <div class="custom-wrapper">
              <div class="container my-3 p-0">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 impbtns" style="margin-bottom: 8px;">


                  <!-- Left Side: Import Export Dropdown -->
                  <div class="dropdown">
                  <!--  <button class="btn btn-primary dropdown-toggle bg-primary-custom" type="button"
                      data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="bi bi-file-earmark-arrow-down me-1"></i> Import
                      Export
                    </button>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="#">Import</a></li>
                      <li><a class="dropdown-item" href="#">Export</a></li>
                    </ul>-->
                  </div>

                  <!-- Right Side: Other Buttons -->
                  <div class="d-flex flex-wrap align-items-center gap-2">
                    <!-- Icon + Select -->
                    <div class="d-flex gap-2">
                      <div class="dropdown">
                      <!--  <button class="btn btn-light dropdown-toggle bg-primary-custom" type="button"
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
                      </select>-->
                    </div>

                    <!-- Filter Button -->
                  <!--  <button class="btn btn-primary bg-primary-custom" onclick="openfilter()">
                      <i class="bi bi-funnel me-1"></i> Filter
                    </button>-->

                    <!-- Search Input -->
                    <div class="input-group search-input">
                    <!--  <input type="text" class="form-control border-end-0" placeholder="Search List..." />
                      <span class="input-group-text bg-white border-start-0">
                        <i class="bi bi-search text-muted"></i>
                      </span>-->
                    </div>

                    <!-- Create New Button -->
                    <a class="btn btn-primary bg-primary-custom" href="{{route('productpagecreate')}}">
                      Create New
                    </a>
                  </div>
                </div>
              </div>
              <!-- Filter Dropdowns Section -->
              <div class="container mt-3 mb-3 d-none" id="filter_dropdown">
                <div class="row g-2">
                  <div class="col-md-2">
                    <label class="form-label fw-semibold text-dark">GST Type</label>
                    <div class="custom-dropdown">
                      <select class="form-select form-select-sm placeholder-grey">
                        <option selected>All</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <label class="form-label fw-semibold text-dark">Category</label>
                    <div class="custom-dropdown">
                      <select class="form-select form-select-sm placeholder-grey">
                        <option selected>All</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <label class="form-label fw-semibold text-dark">Sub Category</label>
                    <div class="custom-dropdown">
                      <select class="form-select form-select-sm placeholder-grey">
                        <option selected>All</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <label class="form-label fw-semibold text-dark">Brand</label>
                    <div class="custom-dropdown">
                      <select class="form-select form-select-sm placeholder-grey">
                        <option selected>All</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <label class="form-label fw-semibold text-dark">Sub Brand</label>
                    <div class="custom-dropdown">
                      <select class="form-select form-select-sm placeholder-grey">
                        <option selected>Select Sub Brand</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <label class="form-label fw-semibold text-dark">Sub Brand</label>
                    <div class="custom-dropdown">
                      <select class="form-select form-select-sm placeholder-grey">
                        <option selected>Select Sub Brand</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <label class="form-label fw-semibold text-dark">Purchase Tax</label>
                    <div class="custom-dropdown">
                      <select class="form-select form-select-sm placeholder-grey">
                        <option selected>All</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <label class="form-label fw-semibold text-dark">Sales Tax</label>
                    <div class="custom-dropdown">
                      <select class="form-select form-select-sm placeholder-grey">
                        <option selected>All</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>


              <div class="card">
                <div class="card-body p-0">
                  <div class="table-responsive">
                    <table id="categoryTable" class="table table-striped" data-toggle="table" data-toolbar="#toolbar" data-search="true" data-show-refresh="true" data-show-toggle="true" data-show-fullscreen="false" data-show-columns="true" data-show-columns-toggle-all="true" data-detail-view="false" data-show-export="true" data-click-to-select="true" data-detail-formatter="detailFormatter" data-minimum-count-columns="2" data-show-pagination-switch="true" data-pagination="true" data-id-field="id" data-page-list="[10, 25, 50, 100, 500, 1000 ,all]" data-show-footer="true" data-response-handler="responseHandler">
                      <thead class="table-light">
                        <tr>
                          <th><input type="checkbox" /></th>
                          <th>Sr. No.</th>
                          <th>Image</th>
                          <th>ItemCode</th>
                          <th>Category</th>
                          <th>Brand</th>
                          <th>Name</th>
                          <th>MRP</th>
                          <th>SellingPrice</th>
                          <th>HSN</th>
                          <th>Qty</th>
                          <th>Status</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
        <tbody>
@foreach($products as $index => $product)
  <tr>
    <td><input type="checkbox" /></td>
    <td>{{ $index + 1 }}</td>
    <td>
     
        <span class="img-placeholder"></span>
    
    </td>
    <td>{{ $product->item_code }}</td>
    <td>{{ $product->category_name ?? '-' }}</td>
    <td>{{ $product->brand_name ?? '-' }}</td>
    <td>
       <a href="{{ route('product_details', $product->id) }}" class="tablea">
        {{ $product->product_name }}
      </a>
    </td>
    <td>{{ number_format($product->mrp ?? 0, 2) }}</td>
    <td>{{ number_format($product->selling_price ?? 0, 2) }}</td>
    <td>{{ $product->hsn_code }}</td>
    <td>{{ $product->opening_qty}}</td>
    <td>
      <span class="badge-active {{ $product->status == 1 ? 'active' : 'inactive' }}">
        {{ $product->status == 1 ? 'ACTIVE' : 'INACTIVE' }}
      </span>
    </td>
  <td class="text-center">
  <a href="{{ route('product_edit', $product->id) }}" class="btn btn-sm me-1" title="Edit">
    <i class="fas fa-edit"></i>
  </a>

  <form action="{{ route('product_destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this item?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm me-1" title="Delete">
     <i class="fas fa-trash"></i>
    </button>
  </form>
</td>

  </tr>
@endforeach
</tbody>

                  </table>
                  </div>
                </div>
              </div>
              <div class="p-3 d-flex justify-content-between align-items-center flex-wrap paginationpart">
              <!--  <small>Showing 1 to 2 of 2 entries</small>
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
                </nav>-->
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>





  </div>
  </div>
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
            <button class="btn btn-light border" data-bs-dismiss="modal"
              style="background-color: #E4E6EF;">Cancel</button>
          </div>
        </div>
      </div>
    </div>
  </div>

@include('includes.footer_script')
</body>

<script>
function openfilter() {
  let filter_dropdown = document.getElementById("filter_dropdown");

  if (filter_dropdown.classList.contains('d-none')) {
    filter_dropdown.classList.remove('d-none');
    filter_dropdown.classList.add('d-block');
  } else {
    filter_dropdown.classList.remove('d-block');
    filter_dropdown.classList.add('d-none');
  }
}

</script>

</html>
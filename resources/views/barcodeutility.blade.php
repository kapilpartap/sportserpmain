<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Crimson+Pro:ital,wght@0,200..900;1,200..900&family=IBM+Plex+Mono:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Jost:ital,wght@0,100..900;1,100..900&family=Lora:ital,wght@0,400..700;1,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Onest:wght@100..900&family=Outfit:wght@100..900&family=Roboto:ital,wght@0,100..900;1,100..900&family=VT323&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/bootstrap-table@1.22.4/dist/bootstrap-table.min.css">
<script src="https://unpkg.com/bootstrap-table@1.22.4/dist/bootstrap-table.min.js"></script>
<script src="https://unpkg.com/tableexport.jquery.plugin/tableExport.min.js"></script>
<script src="https://unpkg.com/bootstrap-table@1.22.4/dist/extensions/export/bootstrap-table-export.min.js"></script>


    <title>Barcode Utility</title>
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
                            <span class="text-black fs-5 fw-medium">Common Barcode Printing</span>
                            <div class="divider"></div>
                            <i class="bi bi-house fs-5 text-dark"></i>
                        </div>
                        <div class="custom-wrapper">
                            <div class="custom-wrapper container-fluid p-4">
  <div class="row g-3">
    <!-- Left Section -->
    <div class="col-lg-9">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label fw-bold">Barcode Generate From</label>
          <select class="form-select">
            <option>Product</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-bold">Category <small>(Category & Subcategory Selection)</small></label>
          <select class="form-select">
            <option>Select...</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-bold">Brand <small>(Brand & Subbrand Selection)</small></label>
          <select class="form-select">
            <option>Select...</option>
          </select>
        </div>
        <div class="col-md-1 d-flex align-items-end">
          <button class="btn btn-primary w-100">Apply</button>
        </div>
        <div class="col-md-5 d-flex align-items-center">
          <div class="form-check me-2">
            <input class="form-check-input" type="checkbox" id="clearFormCheck">
            <label class="form-check-label fw-bold" for="clearFormCheck">
              Clear Form
            </label>
          </div>
          <input type="text" class="form-control" placeholder="Scan Barcode/Enter Product Name">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-bold">Focus on:</label>
          <select class="form-select">
            <option>Physical Qty</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-bold">Print Type <span class="text-danger">*</span></label>
          <select class="form-select">
            <option>Select Print Type</option>
          </select>
        </div>
        <div class="col-md-3">
          <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" id="dateFormatCheck">
            <label class="form-check-label fw-bold" for="dateFormatCheck">
              Date Format <span class="text-danger">*</span>
            </label>
          </div>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-bold">Barcode Size <span class="text-danger">*</span></label>
          <select class="form-select">
            <option>Select Barcode Size</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Right Section: Barcode Preview -->
    <div class="col-lg-3">
      <div class="border p-3 text-center">
        <p class="mb-1 fw-semibold small">vyaparerp</p>
        <h4 class="mb-2">Lenova LCD</h4>
        <p class="fw-bold mb-2">MRP :3500.0</p>
        <img src="https://www.barcodesinc.com/generator/image.php?code=AS123465&style=197&type=C128B&width=200&height=50&xres=1&font=3" alt="Barcode" class="img-fluid mb-1">
        <div class="fw-bold">AS123465</div>
      </div>
      <div class="d-grid mt-3">
        <button class="btn btn-primary">Generate Barcode</button>
      </div>
    </div>
  </div>
</div>
                            
                        </div>
                        <div class="custom-wrapper container-fluid mt-4">
  <div class="mb-2">
    <span class="fw-bold">Selected <span id="selectedCount">0</span> Products</span>
    <button id="deleteBtn" class="btn btn-danger btn-sm ms-2" style="display: none;" onclick="deleteSelectedRows()">
      🗑 Delete
    </button>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered align-middle text-center">
      <thead class="table-light">
        <tr>
          <th><input type="checkbox" onclick="document.querySelectorAll('.row-checkbox').forEach(c => { c.checked = this.checked }); updateSelectionCount()" /></th>
          <th>Item Code</th>
          <th>Product Name</th>
          <th>Qty</th>
          <th>Batch No.</th>
          <th>Packing Date</th>
          <th>MRP</th>
          <th>Selling Price</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <!-- Example Row -->
        <tr>
          <td><input type="checkbox" class="row-checkbox" onchange="updateSelectionCount()" /></td>
          <td>10</td>
          <td>Guest Entry Guest Entry 200</td>
          <td><input type="text" class="form-control form-control-sm" value="1" /></td>
          <td>
            <select class="form-select form-select-sm">
              <option>B30946565200200</option>
            </select>
          </td>
          <td><input type="text" class="form-control form-control-sm" value="07/07/2025" /></td>
          <td>200</td>
          <td>200</td>
          <td><button class="btn btn-sm btn-link text-danger p-0" onclick="deleteRow(this)" title="Delete">
  <span aria-hidden="true">&times;</span>
</button>   </td>
        </tr>
        <tr>
          <td><input type="checkbox" class="row-checkbox" onchange="updateSelectionCount()" /></td>
          <td>11</td>
          <td>Guest Entry Guest Entry 250</td>
          <td><input type="text" class="form-control form-control-sm" value="1" /></td>
          <td>
            <select class="form-select form-select-sm">
              <option>B30946566250250</option>
            </select>
          </td>
          <td><input type="text" class="form-control form-control-sm" value="07/07/2025" /></td>
          <td>250</td>
          <td>250</td>
          <td><button class="btn btn-sm btn-link text-danger p-0" onclick="deleteRow(this)" title="Delete">
  <span aria-hidden="true">&times;</span>
</button></td>
        </tr>
        <tr>
          <td><input type="checkbox" class="row-checkbox" onchange="updateSelectionCount()" /></td>
          <td>12</td>
          <td>Guest Entry Guest Entry 300</td>
          <td><input type="text" class="form-control form-control-sm" value="1" /></td>
          <td>
            <select class="form-select form-select-sm">
              <option>B30946567300300</option>
            </select>
          </td>
          <td><input type="text" class="form-control form-control-sm" value="07/07/2025" /></td>
          <td>300</td>
          <td>300</td>
          <td><button class="btn btn-sm btn-link text-danger p-0" onclick="deleteRow(this)" title="Delete">
  <span aria-hidden="true">&times;</span>
</button></td>
        </tr>
        <tr>
          <td><input type="checkbox" class="row-checkbox" onchange="updateSelectionCount()" /></td>
          <td>13</td>
          <td>Guest Entry Guest Entry 295</td>
          <td><input type="text" class="form-control form-control-sm" value="1" /></td>
          <td>
            <select class="form-select form-select-sm">
              <option>B30946568295295</option>
            </select>
          </td>
          <td><input type="text" class="form-control form-control-sm" value="07/07/2025" /></td>
          <td>295</td>
          <td>295</td>
          <td><button class="btn btn-sm btn-link text-danger p-0" onclick="deleteRow(this)" title="Delete">
  <span aria-hidden="true">&times;</span>
</button></td>
        </tr>
        <tr>
          <td><input type="checkbox" class="row-checkbox" onchange="updateSelectionCount()" /></td>
          <td>14</td>
          <td>Guest Entry Guest Entry 354</td>
          <td><input type="text" class="form-control form-control-sm" value="1" /></td>
          <td>
            <select class="form-select form-select-sm">
              <option>B30946569354354</option>
            </select>
          </td>
          <td><input type="text" class="form-control form-control-sm" value="07/07/2025" /></td>
          <td>354</td>
          <td>354</td>
          <td><button class="btn btn-sm btn-link text-danger p-0" onclick="deleteRow(this)" title="Delete">
  <span aria-hidden="true">&times;</span>
</button></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
                 <div class="container-fluid bg-dark py-2 px-3 border mt-2 " style="margin:-1px">
    <div class="d-flex flex-wrap justify-content-between align-items-center">

        <!-- Cancel & Clear -->
        <div class="d-flex gap-2 mb-2 mb-lg-0">
            <button type="button" id="cancelButton"
                class="btn btn-danger btn-sm btn-responsive">Cancel</button>
            
        </div>

        <!-- Print Preview -->
        

        <!-- Action buttons with IDs -->
        <div class="d-flex flex-wrap gap-2 justify-content-end">
            <!-- IMPORTANT: Original Save button - Its onclick="submit_form()" is preserved and will function as before. -->
            <button type="button" class="btn btn-primary btn-sm btn-responsive" >Get Excel</button>
            
            <!-- Save & Create New button - Will be handled by new JavaScript -->
            <button type="button" id="saveAndNewButton" class="btn btn-primary btn-sm btn-responsive">Get CSV</button>
            <button type="button" class="btn btn-primary btn-sm btn-responsive">Send To vlabel</button>
             <button type="button" class="btn btn-primary btn-sm btn-responsive">Generate Barcode</button> 
        </div>

    </div>
</div>

                    </div>
                    
                    
                </div>
                
            </div>
        </div>


       

       
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/caragory-brans.js') }}"></script>
<script src="{{ asset('js/contactpage.js') }}"></script>
<script>
  
  function deleteRow(btn) {
    const row = btn.closest("tr");
    row.remove();
    updateSelectionCount();
  }

  function updateSelectionCount() {
    const checkboxes = document.querySelectorAll(".row-checkbox:checked");
    const count = checkboxes.length;
    document.getElementById("selectedCount").textContent = count;
    document.getElementById("deleteBtn").style.display = count > 0 ? "inline-block" : "none";
  }

  
  function deleteSelectedRows() {
    const checkboxes = document.querySelectorAll(".row-checkbox:checked");
    checkboxes.forEach((checkbox) => {
      checkbox.closest("tr").remove();
    });
    updateSelectionCount();
  }
</script>


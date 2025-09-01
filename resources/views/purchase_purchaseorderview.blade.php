<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('includes.header_script')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Crimson+Pro:ital,wght@0,200..900;1,200..900&family=IBM+Plex+Mono:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Jost:ital,wght@0,100..900;1,100..900&family=Lora:ital,wght@0,400..700;1,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Onest:wght@100..900&family=Outfit:wght@100..900&family=Roboto:ital,wght@0,100..900;1,100..900&family=VT323&display=swap"
        rel="stylesheet">
    <!--<link rel="stylesheet" href="css/style.css">-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  
  
<style>
    #filterSection .dropdown-toggle::after {
        display: none;
    }

  :root{
    --border:#EBEDF3;
    --label-bg:#EAEBF4;
    --text:#111827;         /* near-black */
    --muted:#6B7280;        /* gray labels */
    --link:#1693C6;         /* supplier link blue */
    --chip:#0D80FF;         /* status chip blue */
    --card:#FFFFFF;
    --page:#F5F7FB;
  }

  .status-chip{
    display:inline-block; padding:6px 10px; font-size:14px; font-weight:700;
    background:var(--chip); color:#fff; border-radius:8px; letter-spacing:.2px;
    margin-bottom:12px;
  }

  .po-wrap{
    position:relative;
    background:var(--card);
    border-radius:12px;
    padding:16px;
    border:1px solid var(--border);
  }

  /* Top-right icon bar */
.icon-bar {
  position: absolute;
  top: 10px;
  right: 12px;
  display: flex;
  gap: 8px;
}

.icon-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 30px;
  height: 30px;
  border-radius: 8px;
  color: white;
  font-size: 20px;
  cursor: pointer;
  transition: transform 0.2s ease, filter 0.2s ease;
}
@media (max-width:768px){
    .icon-btn {  
        width: 20px;
        height: 20px;
        font-size: 15px;
    border-radius: 2px;}
  }
.icon-btn:hover {
  transform: scale(1.1);
  filter: brightness(90%) !important;
}

.bg-barcode { background-color: #2ec4b6; }
.bg-print { background-color: #b5b5d1; }
.bg-excel { background-color: #3dbf94; }
.bg-pdf-red { background-color: #ff5c77; }
.bg-pdf-yellow { background-color: #ffb703; color: black; }
.bg-more { background-color: #3dbdf2; }
/* Custom tooltip styling */
.custom-tooltip.bs-tooltip-top .tooltip-arrow::before,
.custom-tooltip.bs-tooltip-auto[data-popper-placement^="top"] .tooltip-arrow::before {
  border-top-color: #222 !important; /* tooltip arrow color */
}

.custom-tooltip {
  --bs-tooltip-bg: #222; /* Tooltip background */
  --bs-tooltip-color: #fff; /* Tooltip text color */
  font-weight: 500;
  font-size: 0.875rem;
  padding: 0.5rem 0.75rem;
  border-radius: 0.3rem;
}

/* Custom tooltip like screenshot */
.custom-tooltip .tooltip-inner {
  background-color: #1d1f24;
  color: #fff;
  font-size: 14px;
  font-weight: 500;
  padding: 6px 12px;
  border-radius: 4px;
}
.custom-tooltip.bs-tooltip-top .tooltip-arrow::before {
  border-top-color: #1d1f24 !important;
}

/* Dropdown styling */
.dropdown-menu {
  margin-top: 6px;
  border-radius: 8px;
  box-shadow: 0px 4px 16px rgba(0, 0, 0, 0.1);
  border: none;
}

/* Dropdown item hover effect */
.dropdown-menu .dropdown-item {
  color: #6c757d;
  font-size: 14px;
  padding: 6px 0;
  transition: color 0.2s ease;
}
.dropdown-menu .dropdown-item:hover {
  color: #007bff;
  background-color: transparent;
}

/* Fully rounded buttons */
.btn-outline-primary,
.btn-outline-danger {
  border-radius: 50px; /* full rounded */
  padding: 5px 14px;
  font-size: 13px;
  display: inline-flex;
  align-items: center;
  gap: 7px;
  min-width: 80px; /* optional: keeps size consistent */
  justify-content: center;
}

/* Edit button */
.btn-outline-primary {
  border: 1px solid #0d6efd;
  color: #0d6efd;
  background-color: transparent;
}
.btn-outline-primary:hover {
  background-color: #0d6efd;
  color: #fff;
}

/* Delete button */
.btn-outline-danger {
  border: 1px solid #dc3545;
  color: #dc3545;
  background-color: transparent;
}
.btn-outline-danger:hover {
  background-color: #dc3545;
  color: #fff;
}


  /* 3 columns like your layout */
  .po-grid{
    display:grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap:16px;
  }

  /* Each column is a bordered table */
  .tbl{
    border:1px solid var(--border); border-radius:0px; overflow:hidden;
  }
  .row{display:grid; grid-template-columns: 105px 1fr; min-height:35px;}
  .row + .row{border-top:1px solid var(--border);}
  .ths{
    background:var(--label-bg);
    width:100px;
    padding:10px 18px; font-weight:700; color:var(--text); font-size:13px;
  }
  .tds{background:#fff;width:auto; padding:12px 14px; font-size:12px;}

  /* Left column has a vertical label strip like your “Supplier/Billing/GSTIN” */
  .row--left .ths{color:var(--text); font-weight:700; font-size:13px;}
  .row--left .tds{font-size:12px;}

  /* Supplier name link + blue accent bar */
  .supplier-name{
    position:relative; font-weight:800; text-transform:uppercase;
    font-size:15px; letter-spacing:.2px;
  }
  .supplier-name a{color:var(--link); text-decoration:none;}
  .supplier-name a:hover{text-decoration:underline;}


  /* small phone icon imitation */
  .phone{display:flex; align-items:center; gap:8px;}
  .phone:before{content:"📞";}

  @media (max-width:1024px){
    .po-grid{grid-template-columns:1fr;}
    .row{grid-template-columns: 180px 1fr;}
  }

  /* Tabs Section */
    .custom-tabs-container{background-color: white;
    padding: 15px; border-radius: 10px;} 
    .custom-tab-link{
       

        margin-right: 10px;
        color: black !important;
        
    }
            /* Tabs Style */
    .custom-tabs .nav-link {
      border: none;
      border-bottom: 2px solid transparent;
      color: #000;
      font-weight: 500;
    }

    .custom-tabs .nav-link.active {
      border-bottom: 2px solid #000;
      background-color: transparent;
      color: #000;
    }

    /* Table Styles */
    .custom-table {
      border-collapse: collapse;
    }

    .custom-table th,
    .custom-table td {
      border: 1px solid #dee2e6;
      padding: 0.75rem;
      vertical-align: middle;
      background-color: #fff;
    }

    .custom-table thead th {
      background-color: #EAEBF4 !important;
      font-weight: 600;
    }

    .custom-table tfoot td {
      background-color: #EAEBF4 !important;
      font-weight: 600;
    }

    /* Link styles in table */
    .custom-table a {
      text-decoration: none;
      color: #0d6efd;
    }

    .custom-table .text-muted {
      font-size: 0.875rem;
      color: #6c757d !important;
    }
    /* Remove green background from active tab button */
        .colors{background-color:#EAEBF4 !important;}

        /* Add table borders */
        .custom-table,
        .custom-table th,
        .custom-table td {
            border: 1px solid #EDEFF7;
            border-collapse: collapse;
        }
        .paddingleft{padding-left: 150px !important;}

        /* Optional: Better spacing and layout */
        .nav.custom-tabs .nav-link {
            border: 1px solid transparent;
            padding: 0.5rem 1rem;
        }

        .dividers {
            display: inline-block;
        }
    .custom-tab-link:hover{
      color:#007bff !important;
    } 

    .nav-link.active{
        border-bottom: 2px solid #007bff !important;
    }
    /* Table Styles */
/* Clean table styles */
.custom-table {
  border-collapse: collapse;
}

.custom-table th,
.custom-table td {
  border: 1px solid #dee2e6;
  padding: 0.75rem;
  background-color: #fff;
  vertical-align: middle;
}

.custom-table thead th {
  background-color: #f8f9fc;
  font-weight: 600;
}

/* Base styles */
  /* Base table styling */
  .custom-table {
    border-collapse: collapse;
  }

  .custom-table th,
  .custom-table td {
    border: 1px solid #dee2e6;
    padding: 0.75rem;
    background-color: #fff;
    vertical-align: middle;
  }

  .custom-table thead th {
    background-color: #f8f9fc;
    font-weight: 600;
    position: relative;
  }

  /* Sorting icons default: ⬆⬇ */
  th.sorting::after {
    content: "⬆⬇";
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 0.75rem;
    white-space: nowrap;
  }

  /* Ascending: ↑ */
  th.sorting_asc::after {
    content: "↑";
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 0.75rem;
  }

  /* Descending: ↓ */
  th.sorting_desc::after {
    content: "↓";
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 0.75rem;
  }

  /* ✅ Responsive fix below 500px */
  @media (max-width: 500px) {
    th.sorting::after,
    th.sorting_asc::after,
    th.sorting_desc::after {
      right: 5px;
      font-size: 0.6rem;
    }

    th.sorting {
      padding-right: 20px; /* reserve space for icon */
    }
  }
.tablelast {
      background-color: #EAEBF4 !important;
    }

    /* Smooth animation */
    #tax-breakdown {
      visibility: hidden;
      height: 0;
      overflow: hidden;
      transition: all 0.3s ease;
    }

    #tax-breakdown.show {
      visibility: visible;
      height: auto;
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
                        <div class="fixed-top-bar d-flex align-items-center justify-content-between">
                            <span class="d-flex align-items-center">
                                <span class="text-blue fw-medium">Purchase Order</span>
                                <div class="divider"></div>
                                <a href="dashboard.html"><img src="assets\images\home_icon.png" alt="" class="pb-1"></a>
                            </span>
                            <span>
                                <div class="dropdown">
                                    <button
                                        class="btn btn-light dropdown-toggle d-flex justify-content-between align-items-center"
                                        type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                        aria-expanded="false" style="width: 200px; border: 1px solid #ced4da;">
                                        Current Year
                                        <span class="ms-auto" style="font-size: 0.7em;"></span>
                                    </button>
                                    <ul class="dropdown-menu shadow" aria-labelledby="dropdownMenuButton"
                                        style="width: 200px;">
                                        <li>
                                            <input type="text" class="form-control mb-2 mx-2" placeholder="Search..."
                                                style="width: calc(100% - 1rem);">
                                        </li>
                                        <li><a class="dropdown-item" href="#">Current Year</a></li>
                                        <li><a class="dropdown-item" href="#">Last Month</a></li>
                                        <li><a class="dropdown-item" href="#">This Month</a></li>
                                        <li><a class="dropdown-item" href="#">Last Week</a></li>
                                        <li><a class="dropdown-item" href="#">This Week</a></li>
                                        <li><a class="dropdown-item" href="#">Today</a></li>
                                    </ul>
                                </div>
                            </span>
                        </div>

                       






<div class="po-wrap">
    <div class="status-chip">IN PROGRESS</div>
  <!-- icons -->
<div class="icon-bar">
  <span class="icon-btn bg-barcode" data-bs-toggle="tooltip" data-bs-custom-class="custom-tooltip" title="Barcode Utility">
    <i class="bi bi-upc-scan"></i>
  </span>
  <span class="icon-btn bg-print" data-bs-toggle="tooltip" data-bs-custom-class="custom-tooltip" title="Print">
    <i class="bi bi-printer"></i>
  </span>
  <span class="icon-btn bg-excel" data-bs-toggle="tooltip" data-bs-custom-class="custom-tooltip" title="Excel">
    <i class="bi bi-file-earmark-excel"></i>
  </span>
  <span class="icon-btn bg-pdf-red" data-bs-toggle="tooltip" data-bs-custom-class="custom-tooltip" title="PDF">
    <i class="bi bi-file-earmark-pdf"></i>
  </span>
  <span class="icon-btn bg-pdf-yellow" data-bs-toggle="tooltip" data-bs-custom-class="custom-tooltip" title="Acknowledgement PDF">
    <i class="bi bi-file-earmark-pdf"></i>
  </span>

  <!-- Three dots with dropdown -->
  <div class="dropdown">
    <span class="icon-btn bg-more" data-bs-toggle="dropdown" data-bs-custom-class="custom-tooltip">
      <i class="bi bi-three-dots"></i>
    </span>
    <div class="dropdown-menu p-3" style="min-width: 250px;">
      <h6 class="text-primary fw-bold">QUICK ACTIONS</h6>
      <a class="dropdown-item" href="#"><i class="bi bi-credit-card me-2"></i>Cheque Printing</a>
      <a class="dropdown-item" href="#"><i class="bi bi-files me-2"></i>Generate Duplicate Purchase Order</a>
      <a class="dropdown-item" href="#"><i class="bi bi-arrow-return-right me-2"></i>Generate Purchase Bill</a>
      <a class="dropdown-item" href="#"><i class="bi bi-x-lg me-2"></i>Cancel Order</a>
      <a class="dropdown-item" href="#"><i class="bi bi-arrow-return-right me-2"></i>Generate Material Inward</a>
      <div class="d-flex gap-2 mt-2">
        <a href="#" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil-square me-1"></i>Edit</a>
        <a href="#" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Delete</a>
      </div>
    </div>
  </div>
</div>

  <div class="po-grid">
    <!-- LEFT TABLE -->
    <div class="tbl">
      <div class="row row--left">
        <div class="ths">Supplier</div>
        <div class="tds supplier-name"><a href="#">{{ $supplier->company_name ?? 'N/A' }}</a></div>
      </div>
      <div class="row row--left">
        <div class="ths">Billing Address</div>
        <div class="tds">
           @if($supplierAddress)
                    <div style="color:#6B7280; font-weight:700; margin-bottom:6px;">
                        {{ $supplier->company_name ?? '' }}
                    </div>
                    {{ $supplierAddress->address ?? '' }}<br/>
                    {{ $supplierAddress->city ?? '' }},
                    {{ $supplierAddress->state ?? '' }}
                    {{ $supplierAddress->country ?? '' }}
                    {{ $supplierAddress->pincode ?? '' }}<br/>
                    <div class="phone">
                        {{ $supplierAddress->phone ?? 'Mobile No. is Not Provided' }}
                    </div>
                @else
                    <span>No Address Found</span>
                @endif
        </div>
      </div>
      <div class="row row--left">
        <div class="ths">GSTIN</div>
        <div class="tds">{{ $supplier->gstin ?? 'N/A' }}</div>
      </div>
    </div>

<!-- Bootstrap Table -->
<div class="table-responsive">
  <table class="table border">
    <tbody>
      <tr>
        <th class="border-0">Purchase Order Date</th>
        <td>{{ \Carbon\Carbon::parse($purchaseOrder->order_date)->format('d/m/Y') }}</td>
      </tr>
      <tr>
        <th class="border-0">Shipping Date</th>
        <td>{{ \Carbon\Carbon::parse($purchaseOrder->shipping_date)->format('d/m/Y') }}</td>
      </tr>
      <tr>
        <th class="border-0">Tax Type</th>
        <td>{{ $purchaseOrder->tax_type ?? 'N/A' }}</td>
      </tr>
    </tbody>
  </table>
</div>


    <!-- RIGHT TABLE -->
<!-- Bootstrap Table -->
<div class="table-responsive">
  <table class="table border">
    <tbody>
      <tr>
        <th  class="border-0">Purchase Order No</th>
        <td>{{ $purchaseOrder->order_no ?? '' }}</td>
      </tr>
      <tr>
        <th  class="border-0">Shipping Note</th>
        <td>{{ $purchaseOrder->shipping_note ?? '—' }}</td>
      </tr>
      <tr>
        <th class="border-0">Created By</th>
        <td>Swimming Pool Kurukshetra</td>
      </tr>
      <tr>
        <th class="border-0">Created Time</th>
        <td>{{ \Carbon\Carbon::parse($purchaseOrder->created_at)->format('d/m/Y h:i:s A') }}</td>
      </tr>
    </tbody>
  </table>
</div>
</div>
</div>

<div class="container-fluid my-4 custom-tabs-container">

    <!-- Tabs Navigation -->
    
    <!-- Tab Navigation -->
      <ul class="nav custom-tabs gap-3 mb-3" id="erpTabs" role="tablist">
    <li class="nav-item" role="presentation">
 
      <button class="nav-link active custom-tab-link rounded-0" id="product-tab" data-bs-toggle="tab" data-bs-target="#product-details" type="button" role="tab">Product Details</button>

    </li>
    <li class="nav-item" role="presentation">

      <button class="nav-link custom-tab-link rounded-0" id="terms-tab" data-bs-toggle="tab" data-bs-target="#terms" type="button" role="tab">Terms & Conditions</button>

    </li>
    <li class="nav-item" role="presentation">

      <button class="nav-link custom-tab-link rounded-0" id="material-tab" data-bs-toggle="tab" data-bs-target="#material" type="button" role="tab">Material Inward Details</button>

    </li>
  </ul>

  <!-- Tab Contents -->
  <div class="tab-content">

    <!-- Product Details -->
    <div class="tab-pane fade show active" id="product-details" role="tabpanel">
      <div class="table-responsive bg-white">
        <table class="table custom-table">
          <thead>
            <tr>
              <th class="border-0 colors">#</th>
              <th class="border-0 colors">Item Code/Barcode</th>
              <th class="border-0 colors">Product</th>
              <th class="border-0 colors">Qty</th>
              <th class="border-0 colors">Received Qty</th>
              <th class="border-0 colors">Pending Qty</th>
              <th class="border-0 colors">UOM</th>
              <th class="border-0 colors">Unit Cost</th>
              <th class="border-0 colors">Tax</th>
              <th class="border-0 colors">Landing Cost</th>
              <th class="border-0 colors">Total</th>
            </tr>
          </thead>
        <tbody>
@php $rowNo = 1; $totalQty = 0; $totalAmt = 0; @endphp
@foreach($products as $product)
<tr>
    <td>{{ $rowNo++ }}</td>
    <td><a href="#">{{ $product->item_code }}</a></td>
    <td><a href="#">{{ $product->product_name }}</a></td>
    <td>{{ $product->qty }}</td>
    <td>0</td> <!-- Replace with received qty if available -->
    <td>{{ $product->qty }}</td> <!-- Pending = qty - received -->
    <td>{{ $product->uom_name ?? 'N/A' }}</td>
    <td>{{ number_format($product->unit_cost, 2) }}</td>
    <td>
        {{ $product->tax_name ?? '' }} ({{ $product->tax_rate ?? 0 }}%)
        <div class="text-muted">
            Rs. {{ number_format(($product->unit_cost * $product->qty * ($product->tax_rate ?? 0) / 100), 2) }}
        </div>
    </td>
    <td>{{ number_format($product->landing_cost, 2) }}</td>
    <td>{{ number_format($product->total, 2) }}</td>
</tr>

@php
    $totalQty += $product->qty;
    $totalAmt += $product->total;
@endphp
@endforeach
</tbody>

<tr>
    <td colspan="3" class="text-end fw-bold">Total</td>
    <td>{{ $totalQty }}</td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td>{{ number_format($totalAmt, 2) }}</td>
</tr>

        </table>
      </div>
    </div>

    <!-- Terms Tab -->
<!-- Terms Tab -->
<div class="tab-pane fade bg-white" id="terms" role="tabpanel">
  <div class="row g-3 align-items-start d-flex">
    <!-- Left: Table -->
    <div class="col-md-6">
      <div class="table-responsive">
        <table class="table custom-table w-100">
          <thead>
            <tr class="p-0">
              <th class="border-0" style="width: 50px;">#</th>
              <th class="border-0">Terms & Conditions</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>

    <!-- Right: Note Textarea -->
    <div class="col-md-6">
      <label for="note" class="form-label fw-semibold">Note</label>
      <textarea class="form-control" id="note" rows="3"></textarea>
    </div>
  </div>
</div>



<!-- Material Inward Details Tab -->
<div class="tab-pane fade bg-white" id="material" role="tabpanel">
  <div class="table-responsive">
    <table class="table custom-table w-100">
      <thead>
        <tr>
          <th class="border-0" style="width: 50px;">#</th>
          <th class="text-center border-0">Material Inward No</th>
          <th class="sorting border-0 position-relative">Date</th>
          <th class="sorting border-0 position-relative">Qty</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

  </div>


</div>
  <div class="container my-3">
  <div class="row bg-light rounded p-3 d-flex">

    <!-- Left: Tax Breakdown Table -->
    <div class="col-md-8">
      <div id="tax-breakdown">
        <table class="table table-bordered mb-0">
          <thead class="table-light">
            <tr class="border-0">
              <th class="border-0">Tax</th>
              <th class="border-0">Tax Rate</th>
              <th class="border-0">Tax Amount</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>CGST</td>
              <td>5 %</td>
              <td>50.00</td>
            </tr>
            <tr>
              <td class="tablelast">SGST</td>
              <td class="tablelast">5 %</td>
              <td class="tablelast">50.00</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Right: Summary -->
<div class="col-md-4">
    <table class="table mb-0 text-end bg-white">
        <tbody>
            <tr>
                <td class="tablelast border-0">Flat Discount</td>
                <td>{{ $purchaseOrder->flat_dis ?? 0 }} %</td>
            </tr>
            <tr>
                <td class="tablelast border-0">Gross Amount</td>
                <td>{{ number_format($purchaseOrder->gross_amt ?? 0, 2) }}</td>
            </tr>
            <tr>
                <td class="tablelast border-0">Discount</td>
                <td>{{ number_format($purchaseOrder->discount ?? 0, 2) }}</td>
            </tr>
            <tr>
                <td class="tablelast border-0">Taxable Amount</td>
                <td>{{ number_format($purchaseOrder->taxable_amt ?? 0, 2) }}</td>
            </tr>
            <tr>
                <td class="tablelast text-primary fw-semibold border-0" id="tax-toggle" style="cursor: pointer;">Tax</td>
                <td>{{ number_format($purchaseOrder->tax ?? 0, 2) }}</td>
            </tr>
            <tr>
                <td class="tablelast border-0">Roundoff</td>
                <td>0.00</td>
            </tr>
            <tr>
                <td class="tablelast fw-bold fs-5 border-0">Net Amount</td>
                <td class="fw-bold fs-5">{{ number_format($purchaseOrder->net_amt ?? 0, 2) }}</td>
            </tr>
        </tbody>
    </table>
</div>


  </div>
</div>
    
    <script>
        // Tab switching functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.erp-tab-item');
            const tabContents = document.querySelectorAll('.erp-tab-content');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    // Remove active class from all tabs and contents
                    tabs.forEach(t => t.classList.remove('erp-tab-active'));
                    tabContents.forEach(c => c.classList.remove('erp-tab-content-active'));
                    
                    // Add active class to clicked tab
                    tab.classList.add('erp-tab-active');
                    
                    // Show corresponding content
                    const tabId = tab.getAttribute('data-tab');
                    document.getElementById(tabId).classList.add('erp-tab-content-active');
                });
            });
            
            // Hover effects for icons
            const iconContainers = document.querySelectorAll('.erp-icon-wrapper');
            iconContainers.forEach(icon => {
                icon.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                    this.style.backgroundColor = 'rgba(255, 255, 255, 0.3)';
                });
                
                icon.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.backgroundColor = 'rgba(255, 255, 255, 0.15)';
                });
            });
        });

 document.addEventListener("DOMContentLoaded", function () {
    const taxToggle = document.getElementById("tax-toggle");
    const taxBreakdown = document.getElementById("tax-breakdown");

    taxToggle.addEventListener("click", function () {
      taxBreakdown.classList.toggle("show");
    });
  });

  document.addEventListener("DOMContentLoaded", function () {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });
    </script>

                        







                    </div>
                </div>
            </div>





        </div>
    </div>

   

@include('includes.footer_script')
 <script>
        function toggleFilters() {
            document.getElementById("filterSection").classList.toggle("d-none");
        }
    </script>
    //Multiple date picker js code
    <script>
        $(function () {
            $('#daterange').daterangepicker({
                opens: 'right',
                autoUpdateInput: false
            }, function (start, end) {
                $('#daterange').val(start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
            });
        });
         
        // Enable Bootstrap tooltips
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
    new bootstrap.Tooltip(el)
  });





        

    </script>
</body>
<!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>-->
<script src="js/caragory-brans.js"></script>


</html>
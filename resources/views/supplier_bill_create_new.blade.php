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
    <link rel="stylesheet" href="css/style.css">
    <!-- <link rel="stylesheet" href="dashborad.css">
  <link rel="stylesheet" href="menu.css">
  <title>Document</title> -->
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
                        <div class="fixed-top-bar d-flex align-items-center justify-content-between">
                            <span class="d-flex align-items-center">
                                <span class="text-blue fw-medium">Purchase Order</span>
                                <div class="divider"></div>
                                <img src="assets\images\home_icon.png" alt="" class="pb-1">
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

                        <div class="d-flex justify-content-between bg-light p-3">
                            <div class="d-flex flex-column align-items-center text-center p-3 m-2 rounded-3 bg-secondary-subtle shadow-sm"
                                style="min-width: 100px;">
                                <div class="d-flex align-items-center justify-content-center rounded-circle bg-body-tertiary text-primary fw-bold mb-2"
                                    style="width: 45px; height: 45px; font-size: 1.2em;">
                                    0
                                </div>
                                <small class="text-secondary text-nowrap">All Orders</small>
                            </div>

                            <div class="d-flex flex-column align-items-center text-center p-3 m-2 rounded-3 bg-secondary-subtle shadow-sm"
                                style="min-width: 100px;">
                                <div class="d-flex align-items-center justify-content-center rounded-circle bg-body-tertiary text-primary fw-bold mb-2"
                                    style="width: 45px; height: 45px; font-size: 1.2em;">
                                    0
                                </div>
                                <small class="text-secondary text-nowrap">In Progress</small>
                            </div>

                            <div class="d-flex flex-column align-items-center text-center p-3 m-2 rounded-3 bg-secondary-subtle shadow-sm"
                                style="min-width: 100px;">
                                <div class="d-flex align-items-center justify-content-center rounded-circle bg-body-tertiary text-primary fw-bold mb-2"
                                    style="width: 45px; height: 45px; font-size: 1.2em;">
                                    0
                                </div>
                                <small class="text-secondary text-nowrap">Delivered</small>
                            </div>

                            <div class="d-flex flex-column align-items-center text-center p-3 m-2 rounded-3 bg-secondary-subtle shadow-sm"
                                style="min-width: 100px;">
                                <div class="d-flex align-items-center justify-content-center rounded-circle bg-body-tertiary text-primary fw-bold mb-2"
                                    style="width: 45px; height: 45px; font-size: 1.2em;">
                                    0
                                </div>
                                <small class="text-secondary text-nowrap">Partially Delivered</small>
                            </div>

                            <div class="d-flex flex-column align-items-center text-center p-3 m-2 rounded-3 bg-secondary-subtle shadow-sm"
                                style="min-width: 100px;">
                                <div class="d-flex align-items-center justify-content-center rounded-circle bg-body-tertiary text-primary fw-bold mb-2"
                                    style="width: 45px; height: 45px; font-size: 1.2em;">
                                    0
                                </div>
                                <small class="text-secondary text-nowrap">Exceed</small>
                            </div>

                            <div class="d-flex flex-column align-items-center text-center p-3 m-2 rounded-3 bg-secondary-subtle shadow-sm"
                                style="min-width: 100px;">
                                <div class="d-flex align-items-center justify-content-center rounded-circle bg-body-tertiary text-primary fw-bold mb-2"
                                    style="width: 45px; height: 45px; font-size: 1.2em;">
                                    0
                                </div>
                                <small class="text-secondary text-nowrap">Completed</small>
                            </div>

                            <div class="d-flex flex-column align-items-center text-center p-3 m-2 rounded-3 bg-secondary-subtle shadow-sm"
                                style="min-width: 100px;">
                                <div class="d-flex align-items-center justify-content-center rounded-circle bg-body-tertiary text-primary fw-bold mb-2"
                                    style="width: 45px; height: 45px; font-size: 1.2em;">
                                    0
                                </div>
                                <small class="text-secondary text-nowrap">Cancel</small>
                            </div>
                        </div>


                        <div class="custom-wrapper">



                            <div class="container-fluid my-3 p-0">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 impbtns">
                                    <!-- Left Side: Import Export Dropdown -->
                                    <div class="dropdown">
                                    </div>

                                    <!-- Right Side: Other Buttons -->
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <!-- Icon + Select -->
                                        <div class="d-flex gap-2">
                                            <div class="dropdown">
                                                <button class="btn btn-light dropdown-toggle bg-primary-custom"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bi bi-box-arrow-down"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center" href="#"
                                                            onclick="exportExcel()">
                                                            <i class="bi bi-file-earmark-excel me-2 text-success"></i>
                                                            Excel
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center" href="#"
                                                            onclick="exportPdf()">
                                                            <i class="bi bi-file-earmark-pdf me-2 text-danger"></i> PDF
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
                                            <input type="text" class="form-control border-end-0"
                                                placeholder="Search List..." />
                                            <span class="input-group-text bg-white border-start-0">
                                                <i class="bi bi-search text-muted"></i>
                                            </span>
                                        </div>

                                        <!-- Create New Button -->
                                        <a class="btn btn-primary bg-primary-custom" href="purchase_order_new.html">
                                            Create New

                                        </a>

                                    </div>
                                </div>

                                <div class="container mt-3">
                                    <div class="row g-3 align-items-end mb-3 d-none" id="filterSection">

                                        <!-- From Date -->
                                        <div class="col-md-2">
                                            <label class="form-label">From Date</label>
                                            <input type="date" class="form-control" value="2025-04-01">
                                        </div>

                                        <!-- To Date -->
                                        <div class="col-md-2">
                                            <label class="form-label">To Date</label>
                                            <input type="date" class="form-control" value="2026-03-31">
                                        </div>

                                        <!-- Location -->
                                        <div class="col-md-3">
                                            <label class="form-label">Location</label>
                                            <div
                                                class="d-flex align-items-center bg-light rounded px-3 py-2 border justify-content-between">
                                                <span class="d-flex align-items-center"><span class="text-muted">Select
                                                        Location</span>
                                                    <span class="badge bg-dark ms-2">1</span></span>
                                                <i class="bi bi-x-lg ms-2" style="cursor: pointer;"></i>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-bordered text-center mb-0 table-hover custom-table">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>
                                                            <div class="form-check">
                                                                <input class="form-check-input ms-auto  " type="checkbox">
                                                            </div>
                                                        </th>
                                                        <th>SR No.</th>
                                                        <th>Status</th>
                                                        <th>PO. No.</th>
                                                        <th>Supplier</th>
                                                        <th>PO. Date</th>
                                                        <th>Supply Date</th>
                                                        <th>PO. Amount</th>
                                                        <th>PO. Qty</th>
                                                        <th>Received Qty</th>
                                                        <th>Created By</th>
                                                        <th>Location</th>
                                                        <th>Notes</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td colspan="14s" class="fw-light text-secondary py-3">No data
                                                            available in table</td>
                                                    </tr>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td colspan="7" class="text-end fw-bold ps-4">Total</td>
                                                        <td class="text-start fw-bold" colspan="7">₹ 0.00</td>
                                                        <!-- <td colspan="6"></td> -->
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>

                                    </div>
                                </div>

                                <div
                                    class="px-3 d-flex justify-content-between align-items-center flex-wrap paginationpartstock">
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

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/caragory-brans.js"></script>

</html>
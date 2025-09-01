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
</style>
  <!--<title>Document</title>-->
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
                                <a href="dashboard.html"><i class="bi bi-house fs-5 text-dark"></i></a>
                                <!--<i class="bi bi-house fs-5 text-dark"></i>-->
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

                        <div class="d-flex justify-content-between p-3">
                            <div class="d-flex flex-column align-items-center text-center p-2 pt-1 m-2 rounded-3">
                                <div class="d-flex align-items-center justify-content-center rounded-3 bg-tertiary text-primary fw-bold mb-2"
                                    style="height: 45px; font-size: 1.2em; background-color: #D9E4EC; width: 90px;">
                                    {{$total_odrs}}
                                </div>
                                <small class="text-secondary text-nowrap">All Orders</small>
                            </div>



                            <div class="d-flex flex-column align-items-center text-center p-2 pt-1 m-2 rounded-3"
                                style="min-width: 100px;">
                                <div class="d-flex align-items-center justify-content-center rounded-3 bg-tertiary text-primary fw-bold mb-2"
                                    style="width: 45px; height: 45px; font-size: 1.2em; background-color: #D9E4EC; width: 90px;">
                                    {{$inprogress}}
                                </div>
                                <small class="text-secondary text-nowrap">In Progress</small>
                            </div>



                            <div class="d-flex flex-column align-items-center text-center p-2 pt-1 m-2 rounded-3"
                                style="min-width: 100px;">
                                <div class="d-flex align-items-center justify-content-center rounded-3 bg-tertiary text-primary fw-bold mb-2"
                                    style="width: 45px; height: 45px; font-size: 1.2em; background-color: #D9E4EC; width: 90px;">
                                    {{$delivered}}
                                </div>
                                <small class="text-secondary text-nowrap">Delivered</small>
                            </div>



                            <div class="d-flex flex-column align-items-center text-center p-2 pt-1 m-2 rounded-3"
                                style="min-width: 100px;">
                                <div class="d-flex align-items-center justify-content-center rounded-3 bg-tertiary text-primary fw-bold mb-2"
                                    style="width: 45px; height: 45px; font-size: 1.2em; background-color: #D9E4EC; width: 90px;">
                                    0
                                </div>
                                <small class="text-secondary text-nowrap">Partially Delivered</small>
                            </div>



                            <div class="d-flex flex-column align-items-center text-center p-2 pt-1 m-2 rounded-3"
                                style="min-width: 100px;">
                                <div class="d-flex align-items-center justify-content-center rounded-3 bg-tertiary text-primary fw-bold mb-2"
                                    style="width: 45px; height: 45px; font-size: 1.2em; background-color: #D9E4EC; width: 90px;">
                                    0
                                </div>
                                <small class="text-secondary text-nowrap">Exceed</small>
                            </div>



                            <div class="d-flex flex-column align-items-center text-center p-2 pt-1 m-2 rounded-3"
                                style="min-width: 100px;">
                                <div class="d-flex align-items-center justify-content-center rounded-3 bg-tertiary text-primary fw-bold mb-2"
                                    style="width: 45px; height: 45px; font-size: 1.2em; background-color: #D9E4EC; width: 90px;">
                                    0
                                </div>
                                <small class="text-secondary text-nowrap">Completed</small>
                            </div>



                            <div class="d-flex flex-column align-items-center text-center p-2 pt-1 m-2 rounded-3"
                                style="min-width: 100px;">
                                <div class="d-flex align-items-center justify-content-center rounded-3 bg-tertiary text-primary fw-bold mb-2"
                                    style="width: 45px; height: 45px; font-size: 1.2em; background-color: #D9E4EC; width: 90px;">
                                    {{$cancel}}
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
                                        <a class="btn btn-primary bg-primary-custom" href="{{ route('purchase_order_create') }}">
                                            Create New

                                        </a>

                                    </div>
                                </div>

                                <div class="container mt-3">
                                    <div class="row g-3 align-items-end mb-3 d-none" id="filterSection">

                                        <!-- <div class="col-md-3">
                                            <label class="form-label">Date Range</label>
                                            <input type="text" class="form-control" id="daterange">
                                          </div>
                                           -->
                                        <div class="col-md-3">
                                            <label class="form-label">Date Range</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="daterange"
                                                    placeholder="Select date range">
                                                <span class="input-group-text"><i
                                                        class="fa-solid fa-calendar"></i></span>

                                            </div>
                                        </div>


                                        <div class="col-md-3">
                                            <label class="form-label">Select Supplier</label>
                                            <div class="dropdown">


                                                <button
                                                    class="btn btn-light border dropdown-toggle w-100 text-start w-100"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Search Supplier
                                                </button>

                                                <div class="dropdown-menu p-2 z-3" style="width: 250px;">
                                                    <input type="text" class="form-control mb-2"
                                                        placeholder="Select Supplier">
                                                    <small class="text-muted">Please enter 3 or more
                                                        characters</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Select Item Name</label>
                                            <div class="dropdown">
                                                <button
                                                    class="btn btn-light border dropdown-toggle w-100 text-start w-100"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Search Product
                                                </button>

                                                <div class="dropdown-menu p-2 z-3" style="width: 250px;">
                                                    <input type="text" class="form-control mb-2"
                                                        placeholder="Select Product">
                                                    <small class="text-muted">Please enter 3 or more
                                                        characters</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">PO Status</label>
                                            <div class="dropdown">
                                                <button
                                                    class="btn btn-light border dropdown-toggle w-100 text-start w-100"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    All
                                                </button>

                                                <div class="dropdown-menu p-2 z-3" style="width: 250px;">
                                                    <input type="text" class="form-control mb-2">
                                                    <ul>
                                                        <li class="dropdown-item">All</li>
                                                        <li class="dropdown-item">In Progress</li>
                                                        <li class="dropdown-item">Completed</li>
                                                        <li class="dropdown-item">Delivered</li>
                                                        <li class="dropdown-item">Partially Delivered</li>
                                                        <li class="dropdown-item">Exceed</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Location</label>
                                            <!-- <div
                                                class="d-flex align-items-center bg-light rounded px-3 py-2 border justify-content-between">
                                                <span class="d-flex align-items-center"><span class="text-muted">Select
                                                        Location</span>
                                                    <span class="badge bg-dark ms-2">1</span></span>
                                                <i class="bi bi-x-lg ms-2" style="cursor: pointer;"></i>
                                            </div> -->
                                            <div class="dropdown">
                                                <div class="d-flex align-items-center bg-light rounded px-3 py-2 border justify-content-between dropdown-toggle"
                                                    data-bs-toggle="dropdown" style="cursor:pointer;">
                                                    <span class="d-flex align-items-center">
                                                        <span class="text-muted">Select Location</span>
                                                        <span class="badge bg-dark ms-2">1</span>
                                                    </span>
                                                    <i class="bi bi-x-lg ms-2"></i>
                                                </div>

                                                <div class="dropdown-menu p-2" style="width: 250px;">
                                                    <!-- Search Input -->
                                                    <input type="text" class="form-control mb-2"
                                                        placeholder="Search location...">

                                                    <!-- Options -->
                                                    <ul class="list-unstyled mb-0">
                                                        <li><input type="checkbox" class="mx-2">All</li>
                                                        <li><input type="checkbox" class="mx-2">Location 1</li>
                                                        <li><input type="checkbox" class="mx-2">Location 2</li>
                                                    </ul>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                                <div>

                                    <!-- <div class="card"> -->
                                    <div class="card-body p-0">
                                                              


                                        <div class="table-responsive">

                                            <table class="table table-bordered text-center mb-0 table-hover custom-table" 
                                            data-toggle="table"
                                            data-toolbar="#toolbar"
                                            data-search="true"
                                            data-show-refresh="true" 
                                            data-show-toggle="true"
                                            data-show-fullscreen="false" 
                                            data-show-columns="true" 
                                            data-show-columns-toggle-all="true" 
                                            data-detail-view="false"
                                            data-show-export="true"
                                            data-click-to-select="true" 
                                            data-detail-formatter="detailFormatter"
                                            data-minimum-count-columns="2" 
                                            data-show-pagination-switch="true"
                                            data-pagination="true" 
                                            data-id-field="id"
                                            data-page-list="[10, 25, 50, 100, 500, 1000 ,all]" 
                                            data-show-footer="true"
                                            data-response-handler="responseHandler">
                                                
                       <div id="bulkActions" class="d-none bg-light p-3 rounded border mb-3">
    <div class="d-flex align-items-center flex-wrap">
        <!-- Selection Info -->
        <span id="selectedCount" class="me-3 fw-bold text-primary">
            0 records selected
        </span>

        <!-- Action Buttons -->
        <button class="btn btn-success btn-sm me-2" onclick="printSelected()">
            <i class="fa fa-print me-1"></i> Print PDF
        </button>
        <button class="btn btn-danger btn-sm" onclick="po_cancel()">
            <i class="fa fa-times me-1"></i> Cancel Order
        </button>
    </div>
</div>
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>
                                                            <div class="form-check">
                                                                <!--<input class="form-check-input ms-auto  "-->
                                                                <!--    type="checkbox">-->
                                                                 <input id="selectAll" class="form-check-input" type="checkbox">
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
                                                    @foreach($purchase_orders as $key => $purchaseorders)
                                                    <tr>
                                                        <td>
                                                            <div class="form-check">
                                                                <!--<input class="form-check-input ms-auto po-checkbox" type="checkbox">-->
                                                                 <input class="form-check-input po-checkbox" type="checkbox" value="{{ $purchaseorders->id }}">
                                                            </div>
                                                        </td>
                                                        <td class="fw-light text-secondary py-3">SR No. </td>
                                                        <td class="fw-light text-secondary py-3">
                                                            @if($purchaseorders->status == 0)
                                                                <span class="btn btn-sm btn-danger">Cancel</span> 
                                                            @elseif($purchaseorders->status == 2) 
                                                                <span class="btn btn-sm btn-primary">Delivered</span> 
                                                            @else
                                                                <span class="btn btn-sm btn-primary">Inprogress</span> 
                                                            @endif
                                                        </td>
                                                        <td class="py-3">   <a href="{{ route('purchase_order_view', $purchaseorders->id) }}" 
                                                         
                                                         class="tablea">
                                                         {{$purchaseorders->order_no}}</td>
                                                        <td class="fw-light text-secondary py-3"><a href="{{ route('contact_view', $purchaseorders->supplier_id) }}" target="_blank" class="tablea">{{$purchaseorders->company_name}}</a></td>
                                                        <td class="fw-light text-secondary py-3">{{$purchaseorders->order_date}}</td></td>
                                                        <td class="fw-light text-secondary py-3">{{$purchaseorders->shipping_date}} </td>
                                                        <td class="fw-light text-secondary py-3">SR No. </td>
                                                        <td class="fw-light text-secondary py-3">{{$purchaseorders->total_qty}}</td>
                                                        <td class="fw-light text-secondary py-3">SR No. </td>
                                                        <td class="fw-light text-secondary py-3">{{ session('name') }} </td>
                                                        <td class="fw-light text-secondary py-3">{{ session('name') }}  </td>
                                                        <td class="fw-light text-secondary py-3">{{$purchaseorders->note}}</td>
                                                        <td class="fw-light text-secondary py-3">
                                                             <button type="submit" class="dropdown-item text-dark" id="{{ $purchaseorders->id }}" onclick="po_duplicate(this.id)"> <i class="fa fa-file" title="Duplicate PO"></i></button>
                                                             <button type="submit" class="dropdown-item text-dark" id="{{ $purchaseorders->id }}" onclick="po_cancel(this.id)"> <i class="fa fa-times" title="cancel"></i></button>
                                                             <a class="dropdown-item text-dark" href="{{ route('purchase_order_edit', $purchaseorders->id) }}"><i class="fas fa-edit" title="edit"></i></a>
                                                             <button type="submit" class="dropdown-item text-dark" id="{{ $purchaseorders->id }}" onclick="po_delete(this.id)"> <i class="fa fa-trash" title="delete"></i></button>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td  class="text-end fw-bold ps-4">Total</td>
                                                        <td class="text-start fw-bold">₹ 0.00</td>
                                                       <td  class="text-end fw-bold ps-4">Total</td>
                                                       <td  class="text-end fw-bold ps-4">Total</td>
                                                       <td  class="text-end fw-bold ps-4">Total</td>
                                                       <td  class="text-end fw-bold ps-4">Total</td>
                                                       <td  class="text-end fw-bold ps-4">Total</td>
                                                       <td  class="text-end fw-bold ps-4">Total</td>
                                                       <td  class="text-end fw-bold ps-4">Total</td>
                                                       <td  class="text-end fw-bold ps-4">Total</td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>

                                    </div>
                                </div>

                                <!--<div-->
                                <!--    class="px-3 d-flex justify-content-between align-items-center flex-wrap paginationpartstock">-->
                                <!--    <small>Showing 0 of 0 entries</small>-->
                                <!--    <nav>-->
                                <!--        <ul class="pagination pagination-sm mb-0">-->
                                <!--            <li class="page-item disabled">-->
                                <!--                <a class="page-link" href="#">‹</a>-->
                                <!--            </li>-->
                                <!--            <li class="page-item active">-->
                                <!--                <a class="page-link bg-primary-custom" href="#">1</a>-->
                                <!--            </li>-->
                                <!--            <li class="page-item">-->
                                <!--                <a class="page-link" href="#">›</a>-->
                                <!--            </li>-->
                                <!--        </ul>-->
                                <!--    </nav>-->
                                <!--</div>-->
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
    </script>

@include('includes.footer_script')
</body>
<!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>-->
<script src="js/caragory-brans.js"></script>
<script>



//     function po_delete(orderid) {
//     //   alert(orderid);
//   Swal.fire({
//     title: 'Are you sure?',
//     text: 'You won’t be able to revert this!',
//     icon: 'warning',
//     width: 340, 
//     showCancelButton: true,
//     confirmButtonColor: 'rgb(40, 167, 69)',
//     cancelButtonColor: '#d33',
//     confirmButtonText: 'Yes, delete it!',
//     cancelButtonText: 'Cancel',
//     customClass: {
//       popup: 'custom-swal-popup',
//         title: 'custom-swal-title',
//         content: 'custom-swal-content',
//         confirmButton: 'custom-swal-confirm-btn',
//         cancelButton: 'custom-swal-cancel-btn',
//         footer: 'custom-swal-footer'
//     }
//   }).then((result) => {
//     if (result.isConfirmed) {
//       $.ajax({
//         url: "{{ route('purchaseorder_destroy') }}",
//         method:"POST",
//         data: {
//             _token: '{{ csrf_token() }}',  
//             id: orderid
//         },
//         success: function(response) {
//             // alert(response.mssg);
//              Swal.fire({
//                 icon: 'success',
//                 title: 'Deleted!',
//                 text: 'Your Order has been deleted.',
//                 confirmButtonColor: 'rgb(40, 167, 69)',
//                 customClass: {
//                     popup: 'custom-swal-popup',
//                     title: 'custom-swal-title',
//                     content: 'custom-swal-content',
//                     confirmButton: 'custom-swal-confirm-btn',
//                     footer: 'custom-swal-footer'
//                 }
//     });
//           window.location.reload();
          
//         },
//         error: function(xhr) {
//             Swal.fire('Error', 'Something went wrong!', 'error');
//         console.error(err);
//         }
//     });
//     }
//   });
// }


function po_delete(orderid) {
  Swal.fire({
    title: 'Are you sure?',
    text: 'You won’t be able to revert this!',
    icon: 'warning',
    width: 340,
    showCancelButton: true,
    confirmButtonColor: 'rgb(40, 167, 69)',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: "{{ route('purchaseorder_destroy') }}",
        method: "POST",
        dataType: "json",
        data: {
          _token: '{{ csrf_token() }}',
          id: orderid
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
              icon: 'success',
              title: 'Deleted!',
              text: response.mssg || 'Purchase order deleted.'
            }).then(() => {
              window.location.reload();
            });
          } else {
            Swal.fire('Error', response.mssg || 'Something went wrong', 'error');
          }
        },
        error: function(xhr, status, err) {
          Swal.fire('Error', 'AJAX error occurred. Please try again.', 'error');
          console.error(xhr, status, err);
        }
      });
    }
  });
}

// function po_cancel(orderid) {
//     //   alert(orderid);
//   Swal.fire({
//     title: 'Are you sure?',
//     text: 'You won’t be able to revert this!',
//     icon: 'warning',
//     width: 340, 
//     showCancelButton: true,
//     confirmButtonColor: 'rgb(40, 167, 69)',
//     cancelButtonColor: '#d33',
//     confirmButtonText: 'Yes, Cancel it!',
//     cancelButtonText: 'Cancel',
//     customClass: {
//       popup: 'custom-swal-popup',
//         title: 'custom-swal-title',
//         content: 'custom-swal-content',
//         confirmButton: 'custom-swal-confirm-btn',
//         cancelButton: 'custom-swal-cancel-btn',
//         footer: 'custom-swal-footer'
//     }
//   }).then((result) => {
//     if (result.isConfirmed) {
//       $.ajax({
//         url: "{{ route('purchaseorder_cancel') }}",
//         method:"POST",
//         data: {
//             _token: '{{ csrf_token() }}',  
//             id: orderid
//         },
//         success: function(response) {
//             // alert(response.mssg);
//              Swal.fire({
//                 icon: 'success',
//                 title: 'Cancelled!',
//                 text: 'Your Order has been Cancelled.',
//                 confirmButtonColor: 'rgb(40, 167, 69)',
//                 customClass: {
//                     popup: 'custom-swal-popup',
//                     title: 'custom-swal-title',
//                     content: 'custom-swal-content',
//                     confirmButton: 'custom-swal-confirm-btn',
//                     footer: 'custom-swal-footer'
//                 }
//     });
//           window.location.reload();
          
//         },
//         error: function(xhr) {
//             Swal.fire('Error', 'Something went wrong!', 'error');
//         console.error(err);
//         }
//     });
//     }
//   });
// }
function po_cancel(orderid = null) {
    let selectedIds = [];

    if (orderid) {
        // single row cancel button clicked
        selectedIds.push(orderid);
    } else {
        // bulk cancel from checked checkboxes
        $(".po-checkbox:checked").each(function () {
            selectedIds.push($(this).val());
        });
    }

    if (selectedIds.length === 0) {
        Swal.fire('No Selection', 'Please select at least one order to cancel.', 'warning');
        return;
    }

    Swal.fire({
        title: 'Are you sure?',
        text: 'You won’t be able to revert this!',
        icon: 'warning',
        width: 340,
        showCancelButton: true,
        confirmButtonColor: 'rgb(40, 167, 69)',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Cancel it!',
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
                url: "{{ route('purchaseorder_cancel') }}",
                method: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    ids: selectedIds // ✅ always send as array
                },
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Cancelled!',
                        text: response.mssg,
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
                error: function () {
                    Swal.fire('Error', 'Something went wrong!', 'error');
                }
            });
        }
    });
}


function po_duplicate(orderid) {
    //   alert(orderid);
  Swal.fire({
    title: 'Are you sure?',
    text: 'You won’t be able to revert this!',
    icon: 'warning',
    width: 340, 
    showCancelButton: true,
    confirmButtonColor: 'rgb(40, 167, 69)',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, Duplicate it!',
    cancelButtonText: 'Duplicate',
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
        url: "{{ route('purchaseorder_duplicate') }}",
        method:"POST",
        data: {
            _token: '{{ csrf_token() }}',  
            id: orderid
        },
        success: function(response) {
            // alert(response.mssg);
             Swal.fire({
                icon: 'success',
                title: 'Duplicated!',
                text: 'Your Order has been Duplicated.',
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

document.addEventListener("DOMContentLoaded", function () {
    const bulkActions = document.getElementById("bulkActions");
    const selectAll = document.getElementById("selectAll");
    const selectedCount = document.getElementById("selectedCount");

    function toggleBulkActions() {
        const checkboxes = document.querySelectorAll(".po-checkbox");
        const checkedBoxes = Array.from(checkboxes).filter(cb => cb.checked);
        const count = checkedBoxes.length;

        // Update count text
        selectedCount.textContent = `${count} record${count !== 1 ? 's' : ''} selected`;

        // Show/hide actions
        bulkActions.classList.toggle("d-none", count === 0);
    }

    // Listen for individual checkbox change
    document.addEventListener("change", function (e) {
        if (e.target.classList.contains("po-checkbox")) {
            toggleBulkActions();
        }
    });

    // "Select All" checkbox
    if (selectAll) {
        selectAll.addEventListener("change", function () {
            const checkboxes = document.querySelectorAll(".po-checkbox");
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            toggleBulkActions();
        });
    }
});

</script>

</html>
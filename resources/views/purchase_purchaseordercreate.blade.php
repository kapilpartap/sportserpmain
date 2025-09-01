<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('includes.header_script')

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Jquerry -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- Phoen flags links -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/css/intlTelInput.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/intlTelInput.min.js"></script>

    <title>Create Purchase Order</title>

</head>

<style>
    .active {

        background-color: white;

    }

    .nav-link.active {

        border: 0px solid black !important;

        border-bottom: 3px solid #1e96dc !important;

        border-radius: 0;

    }

    /* .modal input.form-control[type='text'],

    .form-control[type='number'],

    .modal textarea,

    .modal select {

        height: 32px;

        font-size: 13px;

    } */

    #variantOptions {

        max-height: 450px;

    }

    #variantOptions td:nth-child(2) {

        max-width: 75%;

        width: 100%;

    }

    #varient-pane-lower input {

        font-size: 12px;

        padding-left: 4px;

    }

    .tag-input-wrapper {

        min-height: 38px;

        display: flex;

        flex-wrap: wrap;

        align-items: center;

        border: 1px solid #ced4da;

        border-radius: 0.375rem;

        padding: 2px 6px;

    }

    .tag-input-wrapper input {

        border: none;

        outline: none;

        flex: 1;

        min-width: 60px;

    }

    .tag {

        background-color: #0d6efd;

        color: white;

        padding: 2px 8px;

        margin: 2px;

        border-radius: 12px;

        display: flex;

        align-items: center;

        font-size: 0.875rem;

    }

    .tag .remove {

        margin-left: 6px;

        cursor: pointer;

    }

    .fs-8 {

        font-size: 13px !important;

    }

    .table_container>table {

        table-layout: fixed;

        width: 100%;

    }

    .data_table_container>table {

        table-layout: fixed;

        width: 100%;

    }

    /* .data_table_container {

        max-height: 250px;

        overflow-y: scroll;

        scrollbar-width: none;

        -ms-overflow-style: none;

    } */

    #variantTableBody {

        position: relative;

    }

    .data_table_container::-webkit-scrollbar {

        display: none;

    }

    .dropdown button {

        color: #858585;

    }

    .dropdown .ul li:hover {

        background-color: #b8b8b8;

    }

    .readonly-field {

        background-color: #e9ecef;

        pointer-events: none;

    }

    #newSupplierModal .form-control {

        font-size: 12px;
        height: 32px;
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

                                <span class="text-blue fw-medium">New Purchase Order</span>

                                <div class="divider"></div>

                                <img src="assets\images\home_icon.png" alt="" class="pb-1">

                                <a href="purchase_order.html" class="text-secondary ms-3 text-decoration-none">-Purchase Order</a>

                            </span>

                        </div>

                        @if (session('success'))

                        <div class="alert alert-success">

                            {{ session('success') }}

                        </div>

                        @endif

                        @if (session('error'))

                        <div class="alert alert-danger">

                            {{ session('error') }}

                        </div>

                        @endif



                        @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul>

                                @foreach ($errors->all() as $error)

                                <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                        @endif
                        <!--id="purchaseOrderForm"-->
                        <form method="post" action="{{route('purchase_order_store')}}">

                            @csrf

                            <div class="custom-wrapper my-4">

                                <div class="row g-3">

                                    <!--                            <div class="col-md-3">-->

                                    <!--                                <label class="form-label">Select Supplier<span class="text-danger">*</span></label>-->

                                    <!-- <select class="form-select">

        <!--                                    <option selected disabled>Search Supplier</option>-->

                                    <!--                                    <option>Supplier 1</option>-->

                                    <!--                                    <option>Supplier 2</option>-->

                                    <!--                                    <option>Supplier 3</option>-->

                                    <!--                                </select> -->

                                    <!--                                <div class="dropdown d-flex align-items-center">-->

                                    <!--                                    <button class="btn btn-light border dropdown-toggle  text-start w-100"-->

                                    <!--                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">-->

                                    <!--                                        Select Supplier-->

                                    <!--                                    </button>-->

                                    <!--                                    <i class="fa-solid fa-pen-to-square ms-2 text-secondary "></i>-->



                                    <!--                                    <div class="dropdown-menu p-2 z-3" style="width: 250px;">-->

                                    <!--                                        <input type="text" class="form-control mb-2" placeholder="Type to search"-->

                                    <!--                                            id="select_supplier_dropdown_input">-->

                                    <!--                                       <select class="form-select" id="supplierSelect" name="supplier_id">-->

                                    <!--                                            <option value="" disabled selected>Search or select supplier</option>-->

                                    <!--                                            @foreach($suppliers as $supplier)-->

                                    <!--                                                <option value="{{ $supplier->id }}">{{ $supplier->company_name }}</option>-->

                                    <!--                                            @endforeach-->

                                    <!--                                            <option value="add_new">+ Add New Supplier</option>-->

                                    <!--                                        </select>-->

                                    <!--                                        <small class="text-muted">Please enter 3 or more-->

                                    <!--                                            characters</small>-->



                                    <!--                                    </div>-->

                                    <!--                                </div>-->

                                    <!--                            </div>-->

                                    <!--      <div class="col-md-3 position-relative">-->

                                    <!--<label class="form-label">Select Supplier <span class="text-danger">*</span></label>-->

                                    <!--<input type="text" class="form-control" placeholder="Type or select supplier"-->

                                    <!--       id="select_supplier_dropdown_input" autocomplete="off">-->

                                    <!--<div class="dropdown-menu show w-100 mt-0 border" id="supplierDropdown" style="max-height: 200px; overflow-y: auto; display: none;">-->

                                    <!--@foreach($suppliers as $supplier)-->

                                    <!--    <button class="dropdown-item supplier-option" type="button" data-name="{{ $supplier->company_name }}">-->

                                    <!--        {{ $supplier->company_name }}-->

                                    <!--    </button>-->

                                    <!--@endforeach-->

                                    <!--                                        @foreach($suppliers as $supplier)-->

                                    <!--                                    <button class="dropdown-item supplier-option" type="button"  data-id="{{ $supplier->id }}" data-name="{{ $supplier->company_name }}">-->

                                    <!--                                        {{ $supplier->company_name }}-->

                                    <!--                                    </button>-->

                                    <!--                                @endforeach-->



                                    <!--                                    <div class="dropdown-divider"></div>-->

                                    <!--                                    <button class="dropdown-item text-primary" id="addNewSupplierBtn" type="button">+ Add New Supplier</button>-->

                                    <!--                                    </div>-->

                                    <!--                                        <small class="text-muted">Type to search or select from list</small>-->

                                    <!--                                    </div>-->

                                    <div class="col-md-3 position-relative">

                                        <label class="form-label">Select Supplier <span class="text-danger">*</span></label>

                                        <input type="hidden" name="supplier_id" id="supplier_id"> <!-- hidden supplier id -->



                                        <input type="text" class="form-control" placeholder="Type or select supplier"

                                            id="select_supplier_dropdown_input" autocomplete="off">



                                        <script>
                                            document.getElementById("select_supplier_dropdown_input").addEventListener("input", function() {
                                                console.log(document.getElementById("select_supplier_dropdown_input").value)
                                            })
                                        </script>



                                        <div class="dropdown-menu show w-100 mt-0 border" id="supplierDropdown" style="max-height: 200px; overflow-y: auto; display: none;">

                                            @foreach($suppliers as $supplier)

                                            <button class="dropdown-item supplier-option" type="button"

                                                data-id="{{ $supplier->id }}"

                                                data-name="{{ $supplier->company_name }}">

                                                {{ $supplier->company_name }}

                                            </button>

                                            @endforeach

                                            <div class="dropdown-divider"></div>

                                            <button class="dropdown-item text-primary" id="addNewSupplierBtn" type="button">+ Add New Supplier</button>

                                        </div>

                                        <small class="text-muted">Type to search or select from list</small>

                                    </div>





                                    <div class="col-md-3">

                                        <label class="form-label">Purchase Order Date<span class="text-danger">*</span></label>

                                        <input type="date" class="form-control" id="purchaseDate" value="<?php echo date('Y-m-d'); ?>" name="order_date">

                                    </div>

                                    @php

                                    $order_no = $lastpurchaseorder->id +1;

                                    @endphp

                                    <div class="col-md-3">

                                        <label class="form-label">Purchase Order No.</label>

                                        <input type="text" class="form-control readonly-field" value="BIL{{ $order_no }}" name="order_no" readonly>

                                    </div>



                                    <div class="col-md-3">

                                        <label class="form-label">Shipping Date.<span class="text-danger">*</span></label>

                                        <input type="date" class="form-control" id="shippingDate" value="<?php echo date('Y-m-d'); ?>" name="shipping_date">

                                    </div>



                                    <div class="col-md-3">

                                        <div class="mt-2 small text-muted" id="supplierAddressBox">

                                            <div class="text-black fw-medium">Place of Supply: - &nbsp;&nbsp; GSTIN: -</div>

                                            <div class="text-black fw-medium">Billing Address</div>

                                            <div>Billing Address is Not Provided</div>

                                        </div>
                                        <!-- <a href="#" class="d-inline-block mt-2 fs-7">Change Address</a><br> -->
                                        <!-- <div class="dropend">
                                            <a class="d-inline-block mt-2 fs-6 dropdown-toggle text-decoration-none"
                                                data-bs-toggle="dropdown" aria-expanded="false"
                                                onclick="event.preventDefault(); return false;">
                                                Change Address
                                            </a>
                                            <div class="dropdown-menu">
                                               <h1>hi</h1>
                                            </div>
                                        </div> -->
                                        <span id="muchh" style="display:none; ">
                                        <div class="dropend">
                                            <a href="#" class="d-inline-block mt-2 fs-7"
                                                data-bs-toggle="dropdown" onclick="event.preventDefault(); return false;">
                                                Change Address
                                            </a>
                                            <div class="dropdown-menu shadow border rounded-0"
                                                style="max-width: 240px; top: -30px !important;">

                                                <!-- Header with Cancel button -->
                                                <div
                                                    class="d-flex justify-content-between align-items-center px-3 py-2 bg-light">
                                                    <h6 class="fw-normal mb-0 text-secondary fw-thin small">BILLING ADDRESS
                                                    </h6>
                                                    <button type="button"
                                                        class="btn btn-sm text-danger fw-bold border-0 bg-transparent p-1">Cancel</button>
                                                </div>


                                                <div class="dropdown-item-text p-0">
                                                    <div class="d-flex justify-content-between align-items-start p-3">
                                                        <div class="flex-grow-1">
                                                            <div class="d-flex justify-content-between">
                                                                <div class="fw-normal mb-1 text-secondary fs-7">Tea Vendor
                                                                </div><button
                                                                    class="btn btn-outline-primary btn-sm rounded px-2"
                                                                    style="font-size: 12px;">Select</button>
                                                            </div>
                                                            <div class="fw-normal mb-1 text-secondary fs-7">Kurushetra</div>
                                                            <div class="fw-normal mb-1 text-secondary fs-7">Haryana India
                                                            </div>
                                                            <div class="text-primary small d-flex align-items-center">
                                                                <i class="fas fa-phone me-2"></i>
                                                                <span>Mobile no. is not provided</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="#" class="d-inline-block mt-2 fs-7" data-bs-toggle="modal"
                                            data-bs-target="#billingAddressModal"
                                            onclick="event.preventDefault(); return false;">
                                            Change Billing Address
                                        </a>
                                        </span>
                                        <!-- <a href="#" class="d-inline-block mt-2 fs-7">Edit Billing Address</a> -->

                                    </div>
                                    
                                    



                                    <div class="col-md-3">

                                        <label class="form-label">Shipping Note</label>

                                        <input type="text" class="form-control" placeholder="Enter Notes" name="shipping_note">

                                    </div>



                                    <div class="col-md-3">

                                        <label class="form-label">Tax Type</label>

                                        <select class="form-select" name="tax_type">

                                            <option value="0" selected>default</option>

                                            <option value="1">Tax Inclusive</option>

                                            <option value="2">Tax Exclusive</option>

                                            <option value="3">Out of Scope</option>

                                        </select>

                                        <!--<div class="dropdown d-flex align-items-center">-->

                                        <!--    <button class="btn btn-light border dropdown-toggle text-start w-100"-->

                                        <!--        type="button" data-bs-toggle="dropdown" aria-expanded="false">-->

                                        <!--        default-->

                                        <!--    </button>-->

                                        <!--    <i class="fa-solid fa-pen-to-square ms-2 text-secondary"></i>-->



                                        <!--    <div class="dropdown-menu p-2 z-3" style="width: 250px;">-->

                                        <!--        <input type="text" class="form-control mb-2" placeholder="Type to search">-->

                                        <!--        <ul class="list-unstyled mb-2">-->

                                        <!--            <li><a href="#" class="dropdown-item">default</a></li>-->

                                        <!--            <li><a href="#" class="dropdown-item">Tax Inclusive</a></li>-->

                                        <!--            <li><a href="#" class="dropdown-item">Out of Scope</a></li>-->

                                        <!--        </ul>-->

                                        <!--        <small class="text-muted">Please enter 3 or more characters</small>-->

                                        <!--    </div>-->

                                        <!--</div>-->



                                    </div>

                                </div>

                            </div>



                            <div class="custom-wrapper my-4">

                                <div class="d-flex justify-content-between">

                                    <ul class="nav nav-tabs mb-2" id="productTabs" role="tablist">

                                        <li class="nav-item" role="presentation">

                                            <button

                                                class="nav-link active text-primary border-0 rounded-0 border-2 border-bottom border-primary"

                                                id="product-tab" data-bs-toggle="tab" data-bs-target="#product-details"

                                                type="button" role="tab">Product Details</button>

                                        </li>

                                    </ul>

                                    <!--<button type="button" class="btn bg-primary text-white p-0 my-2 px-2" data-bs-toggle="modal"-->

                                    <!--    data-bs-target="#uploadModal"><i class="fa-solid fa-upload me-1"></i>Upload Products</button>-->

                                </div>



                                <div class="tab-content" id="productTabsContent">

                                    <!-- Product Details Tab -->

                                    <div class="tab-pane fade show active" id="product-details" role="tabpanel">

                                        <div class="table-responsive overflow-visible">

                                            <table class="table table-bordered align-middle">

                                                <thead class="table-light">

                                                    <tr>

                                                        <th></th>

                                                        <th>#</th>

                                                        <th>Item Code/Barcode<span class="text-danger">*</span></th>

                                                        <th>Product Name<span class="text-danger">*</span></th>

                                                        <th>Qty<span class="text-danger">*</span></th>

                                                        <th>UOM<span class="text-danger">*</span></th>

                                                        <th>Unit Cost<span class="text-danger">*</span></th>

                                                        <th>Tax</th>

                                                        <th>Landing Cost</th>

                                                        <th>Margin(%)<span class="text-danger">*</span></th>

                                                        <th>Total<span class="text-danger">*</span></th>

                                                    </tr>

                                                </thead>

                                                <tbody id="upload_product_table_body" class="">

                                                    <tr id="upload_products_table_row1">

                                                        <td>

                                                            <div class="d-flex">

                                                                <button type="button" onclick="add_upload_table_row()" class="btn border border-primary rounded-circle text-primary p-0 add_button" style="width: 20px; height: 20px;">

                                                                    <i class="fa-solid fa-plus fs-7 fw-bold"></i>

                                                                </button>

                                                                <button type="button" onclick="remove_upload_table_row(1)" class="btn border border-danger rounded-circle text-danger p-0 ms-1 cross_button d-none" style="width: 20px; height: 20px;">

                                                                    <i class="fa-solid fa-xmark"></i>

                                                                </button>

                                                            </div>

                                                        </td>

                                                        <td>1</td>

                                                        <!--<td>-->

                                                        <!--    <input type="text" class="form-control table_item_code_input" id="table_item_code1">-->

                                                        <!--</td>-->

                                                        <!--<td>-->

                                                        <!--    <button class="btn btn-light border dropdown-toggle w-100 product-name-btn" type="button">Search Product</button>-->

                                                        <!--</td>-->

                                                        <!--<td>-->

                                                        <!--    <input type="number" class="form-control qty-input" placeholder="0">-->

                                                        <!--</td>-->

                                                        <!--<td>-->

                                                        <!--    <div class="input-group">-->

                                                        <!--        <input type="number" class="form-control qty-input" placeholder="0">-->

                                                        <!--        <span class="input-group-text bg-light info-icon" data-bs-toggle="tooltip" data-bs-placement="top" title="1 Qty = 0">-->

                                                        <!--            <i class="fa fa-info-circle text-primary"></i>-->

                                                        <!--        </span>-->

                                                        <!--    </div>-->

                                                        <!--</td>-->

                                                        <!--<td>-->

                                                        <!--    <input type="text" class="form-control uom-input" placeholder="0" readonly>-->

                                                        <!--</td>-->

                                                        <!--<td>-->

                                                        <!--    <input type="number" class="form-control purchase-price-input" placeholder="0">-->

                                                        <!--</td>-->

                                                        <!--<td>-->

                                                        <!--    <p class="text-secondary purchase-tax-text" data-tax="18">Rs.0</p>-->

                                                        <!--</td>-->

                                                        <!--<td>-->

                                                        <!--    <input type="number" class="form-control landing-cost-input" placeholder="0" disabled>-->

                                                        <!--</td>-->

                                                        <!--<td>-->

                                                        <!--    <input type="number" class="form-control selling-margin-input" placeholder="0" disabled>-->

                                                        <!--</td>-->

                                                        <!--<td>-->

                                                        <!--    <input type="number" class="form-control total-input" placeholder="0">-->

                                                        <!--</td>-->
                                                        <td>
                                                            <input type="text" class="form-control table_item_code_input" name="rows[1][item_code]" id="table_item_code1">
                                                            <input type="hidden" class="form-control table_id_input" name="rows[1][id]" id="table_id1">
                                                        </td>

                                                        <!--<td>-->
                                                        <!--    <button class="btn btn-light border dropdown-toggle w-100 product-name-btn" type="button">Search Product</button>-->
                                                        <!--    <input type="hidden" name="rows[1][product_name]" class="product-name-hidden">-->
                                                         

                                                        <!--</td>-->
                                                        <td>
    <input type="text" class="form-control table_product_name_input"
           id="table_product_name1"
           name="rows[1][product_name]" placeholder="Search Product">
    <input type="hidden" class="table_id_input" id="table_id1" name="rows[1][id]">
</td>


                                                        <td>
                                                            <div class="input-group">
                                                                <input type="number" class="form-control qty-input"
                                                                    name="rows[1][qty]" placeholder="0">
                                                                <span class="input-group-text bg-light info-icon" data-bs-toggle="tooltip" data-bs-placement="top" title="1 Qty = 0">
                                                                    <i class="fa fa-info-circle text-primary"></i>
                                                                </span>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <input type="text" class="form-control uom-input"
                                                                name="rows[1][uom]" placeholder="0" readonly>
                                                        </td>

                                                        <td>
                                                            <input type="number" class="form-control purchase-price-input"
                                                                name="rows[1][purchase_price]" placeholder="0">
                                                        </td>

                                                        <td>
                                                            <input type="hidden" name="rows[1][purchase_tax]" class="purchase-tax-hidden" >
                                                            <p class="text-secondary purchase-tax-text" >Rs.0</p>
                                                        </td>

                                                        <td>
                                                            <input type="number" class="form-control landing-cost-input"
                                                                name="rows[1][landing_cost]" placeholder="0" readonly>
                                                        </td>

                                                        <td>
                                                            <input type="number" class="form-control selling-margin-input"
                                                                name="rows[1][selling_margin]" placeholder="0" readonly>
                                                        </td>

                                                        <td>
                                                            <input type="number" class="form-control total-input"
                                                                name="rows[1][total]" placeholder="0">
                                                        </td>
                                                    </tr>

                                                </tbody>

                                                <tfoot>

                                                    <tr>

                                                        <td></td>

                                                        <td colspan="3" class="text-end fw-bold">Total</td>

                                                        <td class="footer-total-qty"></td>

                                                        <td></td>

                                                        <td></td>

                                                        <td class="footer-total-tax">0</td>

                                                        <td></td>

                                                        <td></td>

                                                        <td class="footer-grand-total">0</td>

                                                    </tr>

                                                </tfoot>

                                            </table>

                                        </div>
                                        <input type="hidden" name="footer[total_qty]" id="footer_total_qty">
                                        <input type="hidden" name="footer[total_tax]" id="footer_total_tax">
                                        <input type="hidden" name="footer[gross_amount]" id="footer_gross_amount">
                                        <input type="hidden" name="footer[grand_total]" id="footer_grand_total">


                                    </div>

                                </div>

                            </div>



                            <div class="custom-wrapper my-4 mb-5">

                                <div class="collapse mt-3" id="additionalChargesSection">

                                    <div class="card card-body p-0 rounded-3 shadow-sm border-0 mb-3">

                                        <div

                                            class="bg-dark text-white p-2 d-flex justify-content-between align-items-center rounded-top">

                                            <span class="ms-2">Additional Charge</span>

                                            <button type="button" class="btn-close btn-close-white me-2" aria-label="Close"

                                                data-bs-toggle="collapse" data-bs-target="#additionalChargesSection"

                                                aria-expanded="false" aria-controls="additionalChargesSection"></button>

                                        </div>



                                        <div class="table-responsive">

                                            <table class="table table-bordered text-center mb-0">

                                                <thead class="table-light">

                                                    <tr>

                                                        <th></th>

                                                        <th class="align-middle">#</th>

                                                        <th class="text-start align-middle">Additional Charge

                                                            <span class="text-danger">*</span>

                                                        </th>

                                                        <th class="align-middle">Value <span class="text-danger">*</span>

                                                        </th>

                                                        <th class="align-middle">Tax</th>

                                                        <th class="align-middle">Total</th>

                                                    </tr>

                                                </thead>

                                                <tbody>

                                                    <tr>

                                                        <td>

                                                            <button

                                                                class="btn btn-outline-primary btn-sm rounded-circle p-0"

                                                                style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">

                                                                <svg xmlns="http://www.w3.org/2000/svg" width="16"

                                                                    height="16" fill="currentColor" class="bi bi-plus"

                                                                    viewBox="0 0 16 16">

                                                                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4" />

                                                                </svg>

                                                            </button>

                                                        </td>

                                                        <td>

                                                            <span class="ms-2">1</span>

                                                        </td>

                                                        <td>

                                                            <div class="input-group">

                                                                <input type="text" class="form-control"

                                                                    placeholder="Search Additional"

                                                                    aria-label="Additional Charge">

                                                                <input type="text" class="form-control text-end" value="0"

                                                                    aria-label="Additional Charge Value">

                                                            </div>

                                                        </td>

                                                        <td>

                                                            <div class="input-group">

                                                                <input type="text" class="form-control text-end" value="0"

                                                                    aria-label="Value">

                                                            </div>

                                                        </td>

                                                        <td>

                                                            <!-- <select class="form-select" aria-label="Tax">

                                                                <option selected>gst123 (10.0%)</option>

                                                                <option value="1">Option 1</option>

                                                                <option value="2">Option 2</option>

                                                            </select> -->

                                                            <div class="dropdown d-flex align-items-center">

                                                                <button

                                                                    class="btn btn-light border dropdown-toggle text-start w-100"

                                                                    type="button" data-bs-toggle="dropdown"

                                                                    aria-expanded="false">

                                                                    gst123 (10.0%)

                                                                </button>

                                                                <i

                                                                    class="fa-solid fa-pen-to-square ms-2 text-secondary"></i>

                                                                <div class="dropdown-menu p-2 z-3" style="width: 250px;">

                                                                    <input type="text" class="form-control mb-2"

                                                                        placeholder="Type to search">

                                                                    <ul class="list-unstyled mb-2">

                                                                        <li><a href="#" class="dropdown-item">Option 1</a>

                                                                        </li>

                                                                        <li><a href="#" class="dropdown-item">Tax

                                                                                Inclusive</a></li>

                                                                        <li><a href="#" class="dropdown-item">Out of

                                                                                Scope</a></li>

                                                                    </ul>

                                                                    <small class="text-muted">Please enter 3 or more

                                                                        characters</small>

                                                                </div>

                                                            </div>

                                                        </td>

                                                        <td class="fw-bold">0</td>

                                                    </tr>

                                                </tbody>

                                                <tfoot>

                                                    <tr>

                                                        <td colspan="4" class="text-end fw-bold py-2 pe-4">Total

                                                        </td>

                                                        <td class="fw-bold py-2">0</td>

                                                    </tr>

                                                </tfoot>

                                            </table>

                                        </div>

                                    </div>

                                </div>



                                <div class="container-fluid">

                                    <div class="row">

                                        <div class="col-md-7 mb-3 mt-1">

                                            <!-- <a class="text-decoration-none text-primary fw-bold mb-3 d-inline-flex align-items-center"

                                                data-bs-toggle="collapse" href="#additionalChargesSection" role="button"

                                                aria-expanded="false" aria-controls="additionalChargesSection">

                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"

                                                    fill="currentColor" class="bi bi-plus-circle me-2" viewBox="0 0 16 16">

                                                    <path

                                                        d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />

                                                    <path

                                                        d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4" />

                                                </svg>

                                                Add Additional Charges

                                            </a> -->







                                            <div class="form-group">

                                                <label for="noteTextarea"

                                                    class="form-label text-secondary fw-bold">Note</label>

                                                <textarea class="form-control" id="noteTextarea" rows="5" maxlength="200" placeholder="Enter a note (max. 200 characters)" name="note"></textarea>

                                                <small class="form-text text-muted"><span

                                                        id="noteTextarealength">0</span>/200 characters</small>

                                            </div>

                                        </div>



                                        <div class="col-md-5 mb-3">

                                            <div class="bg-white p-4 rounded-3">

                                                <div class="row align-items-center ">

                                                    <div class="col-6 text-start text-secondary bg-light pb-3">Flat Discount

                                                    </div>

                                                    <div class="col-6">

                                                        <div class="input-group"

                                                            style="max-width: 150px; margin-left: auto;">

                                                            <input type="text" class="form-control text-end" placeholder="0" aria-label="Flat Discount" name="flat_dis">

                                                            <button class="btn bg-primary text-white z-1" type="button" id="flatdiscountpercent">%</button>

                                                        </div>

                                                    </div>

                                                </div>



                                                <hr class="m-0">

                                                <div class="row align-items-center">

                                                    <div class="col-6 text-start text-secondary  bg-light pb-2">Gross Amount

                                                    </div>

                                                    <div class="col-6 text-end fw-bold gross-amount-el">0</div>

                                                </div>

                                                <div class="row align-items-center">

                                                    <div class="col-6 text-start text-secondary bg-light pb-2">Discount

                                                    </div>

                                                    <div class="col-6 text-end fw-bold">0</div>

                                                </div>

                                                <div class="row align-items-center">

                                                    <div class="col-6 text-start text-secondary bg-light pb-2">Taxable

                                                        Amount</div>

                                                    <div class="col-6 text-end fw-bold">0</div>

                                                </div>

                                                <div class="row align-items-center">

                                                    <div class="col-6 text-start text-primary bg-light pb-2">Tax</div>

                                                    <div class="col-6 text-end fw-bold tax-amount-el">0</div>

                                                </div>



                                                <div class="row align-items-center">

                                                    <div class="col-6 text-start text-primary bg-light pb-2">Roundoff</div>

                                                    <div class="col-6 text-end fw-bold">0.0</div>

                                                </div>



                                                <hr class="m-0">

                                                <div class="row align-items-center">

                                                    <div class="col-6 text-start fw-bold fs-5 bg-light">Net Amount

                                                    </div>

                                                    <div class="col-6 text-end fw-bold fs-5">0</div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                    </div>

                    <div class="action_buttons_container container-fluid bg-dark py-2 z-3"

                        style="position: fixed; bottom: 0px; width: -webkit-fill-available;; z-index: 1; ">

                        <div class="d-flex justify-content-between">

                            <div>

                                <a href="purchase_order.html" class="btn btn-danger me-2">Cancel</a>

                                <button class="btn btn-warning">Clear</button>

                            </div>

                            <div>

                                <button class="btn btn-outline-secondary bg-black text-white me-2">Save & Print

                                    Preview</button>

                            </div>

                            <div>

                                <button type="submit" class="btn btn-primary me-2">Save</button>

                                <button class="btn btn-primary">Save & Payment</button>

                            </div>

                        </div>

                    </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered d-flex justify-content-center">

            <div class="modal-content rounded-4" style="max-width: max-content;">

                <div class="modal-header border-0">

                    <h5 class="modal-title fs-5 fw-normal" id="uploadModalLabel">Upload Sheet</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>

                <div class="modal-body pt-0 ">

                    <p>Download<a href="{{ asset('demo-files/PurchaseOrderExcelFormate.xlsx') }}" class="text-decoration-none" title="Download demo Excel format"> Demo</a> File</p>

                    <div class="input-group">

                        <input type="file" class="form-control" style="max-width: 300px;">

                        <button class="btn btn-outline-secondary" type="button">

                            <i class="fa-solid fa-file"></i>

                        </button>

                    </div>

                </div>



                <div class="modal-footer d-flex justify-content-between border-0 pt-0">



                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>

                    <span>

                        <button type="button" class="btn btn-primary">Upload</button>

                        <button type="button" class="btn btn-warning">Verify</button>

                    </span>

                </div>



            </div>

        </div>

    </div>



    <!-- Modal -->

    <form method="POST" action="{{ route('storeProduct') }}" id="newProductForm">

        @csrf

        <div class="modal fade" id="newProductModal" tabindex="-1" aria-labelledby="newProductLabel" aria-hidden="true">

            <div class="modal-dialog modal-lg modal-dialog-centered">

                <div class="modal-content rounded-4">



                    <div class="modal-header border-0 pb-0">

                        <h5 class="modal-title fw-bold" id="newProductLabel">New Product</h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                    </div>



                    <div class="modal-body pt-1">

                        <ul class="nav nav-tabs mb-3" id="productTabs" role="tablist">

                            <li class="nav-item" role="presentation">

                                <button class="nav-link active fw-semibold text-primary" id="general-tab"

                                    data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab">General

                                    Details</button>

                            </li>

                            <li class="nav-item d-none" role="presentation" id="variant-tab-item">

                                <button class="nav-link fw-semibold text-primary" id="variant-tab" data-bs-toggle="tab"

                                    data-bs-target="#variant-pane" type="button" role="tab">Add Variants</button>

                            </li>

                        </ul>

                        <div class="tab-content">

                            <div class="tab-pane fade show active" id="general" role="tabpanel"

                                aria-labelledby="general-tab">

                                <form>

                                    <div class="mb-3 form-check">

                                        <input type="checkbox" class="form-check-input" id="variant">

                                        <label class="form-check-label" for="variant">Product With Variant</label>

                                    </div>

                                    <div class="row g-3">

                                        <div class="col-md-4 not_varient">

                                            <label class="form-label">Item Code/Barcode <span

                                                    class="text-danger">*</span></label>

                                            <input type="text" class="form-control" id="Item_code" name="item_code">

                                        </div>



                                        <div class="col-md-4"></div>

                                        <div class="col-md-4">

                                            <label class="form-label">Product Name <span class="text-danger">*</span></label>

                                            <input type="text" class="form-control" placeholder="Product Name" name="product_name" id="productNameInput" required />

                                        </div>



                                        <div class="col-md-4">

                                            <label class="form-label">Category</label>

                                            <select class="form-select" name="category" id="category">

                                                <option value="" selected disabled hidden> select category</option>

                                                @foreach ($categories as $category)

                                                <option value="{{ $category->id }}">{{ $category->category_name }}

                                                </option>

                                                @endforeach

                                            </select>

                                        </div>



                                        <div class="col-md-4">

                                            <label class="form-label">Sub Category</label>

                                            <!-- <select class="form-select">

                                            <option>Select Sub Category</option>

                                        </select> -->

                                            <div class="dropdown d-flex align-items-center">

                                                <button class="btn btn-light border dropdown-toggle text-start w-100"

                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">

                                                    Select Sub Category

                                                </button>

                                                <i class="fa-solid fa-pen-to-square ms-2 text-secondary"></i>



                                                <div class="dropdown-menu p-2 z-3" style="width: 250px;">

                                                    <input type="text" class="form-control mb-2"

                                                        placeholder="Type to search">

                                                    <ul class="list-unstyled mb-2">

                                                        <!-- <li><a href="#" class="dropdown-item">default</a></li>

                                                    <li><a href="#" class="dropdown-item">Tax Inclusive</a></li>

                                                    <li><a href="#" class="dropdown-item">Out of Scope</a></li> -->

                                                    </ul>

                                                    <small class="text-muted">Please enter 3 or more characters</small>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-4">

                                            <label class="form-label">Select Brand<span

                                                    class="text-danger">*</span></label>

                                            <select class="form-select" name="brand" id="brand">

                                                <option value="" selected disabled hidden>Brand</option>

                                                @foreach ($brands as $brand)

                                                <option value="{{ $brand->id }}">{{ $brand->brand_name }}

                                                </option>

                                                @endforeach

                                            </select>

                                        </div>



                                        <div class="col-md-4">

                                            <label class="form-label" for="sub_brand">Sub Brand</label>

                                            <select class="form-select" name="sub_brand" id="sub_brand">

                                                <option value="" selected disabled hidden>Select Sub Brand</option>

                                                @foreach ($subbrands as $sub)

                                                <option value="{{ $sub->id }}">{{ $sub->subbrand_name }}

                                                </option>

                                                @endforeach

                                            </select>

                                        </div>

                                        <div class="col-md-4">

                                            <label class="form-label">Select UOM<span

                                                    class="text-danger">*</span></label>

                                            <select class="form-select" name="uom" id="uom">

                                                <option value"" selected disabled hidden>Select UOM</option>

                                                @foreach ($uoms as $uom)

                                                <option value="{{ $uom->id }}">{{ $uom->name }}</option>

                                                @endforeach

                                            </select>

                                        </div>

                                        <div class="col-md-4">

                                            <label class="form-label">HSN Code</label>

                                            <input type="text"

                                                class="form-control"

                                                name="hsn_code"

                                                placeholder="HSN Code"

                                                minlength="4"

                                                maxlength="8"

                                                pattern="^\d{4,8}$"

                                                title="Enter 4 to 8 digits only"

                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 8)" />

                                        </div>



                                        <div class="col-md-4">

                                            <!--<label class="form-label">Purchase Tax<span-->

                                            <!--            class="text-danger">*</span></label>-->

                                            <!--    <select class="form-select" name="purchase_tax" id="purchase_tax">-->

                                            <!--        <option value="">Select Purchase Tax</option>-->

                                            <!--        @foreach ($purchaseTaxes as $tax)-->

                                            <!--            <option value="{{ $tax->id }}"-->

                                            <!--                data-rate="{{ $tax->rate }}">-->

                                            <!--                {{ $tax->name }} ({{ $tax->rate }}%)-->

                                            <!--            </option>-->

                                            <!--        @endforeach-->

                                            <!--    </select>-->

                                            <label class="form-label">Tax <span class="text-danger">*</span></label>

                                            <div class="dropdown d-flex align-items-center">

                                                <button class="btn btn-light border dropdown-toggle text-start w-100"

                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">

                                                    Select Tax

                                                </button>

                                                <i class="fa-solid fa-pen-to-square ms-2 text-secondary"></i>



                                                <div class="dropdown-menu p-2 z-3" style="width: 250px;">

                                                    <input type="text" class="form-control mb-2" placeholder="Type to search">

                                                    <ul class="list-unstyled mb-2">

                                                        @foreach ($purchaseTaxes as $tax)

                                                        <li>

                                                            <a href="#" class="dropdown-item"

                                                                data-id="{{ $tax->id }}"

                                                                data-rate="{{ $tax->rate }}">

                                                                {{ $tax->name }} ({{ $tax->rate }}%)

                                                            </a>

                                                        </li>

                                                        @endforeach

                                                    </ul>

                                                    <small class="text-muted">Please enter 3 or more characters</small>

                                                </div>

                                            </div>

                                            <small class="text-danger">Select Sales Tax</small>

                                        </div>



                                        <div class="col-md-8 d-flex align-items-start d-flex flex-column">

                                            <span class="d-flex align-items-start">

                                                <div class="form-check me-3">

                                                    <input type="checkbox" class="form-check-input" id="salesTax" checked>

                                                    <label class="form-check-label" for="salesTax">Sales Tax

                                                        Including</label>

                                                </div>

                                                <div class="form-check">

                                                    <input type="checkbox" class="form-check-input" id="purchaseTax">

                                                    <label class="form-check-label" for="purchaseTax">Purchase Tax

                                                        Including</label>

                                                </div>

                                            </span>

                                            <div class="col-12">

                                                <label class="form-label">Short Description</label>

                                                <input type="text" class="form-control"

                                                    placeholder="Enter Short Description" name="short_description" />

                                            </div>

                                        </div>











                                        <div class="col-md-9"></div>



                                        <div class="col-md-6 d-flex align-items-center">

                                            <div class="form-check">

                                                <input type="checkbox" class="form-check-input" id="batch" checked>

                                                <label class="form-check-label" for="batch">Manage Multiple Batch</label>

                                            </div>

                                        </div>



                                        <div class="col-md-6 not_varient"></div>

                                        <div class="col-md-3 not_varient">

                                            <label class="form-label">Purchase Price <span

                                                    class="text-danger">*</span></label>

                                            <input type="number" class="form-control" id="purchase_price" placeholder="0">

                                        </div>

                                        <div class="col-md-3 not_varient">

                                            <label class="form-label">Landing Cost <span

                                                    class="text-danger">*</span></label>

                                            <input type="number" class="form-control" id="landing_cost" placeholder="0" disabled>

                                        </div>

                                        <div class="col-md-3 not_varient">

                                            <label class="form-label">MRP <span class="text-danger">*</span></label>

                                            <input type="number" class="form-control" id="mrp" placeholder="0">

                                        </div>

                                        <div class="col-md-3 not_varient">

                                            <label class="form-label">Discount <span class="text-danger">*</span></label>

                                            <div class="input-group">

                                                <span class="input-group-text" id="discount_currency">₹</span>

                                                <input type="number" class="form-control" id="discount" placeholder="0">

                                            </div>

                                        </div>

                                        <div class="col-md-3 not_varient">

                                            <label class="form-label">Selling Price</label>

                                            <input type="number" class="form-control" id="selling_price" placeholder="0">

                                        </div>

                                        <div class="col-md-3">

                                            <label class="form-label">Opening Qty</label>

                                            <input type="number" class="form-control" placeholder="Quantity">

                                        </div>

                                    </div>

                                </form>

                            </div>

                            <div class="tab-pane fade" id="variant-pane" role="tabpanel" aria-labelledby="variant-tab">

                                <div id="varient-pane-upper" class="border">

                                    <div class="table-responsive">

                                        <table class="table align-middle mb-0">

                                            <tbody id="variantOptions">



                                            </tbody>

                                        </table>

                                    </div>







                                </div>

                                <div id="varient-pane-mid" class="border p-1"><button

                                        class="btn btn-primary py-1 px-2  fs-7" onclick="add_new_variant()"> Add

                                        new</button></div>

                                <div id="varient-pane-lower" class="border p-1" style="display: none;">

                                    <div class="table_container"

                                        style="display: flex; justify-content: center; flex-direction: column;">



                                        <table class="table table-bordered align-middle mb-0 text-center">

                                            <thead class="table-light" id="table_pack">

                                                <tr>

                                                    <th style="width: 10%" class="fs-8">Variant <span

                                                            class="text-danger">*</span></th>

                                                    <th style="width: 15%" class="fs-8">Item Code/Barcode <span

                                                            class="text-danger">*</span>

                                                    </th>

                                                    <th style="width: 10%" class="fs-8">Purchase Price <span

                                                            class="text-danger">*</span>

                                                    </th>

                                                    <th style="width: 10%" class="fs-8">Landing Cost</th>

                                                    <th style="width: 10%" class="fs-8">MRP <span

                                                            class="text-danger">*</span>

                                                    </th>

                                                    <th style="width: 15%" class="fs-8">Selling Discount <span

                                                            class="text-danger">*</span>

                                                    </th>

                                                    <th style="width: 15%" class="fs-8">Selling Price <span

                                                            class="text-danger">*</span></th>

                                                    <th style="width: 15%" class="fs-8">Selling Margin <span

                                                            class="text-danger">*</span>

                                                    </th>

                                                </tr>

                                            </thead>

                                        </table>

                                        <div class="data_table_container" style="max-height: 250px; overflow: scroll;">

                                            <table class="table table-bordered align-middle mb-0 text-center ">



                                                <tbody id="variantTableBody">



                                                </tbody>

                                            </table>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                    </div>



                    <div class="modal-footer border-0">

                        <button type="submit" class="btn btn-primary w-100">Submit</button>

                    </div>

                </div>

            </div>

        </div>

    </form>


<div class="modal fade" id="billingAddressModal" tabindex="-1"
                                        aria-labelledby="billingAddressModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-md modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header p-2 px-3 border-0">
                                                    <h5 class="modal-title fs-5" id="billingAddressModalLabel">Edit Billing
                                                        Address</h5>
                                                    <button type="button" class="btn-close fs-8" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                  <form id="billingAddressForm">
                                                       @csrf
                                                <div class="modal-body pt-1 pb-2">
                                                 
                                                       <input type="hidden" id="modalSupplierId" name="supplier_id">
                                                        <div class="row">
                                                            <div class="mb-3 col-6">
                                                                <label for="companyName" class="form-label mb-1">Billing
                                                                    Company
                                                                    Name</label>
                                                                <input type="text" class="form-control p-1" id="companyName"
                                                                    placeholder="Tea Vendor" name="company_name">
                                                            </div>

                                                            <div class="mb-3 col-6">
                                                                <label for="mobileNumber" class="form-label mb-1">Mobile
                                                                    No.</label>

                                                                <div class="input-group">
                                                                    <input type="tel" class="form-control" id="mobileNumber"
                                                                        placeholder="Phone Number" name="mobile_no">

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">

                                                            <div class="mb-3 col-6">
                                                                <label for="address1" class="form-label mb-1">Billing
                                                                    Address
                                                                    Line
                                                                    1</label>
                                                                <input type="text" class="form-control p-1" id="address1" name="address1"
                                                                    placeholder="Billing Address Line 1">
                                                            </div>

                                                            <div class="mb-3 col-6">
                                                                <label for="address2" class="form-label mb-1">Billing
                                                                    Address
                                                                    Line
                                                                    2</label>
                                                                <input type="text" class="form-control p-1" id="address2" name="address2"
                                                                    placeholder="Billing Address Line 2">
                                                            </div>
                                                        </div>

                                                        <!-- <div class="row"></div> -->
                                                        <div class="row mb-3">
                                                            <div class="col">
                                                                <label for="city" class="form-label mb-1">Select Billing
                                                                    City</label>
                                                                <select class="form-select select2" id="city" name="city">
                                                                    <option selected>Kurushetra</option>
                                                                    <!-- Add more cities if needed -->
                                                                </select>
                                                            </div>
                                                            <div class="col">
                                                                <label for="state" class="form-label mb-1">Select Billing
                                                                    State</label>
                                                                <select class="form-select select2" id="state" name="state">
                                                                    <option selected>Haryana</option>
                                                                    <!-- Add more states if needed -->
                                                                </select>
                                                            </div>
                                                        </div>


                                                        <div class="row mb-3">
                                                            <div class="col">
                                                                <label for="country" class="form-label mb-1">Select Billing
                                                                    Country</label>
                                                                <select class="form-select select2" id="country" name="country">
                                                                    <option selected>India</option>
                                                                    <!-- Add more countries if needed -->
                                                                </select>
                                                            </div>
                                                            <div class="col">
                                                                <label for="pincode" class="form-label mb-1">Billing
                                                                    Pincode</label>
                                                                <input type="text" class="form-control" id="pincode" name="pincode"
                                                                    placeholder="Pincode">
                                                            </div>
                                                        </div>

                                                        <div class="d-flex justify-content-end">
                                                            <button type="submit"
                                                                class="btn btn-primary me-2">Submit</button>
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>
                                                        </div>

                                                   
                                                </div>
                                                 </form>
                                            </div>
                                        </div>
                                    </div>

    <form id="newSupplierForm" method="POST" action="{{ route('storeSupplier') }}">

        @csrf

        <input type="hidden" name="contactType" value="2">



        <div class="modal fade" id="newSupplierModal" tabindex="-1" aria-labelledby="newSupplierModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-lg">

                <div class="modal-content">

                    <div class="modal-header border-bottom-0 pb-0">

                        <h5 class="modal-title" id="newSupplierModalLabel">New Supplier</h5>

                        <button type="button" class="btn-close fs-8" data-bs-dismiss="modal" aria-label="Close"></button>

                    </div>



                    <div class="modal-body pb-0">

                        <div class="row mb-2">

                            <div class="col-md-4">

                                <label for="newSupplierCompanyName" class="form-label">Company Name<span class="text-danger">*</span></label>

                                <input type="text" class="form-control" name="company_name" id="company_name" placeholder="Company Name" required>

                            </div>

                            <div class="col-md-2 d-flex align-items-end ps-0">

                                <input type="text" class="form-control mt-4" placeholder="Code" name="code">

                            </div>

                            <div class="col-md-3">

                                <label for="firstName" class="form-label">First Name</label>

                                <input type="text" class="form-control" name="first_name" placeholder="First name">

                            </div>

                            <div class="col-md-3">

                                <label for="lastName" class="form-label">Last Name</label>

                                <input type="text" class="form-control" name="last_name" placeholder="Last name">

                            </div>

                        </div>



                        <div class="row mb-2">

                            <div class="col-md-3">

                                <label class="form-label">Mobile No.</label>

                                <div class="input-group">

                                    <!-- <select class="form-select" name="mobile_country_code"></select> -->

                                    <input type="text" class="form-control" name="mobile_no" placeholder="Mobile No." id="mobile">

                                </div>

                            </div>

                            <div class="col-md-3">

                                <label class="form-label">WhatsApp No.</label>

                                <div class="input-group">

                                    <!-- <select class="form-select" name="whatsapp_country_code"></select> -->

                                    <input type="text" class="form-control" name="whatsapp_no" placeholder="WhatsApp No." id="whatsapp_number">

                                </div>

                            </div>

                            <div class="col-md-3">

                                <label class="form-label">Date Of Birth</label>

                                <input type="date" class="form-control" name="dob">

                            </div>

                            <div class="col-md-3">

                                <label class="form-label">Anniversary Date</label>

                                <input type="date" class="form-control" name="anniversary">

                            </div>

                        </div>



                        <div class="row mb-2">

                            <div class="col-md-3">

                                <label class="form-label">Telephone No.</label>

                                <input type="text" class="form-control" name="telephone_no" placeholder="Telephone No.">

                            </div>

                            <div class="col-md-3">

                                <label class="form-label">Email</label>

                                <input type="email" class="form-control" name="email" placeholder="Email">

                            </div>

                            <div class="col-md-3">

                                <label class="form-label">GST Type</label>

                                <select class="form-select" name="gst_type[]" id="gst_type">

                                    <option selected value="Unregistered">Unregistered</option>

                                    <option value="Registered Regular">Registered Regular</option>

                                    <option value="Registered Composition">Registered Composition</option>

                                </select>

                            </div>

                        </div>



                        <div class="row mb-2">

                            <div class="col-md-3">

                                <label class="form-label">GSTIN </label>

                                <input type="text" class="form-control" name="gstin[]" placeholder="GSTIN" id="gstin" disabled>

                            </div>



                            <div class="col-md-3">

                                <label class="form-label">PAN No.</label>

                                <input type="text" class="form-control" name="pan_no" placeholder="PAN No." id="panNo">

                                <small id="panError" class="text-danger d-none fs-8">Invalid PAN Number</small>

                            </div>




                            <div class="col-md-3">

                                <label class="form-label">Remark</label>

                                <input type="text" class="form-control" name="remarks" placeholder="Remark">

                            </div>

                        </div>



                        <div class="mb-2">

                            <label class="form-label">Supplier Type </label><br>

                            <div class="form-check form-check-inline">

                                <input class="form-check-input" type="radio" name="supplier_type" value="Manufacturer" checked>

                                <label class="form-check-label">Manufacturer</label>

                            </div>

                            <div class="form-check form-check-inline">

                                <input class="form-check-input" type="radio" name="supplier_type" value="Stockiest">

                                <label class="form-check-label">Stockiest</label>

                            </div>

                            <div class="form-check form-check-inline">

                                <input class="form-check-input" type="radio" name="supplier_type" value="Dealer">

                                <label class="form-check-label">Trader</label>

                            </div>

                            <div class="form-check form-check-inline">

                                <input class="form-check-input" type="radio" name="supplier_type" value="Other">

                                <label class="form-check-label">Other</label>

                            </div>

                        </div>



                        <div class="mb-2">

                            <label class="form-label">Address Line 1 </label>

                            <input type="text" class="form-control" name="address_line1[]" placeholder="Address Line 1">

                        </div>



                        <div class="row mb-2">

                            <div class="col-md-3">

                                <label class="form-label">Select Country </label>

                                <select class="form-select" name="country[]" required>

                                    <option value="India" selected>India</option>

                                </select>

                            </div>

                            <div class="col-md-3">

                                <label class="form-label">Select State </label>

                                <select class="form-select" name="state[]" required>

                                    <option value="Haryana" selected>Haryana</option>

                                </select>

                            </div>

                            <div class="col-md-3">

                                <label class="form-label">Select City </label>

                                <select class="form-select" name="city[]" required>

                                    <option value="Kurukshetra" selected>Kurukshetra</option>

                                </select>

                            </div>

                            <div class="col-md-3">

                                <label class="form-label">ZIP/Postal Code</label>

                                <input type="text" class="form-control" name="pincode[]" placeholder="ZIP/Postal Code">

                            </div>

                        </div>

                    </div> <!-- /.modal-body -->



                    <div class="modal-footer pt-0 border-0">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                        <button type="submit" class="btn btn-primary">Save</button>

                    </div>

                </div> <!-- /.modal-content -->

            </div>

        </div>

    </form>





    <script>
        function toggleFilters() {

            document.getElementById("filterSection").classList.toggle("d-none");

        }
    </script>

    @include('includes.footer_script')

</body>

<script src="js/caragory-brans.js"></script>

<script>
    $(document).on('select2:open', () => {
        document.querySelector('.select2-search__field').focus();
    });

    $.fn.modal.Constructor.prototype._enforceFocus = function() {
        var modalThis = this;
        $(document).on('focusin.modal', function(e) {
            if (
                modalThis.$element[0] !== e.target &&
                !modalThis.$element.has(e.target).length &&
                !$(e.target).closest('.select2-container').length
            ) {
                modalThis.$element.trigger('focus');
            }
        });
    };
</script>

<script>
    let inputt = document.querySelector("#mobileNumber");
    window.intlTelInput(inputt, {
        initialCountry: "in", // India as default
        separateDialCode: true,
        preferredCountries: ["in", "us", "gb"],
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js",
    });


    (async function() {
        // 1. Load jQuery if not present
        if (typeof jQuery === 'undefined') {
            await new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = 'https://code.jquery.com/jquery-3.6.0.min.js';
                script.onload = resolve;
                script.onerror = reject;
                document.head.appendChild(script);
            });
        }

        // 2. Load Select2 CSS
        const select2Css = document.createElement('link');
        select2Css.rel = 'stylesheet';
        select2Css.href = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css';
        document.head.appendChild(select2Css);

        // 3. Load Select2 JS
        await new Promise((resolve, reject) => {
            const select2Script = document.createElement('script');
            select2Script.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
            select2Script.onload = resolve;
            select2Script.onerror = reject;
            document.head.appendChild(select2Script);
        });

        // 4. Wait for DOM to be ready
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Select cities",
                allowClear: true,
                width: '100%',
                dropdownParent: $('#billingAddressModal')
            });
        });
    })();






    $(document).ready(function() {

        function updateLandingAndMRP() {

            let purchasePrice = parseFloat($('#purchase_price').val()) || 0;

            $('#landing_cost').val(purchasePrice);

            let currentMRP = parseFloat($('#mrp').val()) || 0;



            if (currentMRP < purchasePrice) {

                $('#mrp').val(purchasePrice);

            }

        }



        function updateSellingPrice() {

            let mrp = parseFloat($('#mrp').val()) || 0;

            let discount = parseFloat($('#discount').val()) || 0;

            let sellingPrice = mrp - discount;



            if (sellingPrice < 0) sellingPrice = 0;



            $('#selling_price').val(sellingPrice);

        }



        function enforceSellingPriceLimit() {

            let sellingPrice = parseFloat($('#selling_price').val()) || 0;

            let mrp = parseFloat($('#mrp').val()) || 0;

            let discount = parseFloat($('#discount').val()) || 0;

            let maxAllowed = mrp - discount;



            if (sellingPrice > maxAllowed) {

                $('#selling_price').val(maxAllowed > 0 ? maxAllowed : 0);

            }

        }



        $('#purchase_price').on('input', function() {

            updateLandingAndMRP();

        });



        $('#mrp, #discount').on('input', function() {

            updateSellingPrice();

        });



        $('#selling_price').on('input', function() {

            enforceSellingPriceLimit();

        });



        // On page load

        updateSellingPrice();

    });
</script>

<script>
    $(function() {



        let selectedTaxRate = 0;



        // Parse tax rate from text like "GST 18 (18.0%)"

        function parseTaxRate(text) {

            const match = text.match(/\((\d+(\.\d+)?)%\)/);

            return match ? parseFloat(match[1]) : 0;

        }



        // Initialize tax from dropdown button text

        function initSelectedTax() {

            const dropdownBtn = $('.dropdown button.dropdown-toggle');

            const text = dropdownBtn.text().trim();

            selectedTaxRate = parseTaxRate(text);

        }



        // Filter dropdown tax items on input

        $('.dropdown-menu input[type="text"]').on('input', function() {

            const val = $(this).val().toLowerCase();

            $(this).siblings('ul').find('li').each(function() {

                const txt = $(this).text().toLowerCase();

                $(this).toggle(txt.indexOf(val) >= 0);

            });

        });



        // When tax item clicked, update button text and recalc

        $('.dropdown-menu .dropdown-item').click(function(e) {

            e.preventDefault();

            const text = $(this).text();

            selectedTaxRate = parseTaxRate(text);

            $(this).closest('.dropdown').find('button.dropdown-toggle').text(text);

            calculateCosts();

        });



        // Recalculate when purchase price or discount changes

        $('#purchase_price, #discount').on('input', calculateCosts);

        // Optionally, if you want, you can add checkbox change events here if needed



        // Main calculation function

        function calculateCosts() {

            let purchasePrice = parseFloat($('#purchase_price').val()) || 0;

            let discount = parseFloat($('#discount').val()) || 0;



            let taxAmount = purchasePrice * (selectedTaxRate / 100);

            let mrp = purchasePrice + taxAmount;

            let landingCost = mrp;

            let sellingPrice = Math.max(mrp - discount, 0);



            console.log("Calculating: purchasePrice=", purchasePrice, "MRP=", mrp, "LandingCost=", landingCost);

            $('#mrp').val(mrp.toFixed(2));

            $('#landing_cost').val(landingCost.toFixed(2)).trigger('input');

            $('#selling_price').val(sellingPrice.toFixed(2));

        }





        // Initialize everything on page load

        initSelectedTax();

        calculateCosts();

    });
</script>

<script>
    document.getElementById("select_supplier_dropdown_input").addEventListener('keydown', function(event) {

        if (event.key === 'Enter') {

            const modalElement = document.getElementById('newSupplierModal');

            const modal = new bootstrap.Modal(modalElement);

            modal.show();
            document.getElementById('company_name').value = this.value;
            console.log("this is it");


        }

    });


    let noteTextarea = document.getElementById("noteTextarea")

    noteTextarea.addEventListener('input', function() {

        let noteTextarealength = noteTextarea.value.length

        document.getElementById('noteTextarealength').innerText = noteTextarealength

    })

    let flatdiscountpercent = document.getElementById('flatdiscountpercent')

    flatdiscountpercent.addEventListener('click', function() {

        if (flatdiscountpercent) {

            if (flatdiscountpercent.innerText.trim() === '%') {

                flatdiscountpercent.innerText = '₹';

            } else if (flatdiscountpercent.innerText.trim() === '₹') {

                flatdiscountpercent.innerText = '%';

            }

        } else {

            console.warn(`flatdiscountpercent not found.`);

        }

    })

    let discount_currency = document.getElementById('discount_currency')

    discount_currency.addEventListener('click', function() {

        if (discount_currency) {

            if (discount_currency.innerText.trim() === '%') {

                discount_currency.innerText = '₹';

            } else if (discount_currency.innerText.trim() === '₹') {

                discount_currency.innerText = '%';

            }

        } else {

            console.warn(`discount_currency not found.`);

        }

    })

    const uploadModal = document.getElementById('uploadModal');

    uploadModal.addEventListener('hidden.bs.modal', function() {

        const table = document.getElementById('upload_product_table_body');

        table.classList.remove('d-none'); // Show the table

        attach_submit()

    });

    let total_rows = 1

    function add_upload_table_row() {

        total_rows++;

        // Hide all "+" buttons

        document.querySelectorAll('#upload_product_table_body .add_button')

            .forEach(btn => btn.classList.add('d-none'));

        const tr = document.createElement('tr');

        tr.id = "upload_products_table_row" + total_rows;

        tr.innerHTML = `

        <td>

            <div class="d-flex">

                <button type="button" onclick="add_upload_table_row()" 

                    class="btn border border-primary rounded-circle text-primary p-0 add_button" 

                    style="width: 20px; height: 20px;">

                    <i class="fa-solid fa-plus fs-7 fw-bold"></i>

                </button>

                <button type="button" onclick="remove_upload_table_row(${total_rows})" 

                    class="btn border border-danger rounded-circle text-danger p-0 ms-1 cross_button" 

                    style="width: 20px; height: 20px;">

                    <i class="fa-solid fa-xmark"></i>

                </button>

            </div>

        </td>

        <td>${total_rows}</td>

        <td>
            <input type="text" class="form-control table_item_code_input" id="table_item_code${total_rows}" name="rows[${total_rows}][item_code]" >
            <input type="hidden" class="table_id_input" id="table_id${total_rows}" name="rows[${total_rows}][id]"> 
        </td>
<td>
    <input type="text" class="form-control table_product_name_input"
           id="table_product_name${total_rows}"
           name="rows[${total_rows}][product_name]" placeholder="Search Product">
    <input type="hidden" class="table_id_input" id="table_id${total_rows}" name="rows[${total_rows}][id]">
</td>




        <td>

        <div class="input-group">

            <input type="number" class="form-control qty-input" placeholder="0"  name="rows[${total_rows}][qty]">

            <span class="input-group-text bg-light info-icon" data-bs-toggle="tooltip" data-bs-placement="top" title="1 Qty = 0">

                <i class="fa fa-info-circle text-primary"></i>

            </span>

        </div>

        </td>

        <td>

            <input type="text" class="form-control uom-input"   name="rows[${total_rows}][uom]" placeholder="0" readonly>

        </td>

        <td>

            <input type="number" class="form-control purchase-price-input"  name="rows[${total_rows}][purchase_price]" placeholder="0">

        </td>

        <td>
          <input type="hidden" class="purchase-tax-hidden"
          name="rows[${total_rows}][purchase_tax]" >
            <p class="text-secondary purchase-tax-text" data-tax="18">Rs.0</p>

        </td>

        <td>

            <input type="number" class="form-control landing-cost-input"  name="rows[${total_rows}][landing_cost]" placeholder="0"  readonly>

        </td>

        <td>

            <input type="number" class="form-control selling-margin-input" name="rows[${total_rows}][selling_margin]" placeholder="0"  readonly>

        </td>

        <td>

            <input type="number" class="form-control total-input" name="rows[${total_rows}][total]" placeholder="0">

        </td>

    `;

        document.getElementById('upload_product_table_body').appendChild(tr);
        attachRowEvents(tr);

        // First row buttons toggle

        const firstTr = document.querySelector('#upload_product_table_body tr:first-child');

        if (firstTr) {

            const addBtn = firstTr.querySelector('.add_button');

            const crossBtn = firstTr.querySelector('.cross_button');

            if (addBtn) addBtn.classList.add('d-none');

            if (crossBtn) crossBtn.classList.remove('d-none');

        }

        attach_submit();
attachProductNameSubmit();

    }

    function attach_submit() {

        document.querySelectorAll('.table_item_code_input').forEach(input => {

            input.addEventListener('keydown', function(event) {

                if (event.key === 'Enter') {

                    event.preventDefault();

                    if (this.value.trim() !== '') {

                        onEnterPressed(this.id, this.value); // you get both id and value

                    }

                }

            });

            console.log('attached');



        });

    }
    
    function attachProductNameSubmit() {
    document.querySelectorAll('.table_product_name_input').forEach(input => {
        input.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                if (this.value.trim() !== '') {
                    const rowNumber = this.id.replace(/\D/g, '');
                    checkProductNameInDB(rowNumber, this.value.trim());
                }
            }
        });
    });
}




    function onEnterPressed(id, value) {

        const rowNumber = id.replace(/\D/g, '');

        checkItemCodeInDB(rowNumber, value.trim());

    }
 
    function checkItemCodeInDB(rowNumber, itemCode) {

        fetch('https://swimmingspoool.v4masters.com/public/purchase/check-item-code/' + itemCode)

            .then(response => response.json())

            .then(data => {

                if (data.exists) {

                    fillRowData(rowNumber, data.product);

                } else {

                    openNewProductModal(rowNumber);

                }

            })

            .catch(error => {

                openNewProductModal(rowNumber);

            });

    }
    
    function checkProductNameInDB(rowNumber, productName) {
    fetch('https://swimmingspoool.v4masters.com/public/purchase/check-product-name/' + encodeURIComponent(productName))
        .then(response => response.json())
        .then(data => {
            if (data.exists) {
                fillRowData(rowNumber, data.product);
            } else {
                openNewProductModal(rowNumber); // same modal as for item code
            }
        })
        .catch(error => {
            console.error(error);
            openNewProductModal(rowNumber);
        });
}

 
    //  document.addEventListener("DOMContentLoaded", function () {
    //     attach_submit();
    // });
document.addEventListener("DOMContentLoaded", function () {
    attach_submit();          // for item code
    attachProductNameSubmit(); // for product name
});
    //     function calculateRowTotal(row) {

    //         const qtyInput = row.querySelector('.qty-input');

    //         const finalQty = parseFloat(qtyInput?.value) || 0; // only user input



    //         const price = parseFloat(row.querySelector('.purchase-price-input')?.value) || 0;



    //         // Tax as fixed amount

    //         const taxEl = row.querySelector('.purchase-tax-text');

    //         let taxAmount = 0;

    //         if (taxEl) {

    //             const taxText = (taxEl.textContent || "").replace(/Rs\./i, "").trim();

    //             taxAmount = parseFloat(taxText) || 0;

    //         }



    //         const subtotal = finalQty * price;

    //         const total = subtotal + taxAmount;



    //         // Set row total

    //         const totalInput = row.querySelector('.total-input');

    //         if (totalInput) totalInput.value = total.toFixed(2);



    //         return {
    //             qty: finalQty,
    //             taxAmount,
    //             total
    //         };

    //     }

    //     function calculateFooterTotals() {

    //         let totalQty = 0;

    //         let totalTax = 0;

    //         let grandTotal = 0;

    //         let grossAmount = 0; // for unit cost sum

    //         document.querySelectorAll('#upload_product_table_body tr').forEach(row => {

    //             const qty = parseFloat(row.querySelector('.qty-input')?.value) || 0;

    //             const unitCost = parseFloat(row.querySelector('.purchase-price-input')?.value) || 0;



    //             grossAmount += unitCost; // sum of unit costs



    //             const {
    //                 taxAmount,
    //                 total
    //             } = calculateRowTotal(row);

    //             totalQty += qty;

    //             totalTax += taxAmount;

    //             grandTotal += total;

    //         });



    //         // Update footer row

    //         document.querySelector('.footer-total-qty').textContent = totalQty.toFixed(2);

    //         document.querySelector('.footer-total-tax').textContent = totalTax.toFixed(2);

    //         document.querySelector('.footer-grand-total').textContent = grandTotal.toFixed(2);



    //         // Update right-hand panel

    //         document.querySelector('.gross-amount-el').textContent = grossAmount.toFixed(2);

    //         document.querySelector('.tax-amount-el').textContent = totalTax.toFixed(2);

    //     }

    //     function fillRowData(rowNumber, product) {

    //         const row = document.querySelector(`#upload_products_table_row${rowNumber}`);

    //         if (!row) return;


    // row.querySelector('.table_id_input').value = product.id;
    //         row.querySelector('.product-name-btn').textContent = product.product_name;



    //         // Always set Qty = 1

    //         row.querySelector('.qty-input').value = 1;



    //         // Store actual qty in data attribute

    //         row.querySelector('.qty-input').dataset.actualQty = product.opening_qty;



    //         // Update tooltip

    //         const infoIcon = row.querySelector('.info-icon');

    //         if (infoIcon) {

    //             infoIcon.setAttribute("title", `1 Qty = ${product.opening_qty}`);

    //         }

    //         row.querySelector('.uom-input').value = product.uom;

    //         row.querySelector('.purchase-price-input').value = product.purchase_price;

    //         row.querySelector('.purchase-tax-text').dataset.tax = product.purchase_tax;

    //         row.querySelector('.purchase-tax-text').textContent = `Rs.${product.purchase_tax}`;

    //         row.querySelector('.landing-cost-input').value = product.landing_cost;

    //         row.querySelector('.selling-margin-input').value = product.selling_margin;



    //         // Recalculate totals

    //         calculateFooterTotals();



    //         // Re-init Bootstrap tooltip

    //         var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));

    //         tooltipTriggerList.map(function(tooltipTriggerEl) {

    //             return new bootstrap.Tooltip(tooltipTriggerEl);

    //         });

    //     }
   function calculateRowTotal(row) {
    const qtyInput = row.querySelector('.qty-input');
    const qty = parseFloat(qtyInput?.value) || 0;

    const price = parseFloat(row.querySelector('.purchase-price-input')?.value) || 0;

    const taxPercent = parseFloat(row.querySelector('.purchase-tax-hidden')?.value) || 0;

    const taxAmount = (price * taxPercent) / 100;

    const landingCost = price + taxAmount;

    const total = qty * landingCost;

    const taxEl = row.querySelector('.purchase-tax-text');
    if (taxEl) {
        taxEl.textContent = `${taxPercent}% (₹${taxAmount.toFixed(2)})`;
    }

    const landingCostInput = row.querySelector('.landing-cost-input');
    if (landingCostInput) landingCostInput.value = landingCost.toFixed(2);

    const totalInput = row.querySelector('.total-input');
    if (totalInput) totalInput.value = total.toFixed(2);

    return {
        qty,
        subtotal: qty * price,          // gross amount without tax
        taxAmount: taxAmount * qty,     // total tax on qty
        total                           // grand total for row
    };
}

    function calculateFooterTotals() {
        let totalQty = 0;
        let totalTax = 0;
        let grandTotal = 0;
        let grossAmount = 0;

        document.querySelectorAll('#upload_product_table_body tr').forEach(row => {
            const {
                qty,
                subtotal,
                taxAmount,
                total
            } = calculateRowTotal(row);

            totalQty += qty;
            totalTax += taxAmount;
            grandTotal += total;
            grossAmount += subtotal; // ✅ qty × unit cost sum
        });

        // Update footer row
        document.querySelector('.footer-total-qty').textContent = totalQty.toFixed(2);
        document.querySelector('.footer-total-tax').textContent = totalTax.toFixed(2);
        document.querySelector('.footer-grand-total').textContent = grandTotal.toFixed(2);

        // Update right-hand panel
        document.querySelector('.gross-amount-el').textContent = grossAmount.toFixed(2);
        document.querySelector('.tax-amount-el').textContent = totalTax.toFixed(2);
        document.getElementById('footer_total_qty').value = totalQty.toFixed(2);

        document.getElementById('footer_total_tax').value = totalTax.toFixed(2);
        document.getElementById('footer_gross_amount').value = grossAmount.toFixed(2);
        document.getElementById('footer_grand_total').value = grandTotal.toFixed(2);
    }

    function attachRowEvents(row) {
        const qtyInput = row.querySelector('.qty-input');
        const priceInput = row.querySelector('.purchase-price-input');
        const totalInput = row.querySelector('.total-input');

        // Qty change
        qtyInput?.addEventListener('input', () => {
            calculateRowTotal(row);
            calculateFooterTotals();
        });

        // Price change
        priceInput?.addEventListener('input', () => {
            calculateRowTotal(row);
            calculateFooterTotals();
        });

        // Row total manual edit (optional)
        totalInput?.addEventListener('input', () => {
            calculateFooterTotals();
        });
    }

    // function fillRowData(rowNumber, product) {
    //     const row = document.querySelector(`#upload_products_table_row${rowNumber}`);
    //     if (!row) return;

    //     row.querySelector('.table_id_input').value = product.id;
    //     row.querySelector('.product-name-btn').textContent = product.product_name;

    //     // Always set Qty = 1
    //     row.querySelector('.qty-input').value = 1;

    //     // Store actual qty in data attribute
    //     row.querySelector('.qty-input').dataset.actualQty = product.opening_qty;

    //     // Update tooltip
    //     const infoIcon = row.querySelector('.info-icon');
    //     if (infoIcon) {
    //         infoIcon.setAttribute("title", `1 Qty = ${product.opening_qty}`);
    //     }

    //     row.querySelector('.uom-input').value = product.uom;
    //     row.querySelector('.purchase-price-input').value = product.purchase_price;
    //     row.querySelector('.purchase-tax-text').dataset.tax = product.purchase_tax;
    //     row.querySelector('.purchase-tax-text').value = `Rs.${product.purchase_tax}`;
    //     row.querySelector('.landing-cost-input').value = product.landing_cost;
    //     row.querySelector('.selling-margin-input').value = product.selling_margin;
    //     row.querySelector('.purchase-tax-hidden').value = product.purchase_tax;


       
    //     calculateRowTotal(row);
    //     calculateFooterTotals();
    //     attachRowEvents(row);

    //     // Re-init Bootstrap tooltip
    //     var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    //     tooltipTriggerList.map(function(tooltipTriggerEl) {
    //         return new bootstrap.Tooltip(tooltipTriggerEl);
    //     });
    // }
function fillRowData(rowNumber, product) {
    const row = document.querySelector(`#upload_products_table_row${rowNumber}`);
    if (!row) return;

    // hidden DB id
    row.querySelector('.table_id_input').value = product.id;

        const productNameInput = row.querySelector('.table_product_name_input');
    if (productNameInput) {
        productNameInput.value = product.product_name;
    }

        const itemCodeInput = row.querySelector('.table_item_code_input');
    if (itemCodeInput) {
        itemCodeInput.value = product.item_code ?? '';
    }

        const qtyInput = row.querySelector('.qty-input');
    if (qtyInput) {
        qtyInput.value = 1;
        qtyInput.dataset.actualQty = product.opening_qty;
    }

        const infoIcon = row.querySelector('.info-icon');
    if (infoIcon) {
        infoIcon.setAttribute("title", `1 Qty = ${product.opening_qty}`);
    }

    row.querySelector('.uom-input').value = product.uom ?? '';
    row.querySelector('.purchase-price-input').value = product.purchase_price ?? 0;

    row.querySelector('.purchase-tax-hidden').value = product.purchase_tax ?? 0;
    const taxText = row.querySelector('.purchase-tax-text');
    if (taxText) {
        taxText.dataset.tax = product.purchase_tax ?? 0;
        taxText.textContent = `Rs.${product.purchase_tax ?? 0}`;
    }

    row.querySelector('.landing-cost-input').value = product.landing_cost ?? 0;
    row.querySelector('.selling-margin-input').value = product.selling_margin ?? 0;

        calculateRowTotal(row);
    calculateFooterTotals();

    
    attachRowEvents(row);

        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}


    function openNewProductModal(rowId) {

        console.log('opened');

        var modal = new bootstrap.Modal(document.getElementById('newProductModal'));

        let Item_code_value = document.getElementById('table_item_code' + String(rowId)).value

        if (Item_code_value == '' || Item_code_value == null) {

            console.log("retrned");

            return

        } else {

            console.log(Item_code_value)

            document.getElementById('Item_code').value = Item_code_value
        }
        modal.show();
    }

    function remove_upload_table_row(rowId) {

        const row = document.getElementById('upload_products_table_row' + rowId);

        if (row) {

            row.remove(); // remove the row

            // Re-index all rows

            const rows = document.querySelectorAll('#upload_product_table_body tr');

            rows.forEach((tr, index) => {

                // Update the ID

                tr.id = 'upload_products_table_row' + (index + 1);
            // Update the row number in the 2nd <td>

                const rowNumberCell = tr.querySelectorAll('td')[1];

                if (rowNumberCell) {

                    rowNumberCell.textContent = index + 1;

                }

                // Update the remove button's onclick

                const removeButton = tr.querySelector('.cross_button');

                if (removeButton) {

                    removeButton.setAttribute('onclick', `remove_upload_table_row(${index + 1})`);

                }

            });

            // Update total_rows

            total_rows = rows.length;

            const allTrs = document.querySelectorAll('#upload_product_table_body tr');

            // Only run if there is more than 1 row

            if (allTrs.length > 1) {

                allTrs.forEach((tr, index) => {

                    const crossBtn = tr.querySelector('.cross_button');

                    const addBtn = tr.querySelector('.add_button');

                    if (index === allTrs.length - 1) {

                        // Last row: Show both buttons

                        if (crossBtn) crossBtn.classList.remove('d-none');

                        if (addBtn) addBtn.classList.remove('d-none');

                    } else {

                        // Other rows: Show cross button, hide add button

                        if (addBtn) addBtn.classList.add('d-none');

                        if (crossBtn) crossBtn.classList.remove('d-none');

                    }

                });

            } else {

                const firstTr = document.querySelector('#upload_product_table_body tr:first-child');

                if (firstTr) {

                    const addBtn = firstTr.querySelector('.add_button');

                    const crossBtn = firstTr.querySelector('.cross_button');

                    if (addBtn) addBtn.classList.remove('d-none'); // Show add button

                    if (crossBtn) crossBtn.classList.add('d-none'); // Hide remove button

                }

            }

        }

    }

    //onclick checkbox other tab should appear

    document.getElementById("variant").addEventListener("change", function() {

        const tabItem = document.getElementById("variant-tab-item");

        let not_varients = document.querySelectorAll('.not_varient');

        if (this.checked) {

            tabItem.classList.remove("d-none");

            not_varients.forEach(element => {

                element.classList.add('d-none');

            });

        } else {

            tabItem.classList.add("d-none");

            document.querySelector('#general-tab').click();

            not_varients.forEach(element => {

                element.classList.remove('d-none');

            });

        }

    });

    function toggleFilters() {

        document.getElementById("filterSection").classList.toggle("d-none");

    }

    document.addEventListener("DOMContentLoaded", function() {

        document.querySelectorAll('.tag-input').forEach(input => {

            new Tagify(input);

        });

    });

    // Function to add a new variant row with tag input

    function add_new_variant() {

        const table = document.getElementById('variantOptions');

        const rowCount = table.querySelectorAll('tr').length;

        if (rowCount <= 2) {

            const tr = document.createElement('tr');

            if (rowCount % 2 !== 0) tr.classList.add('bg-light');

            if (rowCount >= 2) {

                document.getElementById('varient-pane-mid').style.display = "none";

            } else {

                document.getElementById('varient-pane-mid').style.display = "block";

            }

            if (rowCount == 1) {

                document.querySelector('#variantOptions tr:first-child td:nth-child(3) i ').style.display = 'block';

            }

            tr.innerHTML = `

        <td>

          <label class="form-label mb-1">Option Name <span class="text-danger">*</span></label>

          <input type="text" class="form-control" placeholder="Eg. Size, Color">

        </td>

        <td>

          <label class="form-label mb-1">Option Values <span class="text-danger">*</span></label>

          <input type="text" class="form-control tag-input-field" placeholder="Enter Option Value">

        </td>

        <td class="text-end align-top">

          <button type="button" class="btn btn-link text-danger p-0 mt-4" onclick="remove_new_variant(this)">

            <i class="bi bi-x-circle fs-5"></i>

          </button>

        </td>

      `;

            table.appendChild(tr);

            refresh_tags();

            // new Tagify(tr.querySelector('.tag-input'));

        }

    }

    function remove_new_variant(obj) {

        obj.closest('tr').remove();

        const table = document.getElementById('variantOptions');

        const rowCount = table.querySelectorAll('tr').length;

        if (rowCount >= 3) {

            document.getElementById('varient-pane-mid').style.display = "none";

            document.querySelector('#variantOptions tr:first-child td:nth-child(3) i ').style.display = 'block';

        } else if (rowCount <= 1) {

            document.querySelector('#variantOptions tr:first-child td:nth-child(3) i ').style.display = 'none';

        } else {

            document.getElementById('varient-pane-mid').style.display = "block";

            document.querySelector('#variantOptions tr:first-child td:nth-child(3) i ').style.display = 'block';

        }

        update_table();

    }


    document.querySelectorAll('.table_item_code_input').forEach(input => {

        input.addEventListener('keydown', function(event) {

            if (event.key === 'Enter') {

                event.preventDefault();

                if (this.value.trim() !== '') {

                    // onEnterPressed(this.id, this.value); // you get both id and value

                }

            }

        });

        console.log('attached');

    });

    // Convert each input into a tag-input system

    function refresh_tags() {

        document.querySelectorAll('.tag-input-field').forEach(originalInput => {

            // Hide original input and replace with wrapper

            originalInput.classList.remove('tag-input-field')

            originalInput.style.display = 'none';

            const wrapper = document.createElement('div');

            wrapper.className = 'tag-input-wrapper';

            wrapper.dataset.tags = '[]';

            const input = document.createElement('input');

            input.type = 'text';

            input.placeholder = originalInput.placeholder;

            wrapper.appendChild(input);

            originalInput.parentNode.insertBefore(wrapper, originalInput);

            wrapper.appendChild(originalInput); // keep hidden input for reference if needed

            function createTag(label) {

                const tag = document.createElement('span');

                tag.className = 'tag';

                tag.textContent = label;

                const remove = document.createElement('span');

                remove.className = 'remove';

                remove.textContent = '×';

                remove.onclick = () => {

                    const tags = JSON.parse(wrapper.dataset.tags);

                    wrapper.dataset.tags = JSON.stringify(tags.filter(t => t !== label));

                    tag.remove();

                    update_table();

                };

                tag.appendChild(remove);

                wrapper.insertBefore(tag, input);

                update_table();

            }

            input.addEventListener('keydown', e => {

                const tags = JSON.parse(wrapper.dataset.tags);

                if (e.key === 'Enter' || e.key === ',') {

                    e.preventDefault();

                    const value = input.value.trim();

                    if (!value) return;

                    if (!tags.includes(value)) {

                        tags.push(value);

                        wrapper.dataset.tags = JSON.stringify(tags);

                        createTag(value);

                    }

                    input.value = '';

                    update_table();

                }


                if (e.key === 'Backspace' && input.value === '') {

                    const tags = JSON.parse(wrapper.dataset.tags);

                    if (tags.length) {

                        const last = tags.pop();

                        wrapper.dataset.tags = JSON.stringify(tags);

                        const tagElems = wrapper.querySelectorAll('.tag');

                        if (tagElems.length) tagElems[tagElems.length - 1].remove();

                        update_table();

                    }

                }

            });

        });

    }

    // Call this to get and log all option values

    function logOptionValues() {

        const wrappers = document.querySelectorAll('.tag-input-wrapper');

        const allValues = Array.from(wrappers).map(wrapper => JSON.parse(wrapper.dataset.tags));

        console.log('Option Values:', allValues);

    }

    function getOptionData() {

        const containers = document.querySelectorAll('.tag-input-wrapper');

        const optionValues = [];

        containers.forEach(container => {

            const tags = JSON.parse(container.dataset.tags);

            if (tags.length) {

                optionValues.push(tags);

            }

        });

        return optionValues;

    }


    function cartesianProduct(arr) {

        return arr.reduce((a, b) =>

            a.flatMap(d => b.map(e => [].concat(d, e)))

        );

    }


    function update_table() {

        const tbody = document.querySelector('#variantTableBody');

        document.getElementById('varient-pane-lower').style.display = 'block'

        tbody.innerHTML = '';

        const data = getOptionData();

        if (data.length === 0) return;

        const combos = data.length === 1 ? data[0].map(x => [x]) : cartesianProduct(data);

        let barcode = 'ABC0134';

        combos.forEach((combo) => {

            const row = document.createElement('tr');

            const variantName = combo.join(' / ');

            row.innerHTML = `

        <td class="text-start align-middle" style="width: 10%" >${variantName}</td>

        <td style="width: 15%" ><input type="text" class="form-control" value="${barcode}"></td>

        <td style="width: 10%" ><input type="number" class="form-control" value="0"></td>

        <td style="width: 10%" ><input type="number" class="form-control" value="0" disabled></td>

        <td style="width: 10%" ><input type="number" class="form-control" value="0"></td>

        <td style="width: 15%" >

          <div class="input-group">

            <button type="button" class="btn btn-outline-secondary toggle-symbol">₹</button>

            <input type="number" class="form-control" value="0.00">

          </div>

        </td>

        <td style="width: 15%" ><input type="number" class="form-control" value="0.00"></td>

        <td style="width: 15%" >

          <div class="input-group">

            <button type="button" class="btn btn-outline-secondary toggle-symbol">₹</button>

            <input type="number" class="form-control" value="0">

          </div>

        </td>

      `;

            tbody.appendChild(row);

        });

     document.querySelectorAll('.toggle-symbol').forEach(button => {

            button.addEventListener('click', function() {

                this.textContent = this.textContent === '₹' ? '%' : '₹';

                console.log("hi");

            });

        });

    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // --- PART 1: Select Supplier Input Logic ---

        const supplierSearchInput = document.getElementById('supplierSearch');

        const supplierFeedback = document.getElementById('supplierFeedback');

        const addSupplierLink = document.getElementById('addSupplierLink');

        function updateSupplierUI() {

            const inputValue = supplierSearchInput.value.trim();

            if (inputValue.length === 0) {

                supplierFeedback.textContent = 'Please enter 1 or more characters';

                supplierFeedback.style.display = 'block';

                addSupplierLink.style.display = 'none';

            } else {

                supplierFeedback.style.display = 'none';

                addSupplierLink.style.display = 'block';

            }

        }

        supplierSearchInput.addEventListener('focus', updateSupplierUI);

        supplierSearchInput.addEventListener('input', updateSupplierUI);

        supplierSearchInput.addEventListener('blur', function() {
            /* Optional: Keep feedback if empty on blur */
        });

        supplierSearchInput.addEventListener('keypress', function(event) {

            if (event.key === 'Enter') {

                event.preventDefault();

                const inputValue = supplierSearchInput.value.trim();

                if (inputValue.length > 0) {

                    triggerNewSupplierModal(inputValue);

                }

            }

        });

        addSupplierLink.addEventListener('click', function(event) {

            event.preventDefault();

            const inputValue = supplierSearchInput.value.trim();

            triggerNewSupplierModal(inputValue);

        });



        // --- PART 2: New Supplier Modal Logic & Element References ---

        const gstTypeSelect = document.getElementById('gstType');

        const gstinInput = document.getElementById('gstin');

        const gstinError = document.getElementById('gstinError');

        const firstNameInput = document.getElementById('firstName');

        const firstNameError = document.getElementById('firstNameError');

        const lastNameInput = document.getElementById('lastName');

        const lastNameError = document.getElementById('lastNameError');

        const mobileCountryCodeSelect = document.getElementById('mobileCountryCode');

        const mobileNoInput = document.getElementById('mobileNo');

        const mobileNoError = document.getElementById('mobileNoError');

        const whatsAppCountryCodeSelect = document.getElementById('whatsAppCountryCode');

        const whatsAppNoInput = document.getElementById('whatsAppNo');

        const whatsAppNoError = document.getElementById('whatsAppNoError');

        const selectCountry = document.getElementById('selectCountry');

        const selectState = document.getElementById('selectState');

        const selectCity = document.getElementById('selectCity');

        function triggerNewSupplierModal(initialCompanyName = '') {

            const newSupplierModal = new bootstrap.Modal(document.getElementById('newSupplierModal'));

            const companyNameInput = document.getElementById('newSupplierCompanyName');

            if (companyNameInput) {

                companyNameInput.value = initialCompanyName;

            }

            newSupplierModal.show();

            updateGSTINField();

            validateFirstName();

            validateLastName();

            validateMobileNo();

            validateWhatsAppNo();

            populateCountries(); // Populate main Country/State/City dropdowns

            initializePhoneCountryCodeSelects(); // Initialize Select2 for phone country codes

        }

        // --- PART 3: GST Type and GSTIN Conditional Logic ---

        function updateGSTINField() {

            const selectedGSTType = gstTypeSelect.value;

            gstinError.style.display = 'none';

            gstinInput.removeAttribute('placeholder');

            const typesToEnableGSTIN = [

                'Registered Regular', 'Registered Composition', 'Input Service Distributor', 'E-Commerce Operator', 'Other'

            ];

            const typesToShowGSTINError = [

                'Registered Composition', 'Input Service Distributor', 'E-Commerce Operator'

            ];

            if (typesToEnableGSTIN.includes(selectedGSTType)) {

                gstinInput.disabled = false;

                gstinInput.classList.remove('bg-light');

                gstinInput.setAttribute('placeholder', 'GSTIN');

                if (typesToShowGSTINError.includes(selectedGSTType) && gstinInput.value.trim() === '') {

                    gstinError.style.display = 'block';

                }

            } else {

                gstinInput.disabled = true;

                gstinInput.classList.add('bg-light');

                gstinInput.setAttribute('placeholder', 'GSTIN');

                gstinInput.value = '';

            }

        }

        gstTypeSelect.addEventListener('change', updateGSTINField);

        gstinInput.addEventListener('input', function() {

            const selectedGSTType = gstTypeSelect.value;

            const typesToShowGSTINError = ['Registered Composition', 'Input Service Distributor', 'E-Commerce Operator'];

            if (typesToShowGSTINError.includes(selectedGSTType) && gstinInput.value.trim() !== '') {

                gstinError.style.display = 'none';

            } else if (typesToShowGSTINError.includes(selectedGSTType) && gstinInput.value.trim() === '') {

                gstinError.style.display = 'block';

            }

        });

        gstinInput.addEventListener('blur', function() {

            const selectedGSTType = gstTypeSelect.value;

            const typesToShowGSTINError = ['Registered Composition', 'Input Service Distributor', 'E-Commerce Operator'];

            if (typesToShowGSTINError.includes(selectedGSTType) && gstinInput.value.trim() === '') {

                gstinError.style.display = 'block';

            }

        });

        // --- PART 4: Field Validations (First Name, Last Name, Mobile No., WhatsApp No.) ---

        function validateFirstName() {

            const regex = /^[a-zA-Z0-9_@$&]*$/;

            const value = firstNameInput.value.trim();

            if (value === '' || regex.test(value)) {

                firstNameError.style.display = 'none';

            } else {

                firstNameError.style.display = 'block';

            }

        }

        firstNameInput.addEventListener('input', validateFirstName);

        firstNameInput.addEventListener('blur', validateFirstName);

        function validateLastName() {

            const regex = /^[a-zA-Z0-9_@$]*$/;

            const value = lastNameInput.value.trim();

            if (value === '' || regex.test(value)) {

                lastNameError.style.display = 'none';

            } else {

                lastNameError.style.display = 'block';

            }

        }

        lastNameInput.addEventListener('input', validateLastName);

        lastNameInput.addEventListener('blur', validateLastName);

        function validateMobileNo() {

            const regex = /^\d{10}$/;

            const value = mobileNoInput.value.trim();

            if (value === '' || regex.test(value)) {

                mobileNoError.style.display = 'none';

            } else {

                mobileNoError.style.display = 'block';

            }

        }

        mobileNoInput.addEventListener('input', validateMobileNo);

        mobileNoInput.addEventListener('blur', validateMobileNo);

        function validateWhatsAppNo() {

            const regex = /^\d{10}$/;

            const value = whatsAppNoInput.value.trim();

            if (value === '' || regex.test(value)) {

                whatsAppNoError.style.display = 'none';

            } else {

                whatsAppNoError.style.display = 'block';

            }

        }

        whatsAppNoInput.addEventListener('input', validateWhatsAppNo);

        whatsAppNoInput.addEventListener('blur', validateWhatsAppNo);
    // --- PART 5: Main Country, State, City Dropdown Population and Dependency ---

        const mainLocationData = {

            "India": {

                "Haryana": ["Ambala", "Faridabad", "Gurugram", "Hisar", "Karnal", "Kurukshetra", "Panipat", "Sonipat"],

                "Punjab": ["Amritsar", "Jalandhar", "Ludhiana", "Patiala", "Mohali"],

                "Rajasthan": ["Jaipur", "Jodhpur", "Udaipur", "Kota"]

            },

            "USA": {

                "California": ["Los Angeles", "San Francisco", "San Diego"],

                "New York": ["New York City", "Buffalo", "Rochester"],

                "Texas": ["Houston", "Dallas", "Austin"]

            },

            "Canada": {

                "Ontario": ["Toronto", "Ottawa", "Mississauga"],

                "British Columbia": ["Vancouver", "Victoria"],

                "Quebec": ["Montreal", "Quebec City"]

            },

            "Germany": {

                "Bavaria": ["Munich", "Nuremberg"],

                "Berlin": ["Berlin City"],

                "Hamburg": ["Hamburg City"]

            }

        };



        function populateMainDropdown(dropdownElement, items, defaultOptionText) {

            dropdownElement.innerHTML = '';

            let defaultOption = document.createElement('option');

            defaultOption.value = '';

            defaultOption.textContent = defaultOptionText;

            defaultOption.selected = true;

            defaultOption.disabled = true;

            dropdownElement.appendChild(defaultOption);

            items.forEach(item => {

                let option = document.createElement('option');

                option.value = item;

                option.textContent = item;

                dropdownElement.appendChild(option);

            });

        }

        function populateCountries() {

            const countries = Object.keys(mainLocationData);

            populateMainDropdown(selectCountry, countries, "Select Country");

            selectCountry.value = "India";

            populateStates();

        }


        function populateStates() {

            const selectedCountry = selectCountry.value;

            const states = selectedCountry ? Object.keys(mainLocationData[selectedCountry]) : [];

            populateMainDropdown(selectState, states, "Select State");

            if (selectedCountry === "India") {

                selectState.value = "Punjab";

            } else {

                selectState.value = "";

            }

            populateCities();

        }



        function populateCities() {

            const selectedCountry = selectCountry.value;

            const selectedState = selectState.value;

            const cities = (selectedCountry && selectedState) ? mainLocationData[selectedCountry][selectedState] : [];

            populateMainDropdown(selectCity, cities, "Select City");

            if (selectedCountry === "India" && selectedState === "Punjab") {

                selectCity.value = "Ludhiana";

            } else {

                selectCity.value = "";

            }

        }

        selectCountry.addEventListener('change', populateStates);

        selectState.addEventListener('change', populateCities);

        // --- PART 6: Mobile/WhatsApp Country Code Dropdown with Select2 ---

        const phoneCountryCodesData = [

            {
                name: "Afghanistan",
                code: "+93",
                iso: "af"
            },

            {
                name: "Albania",
                code: "+355",
                iso: "al"
            },

            {
                name: "Algeria",
                code: "+213",
                iso: "dz"
            },

            {
                name: "Andorra",
                code: "+376",
                iso: "ad"
            },

            {
                name: "Angola",
                code: "+244",
                iso: "ao"
            },

            {
                name: "Argentina",
                code: "+54",
                iso: "ar"
            },

            {
                name: "Armenia",
                code: "+374",
                iso: "am"
            },

            {
                name: "Australia",
                code: "+61",
                iso: "au"
            },

            {
                name: "Austria",
                code: "+43",
                iso: "at"
            },

            {
                name: "Azerbaijan",
                code: "+994",
                iso: "az"
            },

            {
                name: "Bahamas",
                code: "+1-242",
                iso: "bs"
            },

            {
                name: "Bahrain",
                code: "+973",
                iso: "bh"
            },

            {
                name: "Bangladesh",
                code: "+880",
                iso: "bd"
            },

            {
                name: "Belarus",
                code: "+375",
                iso: "by"
            },

            {
                name: "Belgium",
                code: "+32",
                iso: "be"
            },

            {
                name: "Belize",
                code: "+501",
                iso: "bz"
            },

            {
                name: "Benin",
                code: "+229",
                iso: "bj"
            },

            {
                name: "Bhutan",
                code: "+975",
                iso: "bt"
            },

            {
                name: "Bolivia",
                code: "+591",
                iso: "bo"
            },

            {
                name: "Bosnia and Herzegovina",
                code: "+387",
                iso: "ba"
            },

            {
                name: "Botswana",
                code: "+267",
                iso: "bw"
            },

            {
                name: "Brazil",
                code: "+55",
                iso: "br"
            },

            {
                name: "Brunei",
                code: "+673",
                iso: "bn"
            },

            {
                name: "Bulgaria",
                code: "+359",
                iso: "bg"
            },

            {
                name: "Burkina Faso",
                code: "+226",
                iso: "bf"
            },

            {
                name: "Burundi",
                code: "+257",
                iso: "bi"
            },

            {
                name: "Cabo Verde",
                code: "+238",
                iso: "cv"
            },

            {
                name: "Cambodia",
                code: "+855",
                iso: "kh"
            },

            {
                name: "Cameroon",
                code: "+237",
                iso: "cm"
            },

            {
                name: "Canada",
                code: "+1",
                iso: "ca"
            },

            {
                name: "Central African Republic",
                code: "+236",
                iso: "cf"
            },

            {
                name: "Chad",
                code: "+235",
                iso: "td"
            },

            {
                name: "Chile",
                code: "+56",
                iso: "cl"
            },

            {
                name: "China",
                code: "+86",
                iso: "cn"
            },

            {
                name: "Colombia",
                code: "+57",
                iso: "co"
            },

            {
                name: "Comoros",
                code: "+269",
                iso: "km"
            },

            {
                name: "Congo (DRC)",
                code: "+243",
                iso: "cd"
            },

            {
                name: "Congo (Republic)",
                code: "+242",
                iso: "cg"
            },

            {
                name: "Costa Rica",
                code: "+506",
                iso: "cr"
            },

            {
                name: "Croatia",
                code: "+385",
                iso: "hr"
            },

            {
                name: "Cuba",
                code: "+53",
                iso: "cu"
            },

            {
                name: "Cyprus",
                code: "+357",
                iso: "cy"
            },

            {
                name: "Czech Republic",
                code: "+420",
                iso: "cz"
            },

            {
                name: "Denmark",
                code: "+45",
                iso: "dk"
            },

            {
                name: "Djibouti",
                code: "+253",
                iso: "dj"
            },

            {
                name: "Dominica",
                code: "+1-767",
                iso: "dm"
            },

            {
                name: "Dominican Republic",
                code: "+1-809",
                iso: "do"
            },

            {
                name: "Ecuador",
                code: "+593",
                iso: "ec"
            },

            {
                name: "Egypt",
                code: "+20",
                iso: "eg"
            },

            {
                name: "El Salvador",
                code: "+503",
                iso: "sv"
            },

            {
                name: "Equatorial Guinea",
                code: "+240",
                iso: "gq"
            },

            {
                name: "Eritrea",
                code: "+291",
                iso: "er"
            },

            {
                name: "Estonia",
                code: "+372",
                iso: "ee"
            },

            {
                name: "Eswatini",
                code: "+268",
                iso: "sz"
            },

            {
                name: "Ethiopia",
                code: "+251",
                iso: "et"
            },

            {
                name: "Fiji",
                code: "+679",
                iso: "fj"
            },

            {
                name: "Finland",
                code: "+358",
                iso: "fi"
            },

            {
                name: "France",
                code: "+33",
                iso: "fr"
            },

            {
                name: "Gabon",
                code: "+241",
                iso: "ga"
            },

            {
                name: "Gambia",
                code: "+220",
                iso: "gm"
            },

            {
                name: "Georgia",
                code: "+995",
                iso: "ge"
            },

            {
                name: "Germany",
                code: "+49",
                iso: "de"
            },

            {
                name: "Ghana",
                code: "+233",
                iso: "gh"
            },

            {
                name: "Greece",
                code: "+30",
                iso: "gr"
            },

            {
                name: "Grenada",
                code: "+1-473",
                iso: "gd"
            },

            {
                name: "Guatemala",
                code: "+502",
                iso: "gt"
            },

            {
                name: "Guinea",
                code: "+224",
                iso: "gn"
            },

            {
                name: "Guinea-Bissau",
                code: "+245",
                iso: "gw"
            },

            {
                name: "Guyana",
                code: "+592",
                iso: "gy"
            },

            {
                name: "Haiti",
                code: "+509",
                iso: "ht"
            },

            {
                name: "Honduras",
                code: "+504",
                iso: "hn"
            },

            {
                name: "Hungary",
                code: "+36",
                iso: "hu"
            },

            {
                name: "Iceland",
                code: "+354",
                iso: "is"
            },

            {
                name: "India",
                code: "+91",
                iso: "in"
            },

            {
                name: "Indonesia",
                code: "+62",
                iso: "id"
            },

            {
                name: "Iran",
                code: "+98",
                iso: "ir"
            },

            {
                name: "Iraq",
                code: "+964",
                iso: "iq"
            },

            {
                name: "Ireland",
                code: "+353",
                iso: "ie"
            },

            {
                name: "Israel",
                code: "+972",
                iso: "il"
            },

            {
                name: "Italy",
                code: "+39",
                iso: "it"
            },

            {
                name: "Jamaica",
                code: "+1-876",
                iso: "jm"
            },

            {
                name: "Japan",
                code: "+81",
                iso: "jp"
            },

            {
                name: "Jordan",
                code: "+962",
                iso: "jo"
            },

            {
                name: "Kazakhstan",
                code: "+7",
                iso: "kz"
            },

            {
                name: "Kenya",
                code: "+254",
                iso: "ke"
            },

            {
                name: "Kiribati",
                code: "+686",
                iso: "ki"
            },

            {
                name: "Kuwait",
                code: "+965",
                iso: "kw"
            },

            {
                name: "Kyrgyzstan",
                code: "+996",
                iso: "kg"
            },

            {
                name: "Laos",
                code: "+856",
                iso: "la"
            },

            {
                name: "Latvia",
                code: "+371",
                iso: "lv"
            },

            {
                name: "Lebanon",
                code: "+961",
                iso: "lb"
            },

            {
                name: "Lesotho",
                code: "+266",
                iso: "ls"
            },

            {
                name: "Liberia",
                code: "+231",
                iso: "lr"
            },

            {
                name: "Libya",
                code: "+218",
                iso: "ly"
            },

            {
                name: "Liechtenstein",
                code: "+423",
                iso: "li"
            },

            {
                name: "Lithuania",
                code: "+370",
                iso: "lt"
            },

            {
                name: "Luxembourg",
                code: "+352",
                iso: "lu"
            },

            {
                name: "Madagascar",
                code: "+261",
                iso: "mg"
            },

            {
                name: "Malawi",
                code: "+265",
                iso: "mw"
            },

            {
                name: "Malaysia",
                code: "+60",
                iso: "my"
            },

            {
                name: "Maldives",
                code: "+960",
                iso: "mv"
            },

            {
                name: "Mali",
                code: "+223",
                iso: "ml"
            },

            {
                name: "Malta",
                code: "+356",
                iso: "mt"
            },

            {
                name: "Marshall Islands",
                code: "+692",
                iso: "mh"
            },

            {
                name: "Mauritania",
                code: "+222",
                iso: "mr"
            },

            {
                name: "Mauritius",
                code: "+230",
                iso: "mu"
            },

            {
                name: "Mexico",
                code: "+52",
                iso: "mx"
            },

            {
                name: "Micronesia",
                code: "+691",
                iso: "fm"
            },

            {
                name: "Moldova",
                code: "+373",
                iso: "md"
            },

            {
                name: "Monaco",
                code: "+377",
                iso: "mc"
            },

            {
                name: "Mongolia",
                code: "+976",
                iso: "mn"
            },

            {
                name: "Montenegro",
                code: "+382",
                iso: "me"
            },

            {
                name: "Morocco",
                code: "+212",
                iso: "ma"
            },

            {
                name: "Mozambique",
                code: "+258",
                iso: "mz"
            },

            {
                name: "Myanmar",
                code: "+95",
                iso: "mm"
            },

            {
                name: "Namibia",
                code: "+264",
                iso: "na"
            },

            {
                name: "Nauru",
                code: "+674",
                iso: "nr"
            },

            {
                name: "Nepal",
                code: "+977",
                iso: "np"
            },

            {
                name: "Netherlands",
                code: "+31",
                iso: "nl"
            },

            {
                name: "New Zealand",
                code: "+64",
                iso: "nz"
            },

            {
                name: "Nicaragua",
                code: "+505",
                iso: "ni"
            },

            {
                name: "Niger",
                code: "+227",
                iso: "ne"
            },

            {
                name: "Nigeria",
                code: "+234",
                iso: "ng"
            },

            {
                name: "North Macedonia",
                code: "+389",
                iso: "mk"
            },

            {
                name: "Norway",
                code: "+47",
                iso: "no"
            },

            {
                name: "Oman",
                code: "+968",
                iso: "om"
            },

            {
                name: "Pakistan",
                code: "+92",
                iso: "pk"
            },

            {
                name: "Palau",
                code: "+680",
                iso: "pw"
            },

            {
                name: "Palestine",
                code: "+970",
                iso: "ps"
            },

            {
                name: "Panama",
                code: "+507",
                iso: "pa"
            },

            {
                name: "Papua New Guinea",
                code: "+675",
                iso: "pg"
            },

            {
                name: "Paraguay",
                code: "+595",
                iso: "py"
            },

            {
                name: "Peru",
                code: "+51",
                iso: "pe"
            },

            {
                name: "Philippines",
                code: "+63",
                iso: "ph"
            },

            {
                name: "Poland",
                code: "+48",
                iso: "pl"
            },

            {
                name: "Portugal",
                code: "+351",
                iso: "pt"
            },

            {
                name: "Qatar",
                code: "+974",
                iso: "qa"
            },

            {
                name: "Romania",
                code: "+40",
                iso: "ro"
            },

            {
                name: "Russia",
                code: "+7",
                iso: "ru"
            },

            {
                name: "Rwanda",
                code: "+250",
                iso: "rw"
            },

            {
                name: "Saint Kitts and Nevis",
                code: "+1-869",
                iso: "kn"
            },

            {
                name: "Saint Lucia",
                code: "+1-758",
                iso: "lc"
            },

            {
                name: "Saint Vincent and the Grenadines",
                code: "+1-784",
                iso: "vc"
            },

            {
                name: "Samoa",
                code: "+685",
                iso: "ws"
            },

            {
                name: "San Marino",
                code: "+378",
                iso: "sm"
            },

            {
                name: "Sao Tome and Principe",
                code: "+239",
                iso: "st"
            },

            {
                name: "Saudi Arabia",
                code: "+966",
                iso: "sa"
            },

            {
                name: "Senegal",
                code: "+221",
                iso: "sn"
            },

            {
                name: "Serbia",
                code: "+381",
                iso: "rs"
            },

            {
                name: "Seychelles",
                code: "+248",
                iso: "sc"
            },

            {
                name: "Sierra Leone",
                code: "+232",
                iso: "sl"
            },

            {
                name: "Singapore",
                code: "+65",
                iso: "sg"
            },

            {
                name: "Slovakia",
                code: "+421",
                iso: "sk"
            },

            {
                name: "Slovenia",
                code: "+386",
                iso: "si"
            },

            {
                name: "Solomon Islands",
                code: "+677",
                iso: "sb"
            },

            {
                name: "Somalia",
                code: "+252",
                iso: "so"
            },

            {
                name: "South Africa",
                code: "+27",
                iso: "za"
            },

            {
                name: "South Korea",
                code: "+82",
                iso: "kr"
            },

            {
                name: "Spain",
                code: "+34",
                iso: "es"
            },

            {
                name: "Sri Lanka",
                code: "+94",
                iso: "lk"
            },

            {
                name: "Sudan",
                code: "+249",
                iso: "sd"
            },

            {
                name: "Suriname",
                code: "+597",
                iso: "sr"
            },

            {
                name: "Sweden",
                code: "+46",
                iso: "se"
            },

            {
                name: "Switzerland",
                code: "+41",
                iso: "ch"
            },

            {
                name: "Syria",
                code: "+963",
                iso: "sy"
            },

            {
                name: "Taiwan",
                code: "+886",
                iso: "tw"
            },

            {
                name: "Tajikistan",
                code: "+992",
                iso: "tj"
            },

            {
                name: "Tanzania",
                code: "+255",
                iso: "tz"
            },

            {
                name: "Thailand",
                code: "+66",
                iso: "th"
            },

            {
                name: "Timor-Leste",
                code: "+670",
                iso: "tl"
            },

            {
                name: "Togo",
                code: "+228",
                iso: "tg"
            },

            {
                name: "Tonga",
                code: "+676",
                iso: "to"
            },

            {
                name: "Trinidad and Tobago",
                code: "+1-868",
                iso: "tt"
            },

            {
                name: "Tunisia",
                code: "+216",
                iso: "tn"
            },

            {
                name: "Turkey",
                code: "+90",
                iso: "tr"
            },

            {
                name: "Turkmenistan",
                code: "+993",
                iso: "tm"
            },

            {
                name: "Tuvalu",
                code: "+688",
                iso: "tv"
            },

            {
                name: "Uganda",
                code: "+256",
                iso: "ug"
            },

            {
                name: "Ukraine",
                code: "+380",
                iso: "ua"
            },

            {
                name: "United Arab Emirates",
                code: "+971",
                iso: "ae"
            },

            {
                name: "United Kingdom",
                code: "+44",
                iso: "gb"
            },

            {
                name: "United States",
                code: "+1",
                iso: "us"
            },

            {
                name: "Uruguay",
                code: "+598",
                iso: "uy"
            },

            {
                name: "Uzbekistan",
                code: "+998",
                iso: "uz"
            },

            {
                name: "Vanuatu",
                code: "+678",
                iso: "vu"
            },

            {
                name: "Vatican City",
                code: "+379",
                iso: "va"
            },

            {
                name: "Venezuela",
                code: "+58",
                iso: "ve"
            },

            {
                name: "Vietnam",
                code: "+84",
                iso: "vn"
            },

            {
                name: "Yemen",
                code: "+967",
                iso: "ye"
            },

            {
                name: "Zambia",
                code: "+260",
                iso: "zm"
            },

            {
                name: "Zimbabwe",
                code: "+263",
                iso: "zw"
            }

        ].sort((a, b) => a.name.localeCompare(b.name));



        function formatCountryOption(country) {

            if (!country.id) {

                return country.text;

            }

            // Use `country.iso` directly from the `select2Data` structure

            const iso = country.iso;

            if (!iso) {

                return country.text;

            }

            const flagUrl = `https://flagcdn.com/w20/${iso.toLowerCase()}.png`;

            const $option = $(

                '<span><img src="' + flagUrl + '" class="flag-icon" /> ' + country.text + '</span>'

            );

            return $option;

        }



        function initializePhoneCountryCodeSelects() {

            const select2Data = phoneCountryCodesData.map(country => ({

                id: country.code,

                text: `${country.name} (${country.code})`,

                iso: country.iso

            }));



            // Populate the actual select elements (needed for Select2 to work correctly with data attributes)

            function populateRawSelect(selectElement, data) {

                selectElement.innerHTML = '';

                data.forEach(item => {

                    const option = document.createElement('option');

                    option.value = item.id;

                    option.textContent = item.text;

                    option.dataset.iso = item.iso; // Store ISO on the native option

                    selectElement.appendChild(option);

                });

            }



            populateRawSelect(mobileCountryCodeSelect, select2Data);

            populateRawSelect(whatsAppCountryCodeSelect, select2Data);


            $(mobileCountryCodeSelect).select2({

                dropdownParent: $('#newSupplierModal'),

                templateResult: formatCountryOption,

                templateSelection: formatCountryOption,

                data: select2Data,

                placeholder: "Select Code",

                width: 'auto'

            }).val('+91').trigger('change');

            $(whatsAppCountryCodeSelect).select2({

                dropdownParent: $('#newSupplierModal'),

                templateResult: formatCountryOption,

                templateSelection: formatCountryOption,

                data: select2Data,

                placeholder: "Select Code",

                width: 'auto'

            }).val('+91').trigger('change');

        }

    });

    const purchaseDate = document.getElementById('purchaseDate');

    const shippingDate = document.getElementById('shippingDate');

    purchaseDate.addEventListener('change', function() {

        shippingDate.value = this.value;

    });

    document.getElementById('purchaseOrderForm').addEventListener('keydown', function(event) {

        if (event.key === 'Enter') {

            event.preventDefault(); // Stops the form from submitting

        }

    });

    // include all the dependencies
    const links = [
        "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/css/intlTelInput.css",
        "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/intlTelInput.min.js",
        "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js",
        "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/18.1.1/js/intlTelInput.js",
    ];


    //marked
    // mobile number flags

    const input = document.querySelector("#mobile");
    window.intlTelInput(input, {
        initialCountry: "in", // India as default
        separateDialCode: true,
        preferredCountries: ["in", "us", "gb"],
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js",
    });

    const input2 = document.querySelector("#whatsapp_number");
    window.intlTelInput(input2, {
        initialCountry: "in", // India as default
        separateDialCode: true,
        preferredCountries: ["in", "us", "gb"],
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js",
    });



    let gst_type = document.getElementById('gst_type');
    let gst_in = document.getElementById('gstin');

    gst_type.addEventListener('change', function() {

        if (gst_type.value == "Unregistered") {

            gst_in.disabled = true;

            gst_in.classList.add('bg-light');

        } else {

            gst_in.disabled = false;

            gst_in.classList.remove('bg-light');
        }
    });



    // program to validate a pan number

    document.getElementById("panNo").addEventListener("input", function() {
        const panInput = this.value.toUpperCase();
        const panRegex = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
        const errorElement = document.getElementById("panError");

        if (panRegex.test(panInput)) {
            errorElement.classList.add("d-none");
        } else {
            errorElement.classList.remove("d-none");
        }
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", function() {

        const input = document.getElementById("select_supplier_dropdown_input");

        const dropdown = document.getElementById("supplierDropdown");

        const options = dropdown.querySelectorAll(".supplier-option");

        const addNewBtn = document.getElementById("addNewSupplierBtn");

        // Show dropdown when input is focused

        input.addEventListener("focus", () => {

            dropdown.style.display = "block";

        });

        // Filter dropdown items on input

        input.addEventListener("input", function() {

            const filter = this.value.toLowerCase();

            let anyVisible = false;


            options.forEach(option => {

                const text = option.getAttribute("data-name").toLowerCase();

                if (text.includes(filter)) {

                    option.style.display = "block";

                    anyVisible = true;

                } else {

                    option.style.display = "none";

                }

            });



            dropdown.style.display = anyVisible || filter.length === 0 ? "block" : "none";

        });



        // Click on existing supplier

        options.forEach(option => {

            option.addEventListener("click", function() {

                input.value = this.getAttribute("data-name");

                dropdown.style.display = "none";

            });

        });


        // Click on "Add New Supplier"

        addNewBtn.addEventListener("click", function() {

            const newName = input.value.trim();

            if (newName.length < 3) {

                alert("Please enter at least 3 characters to add a new supplier.");

                return;

            }

            // You can now trigger modal or AJAX call

            alert("Add new supplier: " + newName);

            dropdown.style.display = "none";

        });


        // Hide dropdown when clicking outside

        document.addEventListener("click", function(e) {

            if (!e.target.closest(".col-md-3")) {

                dropdown.style.display = "none";

            }

        });

    });


let supplierAddressData = null;
let selectedSupplierName = '';
    $(document).ready(function() {

        $(document).on('click', '.supplier-option', function() {

            const supplierName = $(this).data('name');

            const supplierId = $(this).data('id');

           selectedSupplierName = supplierName; 

            $('#select_supplier_dropdown_input').val(supplierName);

            $('#supplier_id').val(supplierId);

            // AJAX Call

            $.ajax({

                url: '{{ route("get_supplier_address") }}',

                type: 'GET',

                data: {
                    supplier_id: supplierId
                },

                success: function(response) {

                    if (response.success && response.address) {
                         supplierAddressData = response.address; // ✅ Save globally
       
                        const a = response.address;

                        let html = `

                <div><span class="text-black fw-medium">Place of Supply:</span> ${a.state || '-' } <br> <span class="text-black fw-medium">GSTIN:</span> ${a.gstin || '-' }</div>

                <div class="text-black fw-medium">Billing Address</div>

                <div>

                    ${a.address_line1 ?? ''}, ${a.address_line2 ?? ''}, 

                    ${a.pincode ?? ''} ${a.city ?? ''}, ${a.state ?? ''}<br>

                    Mobile: ${a.contact_mobile_no ?? '-'}

                </div>

         `;

                        $('#supplierAddressBox').html(html);
                        document.getElementById("muchh").style.display="block";
                       

                    } else {

                        $('#supplierAddressBox').html(`

                <div class="text-black fw-medium">Place of Supply: - &nbsp;&nbsp; GSTIN: -</div>

                <div class="text-black fw-medium">Billing Address</div>

                <div>Billing Address is Not Provided</div>

            `);

                    }

                },

                error: function(xhr, status, error) {

                    console.error('AJAX Error:', error);

                    alert('Failed to fetch supplier address.');

                }

            });

        });

    });
    
// Handle Billing Address Form Submit
$(document).on("submit", "#billingAddressForm", function(e) {
    e.preventDefault();

    let formData = $(this).serialize();

    $.ajax({
        url: "{{ route('update_supplier_address') }}", // Laravel route
        type: "POST",
        data: formData,
        success: function(response) {
            if (response.success) {
                alert(response.message);
                $("#billingAddressModal").modal("hide");

               
                let updatedName = $('#companyName').val();
                $('#select_supplier_dropdown_input').val(updatedName);
                selectedSupplierName = updatedName;

               
                let sid = $('#modalSupplierId').val();
                $(`.supplier-option[data-id='${sid}']`).text(updatedName)
                    .attr("data-name", updatedName);

                    $('#supplierAddressBox').html(`
                    <div><span class="text-black fw-medium">Place of Supply:</span> ${$('#state').val() || '-'} <br> 
                    <span class="text-black fw-medium">GSTIN:</span> ${supplierAddressData?.gstin || '-' }</div>
                    <div class="text-black fw-medium">Billing Address</div>
                    <div>
                        ${$('#address1').val()}, ${$('#address2').val()}, 
                        ${$('#pincode').val()} ${$('#city').val()}, ${$('#state').val()}<br>
                        Mobile: ${$('#mobileNumber').val() || '-'}
                    </div>
                `);
            } else {
                alert(response.message);
            }
        },
        error: function() {
            alert("Error updating supplier address!");
        }
    });
});

// Prefill supplier_id when opening modal
// Prefill modal fields when opening
$(document).on('click', '[data-bs-target="#billingAddressModal"]', function () {
    if (supplierAddressData) {
        console.log("Prefilling Modal:", supplierAddressData);

        $('#modalSupplierId').val($('#supplier_id').val());

        $('#companyName').val(selectedSupplierName || '');
        $('#mobileNumber').val(supplierAddressData.contact_mobile_no || '');
        $('#address1').val(supplierAddressData.address_line1 || '');
        $('#address2').val(supplierAddressData.address_line2 || '');
        $('#city').val(supplierAddressData.city || '');
        $('#state').val(supplierAddressData.state || '');
        $('#country').val(supplierAddressData.country || '');
        $('#pincode').val(supplierAddressData.pincode || '');
    } else {
        console.log("No supplierAddressData found!");
    }
});

</script>

</html>
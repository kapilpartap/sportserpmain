<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <link

    href="https://fonts.googleapis.com/css2?family=Crimson+Pro:ital,wght@0,200..900;1,200..900&family=IBM+Plex+Mono:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Jost:ital,wght@0,100..900;1,100..900&family=Lora:ital,wght@0,400..700;1,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Onest:wght@100..900&family=Outfit:wght@100..900&family=Roboto:ital,wght@0,100..900;1,100..900&family=VT323&display=swap"

    rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">


  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->

  <title>Pos new order</title>

</head>

<style>
  .sidebar {
    width: 0px;
    overflow: hidden;
  }

  .brand {
    width: 250px;
  }

  .lower_side_menus {
    display: none;
  }

  .sss {
    padding-left: 0px;
  }

  .card-container {
    padding: 0;
  }

  #customerSelect+.select2 .select2-selection--single {
    height: 28px;
    display: flex;
    align-items: center;
    border-radius: 0;
    margin: 7px 0px;
  }

  #customerSelect+.select2 .select2-selection__arrow {

    margin: 7px 0px;
    height: 28px;
  }

  #customerSelect+.select2-container--default .select2-selection--single {
    border: 1px solid #e6e6e6;
    border-radius: 6px 0 0 6px;
  }

  #clearCustomer {
    margin: 7px 0px;
    padding: 0 6px;
    font-size: 12px;
  }

  #selectCustomer {
    margin: 7px 0px;
    padding: 0 8px;
    font-size: 12px;
  }

  #selectCustomer img {
    height: 11px;
  }

  #validateCustomer {
    margin: 7px 0px;
    padding: 5px 8px;
    font-size: 12px;
  }

  #validateCustomer img {
    height: 11px;
  }

  #scansalesInvoice {
    /* margin: 7px 0px; */
    padding: 2px 8px;
  }

  .iti__country-list {
    width: 100%;
    min-width: 220px;

  }

  .producttextarea {
    height: 0px;
    overflow: hidden;
    transition: height 0.2s ease;
    display: block;
    opacity: 0;
    transition: height 0.2s ease, opacity 0.2s ease;
    min-height: 0px !important;
    box-sizing: border-box;
    padding: 0;
    border: 0;
  }

  .producttextarea.expanded {
    height: 45px;
    opacity: 1;
    border: 1px solid #ccc;
    border-radius: 4px;
    padding: 5px;
  }

  .crosbutton {
    background-color: transparent;
    border: none;
    color: red;
  }

  .crosbutton:hover {
    background-color: #990000;
    border: none;
    color: white;
  }

  td input[type="number"] {
    width: 60px !important;
  }



  /* Sidebar */


  .wrapper {
    display: flex;
  }

  .sidebar {
    width: 250px;
    /* transition: width 0.3s ease; */
    background-color: #212121;
    color: #fff;
    min-height: 100vh;
    position: relative;
  }

  #sidebarBody {
    overflow-y: auto;
    overflow-x: hidden;
    max-height: calc(100vh - 150px);
  }

  #sidebarBody::-webkit-scrollbar {
    width: 5px;
    background-color: #262626;
  }

  #sidebarBody::-webkit-scrollbar-thumb {
    background-color: #555;
    border-radius: 10px;
    height: 5px;
  }

  .sidebar.collapsed {
    width: 0px !important;
  }

  .sidebar .brand {
    background-color: #2196f3;
    padding: 10px 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 65px;
  }

  .sidebar.collapsed .brand span,
  .sidebar.collapsed .nav-link span,
  .sidebar.collapsed .bottom-link span {
    display: none;
  }

  .sidebar.hover-expand .brand span,
  .sidebar.hover-expand .nav-link span,
  .sidebar.hover-expand .bottom-link span {
    display: inline !important;
  }

  .sidebar .nav-link {
    color: white;
    padding: 10px 20px;
    display: flex;
    align-items: center;
  }

  .sidebar .nav-link i {
    width: 25px;
  }

  .sidebar .nav-link:hover,
  .sidebar .nav-link.active {
    background-color: #0d6efd;
  }

  .sidebar .submenu .nav-link {
    padding-left: 32px;
    font-size: 0.9rem;
  }

  .sidebar .submenu .nav-link img {
    width: 19.5px;
  }

  .bottom-link {
    position: absolute;
    bottom: 10px;
    width: 100%;
  }

  .toggle-icon {
    display: inline-block;
    transition: transform 0.3s ease;
    transform: rotate(-90deg);
    transform-origin: center;
    display: flex;
    align-items: center;
    justify-content: center;
  }


  .rotate {
    transform: rotate(0deg);
  }

  .sidebar.collapsed .toggle-icon {
    display: none;
  }


  .sidebar.collapsed .nav-link {
    display: flex;
    /* justify-content: center; */
  }

  .sidebar.sidebar.collapsed .nav-link i {
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .sidebar.sidebar.collapsed .nav-link i.toggle-icon {
    display: none;
  }

  .sidebar.sidebar.hover-expand .nav-link i.toggle-icon {
    display: inline-block;
  }

  .sidebar.hover-expand .toggle-icon {
    display: inline;
  }

  /* Hover expansion only when not on brand */
  .sidebar.hover-expand {
    width: 250px !important;
  }

  .sidebar.hover-expand .brand span,
  .sidebar.hover-expand .nav-link span,
  .sidebar.hover-expand .bottom-link span {
    display: inline !important;
  }

  .sidebar .nav-link {
    height: 44px;
    overflow: hidden;
  }

  .sidebar.collapsed .logo_container {
    display: none;
  }

  .sidebar.hover-expand .logo_container {
    display: block;
  }



  .nav-link:focus,
  .nav-link:hover {
    color: white;
  }


  #newProductModal .form-control,
  #newProductModal select {
    height: min-content !important;
    padding: 0.2rem .75rem !important;
  }

  .modal .select2-container {
    max-width: 100%;
    width: 100% !important;
  }

  .modal .select2-dropdown {
    z-index: 9999 !important;
  }

  .select2-selection--single {
    border: 1px solid #dedede !important;
  }

  .select2-selection__clear {
    color: #919191;
    font-size: 18px;
    cursor: pointer;
  }

  .select2-selection__clear:hover {
    color: rgb(68, 68, 68);
  }


  .validates::after {
    content: "";
    font-size: 8px;
    font-weight: 600;
    color: red;
    position: absolute;
    bottom: -13px;
    left: 13px;
  }

  .required-empty {
    position: relative;
  }

  .required-empty::after {
    content: "sdknflkn";
    color: white;
    background: black;
    padding: 2px 4px;
    margin-left: 5px;
    font-size: 0.8em;
  }

  .validates.empty::after {
    content: "This cant be empty";
    /* or your error text */
    font-size: 10px;
    font-weight: 400;
    color: red;
    position: absolute;
    bottom: -15px;
    left: 13px;
  }

  .validates.hsnerror::after {
    content: "The hsn code must be 4-8 characters long";
    /* or your error text */
    font-size: 10px;
    font-weight: 400;
    color: red;
    position: absolute;
    bottom: -33px;
    left: 13px;
  }

  .validates.dropdownempty::after {
    content: "please choose atleast 1 option";
    /* or your error text */
    font-size: 10px;
    font-weight: 400;
    color: red;
    position: absolute;
    bottom: -16px;
    left: 13px;
  }

  .table th,
  .table td {
    vertical-align: middle;
    font-size: 0.85rem;
    padding: .3rem;
  }

  .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
    color: #fff !important;
  }
</style>

<body>
  <div>

    <div class="d-flex min-vh-100">

      @include('includes.pos_sidebar')

      <div class="d-flex flex-column contect-area flex-grow-1 bg-danger w-100">

        @include('includes.pos_header')

        <div class="sss d-flex flex-grow-1 w-100 justify-content-center bg-white">

          <div class="row w-100">


            <div class="col-10 p-3">

              <div class="container d-flex flex-column ">

                <div class="row g-2 align-items-center mb-2">

                  <div class="col-md-4 position-relative">

                    <input type="text" class="form-control" id="membershipSearch" placeholder="Scan Barcode/Enter Product Name">

                    <div id="membershipSuggestions" class="list-group position-absolute w-100" style="z-index: 999;"></div>

                  </div>

                  <div class="col-md-4">

                    <div class="input-group" placeholder="Walk-in Customer">

                      <select id="userSelect" name="user_id" class="form-select" placeholder="Walk-in Customer">

                      </select>

                      {{-- <input type="text" class="form-control" value="Walk-in Customer" aria-label="Walk-in Customer" placeholder="Walk-in Customer">

                    <button class="btn border " type="button" id="clearCustomer"> --}}

                      {{-- <i class="fas fa-times"></i> --}}

                      {{-- </button> --}}

                      {{-- <button class="btn border rounded-end" type="button" id="dropCustomer">

                      <i class="fa-solid fa-caret-down"></i>

                    </button> --}}

                      <button class="btn btn-primary rounded ms-2" type="button" id="selectCustomer">

                        <i class="fas fa-user-plus"></i>

                      </button>
                      <button class="btn btn-primary rounded d-none" type="button" id="validateCustomer" data-bs-toggle="modal" data-bs-target="#validateCustomerModal">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                      </button>

                    </div>

                  </div>

                  <div class="col-md-4">

                    <input type="text" class="form-control" placeholder="Scan Sales Invoice" id="scansalesInvoice">

                  </div>

                </div>



                <div class="table-responsive flex-grow-1 overflow-y-scroll" id="data_table">

                  <table class=" table table-dark table-sm mb-0">

                    <thead>

                      <tr>

                        <th scope="col" class="text-white bg-dark">#</th>

                        <th scope="col" class="text-white bg-dark"></th>

                        <th scope="col" class="text-white bg-dark">Item Code</th>

                        <th scope="col" class="text-white bg-dark">Product</th>

                        <th scope="col" class="text-white bg-dark">Qty</th>

                        <th scope="col" class="text-white bg-dark">MRP</th>

                        <th scope="col" class="text-white bg-dark">Discount </th>

                        <th scope="col" class="text-white bg-dark">Add Disc</th>

                        <th scope="col" class="text-white bg-dark">Unit Cost</th>

                        <th scope="col" class="text-white bg-dark">Net Amount</th>

                        <th scope="col" class="text-white bg-dark"></th>

                      </tr>

                    </thead>

                    <tbody id="membershiptable">

                    </tbody>

                  </table>

                </div>

                <!-- Additional Charges Section -->

                <div id="additionalChargesSection" class="container mt-5" style="display: none;">

                  <div class="card">

                    <div class="card-header d-flex justify-content-between align-items-center">

                      <strong>Add Additional Charge</strong>

                      <button type="button" class="btn-close" id="closeAdditionalCharges"></button>

                    </div>

                    <div class="card-body p-0">

                      <table class="table table-bordered mb-0" id="additionalChargesTable">

                        <thead class="table-light">

                          <tr>

                            <th>Additional Charge</th>

                            <th>Value</th>

                            <th>Tax</th>

                            <th>Account Group</th>

                            <th>Total</th>

                            <th></th>

                          </tr>

                        </thead>

                        <tbody id="chargeRows">

                        </tbody>

                      </table>

                    </div>

                    <div class="card-footer d-flex justify-content-between align-items-center">

                      <a href="javascript:void(0);" id="addMoreCharge">Add More Additional Charge</a>

                      <button type="button" class="btn btn-dark btn-sm" id="updateChargesButton">Update Charges</button>

                    </div>

                  </div>

                  <!-- Hidden dropdown templates -->
                  <select id="chargeNameOptions" class="d-none">
                    @foreach($charges as $charge)
                    <option value="{{ $charge->id }}" data-value="{{ $charge->default_value ?? 0 }}" data-tax="{{ $charge->tax_id }}" data-group="{{ $charge->group_id }}">
                      {{ $charge->charge_name }}
                    </option>
                    @endforeach
                  </select>

                  <select id="taxOptions" class="d-none">
                    @foreach($tax as $t)
                    <option value="{{ $t->id }}" data-rate="{{ $t->rate }}">{{ $t->name }} ({{ $t->rate }}%)</option>
                    @endforeach
                  </select>



                  <select id="groupOptions" class="d-none">
                    @foreach($groups as $group)
                    <option value="{{ $group->id }}">{{ $group->title }}</option>
                    @endforeach
                  </select>

                </div>



                <div id="paymentSection" style="display: none;" class="p-3 border rounded shadow-sm bg-light mt-3">

                  <div class="d-flex justify-content-end">

                    <button class="btn btn-sm btn-danger" id="closePaymentSectionBtn">✖</button>

                  </div>

                  <div class="container-fluid mt-3">

                    <div class="row">

                      <!-- Left Column: Sale Summary -->

                      <div class="col-md-6 border-end">

                        <h5 class="fw-bold">Sale Summary</h5>

                        <p>Customer: <a href="#">Walk in Customer</a></p>


                        <!-- Product Table -->

                        <table class="table table-bordered text-center">

                          <thead class="table-dark">

                            <tr>

                              <th>#</th>

                              <th>Product</th>

                              <th>Qty</th>

                            </tr>

                          </thead>

                          <tbody>

                            <tr>

                              <td>1</td>

                              <td>Membership 1 Month Membership</td>

                              <td>1</td>

                            </tr>

                          </tbody>

                        </table>


                        <div class="d-flex justify-content-between">

                          <span>Tax Amount</span>

                          <span>0.00</span>

                        </div>

                        <div class="d-flex justify-content-between">

                          <span>Total Amounts</span>

                          <span>1999.00</span>

                        </div>

                        <div class="d-flex justify-content-between">

                          <span>Roundoff</span>

                          <span>0.00</span>

                        </div>



                        <h4 class="text-end fw-bold mt-3">1999.00 <small class="text-muted fs-6">Payable Amount</small></h4>

                      </div>



                      <!-- Right Column: Payment -->

                      <div class="col-md-6 ps-4">

                        <h5 class="fw-bold">Pay</h5>



                        <!-- Total Pay Display -->

                        <div class="input-group mb-3">

                          <span class="input-group-text">₹</span>

                          <input type="text" class="form-control fw-bold" value="1999.00" disabled>

                        </div>



                        <!-- Received Amount & Payment Method -->

                        <div class="d-flex gap-2 bg-light p-3 rounded border align-items-start mb-2">

                          <div class="flex-grow-1">

                            <label class="form-label fw-semibold">Received Amount:</label>

                            <input type="number" id="receivedAmountInput" class="form-control" value="1999.00">

                          </div>

                          <div class="flex-grow-1">

                            <label class="form-label fw-semibold">Payment Method:</label>

                            <select id="paymentMethod" class="form-select">

                              <option>Cash</option>

                              <option>Card</option>

                              <option>UPI</option>

                            </select>

                          </div>

                          <div class="pt-4">

                            <button class="btn btn-outline-danger mt-2" id="removePaymentBtn">✖</button>

                          </div>

                        </div>



                        <!-- Add More Payment Link -->

                        <div class="mb-3">

                          <a href="#" id="addMorePayment" class="text-primary fw-bold"><i class="fas fa-plus-circle"></i> Add More Payment</a>

                        </div>



                        <!-- Note -->

                        <p class="text-danger fw-semibold">

                          Note: If you don't pay in full, the remaining amount will be considered as Pay Later.

                        </p>



                        <!-- Proceed Button -->

                        <div class="mt-4">

                          <button class="btn btn-success w-100 fs-5">Proceed To Pay ➝</button>

                        </div>

                      </div>

                    </div>

                  </div>


                </div>

                <span class="position-fixed bottom-0 col-10 pe-5 bg-white">
                  <div class="container-fluid p-0 pt-2 ">



                    <div class="form-group mb-3">

                      <!-- <label for="remarksInput" class="form-label visually-hidden">Remarks</label> -->

                      <input type="text" class="form-control border-primary border-2 py-0" id="remarksInput"

                        placeholder="Remarks">

                    </div>

                    <div class="row align-items-center g-2">

                      <div class="col flex-grow-1 text-center border-start border-end">

                        <h5 class="mb-0" id="totalQty">0</h5>

                        <small class="text-black fw-bold">Quantity</small>

                      </div>



                      <div class="col flex-grow-1 text-center border-end">

                        <h5 class="mb-0" id="totalMrp">0</h5>

                        <small class="text-black fw-bold">MRP</small>

                      </div>



                      <div class="col flex-grow-1 text-center border-end">

                        <h5 class="mb-0" id="totalTax">0</h5>

                        <small class="text-black fw-bold">Tax Amount</small>

                      </div>



                      <div class="col flex-grow-1 text-center border-end">

                        <h5 class="mb-0" id="totalAdditionalCharges">0.00</h5>

                        <a class="btn btn-dark btn-sm px-1 py-0" id="showAdditionalCharges">Add. Charges+</a>



                      </div>



                      <div class="col flex-grow-1 text-center border-end">

                        <h5 class="mb-0" id="totalDiscount">0</h5>

                        <small class="text-black fw-bold">Discount</small>

                      </div>



                      <div class="col flex-grow-1 border-end">

                        <div class="input-group input-group-sm">

                          <span class="input-group-text bg-dark text-white border-0">%</span>

                          <input type="text" class="form-control text-end" id="flatDiscount" value="0.00">

                        </div>

                        <small class="text-black d-block text-center mt-1 fw-bold">Flat Discount</small>

                      </div>



                      <div class="col flex-grow-1 border-end">

                        <input type="text" class="form-control form-control-sm text-end" placeholder="Round Off">

                        <small class="text-black d-block text-center mt-1 fw-bold" id="roundOff">Round OFF</small>

                      </div>



                      <div class="col flex-grow-1 text-end border-end">

                        <h5 class="mb-0 text-primary" id="totalAmount">0</h5>

                        <small class="fw-bold text-primary">Amount</small>

                      </div>

                    </div>

                  </div>

                  <div class="container-fluid p-0 py-2">

                    <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-6 g-2">

                      <!-- Row 1 -->

                      <div class="col">

                        <button

                          id="multiplePayBtn"

                          class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white rounded-1">

                          <i class="fas fa-money-check-alt fs-7 me-1"></i>

                          <span class="fs-8">Multiple Pay (F12)</span>

                        </button>

                      </div>

                      <div class="col">

                        <button id="redeemCreditBtn"

                          class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white rounded-1">

                          <i class="fas fa-redo-alt fs-7 me-1"></i>

                          <span class="fs-8">Redeem Credit</span>

                        </button>

                      </div>

                      <div class="col">

                        <button id="holdBillBtn"

                          class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white rounded-1">

                          <i class="fas fa-pause-circle fs-7 me-1"></i>

                          <span class="fs-8">Hold (F6)</span>

                        </button>

                      </div>

                      <div class="col">

                        <button

                          class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white rounded-1">

                          <i class="fas fa-qrcode fs-7 me-1"></i>

                          <span class="fs-8">UPI (F5)</span>

                        </button>

                      </div>

                      <div class="col">

                        <button id="cardBtn"

                          class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white rounded-1">

                          <i class="fas fa-credit-card fs-7 me-1"></i>

                          <span class="fs-8">Card (F3)</span>

                        </button>

                      </div>

                      <div class="col">

                        <button id="cashBtn"

                          class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white rounded-1">

                          <i class="fas fa-rupee-sign fs-7 me-1"></i>

                          <span class="fs-8">Cash (F4)</span>

                        </button>

                      </div>



                      <!-- Row 2 -->

                      <div class="col mt-2">

                        <button id="applyCouponBtn"

                          class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white rounded-1">

                          <i class="fas fa-ticket-alt fs-7 me-1"></i>

                          <span class="fs-8">Apply Coupon</span>

                        </button>

                      </div>

                      <div class="col mt-2">

                        <button id="payLaterBtn"

                          class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white rounded-1">

                          <i class="fas fa-clock fs-7 me-1"></i>

                          <span class="fs-8">Pay Later (F11)</span>

                        </button>

                      </div>

                      <div class="col mt-2">

                        <button

                          class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white rounded-1">

                          <i class="fas fa-file-invoice fs-7 me-1"></i>

                          <span class="fs-8">Hold & Print (F7)</span>

                        </button>

                      </div>

                      <div class="col mt-2">

                        <button

                          class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white rounded-1">

                          <i class="fas fa-print fs-7 me-1"></i>

                          <span class="fs-8">UPI & Print (F10)</span>

                        </button>

                      </div>

                      <div class="col mt-2">

                        <button

                          class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white rounded-1">

                          <i class="fas fa-credit-card fs-7 me-1"></i>

                          <span class="fs-8">Card & Print (F9)</span>

                        </button>

                      </div>

                      <div class="col mt-2">

                        <button type="submit" class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white rounded-1">

                          <i class="fas fa-cash-register fs-7 me-1"></i>

                          <span class="fs-8">Cash & Print (F8)</span>

                        </button>

                      </div>

                    </div>

                  </div>

                </span>

              </div>

            </div>

            <div class="col-2 ps-0 py-2">
              <div class="container card-container rounded shadow-none border p-2">
                <div class="row">
                  <div class="col-6 col-md-4 p-0 m-0">
                    <div class="payment-option d-flex flex-column align-items-center py-2 rounded-lg"
                      data-bs-toggle="offcanvas" data-bs-target="#holdBillModal" role="button">
                      <i class="fas fa-pause fs-4"></i>
                      <span class="fs-8">Hold Bill</span>
                    </div>
                  </div>

                  <div class="col-6 col-md-4 p-0 m-0">
                    <div class="payment-option d-flex flex-column align-items-center py-2 rounded-lg"
                      data-bs-toggle="modal" data-bs-target="#paymentsModal" style="cursor: pointer;">
                      <i class="fas fa-money-check-alt fs-4"></i>
                      <span class="fs-8">Payments</span>
                    </div>

                  </div>
                  <div class="col-6 col-md-4 p-0 m-0">
                    <div class="payment-option d-flex flex-column align-items-center py-2 rounded-lg">
                      <i class="fas fa-gift fs-4"></i>
                      <span class="fs-8">Redeem Loyalty</span>
                    </div>
                  </div>
                  <div class="col-6 col-md-4 p-0 m-0">
                    <div class="payment-option d-flex flex-column align-items-center py-2 rounded-lg"
                      data-bs-toggle="modal" data-bs-target="#paymentModal" style="cursor: pointer;">
                      <i class="fas fa-plus-circle fs-4"></i>
                      <span class="fs-8">Add Payment</span>
                    </div>
                  </div>
                  <div class="col-6 col-md-4 p-0 m-0">
                    <div class="payment-option d-flex flex-column align-items-center py-2 rounded-lg"
                      data-bs-toggle="modal" data-bs-target="#creditNoteModal" style="cursor: pointer;">
                      <i class="fas fa-file-invoice fs-4"></i>
                      <span class="fs-8">Credit Notes</span>
                    </div>
                  </div>
                  <div class="col-6 col-md-4 p-0 m-0">
                    <div class="payment-option d-flex flex-column align-items-center py-2 rounded-lg"
                      data-bs-toggle="modal" data-bs-target="#orderModal">
                      <i class="fas fa-list fs-4"></i>
                      <span class="fs-8">Order</span>
                    </div>
                  </div>

                  <div class="col-6 col-md-4 p-0 m-0">
                    <div class="payment-option d-flex flex-column align-items-center py-2 rounded-lg"
                      data-bs-toggle="modal" data-bs-target="#cashControlModal">
                      <i class="fas fa-cash-register fs-4"></i>
                      <span class="fs-8">Cash Control</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card my-2">
                <div class="card-header border-0">
                  <h5 class="mb-0 fs-6 py-0">Customer Details</h5>
                </div>
                <div class="card-body py-1">
                  <p class="fw-medium fs-7 py-0">Last Visited :-<span></span></p>

                  <p class="fw-medium fs-7 py-0">Last Bill Amount : <span class=" fs-7 py-0">0</span></p>

                  <p class="fw-medium fs-7 py-0">Most Purchased Item <span class=" fs-7 py-0">0</span></p>

                  <p class="fw-medium fs-7 py-0">Payment Mode <span class=" fs-7 py-0">N/A</span></p>

                  <p class="fw-medium fs-7 py-0">Due Payment <span class=" fs-7 py-0">0</span></p>

                  <p class="fw-medium fs-7 py-0">Total Purchase <span class=" fs-7 py-0">0</span></p>

                  <p class="fw-medium fs-7 py-0">Loyalty Points <span class=" fs-7 py-0">0</span></p>

                  <p class="fw-medium fs-7 py-0">Member Ship <span class=" fs-7 py-0">N/A</span></p>

                  <p class="fw-medium fs-7 py-0">Member Ship Discount
                    <span class="fs-7 py-0 d-inline-flex align-items-center">
                      <span
                        class="bg-black d-inline-flex rounded-3 p-2 text-white justify-content-center align-items-center me-1"
                        data-bs-toggle="modal" data-bs-target="#SelectMembership">
                        <i class="fas fa-plus"></i>
                      </span> 0
                    </span>
                  </p>

                  <p class="fw-medium fs-7 py-0" style="display: none;">Coupon
                    <span class="fs-7 py-0 d-inline-flex align-items-center">
                      <span
                        class="bg-black d-inline-flex rounded-3 p-2 text-white justify-content-center align-items-center me-1"
                        data-bs-toggle="modal" data-bs-target="#couponModal2">
                        <i class="fas fa-plus"></i>
                      </span>
                    </span>
                  </p>


                </div>
              </div>
              <div class="card">
                <div class="card-body">
                  <div class="mb-2">
                    <h6 class="mb-0 fs-7 py-0">Last Bill No.: ORD59</h6>
                  </div>
                  <div class="mb-2">
                    <h6 class="mb-0 fs-7 py-0">Last Bill Amount: ₹</h6>
                  </div>
                  <div class="d-grid">
                    <button class="btn btn-primary btn-lg py-1 fs-7 rounded-1">
                      <i class="fas fa-print me-2 fs-7"></i> Last Bill Print
                    </button>
                  </div>
                </div>
              </div>
            </div>

          </div>

        </div>



















        <!-- Modals start here out of the main container -->




        <div class="modal fade" id="redeemCreditModal" tabindex="-1" aria-labelledby="redeemCreditModalLabel"
          aria-hidden="true">

          <div class="modal-dialog" style="max-width:350px;">

            <div class="modal-content">

              <div class="modal-header">

                <h5 class="modal-title fw-bold">Redeem Credit</h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

              </div>



              <div class="modal-body">

                <div class="mb-3">

                  <div class="form-check form-check-inline">

                    <input class="form-check-input" type="radio" name="creditType" id="creditNote"
                      value="credit_note" checked>

                    <label class="form-check-label" for="creditNote">Credit Note</label>

                  </div>

                  <div class="form-check form-check-inline">

                    <input class="form-check-input" type="radio" name="creditType" id="advancePayment"
                      value="advance_payment">

                    <label class="form-check-label" for="advancePayment">Advance Payment</label>

                  </div>

                </div>



                <div class="mb-3">

                  <span class="badge bg-dark fs-6">Invoice Balance: ₹<span
                      id="invoiceBalanceText">0.00</span></span>

                </div>



                <div id="creditNoteSection">

                  <input type="text" class="form-control mb-2" placeholder="Sales Return" id="creditBarcodeInput">

                  <p>Credit Note Date: <span>N/A</span></p>

                  <p>Credit Amount: ₹<span>0.00</span></p>

                  <p>Credit Available: ₹<span>0.00</span></p>

                  <input type="number" class="form-control mt-2" placeholder="Apply Credit"
                    id="applyCreditAmount" />

                </div>



                <div id="advancePaymentSection" style="display:none;">

                  <input type="text" class="form-control mb-2" placeholder="Advance payment"
                    id="advanceBarcodeInput">

                  <p>Adv Payment Date: <span>N/A</span></p>

                  <p>Adv Payment Amt: ₹<span>0.00</span></p>

                  <p>Amount Available: ₹<span>0.00</span></p>

                  <input type="number" class="form-control mt-2" placeholder="Apply Amount"
                    id="applyAdvanceAmount" />

                </div>



                <div class="fw-bold mt-3">₹ <span id="payableAmt">0.00</span> Payable Amt</div>

              </div>



              <div class="modal-footer">

                <button class="btn btn-primary" id="applyCreditBtn">Apply Credit</button>

              </div>

            </div>

          </div>

        </div>

        <div class="modal fade" id="cardPaymentModal" tabindex="-1">

          <div class="modal-dialog" style="max-width: 400px;">

            <div class="modal-content" style="font-size: 14px;">



              <!-- Header -->

              <div class="modal-header" style="padding: 8px 16px;">

                <h5 class="modal-title" style="margin: 0; font-size: 16px;">Card Details</h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

              </div>



              <!-- Body -->

              <div class="modal-body" style="padding: 12px 16px; max-height: 60vh; overflow-y: auto;">



                <div class="mb-2" style="margin-bottom: 12px;">

                  <label style="display: block; font-weight: 500; margin-bottom: 4px;">Payment Account</label>

                  <select id="paymentAccount" class="form-select"
                    style="width: 100%; font-size: 14px; padding: 6px 10px;">

                    <option value="">Select Account</option>

                    <option selected>YES BANK SECTOR 8</option>

                  </select>

                </div>



                <div class="mb-2" style="margin-bottom: 12px;">

                  <label style="display: block; font-weight: 500; margin-bottom: 4px;">Customer Bank Name</label>

                  <input type="text" id="customerBankName" class="form-control" placeholder="Customer bank name"
                    style="width: 100%; font-size: 14px; padding: 6px 10px;">

                </div>



                <div class="mb-2" style="margin-bottom: 12px;">

                  <label style="display: block; font-weight: 500; margin-bottom: 4px;">Card Payment Amount</label>

                  <input type="text" id="cardAmount" class="form-control" placeholder="0.00"
                    style="width: 100%; font-size: 14px; padding: 6px 10px;">

                </div>



                <div class="mb-2" style="margin-bottom: 12px;">

                  <label style="display: block; font-weight: 500; margin-bottom: 4px;">Card Holder Name</label>

                  <input type="text" id="cardHolderName" class="form-control" placeholder="Card holder name"
                    style="width: 100%; font-size: 14px; padding: 6px 10px;">

                </div>



                <div class="mb-2" style="margin-bottom: 12px;">

                  <label style="display: block; font-weight: 500; margin-bottom: 4px;">Card Transaction
                    No.</label>

                  <input type="text" id="cardTxnNo" class="form-control" placeholder="Transaction number"
                    style="width: 100%; font-size: 14px; padding: 6px 10px;">

                </div>



              </div>



              <!-- Footer -->

              <div class="modal-footer" style="padding: 8px 16px; justify-content: space-between;">

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                  style="padding: 6px 12px; font-size: 14px;">Cancel</button>

                <button type="button" id="finalizeCardPayment" class="btn btn-success"
                  style="padding: 6px 12px; font-size: 14px;">Finalize Payment</button>

              </div>



            </div>

          </div>

        </div>

        <!-- Cash Payment Modal -->

        <!-- Modal -->

        <!-- Modal -->

        <div class="modal fade" id="cashPaymentModal" tabindex="-1">

          <div class="modal-dialog" style="max-width: 500px;">

            <div class="modal-content" style="padding: 10px; font-size: 15px;">



              <!-- Header -->

              <div class="modal-header" style="padding: 6px 10px;">

                <h5 class="modal-title" style="font-size: 16px;">Cash Payment</h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

              </div>



              <!-- Body -->

              <div class="modal-body" style="padding: 10px;">

                <div class="row mb-3">

                  <div class="col">

                    <label>Due Amount</label>

                    <input type="text" id="cashDue" class="form-control text-end" readonly
                      style="font-size: 18px; font-weight: bold; background-color: #e5fff0; border: 2px solid #48c78e;">

                  </div>

                  <div class="col">

                    <label>Tendered</label>

                    <input type="text" id="cashTendered" class="form-control text-end"
                      style="font-size: 18px; font-weight: bold; border: 2px solid #333;">

                  </div>

                  <div class="col">

                    <label>Change</label>

                    <input type="text" id="cashChange" class="form-control text-end" readonly
                      style="font-size: 18px; font-weight: bold; background-color: #c9b3e8; border: 2px solid #aa80ff;">

                  </div>

                </div>



                <!-- Keypad -->

                <div class="row g-1 text-center">

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('1')">1</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('2')">2</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('3')">3</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('+05')">+05</button></div>



                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('4')">4</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('5')">5</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('6')">6</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('+10')">+10</button></div>



                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('7')">7</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('8')">8</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('9')">9</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('+20')">+20</button></div>



                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('C')">C</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('0')">0</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('.')">.</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('+50')">+50</button></div>



                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('+100')">+100</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('+500')">+500</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="handleKeypad('+2000')">+2000</button></div>

                  <div class="col-3"><button type="button" class="btn btn-light w-100"
                      onclick="clearLastDigit()">⌫</button></div>

                </div>

              </div>



              <!-- Footer -->

              <div class="modal-footer d-flex justify-content-between">

                <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                  style="width: 48%; font-size: 15px;">Cancel</button>

                <button type="button" class="btn btn-primary" id="submitCashPayment"
                  style="width: 48%; font-size: 15px;">Submit</button>

              </div>



            </div>

          </div>

        </div>



        <div id="couponModal"
          style="display: none; font-family: sans-serif; width: 300px; padding: 20px; border: 1px solid #ccc; border-radius: 6px; box-shadow: 0 0 10px rgba(0,0,0,0.2); background: #fff;">

          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">

            <h3 style="margin: 0;">Apply Coupon</h3>

            <span style="cursor: pointer; font-weight: bold;" onclick="closeCouponModal()">×</span>

          </div>



          <!-- Invoice Balance Badge -->

          <div style="text-align: center; margin-bottom: 15px;">

            <span
              style="background-color: black; color: white; padding: 6px 12px; border-radius: 4px; font-weight: bold;">

              Invoice Balance: <span id="invoiceBalance">1999</span>

            </span>

          </div>



          <!-- Input field -->

          <input type="text" id="couponCode" placeholder="Enter coupon code"
            style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;" />



          <!-- Fake Labels -->

          <div style="background: #f0f2f7; padding: 10px; font-weight: bold; margin-bottom: 5px;">Coupon Name</div>

          <div style="background: #f0f2f7; padding: 10px; font-weight: bold; margin-bottom: 10px;">Customer Coupon</div>



          <!-- Button -->

          <button onclick="applyCoupon()"
            style="width: 100%; padding: 8px; background-color: #007bff; color: white; border: none; border-radius: 4px; font-weight: bold;">

            Apply

          </button>



          <!-- Error Message -->

          <div id="couponError" style="color: red; margin-top: 10px;"></div>

        </div>



        <!-- Addmodal -->




        <!-- Scan sales invoice Bootstrap Modal -->

        <!-- Confirmation Modal -->
        <div class="modal fade" id="scansalesInvoiceModal" tabindex="-1" aria-labelledby="confirmationModalLabel"
          aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-2 border-0">
              <div class="modal-body text-center p-4">
                <h5 class="modal-title mb-2 fs-2 text-secondary fw-medium">Are you sure?</h5>
                <p class="mb-3 fs-5 text-secondary">You won't be able to revert this!</p>
                <div class="d-flex justify-content-center gap-3">
                  <button type="button" class="btn btn-primary px-3 py-2 rounded-1">Yes, Discard it!</button>
                  <button type="button" class="btn btn-secondary text-white px-4 rounded-1"
                    data-bs-dismiss="modal">Cancel</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Cash Control Modal -->
        <div class="modal fade" id="cashControlModal" tabindex="-1" aria-labelledby="cashControlLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-2">
              <div class="modal-header p-2 px-3">
                <h5 class="modal-title" id="cashControlLabel">Cash Control</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">

                <!-- Radio Buttons -->
                <div class="mb-3 d-flex gap-3">
                  <div>
                    <input type="radio" id="openingRadio" name="cashTab" checked>
                    <label for="openingRadio">Opening Balance</label>
                  </div>
                  <div>
                    <input type="radio" id="addMoneyRadio" name="cashTab">
                    <label for="addMoneyRadio">Add Money In</label>
                  </div>
                </div>

                <!-- Opening Balance Section -->
                <div id="openingSection">
                  <div class="mb-3">
                    <span>Today's opening Cash In Hand:</span>
                    <span class="fw-bold ms-1">0</span>
                    <a href="#" class="ms-1"><i class="bi bi-pencil"></i></a>
                  </div>
                  <div>
                    <p class="mb-1">Last changes made by</p>
                    <p class="mb-1">User:</p>
                    <p class="mb-0">Date and Time:</p>
                  </div>
                </div>

                <!-- Add Money Section -->
                <div id="addMoneySection" style="display:none;">
                  <div class="row">
                    <div class="mb-3 col-6">
                      <label for="amount" class="form-label">Amount*</label>
                      <input type="number" class="form-control p-1 px-2" id="amount"
                        placeholder="Enter amount">
                    </div>
                    <div class="mb-3 col-6">
                      <label for="remark" class="form-label">Remark</label>
                      <input type="text" class="form-control p-1 px-2" id="remark" placeholder="Enter remark">
                    </div>
                  </div>
                  <div class="mb-3 text-center">
                    <button class="btn btn-dark p-1 px-2" id="saveMoneyBtn">Save</button>
                  </div>

                  <div class="mt-3">
                    <h6>Cash In Hand</h6>
                    <table class="table table-sm table-bordered">
                      <thead>
                        <tr>
                          <th>Sr No.</th>
                          <th>Opening Amount</th>
                          <th>Created On</th>
                          <th>Updated On</th>
                          <th>Remark</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>1</td>
                          <td>0</td>
                          <td>15/08/2025 05:57:40 am</td>
                          <td>15/08/2025 05:57:40 am</td>
                          <td></td>
                        </tr>
                      </tbody>
                    </table>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                      <!-- Entries info -->
                      <div>
                        Showing 1 to 1 of 1 entries
                      </div>

                      <!-- Pagination -->
                      <nav aria-label="Page navigation example" style="min-height: unset;">
                        <ul class="pagination mb-0">
                          <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">‹</a>
                          </li>
                          <li class="page-item active"><a class="page-link" href="#">1</a></li>
                          <li class="page-item disabled">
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


        <!-- Validate Customer Modal -->
        <div class="modal fade" id="validateCustomerModal" tabindex="-1" aria-labelledby="validateCustomerLabel"
          aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-2">
              <div class="modal-header">
                <h5 class="modal-title" id="validateCustomerLabel">Validate Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form>
                  <div class="row mb-3">
                    <div class="col">
                      <label for="firstName" class="form-label">First Name:</label>
                      <input type="text" class="form-control" id="firstName" placeholder="First Name">
                    </div>
                    <div class="col">
                      <label for="lastName" class="form-label">Last Name:</label>
                      <input type="text" class="form-control" id="lastName" placeholder="Last Name">
                    </div>
                  </div>
                  <div class="mb-3">
                    <label for="otp" class="form-label">Enter OTP for Verify customer:</label>
                    <input type="text" class="form-control" id="otp" placeholder="Enter Your OTP Here">
                    <small class="text-danger">Resend in 52 seconds</small>
                  </div>
                  <div class="text-center">
                    <button type="button" class="btn btn-success">Verify</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Payment Modal -->
        <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-3">
              <div class="modal-header p-2 px-3">
                <h5 class="modal-title" id="paymentLabel">Payment</h5>
                <button type="button" class="btn-close fs-8" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">
                <!-- Voucher Type -->
                <div class="mb-3">
                  <label class="form-label d-block">Select Voucher Type</label>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="voucherType" id="sales_radio" checked>
                    <label class="form-check-label" for="sales_radio">Sales</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="voucherType" id="purchase_radio">
                    <label class="form-check-label" for="purchase_radio">Purchase</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="voucherType" id="expense_radio">
                    <label class="form-check-label" for="expense_radio">Expense</label>
                  </div>
                </div>
                <div id="sales_section">

                  <!-- Payment Type Radio Tabs -->
                  <div class="mb-3 d-flex gap-3">
                    <div>
                      <input type="radio" id="advancePaymentt" name="paymentType2">
                      <label for="advancePaymentt">Advance Payment</label>
                    </div>
                    <div>
                      <input type="radio" id="againstBill" name="paymentType2" checked>
                      <label for="againstBill">Against Bill</label>
                    </div>
                  </div>
                  <div>

                  </div>


                  <!-- Advance Payment Section -->
                  <form id="advanceSection" style="display:none;">
                    <div class="row mb-3">
                      <div class="col-md-6">
                        <label class="form-label">Select Party Name <span
                            class="text-danger">*</span></label>
                        <select class="form-select select2addpayment">
                          <option selected disabled>Search Party</option>
                        </select>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">Payment Mode <span class="text-danger">*</span></label>
                        <select class="form-select select2addpayment">
                          <option selected disabled>Payment</option>
                        </select>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <div class="col-md-6">
                        <label class="form-label">Amount <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" value="0.00">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">Remark</label>
                        <input type="text" class="form-control" placeholder="Enter Remark">
                      </div>
                    </div>
                    <div class="d-flex justify-content-center">
                      <button type="submit" class="btn btn-dark me-3 p-1 rounded-1">Save</button>
                      <button type="button" class="btn btn-dark  p-1 rounded-1">Save & Print</button>
                    </div>
                  </form>

                  <!-- Against Bill Section -->
                  <form id="billSection">
                    <div class="row mb-3">
                      <div class="col-md-6">
                        <label class="form-label">Select Party Name <span
                            class="text-danger">*</span></label>
                        <select class="form-select select2addpayment">
                          <option selected disabled>Search Party</option>
                        </select>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">Select Sales <span class="text-danger">*</span></label>
                        <select class="form-select select2addpayment">
                          <option selected disabled>Select Sales</option>
                        </select>
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Payment Mode <span class="text-danger">*</span></label>
                      <select class="form-select select2addpayment">
                        <option selected disabled>Payment</option>
                      </select>
                    </div>

                    <div class="row mb-3">
                      <div class="col-md-4">
                        <label class="form-label">Total Payment</label>
                        <div class="input-group">
                          <span class="input-group-text">₹</span>
                          <input type="text" class="form-control" value="0.00" readonly>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label">Paid Amount</label>
                        <div class="input-group">
                          <span class="input-group-text">₹</span>
                          <input type="text" class="form-control" value="0.00" readonly>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label">Pending Amount</label>
                        <div class="input-group">
                          <span class="input-group-text">₹</span>
                          <input type="text" class="form-control" value="0.00" readonly>
                        </div>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <div class="col-md-6">
                        <label class="form-label">Kasar</label>
                        <input type="text" class="form-control" value="0.00">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">Amount <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" value="0.00">
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Remark</label>
                      <input type="text" class="form-control" placeholder="Enter Remark">
                    </div>
                    <div class="d-flex justify-content-center">
                      <button type="submit" class="btn btn-dark p-1 rounded-1">Save</button>
                      <!-- <button type="button" class="btn btn-dark">Save & Print</button> -->
                    </div>
                  </form>
                </div>
                <div id="purchase_section" style="display: none;">

                  <!-- Payment Type Radio Tabs -->
                  <div class="mb-3 d-flex gap-3">
                    <div>
                      <input type="radio" id="advancePayment2" name="paymentType3">
                      <label for="advancePayment2">Advance Payment</label>
                    </div>
                    <div>
                      <input type="radio" id="againstBill2" name="paymentType3" checked>
                      <label for="againstBill2">Against Bill</label>
                    </div>
                  </div>
                  <div>

                  </div>


                  <!-- Advance Payment Section -->
                  <form id="advanceSection2" style="display:none;">
                    <div class="row mb-3">
                      <div class="col-md-6">
                        <label class="form-label">Select Party Name <span
                            class="text-danger">*</span></label>
                        <select class="form-select select2addpayment">
                          <option selected disabled>Search Party</option>
                        </select>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">Payment Mode <span class="text-danger">*</span></label>
                        <select class="form-select select2addpayment">
                          <option selected disabled>Payment</option>
                        </select>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <div class="col-md-6">
                        <label class="form-label">Amount <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" value="0.00">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">Remark</label>
                        <input type="text" class="form-control" placeholder="Enter Remark">
                      </div>
                    </div>
                    <div class="d-flex justify-content-center">
                      <button type="submit" class="btn btn-dark p-1 rounded-1">Save</button>
                      <!-- <button type="button" class="btn btn-dark">Save & Print</button> -->
                    </div>
                  </form>

                  <!-- Against Bill Section -->
                  <form id="billSection2">
                    <div class="row mb-3">
                      <div class="col-md-6">
                        <label class="form-label">Select Party Name <span
                            class="text-danger">*</span></label>
                        <select class="form-select select2addpayment">
                          <option selected disabled>Search Party</option>
                        </select>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">Select Bill <span class="text-danger">*</span></label>
                        <select class="form-select select2addpayment ">
                          <option selected disabled>Select Bill</option>
                        </select>
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Payment Mode <span class="text-danger">*</span></label>
                      <select class="form-select select2addpayment">
                        <option selected disabled>Payment</option>
                      </select>
                    </div>

                    <div class="row mb-3">
                      <div class="col-md-4">
                        <label class="form-label">Total Payment</label>
                        <div class="input-group">
                          <span class="input-group-text">₹</span>
                          <input type="text" class="form-control" value="0.00" readonly>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label">Paid Amount</label>
                        <div class="input-group">
                          <span class="input-group-text">₹</span>
                          <input type="text" class="form-control" value="0.00" readonly>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label">Pending Amount</label>
                        <div class="input-group">
                          <span class="input-group-text">₹</span>
                          <input type="text" class="form-control" value="0.00" readonly>
                        </div>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <div class="col-md-6">
                        <label class="form-label">Kasar</label>
                        <input type="text" class="form-control" value="0.00">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">Amount <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" value="0.00">
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Remark</label>
                      <input type="text" class="form-control" placeholder="Enter Remark">
                    </div>
                    <div class="d-flex justify-content-center">
                      <button type="submit" class="btn btn-dark p-1 rounded-1">Save</button>
                      <!-- <button type="button" class="btn btn-dark">Save & Print</button> -->
                    </div>
                  </form>
                </div>
                <div id="expense_section" style="display: none;">
                  <form>
                    <div class="row mb-3">
                      <!-- Party Name -->
                      <div class="col-md-4">
                        <label for="partyName" class="form-label">
                          Select Party Name <span class="text-danger">*</span>
                        </label>
                        <select id="partyName" class="form-select select2addpayment" required>
                          <option value="">Select Party</option>
                          <option>Party A</option>
                          <option>Party B</option>
                        </select>
                      </div>

                      <!-- Account -->
                      <div class="col-md-4">
                        <label for="account" class="form-label">
                          Account <span class="text-danger">*</span>
                        </label>
                        <select id="account" class="form-select select2addpayment" required>
                          <option value="">Search Account</option>
                          <option>Account 1</option>
                          <option>Account 2</option>
                        </select>
                      </div>

                      <!-- Amount -->
                      <div class="col-md-4">
                        <label for="amount" class="form-label">
                          Amount <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control" id="amount" placeholder="Enter Amount"
                          required>
                      </div>
                    </div>

                    <!-- Remark -->
                    <div class="mb-3">
                      <label for="remark" class="form-label">Remark</label>
                      <input type="text" class="form-control" id="remark" placeholder="Enter remark">
                    </div>

                    <!-- Non-GST -->
                    <div class="form-check mb-3">
                      <input class="form-check-input" type="checkbox" id="nonGst">
                      <label class="form-check-label" for="nonGst">
                        Non-GST
                      </label>
                    </div>
                    <div class="d-flex justify-content-center">
                      <button type="submit" class="btn btn-dark p-1 rounded-1">Save</button>
                      <!-- <button type="button" class="btn btn-dark">Save & Print</button> -->
                    </div>
                  </form>

                </div>





              </div>
            </div>
          </div>
        </div>




        <!-- Membership Modal -->
        <div class="modal fade" id="SelectMembership" tabindex="-1" aria-labelledby="membershipLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content rounded-3">
              <div class="modal-header p-2 px-3">
                <h5 class="modal-title" id="membershipLabel">Membership</h5>
                <button type="button" class="btn-close fs-8" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div>
                  <select class="form-select" id="membershipSelect">
                    <option selected="" disabled="">Select MemberShip</option>
                    <option value="basic">Basic</option>
                    <option value="premium">Premium</option>
                    <option value="vip">VIP</option>
                  </select>
                </div>
              </div>
              <div class="modal-footer p-2 px-3">
                <button type="button" class="btn btn-dark p-1 px-2  ">Add</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Coupon Modal -->
        <div class="modal fade" id="couponModal2" tabindex="-1" aria-labelledby="couponLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-2">
              <div class="modal-header p-2 px-3">
                <h5 class="modal-title" id="couponLabel">Coupon</h5>
                <button type="button" class="btn-close fs-8" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <table class="table mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Coupon Name</th>
                      <th>Coupon No.</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Sample Coupon</td>
                      <td>123456</td>
                    </tr>
                    <tr>
                      <td>Discount Offer</td>
                      <td>987654</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>







        <!-- Discard Sale Modal -->

        <div class="modal fade" id="discardModal" tabindex="-1" aria-hidden="true">

          <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content text-center">

              <div class="modal-header border-0">

                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>

              </div>

              <div class="modal-body">

                <div class="mb-3">

                  <div class="display-4" style="color: #1f95d3;">

                    <i class="bi bi-info-circle" style="font-style: normal;"></i>

                  </div>

                </div>

                <h4 class="mb-4 text-secondary">Discard Sale?</h4>

                <div class="d-flex justify-content-center gap-3">

                  <button class="btn btn-primary" style="background-color: #1f95d3;">

                    <i class="bi bi-hand-thumbs-up me-1"></i> OK!

                  </button>

                  <button class="btn btn-secondary" data-bs-dismiss="modal">

                    <i class="bi bi-hand-thumbs-down"></i>

                  </button>

                </div>

              </div>

            </div>

          </div>

        </div>


        <!-- Add Contact Modal -->

        <div class="modal fade" id="addContactModal" tabindex="-1" aria-labelledby="addContactModalLabel" aria-hidden="true">

          <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content">

              <form id="addContactForm">
                @csrf

                <div class="modal-header py-2">

                  <h5 class="modal-title">New Customer</h5>

                  <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>



                <div class="modal-body pt-2 pb-1">

                  <div class="row g-2">

                    <!-- Name -->

                    <div class="col-md-4">

                      <label class="form-label">Name *</label>

                      <input type="text" class="form-control form-control-sm" name="name" value="Walk in" required>

                    </div>



                    <!-- Mobile with validation -->

                    <div class="col-md-4">

                      <label class="form-label">Mobile No. *</label>

                      <div class="input-group input-group-sm">

                        <span class="input-group-text">+91</span>

                        <input type="text" class="form-control" id="mobileInput" name="mobile" required>

                        <a href="#" class="input-group-text text-primary" style="text-decoration: underline;">Verify</a>

                      </div>

                      <small id="mobileError" class="text-danger d-none">Mobile number not valid</small>

                    </div>



                    <!-- WhatsApp -->

                    <div class="col-md-4">

                      <label class="form-label">WhatsApp No.</label>

                      <div class="input-group input-group-sm">

                        <span class="input-group-text">+91</span>

                        <input type="text" class="form-control" name="whatsapp">

                      </div>

                    </div>



                    <!-- DOB & Anniversary -->

                    <div class="col-md-4">

                      <label class="form-label">Date of Birth</label>

                      <input type="date" class="form-control form-control-sm" name="dob">

                    </div>



                    <div class="col-md-4">

                      <label class="form-label">Anniversary Date</label>

                      <input type="date" class="form-control form-control-sm" name="anniversary">

                    </div>



                    <div class="col-md-4">

                      <label class="form-label">Email</label>

                      <input type="email" class="form-control form-control-sm" name="email" placeholder="Email Address">

                    </div>



                    <!-- Address -->

                    <div class="col-md-6">

                      <label class="form-label">Address Line 1</label>

                      <input type="text" class="form-control form-control-sm" name="address1">

                    </div>



                    <!-- Country, State, City -->

                    <div class="col-md-2">

                      <label class="form-label">Country</label>

                      <select class="form-select form-select-sm" name="country">

                        <option selected>India</option>

                      </select>

                    </div>



                    <div class="col-md-2">

                      <label>Select State<span class="text-danger"></span></label>

                      <div class="input-group">

                        <select id="state-select" class="form-select border-end-0" name="state">

                          <option value="">-- Select State --</option>

                          <option value="AndhraPradesh">Andhra Pradesh</option>

                          <option value="ArunachalPradesh">Arunachal Pradesh</option>

                          <option value="Assam">Assam</option>

                          <option value="Bihar">Bihar</option>

                          <option value="Chhattisgarh">Chhattisgarh</option>

                          <option value="Goa">Goa</option>

                          <option value="Gujarat">Gujarat</option>

                          <option value="Haryana">Haryana</option>

                          <option value="HimachalPradesh">Himachal Pradesh</option>

                          <option value="Jharkhand">Jharkhand</option>

                          <option value="Karnataka">Karnataka</option>

                          <option value="Kerala">Kerala</option>

                          <option value="MadhyaPradesh">Madhya Pradesh</option>

                          <option value="Maharashtra">Maharashtra</option>

                          <option value="Manipur">Manipur</option>

                          <option value="Meghalaya">Meghalaya</option>

                          <option value="Mizoram">Mizoram</option>

                          <option value="Nagaland">Nagaland</option>

                          <option value="Odisha">Odisha (Orissa)</option>

                          <option value="Punjab">Punjab</option>

                          <option value="Rajasthan">Rajasthan</option>

                          <option value="Sikkim">Sikkim</option>

                          <option value="TamilNadu">Tamil Nadu</option>

                          <option value="Telangana">Telangana</option>

                          <option value="Tripura">Tripura</option>

                          <option value="UttarPradesh">Uttar Pradesh</option>

                          <option value="Uttarakhand">Uttarakhand</option>

                          <option value="WestBengal">West Bengal</option>

                        </select>

                        <span class="input-group-text bg-white px-2 border-start-0">

                          <i class="bi bi-x-lg fs-6"></i>

                        </span>

                      </div>

                    </div>



                    <div class="col-md-2">

                      <label>Select City<span class="text-danger"></span></label>

                      <div class="input-group">

                        <select id="city-select" class="form-select border-end-0" name="city">

                          <option selected disabled>Select City</option>

                          <option>Mohali</option>

                        </select>

                        <span class="input-group-text bg-white px-2 border-start-0">

                          <i class="bi bi-x-lg fs-6"></i>

                        </span>

                      </div>

                    </div>



                    <div class="col-md-2">

                      <label class="form-label">Pin Code</label>

                      <input type="text" class="form-control form-control-sm" name="pincode">

                    </div>



                    <!-- GST -->

                    <div class="col-md-3">

                      <label class="form-label">GST Type</label>

                      <select class="form-select form-select-sm" name="gst_type" id="gstTypeSelect">

                        <option value="">Select GST Type</option>

                        <option value="UnRegistered" selected>UnRegistered</option>

                        <option value="Registered Regular">Registered Regular</option>

                        <option value="Registered Composition">Registered Composition</option>

                        <option value="Input Service Distributor">Input Service Distributor</option>

                        <option value="E-Commerce Operator">E-Commerce Operator</option>

                      </select>



                    </div>



                    <div class="col-md-3">

                      <label class="form-label">GSTIN</label>

                      <input type="text" class="form-control form-control-sm" name="gstin">

                    </div>

                  </div>

                </div>



                <div class="modal-footer py-2">

                  <button type="submit" class="btn btn-dark btn-sm px-4">Save</button>

                </div>

              </form>

            </div>

          </div>

        </div>



        <div id="payLaterModal" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);

  background-color: white; border-radius: 8px; width: 300px; box-shadow: 0 0 10px rgba(0,0,0,0.3); z-index: 9999; font-family: sans-serif;">



          <!-- Header -->

          <div style="background-color: black; color: white; padding: 10px 15px; border-top-left-radius: 8px; border-top-right-radius: 8px;

    display: flex; justify-content: space-between; align-items: center;">

            <strong>Invoice Amount : <span id="payLaterInvoiceAmount">1999</span></strong>

            <span onclick="closePayLaterModal()" style="cursor: pointer; font-size: 18px;">&times;</span>

          </div>



          <!-- Body -->

          <div style="padding: 15px;">

            <label for="payLaterTerms">Payment Terms</label><br>

            <select id="payLaterTerms" onchange="updatePayLaterDueDate()" style="width: 100%; padding: 6px; margin: 10px 0;">

              <option value="7">7 Days</option>

              <option value="15">15 Days</option>

              <option value="30">30 Days</option>

            </select>



            <label for="payLaterDueDate">Due Date</label><br>

            <input type="date" id="payLaterDueDate" readonly style="width: 100%; padding: 6px; margin: 10px 0;">



            <label>Send Reminder</label><br>

            <input type="radio" name="payLaterReminder" id="payLaterReminderYes" value="yes" checked> Yes

            <input type="radio" name="payLaterReminder" id="payLaterReminderNo" value="no"> No

          </div>



          <!-- Footer -->

          <div style="background-color: black; padding: 10px; text-align: center; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">

            <button onclick="proceedPayLater()" style="background: none; color: white; border: none; font-weight: bold; cursor: pointer;">

              Proceed to Print

            </button>

          </div>

        </div>





        <!-- Request Callback modal -->
        <div class="modal fade" id="callbackModal" tabindex="-1" aria-labelledby="callbackModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content p-3 rounded-0">
              <div class="modal-header border-0 pb-0 pt-1">
                <h4 class="modal-title w-100 text-center fs-3 fw-medium" id="callbackModalLabel">Talk To Our Expert</h4>
                <button type="button"
                  class="opacity-100 d-flex justify-content-center align-items-center border-0 rounded-circle"
                  data-bs-dismiss="modal" aria-label="Close"
                  style="position: absolute;right: -14px;top: -13px;background-color: #00a6ff;color: white;width: 30px;height: 30px;">
                  <i class="fa-solid fa-xmark"></i></button>
              </div>
              <div class="text-center mb-3">
                <p class="mb-0 fs-5">Fill In Your Info - We'll Reach Out Shortly</p>
              </div>
              <div class="modal-body pt-0">
                <form>
                  <div class="mb-3">
                    <label for="businessName" class="form-label">Business Name</label>
                    <input type="text" class="form-control" id="businessName" value="Swimming Pool Kurukshetra" disabled>
                  </div>
                  <div class="mb-3">
                    <label for="contactName" class="form-label">Contact Name</label>
                    <input type="text" class="form-control" id="contactName" value="Swimming Pool Kurukshetra">
                  </div>
                  <div class="mb-3">
                    <label for="contactNo" class="form-label">Contact No.</label>
                    <input type="tel" class="form-control" id="contactNo" value="9729336491">
                  </div>
                  <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control" id="notes" placeholder="Notes"></textarea>
                  </div>
                  <button type="submit" class="btn btn-info text-white w-100">Submit</button>
                </form>
              </div>
            </div>
          </div>
        </div>





        <!-- hold bill modal -->
        <!-- Right Side Offcanvas Modal -->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="holdBillModal">
          <!-- Header with black background -->
          <div class="offcanvas-header bg-black text-white">
            <h5 class="offcanvas-title">On Hold</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
          </div>

          <!-- Body -->
          <div class="offcanvas-body">
            <!-- Search + Counter -->
            <div class="d-flex align-items-center mb-3">
              <div class="input-group me-2">
                <input type="text" class="form-control" placeholder="Search">
                <button class="btn btn-outline-secondary bg-dark" type="button">
                  <img src="assets\images\incriment.png" alt="" height="11" width="10">
                </button>
              </div>
              <!-- Counter -->

            </div>

            <!-- Hold Data Area -->
            <div id="holdData" class="text-center text-muted">
              No Data Available
            </div>
          </div>
        </div>






        <!-- Payments Modal -->
        <div class="modal fade" id="paymentsModal" tabindex="-1" aria-labelledby="paymentsModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="paymentsModalLabel">Payments</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">
                <div class="d-flex align-items-center mb-3">
                  <div class="form-check me-3">
                    <input class="form-check-input" type="radio" name="paymentType" id="payments_receipt" checked>
                    <label class="form-check-label" for="payments_receipt">Receipt</label>
                  </div>
                  <div class="form-check me-3">
                    <input class="form-check-input" type="radio" name="paymentType" id="payments_payment">
                    <label class="form-check-label" for="payments_payment">Payment</label>
                  </div>
                  <div class="form-check me-3">
                    <input class="form-check-input" type="radio" name="paymentType" id="payments_expense">
                    <label class="form-check-label" for="payments_expense">Expense</label>
                  </div>
                  <input type="text" class="form-control ms-auto search-input" placeholder="Search List...">
                </div>

                <div class="tab-container">
                  <div id="payments_receipt_tab">
                    <div class="table-responsive">
                      <!-- Receipt Table -->
                      <table id="receiptTable" class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                          <tr>
                            <th>#</th>
                            <th>Receipt No.</th>
                            <th>Customer Name</th>
                            <th>Mode</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Created By</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>1</td>
                            <td><a href="#" class="tablea">PAY247</a></td>
                            <td>anmika</td>
                            <td>Cash</td>
                            <td>AgainstBill</td>
                            <td>28/05/2025</td>
                            <td>2099.00</td>
                            <td>Swimming Pool Kurukshetra</td>
                            <td>
                              <div class="dropdown d-inline-block">
                                <span class="action-dots px-2" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                  aria-expanded="false">
                                  ⋮
                                </span>

                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                  <li><a class="dropdown-item" href="#">Print PDF</a></li>
                                </ul>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td>2</td>
                            <td><a href="#" class="tablea">PAY247</a></td>
                            <td>Walk in Ritish</td>
                            <td>Cash</td>
                            <td>AgainstBill</td>
                            <td>28/05/2025</td>
                            <td>2099.00</td>
                            <td>Swimming Pool Kurukshetra</td>
                            <td>
                              <div class="dropdown d-inline-block">
                                <span class="action-dots px-2" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                  aria-expanded="false">
                                  ⋮
                                </span>

                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                  <li><a class="dropdown-item" href="#">Print PDF</a></li>
                                </ul>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td>3</td>
                            <td><a href="#" class="tablea">PAY247</a></td>
                            <td>Walk in Arsh</td>
                            <td>Cash</td>
                            <td>AgainstBill</td>
                            <td>28/05/2025</td>
                            <td>2099.00</td>
                            <td>Swimming Pool Kurukshetra</td>
                            <td>
                              <div class="dropdown d-inline-block">
                                <span class="action-dots px-2" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                  aria-expanded="false">
                                  ⋮
                                </span>

                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                  <li><a class="dropdown-item" href="#">Print PDF</a></li>
                                </ul>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td>4</td>
                            <td><a href="#" class="tablea">PAY247</a></td>
                            <td>Walk in Ankit</td>
                            <td>Cash</td>
                            <td>AgainstBill</td>
                            <td>28/05/2025</td>
                            <td>2099.00</td>
                            <td>Swimming Pool Kurukshetra</td>
                            <td>
                              <div class="dropdown d-inline-block">
                                <span class="action-dots px-2" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                  aria-expanded="false">
                                  ⋮
                                </span>

                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                  <li><a class="dropdown-item" href="#">Print PDF</a></li>
                                </ul>
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>

                      <!-- Payment Table -->
                      <table id="paymentTable" class="table table-bordered align-middle text-center d-none">
                        <thead class="table-light">
                          <tr>
                            <th>#</th>
                            <th>Payment No</th>
                            <th>Supplier Name</th>
                            <th>Payment Mode</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Created By</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td colspan="7">No data available in table</td>
                          </tr>
                        </tbody>
                      </table>

                      <!-- Expense Table -->
                      <table id="expenseTable" class="table table-bordered align-middle text-center d-none">
                        <thead class="table-light">
                          <tr>
                            <th>Sr. No.</th>
                            <th>Expense No.</th>
                            <th>Expense Date</th>
                            <th>Party Name</th>
                            <th>Total</th>
                            <th>Created By</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td colspan="7">No data available in table</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>

                  <div id="payments_payment_tab" style="display: none;">
                    <h1>Payments Tab</h1>
                  </div>
                  <div id="payments_expense_tab" style="display: none;">
                    <h1>Expense Tab</h1>
                  </div>

                </div>

                <script>
                  const tabs = {
                    payments_receipt: "payments_receipt_tab",
                    payments_payment: "payments_payment_tab",
                    payments_expense: "payments_expense_tab",
                  };

                  Object.keys(tabs).forEach(id => {
                    document.getElementById(id).addEventListener("change", () => {
                      // Hide all tabs
                      Object.values(tabs).forEach(tabId => {
                        document.getElementById(tabId).style.display = "none";
                      });

                      // Show the selected tab
                      document.getElementById(tabs[id]).style.display = "block";
                    });
                  });
                </script>


                <nav>
                  <ul class="pagination justify-content-end">
                    <li class="page-item disabled"><a class="page-link">‹</a></li>
                    <li class="page-item active"><a class="page-link bg-primary-custom" href="#">1</a></li>
                    <li class="page-item"><a class="page-link tablea" href="#">2</a></li>
                    <li class="page-item"><a class="page-link tablea" href="#">3</a></li>
                    <li class="page-item"><a class="page-link tablea" href="#">4</a></li>
                    <li class="page-item"><a class="page-link tablea" href="#">5</a></li>
                    <li class="page-item"><a class="page-link tablea" href="#">…</a></li>
                    <li class="page-item"><a class="page-link tablea" href="#">26</a></li>
                    <li class="page-item"><a class="page-link" href="#">›</a></li>
                  </ul>
                </nav>
                <div class="text-start small">Showing 1 to 10 of 256 entries</div>
              </div>
            </div>
          </div>
        </div>
        <!-- modal end -->





        <!-- Bootstrap Modal -->
        <div class="modal fade" id="creditNoteModal" tabindex="-1" aria-labelledby="creditNoteModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-2">
              <div class="modal-header">
                <h5 class="modal-title" id="creditNoteModalLabel">Credit Note Details</h5>
                <button type="button" class="btn-close fs-8" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">

                <div class="d-flex justify-content-between mb-3">
                  <div class="d-flex align-items-center">
                    <label for="entriesSelect" class="form-label me-2 mb-0">Display</label>
                    <select class="form-select w-auto" id="entriesSelect">
                      <option>10</option>
                      <option>25</option>
                      <option>50</option>
                    </select>
                  </div>
                  <div class="d-flex align-items-center">
                    <label for="searchInput" class="form-label me-2 mb-0">Search:</label>
                    <input type="text" class="form-control w-auto" id="searchInput" />
                  </div>
                </div>

                <table class="table table-bordered table-striped">
                  <thead class="table-light">
                    <tr>
                      <th>Sr. No.</th>
                      <th>Credit Note No.</th>
                      <th>Date</th>
                      <th>Customer Name</th>
                      <th>Total Amount</th>
                      <th>Credits Used</th>
                      <th>Credits Remaining</th>
                      <th>Created By</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td colspan="9" class="text-center">No data available in table</td>
                    </tr>
                  </tbody>
                </table>

                <div class="d-flex justify-content-between align-items-center">
                  <div>Showing 0 to 0 of 0 entries</div>
                  <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary rounded-0 btn-sm">&lt;</button>
                    <button class="btn btn-outline-secondary rounded-0 btn-sm">&gt;</button>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>






        <!-- order modal -->
        <div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">POS Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">
                <!-- Table Header -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div>
                    <label for="entries">Display</label>
                    <select id="entries" class="form-select form-select-sm d-inline-block w-auto ms-2">
                      <option selected>10</option>
                      <option>25</option>
                      <option>50</option>
                    </select>
                  </div>
                  <div>
                    <label for="search" class="me-2">Search:</label>
                    <input type="text" class="form-control form-control-sm d-inline-block w-auto" id="search">
                  </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                  <table class="table table-bordered table-hover table-sm text-center">
                    <thead class="table-light">
                      <tr>
                        <th>Sr. No.</th>
                        <th>Invoice No</th>
                        <th>Date</th>
                        <th>Customer Name</th>
                        <th>Customer Mo.Number</th>
                        <th>Total Amount</th>
                        <th>Due Amount</th>
                        <th>Order Type</th>
                        <th>Payment Mode</th>
                        <th>Created By</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- Sample rows (replace with dynamic rows as needed) -->
                      <tr>
                        <td>1</td>
                        <td><a href="" class="tablea">ORD1299</a></td>
                        <td>19/06/2025</td>
                        <td><a href="" class="tablea">SAMAR</a></td>
                        <td>+91-9812257609</td>
                        <td>3198.00</td>
                        <td>0.00</td>
                        <td>walkin</td>
                        <td>card</td>
                        <td>Swimming Pool Kurukshetra</td>
                        <td><img src="assets\images\edit_icon.png" alt="edit" width="12px"><i
                            class="fa-solid fa-file ms-2 fs-7 text-secondary"></i></td>
                      </tr>
                      <!-- More rows... -->
                      <tr>
                        <td>1</td>
                        <td><a href="" class="tablea">ORD1299</a></td>
                        <td>19/06/2025</td>
                        <td><a href="" class="tablea">SAMAR</a></td>
                        <td>+91-9812257609</td>
                        <td>3198.00</td>
                        <td>0.00</td>
                        <td>walkin</td>
                        <td>card</td>
                        <td>Swimming Pool Kurukshetra</td>
                        <td><i class="fa-solid fa-file ms-2 fs-7 text-secondary"></i></td>
                      </tr>
                      <tr>
                        <td>1</td>
                        <td><a href="" class="tablea">ORD1299</a></td>
                        <td>19/06/2025</td>
                        <td><a href="" class="tablea">SAMAR</a></td>
                        <td>+91-9812257609</td>
                        <td>3198.00</td>
                        <td>0.00</td>
                        <td>walkin</td>
                        <td>card</td>
                        <td>Swimming Pool Kurukshetra</td>
                        <td><i class="fa-solid fa-file ms-2 fs-7 text-secondary"></i></td>
                      </tr>
                      <tr>
                        <td>1</td>
                        <td><a href="" class="tablea">ORD1299</a></td>
                        <td>19/06/2025</td>
                        <td><a href="" class="tablea">SAMAR</a></td>
                        <td>+91-9812257609</td>
                        <td>3198.00</td>
                        <td>0.00</td>
                        <td>walkin</td>
                        <td>card</td>
                        <td>Swimming Pool Kurukshetra</td>
                        <td><i class="fa-solid fa-file ms-2 fs-7 text-secondary"></i></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>


        <div class="modal fade" id="newProductModal" tabindex="-1" aria-labelledby="newProductLabel" aria-hidden="true">
          <div class="modal-dialog modal-md z-3">
            <div class="modal-content rounded-2">
              <div class="modal-header p-2 px-3">
                <h5 class="modal-title fw-medium" id="newProductLabel">New Product</h5>
                <button type="button" class="btn-close fs-8" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form>
                  <div class="row mb-3">
                    <div class="col  validates position-relative">
                      <label class="form-label">Item Code/Barcode</label>
                      <input type="text" class="form-control" placeholder="Item Code/Barcode" id="itemCode" required>
                    </div>
                    <div class="col  validates position-relative">
                      <label class="form-label">Product Name</label>
                      <input type="text" class="form-control" required>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <div class="col-4 validates position-relative">
                      <label class="form-label">Select Category</label>
                      <select class="form-select select2Dropdown" id="SelectCategory" required>
                        <option>1Select Category</option>
                        <option>2Select Category</option>
                        <option>3Select Category</option>
                        <option>4Select Category</option>
                        <option>5Select Category</option>
                      </select>
                    </div>
                    <div class="col-4  validates position-relative">
                      <label class="form-label">Select Sub Category</label>
                      <select class="form-select select2Dropdown" id="SelectSubCategory">
                        <option selected>Select Sub Category</option>
                      </select>
                    </div>
                    <div class="col-4  validates position-relative">
                      <label class="form-label">Select Brand</label>
                      <select class="form-select select2Dropdown" id="selectBrand">
                        <option selected>Select Brand</option>
                      </select>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <div class="col-4  validates position-relative">
                      <label class="form-label">Select Sub Brand</label>
                      <select class="form-select select2Dropdown" id="SelectSubBrand">
                        <option selected>Select Sub Brand</option>
                      </select>
                    </div>
                    <div class="col-4  validates position-relative">
                      <label class="form-label">Select UOM</label>
                      <select class="form-select select2Dropdown validates position-relative" id="SelectUOM">
                        <option selected>Select Unit Of Measurement</option>
                      </select>
                    </div>
                    <div class="col-4  validates position-relative">
                      <label class="form-label">HSN Code</label>
                      <input type="number" class="form-control" placeholder="HSN Code" id="HSNCode" required>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <div class="col-4  validates position-relative">
                      <label class="form-label">Select Tax</label>
                      <select class="form-select select2Dropdown">
                        <option selected>Select Tax</option>
                      </select>
                    </div>
                  </div>

                  <div class="row m-0">

                    <div class="mb-3 col-6 form-check">
                      <input type="checkbox" class="form-check-input" checked>
                      <label class="form-check-label">Sales Tax Including</label>
                    </div>
                    <div class="mb-3 col-6 form-check">
                      <input type="checkbox" class="form-check-input">
                      <label class="form-check-label">Purchase Tax Including</label>
                    </div>
                    <div class="mb-3 col-6 form-check">
                      <input type="checkbox" class="form-check-input" checked>
                      <label class="form-check-label">Manage Multiple Batch</label>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <div class="col">
                      <label class="form-label">Purchase Price</label>
                      <input type="number" step="0.01" class="form-control" value="2.00">
                    </div>
                    <div class="col">
                      <label class="form-label">Landing Cost</label>
                      <input type="number" step="0.01" class="form-control" value="2.00" disabled>
                    </div>
                    <div class="col">
                      <label class="form-label">MRP</label>
                      <input type="number" step="0.01" class="form-control" value="2.00">
                    </div>
                  </div>

                  <div class="row mb-3">
                    <div class="col">
                      <label class="form-label m-0 mb-2 d-block w-100">Discount</label>
                      <div class="d-flex align-items-center">
                        <button type="button" class="btn bg-black text-white rounded-0 rounded-start p-1 px-2"
                          onclick="event.target.innerText = event.target.innerText === '₹' ? '%' : '₹'">₹</button>
                        <input type="number" step="0.01" class="form-control rounded-0 rounded-end" value="0.00">
                      </div>
                    </div>
                    <div class="col">
                      <label class="form-label">Selling Price</label>
                      <input type="number" step="0.01" class="form-control" value="2.00">
                    </div>
                    <div class="col">
                      <label class="form-label">Opening Quantity</label>
                      <input type="number" class="form-control" placeholder="Quantity">
                    </div>
                  </div>

                  <div class="text-center">
                    <button type="submit" class="btn btn-dark py-1 rounded-1">Submit</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>






      </div>











    </div>

  </div>



  <!-- Modal add payment-->

  <!-- <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

      <div class="modal-content">

        <div class="modal-header">

          <h5 class="modal-title">Payment</h5>

          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

        </div>

        <div class="modal-body">





          <div class="mb-3">

            <label class="form-label">Select Voucher Type</label>

            <div>

              <div class="form-check form-check-inline">

                <input class="form-check-input" type="radio" name="voucherType" id="sales" checked>

                <label class="form-check-label" for="sales">Sales</label>

              </div>

              <div class="form-check form-check-inline">

                <input class="form-check-input" type="radio" name="voucherType" id="purchase">

                <label class="form-check-label" for="purchase">Purchase</label>

              </div>

              <div class="form-check form-check-inline">

                <input class="form-check-input" type="radio" name="voucherType" id="expense">

                <label class="form-check-label" for="expense">Expense</label>

              </div>

            </div>

          </div>





          <div class="mb-3">

            <label class="form-label">Select Payment Type</label>

            <div>

              <div class="form-check form-check-inline">

                <input class="form-check-input" type="radio" name="paymentType" id="advance">

                <label class="form-check-label" for="advance">Advance Payment</label>

              </div>

              <div class="form-check form-check-inline">

                <input class="form-check-input" type="radio" name="paymentType" id="bill" checked>

                <label class="form-check-label" for="bill">Against Bill</label>

              </div>

            </div>

          </div>





          <div class="row mb-3">

            <div class="col-md-6">

              <label class="form-label">Select Party Name<span class="text-danger">*</span></label>

              <input type="text" class="form-control" placeholder="Search Party" required>

            </div>

            <div class="col-md-6">

              <label class="form-label">Select Sales<span class="text-danger">*</span></label>

              <input type="text" class="form-control" placeholder="Select Sales" required>

            </div>

          </div>





          <div class="mb-3">

            <label class="form-label">Payment Mode<span class="text-danger">*</span></label>

            <input type="text" class="form-control" placeholder="Payment" required>

          </div>





          <div class="row mb-3">

            <div class="col-md-4">

              <label class="form-label fw-bold text-black">Total Payment</label>

              <input type="text" class="form-control border border-secondary-subtle" readonly value="₹ 0.00">

            </div>

            <div class="col-md-4">

              <label class="form-label fw-bold text-black">Paid Amount</label>

              <input type="text" class="form-control border border-secondary-subtle" readonly value="₹ 0.00">

            </div>

            <div class="col-md-4">

              <label class="form-label fw-bold text-black">Pending Amount</label>

              <input type="text" class="form-control border border-secondary-subtle" readonly value="₹ 0.00">

            </div>

          </div>



          <div class="row mb-3">

            <div class="col-md-6">

              <label class="form-label">Kasar</label>

              <input type="number" step="0.01" class="form-control" value="0.00">

            </div>

            <div class="col-md-6">

              <label class="form-label">Amount<span class="text-danger">*</span></label>

              <input type="number" step="0.01" class="form-control" value="0.00" required>

            </div>

          </div>





          <div class="mb-3">

            <label class="form-label">Remark</label>

            <input type="text" class="form-control" placeholder="Remark">

          </div>



        </div>



      </div>

    </div>

  </div> -->

  <!-- modal end  -->





  <!-- Additional Charges Section -->

  {{-- fa-cubes modal starts here  --}}

  <div class="offcanvas offcanvas-end" tabindex="-1" id="productOffcanvas"

    aria-labelledby="productOffcanvasLabel" style="width: 600px;">

    <div class="offcanvas-header bg-dark text-white">

      <h5 class="offcanvas-title" id="productOffcanvasLabel">Product List</h5>

      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"

        aria-label="Close"></button>

    </div>

    <div class="offcanvas-body">



      {{-- Dropdown with form --}}

      <form method="GET" action="{{ route('pos_create') }}">

        <select class="form-select mb-3" name="category" onchange="this.form.submit()">

          <option disabled selected>Select Category</option>

          @foreach($categories as $category)

          <option value="{{ $category->id }}" {{ ($selectedCategory == $category->id) ? 'selected' : '' }}>

            {{ $category->category_name }}

          </option>

          @endforeach

        </select>

      </form>



      {{-- Products --}}

      <div class="row" id="productContainer">

        @if(count($products))

        @foreach($products as $product)

        <div class="col-6 col-md-4 mb-3">

          <div class="border p-3 text-center rounded shadow-sm">

            <strong>{{ $product->print_name }}</strong>

            <div>Price:{{ number_format($product->mrp, 2) }}₹</div>

          </div>

        </div>

        @endforeach

        @else

        <div class="text-center text-muted">No Products Found</div>

        @endif

      </div>



    </div>

  </div>






  <!-- Add modal -->


  <!-- Button trigger modal -->
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newProductModal">
    Add New Product
  </button>

  <!-- Modal -->
  <!-- Modal -->


  <!-- Bootstrap JS -->
  <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->







</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>

<script>
  $(document).ready(function() {
    $('#salesman').select2({
      placeholder: "Select a city",
      allowClear: true
    });
  });
</script>

<script>
  window.addEventListener("resize", function() {
    refresh_graphs();
  });

  function refresh_graphs() {
    let sidebar = document.querySelector(".sidebar");
    let sss = document.querySelector(".sss");
    let nav = document.querySelector(".upper_nav");
    let computedWidth = window.getComputedStyle(sidebar).width;

    function repeatFunctionWithInterval(intervalInSeconds, durationInSeconds) {
      const intervalMs = intervalInSeconds * 1000;
      const durationMs = durationInSeconds * 1000;
      const startTime = performance.now();

      const intervalId = setInterval(() => {
        let computedWidth = window.getComputedStyle(sidebar).width;
        // sss.style.paddingLeft = computedWidth;
        // nav.style.marginLeft = computedWidth;
        // nav.style.width = `calc(100% - ${computedWidth})`;
        nav.style.width = '100%';
        console.log("hi");
      }, intervalMs);

      setTimeout(() => {
        clearInterval(intervalId);
        console.log("Repeating function completed.");
      }, durationMs);
    }

    // Example usage:
    function myFunction() {
      console.log("Function executed.");
    }

    repeatFunctionWithInterval(0.01, 1.5);
  }

  refresh_graphs();







  const mediaQuery = window.matchMedia("(max-width: 1100px)");

  function handleMediaQueryChange(e) {
    if (e.matches) {
      // The media query is active (screen width is 1100px or less)
      // colapse_sidebar();/
    } else {
      console.log("Screen is greater than 1100px. Media query is inactive.");
      // open_sidebar();
    }
  }

  // 1. Add the event listener for changes to the media query state
  mediaQuery.addEventListener("change", handleMediaQueryChange);

  // 2. Call the function once initially to check the current state on page load
  handleMediaQueryChange(mediaQuery);

  // You can test this by resizing your browser window.






  const sidebar = document.getElementById('sidebar');
  const sidebarBody = document.getElementById('sidebarBody');
  let hoverExpanded = false;

  function toggleSidebar() {
    console.log("Sidebar toggled");
    if (sidebar.classList.contains('hover-expand')) {
      sidebar.classList.remove('hover-expand');
      sidebar.classList.add('collapsed');
    } else {
      sidebar.classList.toggle('collapsed');
    }
    refresh_graphs();
    if (sidebar.classList.contains('collapsed')) {
      close_all_menues();
    }
  }

  sidebarBody.addEventListener('mouseenter', () => {
    refresh_graphs();
    if (sidebar.classList.contains('collapsed')) {
      sidebar.classList.remove('collapsed');
      sidebar.classList.add('hover-expand');
      hoverExpanded = true;
    }
  });

  sidebar.addEventListener('mouseleave', () => {
    refresh_graphs();
    if (hoverExpanded) {
      sidebar.classList.add('collapsed');
      sidebar.classList.remove('hover-expand');
      hoverExpanded = false;
      close_all_menues();
    }
  });


  const toggleLinks = sidebar.querySelectorAll('[data-bs-toggle="collapse"]');
  toggleLinks.forEach(link => {
    const targetSelector = link.getAttribute('href') || link.getAttribute('data-bs-target');
    const submenu = sidebar.querySelector(targetSelector);
    const arrowIcon = link.querySelector('.toggle-icon');

    if (submenu && arrowIcon) {
      submenu.addEventListener('show.bs.collapse', () => {
        arrowIcon.classList.add('rotate');
      });

      submenu.addEventListener('hide.bs.collapse', () => {
        arrowIcon.classList.remove('rotate');
      });
    }
  });

  function close_all_menues() {
    let count = 0;

    function run() {
      console.log('count ' + count);
      const collapses = sidebar.querySelectorAll('.collapse');
      collapses.forEach(el => {
        const instance = bootstrap.Collapse.getOrCreateInstance(el, {
          toggle: false
        });
        instance.hide();
      });

      count++;
      if (count < 5) {
        setTimeout(run, 150);
      }
    }

    run();
  }




  // You can test this by resizing your browser window.

  // modals

  function showCreditNoteModal() {

    const modal = document.getElementById("creditNoteModal");

    modal.classList.remove("d-none");

    modal.classList.add("d-block", "show");

  }



  function hideCreditNoteModal() {

    const modal = document.getElementById("creditNoteModal");

    modal.classList.remove("d-block", "show");

    modal.classList.add("d-none");

  }



  //sidebarend 





  $(document).ready(function() {

    // ✅ Setup CSRF token for all AJAX

    $.ajaxSetup({

      headers: {

        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

      }

    });



    let whatsappManuallyEdited = false;



    // ✅ Initialize Select2 with Walk-in Customer as preselected

    $('#userSelect').select2({

      placeholder: 'Select Customer',

      minimumInputLength: 1,

      ajax: {

        url: '{{ route("test_search") }}',

        dataType: 'json',

        delay: 250,

        data: function(params) {

          return {
            q: params.term
          };

        },

        processResults: function(data) {

          let results = $.map(data, function(item) {

            return {

              id: item.id,

              first_name: item.first_name,

              last_name: item.last_name,

              phone: item.mobile_no,

              text: item.company_name

            };

          });



          // ✅ Push Add New Contact to end

          //   results.push({

          //     id: '__add_new__',

          //     text: '➕ Add New Contact',

          //     is_add_option: true

          //   });
          results.push({
            id: '__add_new__',
            text: '➕ Add New Contact',
            is_add_option: true,
            element: $('<span class="add-new-contact"></span>')[0]
          });



          return {
            results: results
          };

        },

        cache: true

      },

      templateResult: formatUser,

      templateSelection: formatUserSelection,

      escapeMarkup: function(markup) {
        return markup;
      }

    });



    // ✅ Set initial selection as Walk-in Customer

    const walkInOption = new Option('Walk-in Customer', 0, true, true);

    $('#userSelect').append(walkInOption).trigger('change');



    // ✅ Format dropdown items

    function formatUser(user) {

      if (user.is_add_option) return `<div class="text-primary">${user.text}</div>`;

      if (user.id == 0 || user.id === '0') return null; // Hide Walk-in from results



      return `

      <div>

        <small>${user.first_name || ''} ${user.last_name || ''}</small>

        <small> - ${user.phone || ''}</small><br>

        <small>Address: </small><small>${user.text || ''}</small>

      </div>

    `;

    }



    // ✅ Format selected value

    function formatUserSelection(user) {

      if (user.id === '__add_new__' || user.is_add_option) return 'Walk-in Customer';

      if (user.id == 0 || user.id === '0') return 'Walk-in Customer';

      return `${user.first_name || ''} ${user.last_name || ''}- ${user.phone || ''}`.trim();

    }



    // ✅ Handle Add Contact trigger

    $('#userSelect').on('select2:select', function(e) {

      const data = e.params.data;

      if (data.is_add_option || data.id === '__add_new__') {

        $('#addContactModal').modal('show');

        $('#userSelect').val('0').trigger('change'); // Reset to Walk-in

      }

    });



    // ✅ WhatsApp auto-fill

    $('input[name="whatsapp"]').on('input', function() {

      whatsappManuallyEdited = true;

    });



    $('#mobileInput').on('input', function() {

      const mobile = $(this).val();

      if (!whatsappManuallyEdited) {

        $('input[name="whatsapp"]').val(mobile);

      }



      const isValid = /^[6-9]\d{9}$/.test(mobile);

      $('#mobileError').toggleClass('d-none', isValid);

    });



    // ✅ Contact Form Submission

    $('#addContactForm').on('submit', function(e) {
      e.preventDefault();

      const mobile = $('#mobileInput').val();
      const isValid = /^[6-9]\d{9}$/.test(mobile);

      if (!isValid) {
        $('#mobileError').removeClass('d-none');
        return;
      }

      $.ajax({
        url: '{{ route("pos_storecontact") }}',
        type: 'POST',
        data: $(this).serialize(),
        success: function(response) {
          if (response.success && response.redirect) {
            // redirect to contact page
            window.location.href = response.redirect;
          }
        },
        error: function(xhr) {
          const errors = xhr.responseJSON?.errors || {
            error: ['Something went wrong.']
          };
          alert(Object.values(errors).flat().join('\n'));
        }
      });
    });




    // ✅ Manual open Add Contact Modal

    $('#selectCustomer').on('click', function() {

      $('#addContactModal').modal('show');

    });

  });
</script>

<script>
  const stateCityMap = {

    AndhraPradesh: ['Visakhapatnam', 'Vijayawada', 'Guntur', 'Nellore', 'Kurnool', 'Rajahmundry', 'Tirupati', 'Kadapa', 'Kakinada', 'Anantapur', 'Eluru', 'Ongole', 'Chittoor', 'Machilipatnam', 'Srikakulam', 'Vizianagaram', 'Tenali', 'Adoni', 'Madanapalle', 'Nandyal', 'Proddatur', 'Hindupur', 'Bhimavaram', 'Gudivada', 'Tadepalligudem', 'Narasaraopet', 'Dharmavaram', 'Guntakal', 'Tadipatri', 'Bapatla', 'Samalkot', 'Amalapuram', 'Markapur', 'Jaggaiahpet', 'Tanuku', 'Ponnur', 'Chilakaluripet', 'Rayachoti', 'Rajampet', 'Palacole', 'Repalle', 'Jammalamadugu', 'Vinukonda', 'Mangalagiri'],

    HimachalPradesh: ['Shimla', 'Dharamshala', 'Mandi', 'Solan', 'Kullu', 'Chamba', 'Una', 'Hamirpur', 'Bilaspur', 'Kangra', 'Palampur', 'Nahan', 'Sundernagar'],

    Kerala: ['Thiruvananthapuram', 'Kochi', 'Kozhikode', 'Kollam', 'Thrissur', 'Alappuzha', 'Kannur', 'Palakkad', 'Malappuram', 'Wayand', 'Kottayam', 'Idukki', 'Pathanamthitta', 'Kasargod', 'Ernakulam'],

    MadhyaPradesh: ['Indore', 'Bhopal', 'Jabalpur', 'Gwalior', 'Ujjain', 'Sagar', 'Ratlam', 'Rewa', 'Satna', 'Singrauli', 'Vidisha', 'Dewas', 'Chhindwara', 'Mandsaur', 'Morena', 'Sehore', 'Pithampur', 'Hoshangabad', 'Burhanpur', 'Khandwa', 'Narsinghpur', 'Neemuch'],

    Maharashtra: ['Mumbai', 'Pune', 'Nagpur', 'Nashik', 'Thane', 'Aurangabad', 'Solapur', 'Kalyan-Dombivli', 'Vasai-Virar', 'Kolhapur', 'Navi Mumbai', 'Ulhasnagar', 'Amravati', 'Nanded', 'Sangli-Miraj & Kupwad', 'Malegaon', 'Jalgaon', 'Akola', 'Bhusawal', 'Latur', 'Chandrapur', 'Jalna', 'Parbhani', 'Ahmednagar'],

    Manipur: ['Imphal', 'Thoubal', 'Lilong', 'Mayang Imphal', 'Kakching', 'Jiribam', 'Moreh', 'Bishnupur', 'Kangpokpi', 'Nongpok Sekmai'],

    Meghalaya: ['Shillong', 'Tura', 'Jowai', 'Nongstoin'],

    Mizoram: ['Aizawl', 'Lunglei', 'Serchhip', 'Champhai', 'Kolasib', 'Mamit', 'Lawngtlai', 'Saitual', 'Siaha', 'Hnahthial', 'Khawzawl'],

    Nagaland: ['Kohima', 'Dimapur', 'Mokokchung', 'Tuensang', 'Wokha', 'Zunheboto', 'Mon', 'Phek', 'Longleng', 'Kiphire', 'Noklak'],

    Odisha: ['Cuttack', 'Bhubaneswar', 'Rourkela', 'Berhampur', 'Sambalpur', 'Puri', 'Balasore', 'Baripada', 'Bhadrak', 'Jharsuguda', 'Jajpur', 'Keonjhar', 'Koraput', 'Dhenkanal', 'Nabarangpur', 'Malkangiri', 'Sundargarh', 'Angul', 'Mayurbhanj'],

    Rajasthan: ['Jaipur', 'Jodhpur', 'Udaipur', 'Kota', 'Bikaner', 'Ajmer', 'Alwar', 'Bharatpur', 'Sikar', 'Bhilwara', 'Tonk', 'Chittorgarh', 'Barmer', 'Jhalawar', 'Pali', 'Dholpur', 'Hanumangarh', 'Sawai Madhopur', 'Rajsamand', 'Nagaur', 'Banswara', 'Dungarpur'],

    Sikkim: ['Gangtok', 'Namchi', 'Gyalshing', 'Mangan', 'Pakyong', 'Rangpo'],

    TamilNadu: ['Chennai', 'Coimbatore', 'Madurai', 'Tiruchirappalli', 'Salem', 'Erode', 'Tirunelveli', 'Vellore', 'Thanjavur', 'Dindigul', 'Thoothukudi', 'Nagercoil', 'Karur', 'Ranipet', 'Tiruppur', 'Nagapattinam', 'Cuddalore', 'Villupuram', 'Kanchipuram', 'Kumbakonam'],

    Telangana: ['Hyderabad', 'Warangal', 'Nizamabad', 'Karimnagar', 'Ramagundam', 'Khammam', 'Mahbubnagar', 'Nalgonda', 'Suryapet', 'Adilabad', 'Jagtial', 'Kamareddy', 'Mancherial', 'Medak', 'Nagarkurnool', 'Sangareddy', 'Vikarabad', 'Yadadri Bhuvanagiri'],

    Tripura: ['Agartala', 'Udaipur', 'Dharmanagar', 'Kailashahar', 'Belonia', 'Ambassa', 'Dhalai', 'Teliamura'],

    UttarPradesh: ['Lucknow', 'Kanpur', 'Ghaziabad', 'Agra', 'Meerut', 'Varanasi', 'Allahabad (Prayagraj)', 'Bareilly', 'Aligarh', 'Moradabad', 'Saharanpur', 'Jhansi', 'Firozabad', 'Noida', 'Gorakhpur', 'Mathura', 'Muzaffarnagar', 'Shahjahanpur', 'Ayodhya', 'Rampur'],

    Uttarakhand: ['Dehradun', 'Haridwar', 'Roorkee', 'Haldwani', 'Rishikesh', 'Nainital', 'Kashipur', 'Rudrapur', 'Pithoragarh', 'Almora', 'Bageshwar', 'Chamoli', 'Tehri', 'Pauri', 'Uttarkashi'],

    WestBengal: ['Kolkata', 'Howrah', 'Durgapur', 'Asansol', 'Siliguri', 'Haldia', 'Malda', 'Bardhaman', 'Darjeeling', 'Kharagpur', 'Barrackpore', 'Jalpaiguri', 'Santipur', 'Balurghat', 'Krishnanagar', 'North 24 Parganas', 'South 24 Parganas', 'Diamond Harbour'],

    Jharkhand: ['Ranchi', 'Jamshedpur', 'Dhanbad', 'Bokaro Steel City', 'Deoghar', 'Hazaribagh', 'Giridih', 'Ramgarh', 'Medininagar', 'Phusro', 'Bharno', 'Chaibasa', 'Jamtara', 'Lohardaga', 'Madhupur', 'Manoharpur', 'Tatanagar'],

    Karnataka: ['Bengaluru', 'Mysuru', 'Hubballi', 'Mangaluru', 'Belagavi', 'Davangere', 'Ballari', 'Vijayapura', 'Raichur', 'Shivamogga', 'Udupi', 'Bidar', 'Gulbarga', 'Dharwad', 'Kalaburagi', 'Kolar', 'Tumakuru', 'Chikkamagaluru', 'Hospet', 'Hassan', 'Mandya', 'Karwar', 'Shimoga'],

    ArunachalPradesh: ['Itanagar', 'Tawang', 'Pasighat', 'Ziro', 'Naharlagun', 'Bomdila', 'Changlang', 'Along (Aalo)', 'Khonsa', 'Seppa', 'Daporijo', 'Yingkiong', 'Tezu', 'Deomali'],

    Chhattisgarh: ['Raipur', 'Bhilai', 'Durg', 'Bilaspur', 'Korba', 'Raigarh', 'Rajnandgaon', 'Jagdalpur', 'Ambikapur', 'Dhamtari', 'Chirmiri', 'Mahasamund', 'Kanker', 'Durgukondal'],

    Goa: ['Panaji', 'Margao', 'Vasco da Gama', 'Mapusa', 'Ponda', 'Bicholim', 'Curchorem', 'Sanquelim', 'Valpoi', 'Canacona'],

    Gujarat: ['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Bhavnagar', 'Jamnagar', 'Gandhinagar', 'Junagadh', 'Anand', 'Navsari', 'Morbi', 'Nadiad', 'Mehsana', 'Bharuch', 'Porbandar', 'Gondal', 'Veraval', 'Godhra', 'Palanpur', 'Valsad'],

    Bihar: ['Patna', 'Gaya', 'Bhagalpur', 'Muzaffarpur', 'Darbhanga', 'Purnia', 'Ara', 'Begusarai', 'Katihar', 'Munger', 'Chhapra', 'Bettiah', 'Sasaram', 'Hajipur', 'Siwan', 'Motihari', 'Samastipur', 'Dehri', 'Jehanabad', 'Nawada'],

    Assam: ['Guwahati', 'Silchar', 'Dibrugarh', 'Jorhat', 'Nagaon', 'Tinsukia', 'Tezpur', 'Bongaigaon', 'Diphu', 'Karimganj', 'Golaghat', 'Sivasagar', 'Lakhimpur', 'North Lakhimpur', 'Barpeta', 'Dhubri', 'Goalpara', 'Hailakandi', 'Morigaon', 'Kokrajhar'],

    Haryana: ['Gurugram', 'Faridabad', 'Panipat', 'Ambala', 'Yamunanagar', 'Rohtak', 'Hisar', 'Karnal', 'Sonipat', 'Panchkula', 'Bahadurgarh', 'Rewari', 'Sirsa', 'Jind', 'Bhiwani', 'Kaithal', 'Palwal', 'Kurukshetra', 'Jhajjar', 'Fatehabad', 'Charkhi Dadri', 'Mahendragarh', 'Nuh'],

    Punjab: ['Amritsar', 'Ludhiana', 'Jalandhar', 'Patiala', 'Bathinda', 'Mohali', 'Hoshiarpur', 'Pathankot', 'Moga', 'Barnala', 'Firozpur', 'Kapurthala', 'Faridkot', 'Rupnagar', 'Sangrur', 'Khanna', 'Phagwara', 'Batala', 'Malerkotla', 'Tarn Taran', 'Fazilka', 'Gurdaspur', 'Nawanshahr', 'Muktsar']

  };



  document.getElementById('state-select').addEventListener('change', function() {

    const selectedState = this.value;

    const citySelect = document.getElementById('city-select');

    citySelect.innerHTML = '<option value="">-- Select City --</option>'; // Clear existing



    if (selectedState && stateCityMap[selectedState]) {

      stateCityMap[selectedState].forEach(function(city) {

        const option = document.createElement('option');

        option.value = city;

        option.text = city;

        citySelect.appendChild(option);

      });

    }

  });
</script>

<script>
  let variants = @json($variants);

  let rowCount = 1;



  function updateRowTotal(row) {

    const qty = parseInt(row.find('.qty-input').val()) || 1;

    const price = parseFloat(row.data('amount')) || 0;

    const disc1 = parseFloat(row.find('.disc1-input').val()) || 0;

    const disc2 = parseFloat(row.find('.disc2-input').val()) || 0;



    let discounted = price - (price * disc1 / 100);

    discounted = discounted - (discounted * disc2 / 100);

    const total = (discounted * qty).toFixed(2);



    row.find('.unit-cost').text(discounted.toFixed(2));

    row.find('.net-amount').text(total);

  }



  function updateChargeRowTotal(row) {

    const val = parseFloat(row.find('.value-field').val()) || 0;

    const rate = parseFloat(row.find('.tax-dropdown option:selected').data('rate')) || 0;

    const total = val + (val * rate / 100);

    row.find('.total-column').text(total.toFixed(2));

  }

  let totalPayable = 0;

  function updateSummaryTotals() {

    let totalQty = 0;

    let totalMrp = 0;

    let totalTax = 0;

    let totalDisc = 0;

    let totalAmount = 0;



    // Loop membership rows

    $('#membershiptable tr').each(function() {

      const row = $(this);

      const qty = parseFloat(row.find('.qty-input').val()) || 0;

      const mrp = parseFloat(row.data('amount')) || 0;

      const disc1 = parseFloat(row.find('.disc1-input').val()) || 0;

      const disc2 = parseFloat(row.find('.disc2-input').val()) || 0;

      const net = parseFloat(row.find('.net-amount').text()) || 0;

      const discounted = mrp - (mrp * disc1 / 100) - ((mrp - (mrp * disc1 / 100)) * disc2 / 100);

      const totalDiscAmt = (mrp - discounted) * qty;

      totalQty += qty;

      totalMrp += (mrp * qty);

      totalDisc += totalDiscAmt;

      totalAmount += net;

    });



    // Loop additional charges rows

    let totalAdditionalCharges = 0;

    $('#chargeRows tr').each(function() {

      const chargeRow = $(this);

      updateChargeRowTotal(chargeRow); // keep row total updated

      const chargeTotal = parseFloat(chargeRow.find('.total-column').text()) || 0;

      totalAdditionalCharges += chargeTotal;

    });



    $('#totalAdditionalCharges').text(totalAdditionalCharges.toFixed(2));

    totalAmount += totalAdditionalCharges;



    // Flat Discount

    const flatDisc = parseFloat($('#flatDiscount').val()) || 0;

    const flatAmt = totalAmount * flatDisc / 100;

    totalAmount -= flatAmt;



    // Round Off

    const roundOff = parseFloat($('#roundOff').val()) || 0;

    totalAmount += roundOff;



    totalPayable = totalAmount;

    // Final values

    $('#totalQty').text(totalQty);

    $('#totalMrp').text(totalMrp.toFixed(2));

    $('#totalTax').text(totalTax.toFixed(2));

    $('#totalDiscount').text(totalDisc.toFixed(2));

    $('#totalAmount').text(totalAmount.toFixed(2));

    $('#totalPayableDisplay').text('₹ ' + totalPayable.toFixed(2));

  }



  // Search functionality

  $('#membershipSearch').on('input', function() { //

    const query = $(this).val().toLowerCase().trim();

    const filtered = variants.filter(m => m.variant.toLowerCase().includes(query));

    let html = '';

    if (filtered.length > 0 && query !== '') {

      filtered.forEach(m => {

        html += `<div class="search-result-item list-group-item" data-item_code="${m.item_code}" data-name="${m.variant}" data-amount="${m.mrp}">${m.variant} – ₹${m.mrp}</div>`;

      });

      $('#membershipSuggestions').html(html).show();

    } else {

      $('#membershipSuggestions').hide();

    }

  });



  // Select item

  $(document).on('click', '.search-result-item', function() {

    const itemCode = $(this).data('item_code');

    const variant = $(this).data('name');

    const mrp = parseFloat($(this).data('amount')).toFixed(2);



    $('#membershipSearch').val('');

    $('#membershipSuggestions').hide();



    const existingRow = $(`tr[data-item_code="${itemCode}"]`);

    if (existingRow.length) {

      const qtyInput = existingRow.find('.qty-input');

      qtyInput.val(parseInt(qtyInput.val()) + 1);

      updateRowTotal(existingRow);

      updateSummaryTotals();

      return;

    }



    const newRow = `

            <tr data-item_code="${itemCode}" data-amount="${mrp}">

                <td class="bg-light text-dark">${rowCount++}</td>

                <td class="bg-light text-dark"><i class="bi bi-person-fill"></i></td>

                <td class="bg-light text-dark">${itemCode}</td>

                <td class="bg-light text-dark">${variant}</td>

                <td class="bg-light text-dark">

                    <div class="d-flex align-items-center">

                        <button class="btn btn-dark btn-sm btn-minus">-</button>

                        <input type="text" class="form-control qty-input text-center mx-1" value="1" style="width:50px;">

                        <button class="btn btn-dark btn-sm btn-plus">+</button>

                    </div>

                </td>

                <td class="bg-light text-dark">${mrp}</td>

                <td class="bg-light text-dark">

                    <div class="input-group input-group-sm">

                        <span class="input-group-text bg-black text-white">%</span>

                        <input type="text" class="form-control disc1-input" value="0.00" style="max-width:60px;">

                    </div>

                </td>

                <td class="bg-light text-dark">

                    <div class="input-group input-group-sm">

                        <span class="input-group-text bg-secondary text-white">%</span>

                        <input type="text" class="form-control disc2-input" value="0.00" style="max-width:60px;">

                    </div>

                </td>

                <td class="unit-cost bg-light text-dark">${mrp}</td>

                <td class="net-amount bg-light text-dark">${mrp}</td>

                <td class="bg-light text-center"><i class="bi bi-x text-danger btn-remove" style="cursor:pointer;"></i></td>

            </tr>

        `;



    $('#membershiptable').append(newRow);

    updateSummaryTotals();

  });



  // Quantity, Discount change

  $(document).on('input', '.qty-input, .disc1-input, .disc2-input', function() {

    const row = $(this).closest('tr');

    updateRowTotal(row);

    updateSummaryTotals();

  });



  // +/- buttons

  $(document).on('click', '.btn-plus, .btn-minus', function() {

    const input = $(this).siblings('input.qty-input');

    let qty = parseInt(input.val()) || 1;

    qty += $(this).hasClass('btn-plus') ? 1 : (qty > 1 ? -1 : 0);

    input.val(qty);

    const row = $(this).closest('tr');

    updateRowTotal(row);

    updateSummaryTotals();

  });



  // Remove membership row

  $(document).on('click', '.btn-remove', function() {

    $(this).closest('tr').remove();

    updateSummaryTotals();

  });



  // Remove additional charge row

  $(document).on('click', '.remove-row', function() {

    $(this).closest('tr').remove();

    updateSummaryTotals();

  });



  // Changes in additional charges (value or tax)

  $(document).on('input change', '.value-field, .tax-dropdown', function() {

    const row = $(this).closest('tr');

    updateChargeRowTotal(row);

    updateSummaryTotals();

  });



  // On flat or round change

  $('#flatDiscount, #roundOff').on('input', function() {

    updateSummaryTotals();

  });



  // Hide search result on outside click

  $(document).click(function(e) {

    if (!$(e.target).closest('#membershipSearch, #membershipSuggestions').length) {

      $('#membershipSuggestions').hide();

    }

  });
</script>

<script>
  $(document).ready(function() {

    let chargeIndex = 1;



    // Show/Hide additional charge section

    $('#showAdditionalCharges').on('click', function() {

      $('#additionalChargesSection').css('display', 'block');

      $('html, body').animate({

        scrollTop: $('#additionalChargesSection').offset().top - 100

      }, 500);

    });



    $('#closeAdditionalCharges').on('click', function() {

      $('#additionalChargesSection').hide();

    });



    // Add new charge row

    $('#addMoreCharge').click(function() {

      const taxOptions = $('#taxOptions').html();

      const groupOptions = $('#groupOptions').html();



      const row = `

            <tr>

                <td>

                    <select class="form-select charge-name-select2" name="charges[${chargeIndex}][charge_id]"></select>

                </td>

                <td><input type="number" class="form-control value-field" name="charges[${chargeIndex}][value]" value="0.00" /></td>

                <td>

                    <select class="form-select tax-dropdown" name="charges[${chargeIndex}][tax_id]">

                        <option selected disabled>Select</option>

                        ${taxOptions}

                    </select>

                </td>

                <td>

                    <select class="form-select group-dropdown" name="charges[${chargeIndex}][group_id]">

                        <option selected disabled>Select</option>

                        ${groupOptions}

                    </select>

                </td>

                <td class="total-column">0.00</td>

                <td><button type="button" class="btn btn-sm btn-danger remove-row"><i class="fas fa-times"></i></button></td>

            </tr>

        `;

      $('#chargeRows').append(row);

      initSelect2(); // reinit select2 for new row

      chargeIndex++;

    });



    // Function to initialize Select2 for all charge-name-select2 fields

    function initSelect2() {

      $('.charge-name-select2').select2({

        placeholder: 'Select Charge',

        allowClear: true,

        ajax: {

          url: '{{ route("charges_search") }}', // 👈 your backend search route

          dataType: 'json',

          delay: 250,

          data: function(params) {

            return {
              q: params.term
            };

          },

          processResults: function(data) {

            let results = data.map(item => ({

              id: item.id,

              text: item.name,

              value: item.default_value,

              tax_id: item.tax_id,

              group_id: item.group_id

            }));



            results.push({

              id: '__add_new__',

              text: '➕ Add New Charge',

              is_add_option: true

            });



            return {
              results
            };

          }

        },

        templateResult: function(data) {

          if (data.is_add_option) return `<div class="text-primary">${data.text}</div>`;

          return `<div>${data.text}</div>`;

        },

        templateSelection: function(data) {

          if (data.is_add_option) return 'Add New Charge';

          return data.text;

        },

        escapeMarkup: function(markup) {

          return markup;

        }

      });

    }



    // Initialize Select2 for any pre-existing rows

    initSelect2();



    // When a charge is selected, autofill value/tax/group

    $(document).on('select2:select', '.charge-name-select2', function(e) {

      const data = e.params.data;

      const row = $(this).closest('tr');



      if (data.id === '__add_new__') {

        $('#addChargeModal').modal('show');

        $(this).val(null).trigger('change');

        return;

      }



      row.find('.value-field').val(data.value || 0);

      row.find('.tax-dropdown').val(data.tax_id).trigger('change');

      row.find('.group-dropdown').val(data.group_id).trigger('change');

      updateRowTotal(row);

      updateSummaryTotals();

    });



    // Calculate total for row

    function updateRowTotal(row) {

      const value = parseFloat(row.find('.value-field').val()) || 0;

      const taxRate = parseFloat(row.find('.tax-dropdown option:selected').data('rate')) || 0;

      const total = value + (value * taxRate / 100);

      row.find('.total-column').text(total.toFixed(2));

    }



    // Remove row

    $(document).on('click', '.remove-row', function() {

      $(this).closest('tr').remove();

      updateSummaryTotals();

    });



    // Recalculate on value/tax change

    $(document).on('input change', '.value-field, .tax-dropdown', function() {

      const row = $(this).closest('tr');

      updateRowTotal(row);

      updateSummaryTotals();

    });



    // Update totals when "Update Charges" is clicked

    $('#updateChargesButton').on('click', function() {

      let grandTotal = 0;



      $('#chargeRows tr').each(function() {

        const rowTotal = parseFloat($(this).find('.total-column').text()) || 0;

        grandTotal += rowTotal;

      });



      $('#totalAdditionalCharges').text(grandTotal.toFixed(2));

      updateSummaryTotals();

      $('#additionalChargesSection').hide();

    });

  });
</script>

<script>
  $(document).ready(function() {

    // Mouse click handler

    $('#multiplePayBtn').on('click', function() {

      openMultiplePaySection();

    });



    // Keyboard F12 handler

    $(document).on('keydown', function(e) {

      if (e.keyCode === 123) { // F12 key

        e.preventDefault(); // Optional: prevent dev tools

        $('#multiplePayBtn').click(); // Simulate click

      }

    });



    function openMultiplePaySection() {

      const customerData = $('#userSelect').select2('data')[0];

      let selectedCustomer = 'Walk in Customer';



      if (customerData && customerData.first_name) {

        selectedCustomer = `${customerData.first_name} ${customerData.last_name || ''}`.trim();

      }





      const summaryHTML = `

    <h5 class="fw-bold">Sale Summary</h5>

    <p>Customer: <a href="#">${selectedCustomer}</a></p>

        <table class="table table-bordered text-center">

            <thead class="table-dark">

                <tr><th>#</th><th>Product</th><th>Qty</th></tr>

            </thead>

            <tbody>

                ${$('#membershiptable tr').map(function () {

                    const product = $(this).find('td:eq(3)').text();

                    const qty = $(this).find('.qty-input').val();

                    return `<tr><td>•</td><td>${product}</td><td>${qty}</td></tr>`;

                }).get().join('')}

            </tbody>

        </table>

        <div class="d-flex justify-content-between"><span>Tax Amount</span><span>0.00</span></div>

        <div class="d-flex justify-content-between"><span>Total Amounts</span><span>${totalPayable.toFixed(2)}</span></div>

        <h4 class="text-end fw-bold mt-3">${totalPayable.toFixed(2)} <small class="text-muted fs-6">Payable Amount</small></h4>

    `;



      // Inject into sale summary section

      $('#paymentSection .col-md-6:first').html(summaryHTML);



      // Inject total into payment side

      $('#paymentSection .col-md-6:last input[type="text"]').val(totalPayable.toFixed(2));

      $('#receivedAmountInput').val(totalPayable.toFixed(2));



      $('#paymentSection').show();

      $('#receivedAmountInput').focus();

      $('#paymentSection .col-md-6:last input[type="text"]').val(totalPayable.toFixed(2));

      $('#receivedAmountInput').val(totalPayable.toFixed(2));



    }

    $(document).on('click', '#closePaymentSectionBtn', function() {

      $('#paymentSection').hide();

    });





  });
</script>

<script>
  totalPayable = parseFloat($('#totalPayableDisplay').text()?.replace('₹', '')?.trim()) || 0;





  $(document).ready(function() {

    // Open modal on button click

    $('#redeemCreditBtn').on('click', function() {

      $('#invoiceBalanceText').text(totalPayable.toFixed(2));

      $('#payableAmt').text(totalPayable.toFixed(2));

      $('#redeemCreditModal').modal('show');

    });



    // Toggle sections

    $('input[name="creditType"]').on('change', function() {

      if (this.value === 'credit_note') {

        $('#creditNoteSection').show();

        $('#advancePaymentSection').hide();

      } else {

        $('#creditNoteSection').hide();

        $('#advancePaymentSection').show();

      }

    });



    // Apply Credit logic

    $('#applyCreditBtn').on('click', function() {

      let applyAmt = 0;

      if ($('#creditNote').is(':checked')) {

        applyAmt = parseFloat($('#applyCreditAmount').val()) || 0;

      } else {

        applyAmt = parseFloat($('#applyAdvanceAmount').val()) || 0;

      }



      if (applyAmt > totalPayable) {

        alert('Cannot apply more than invoice balance.');

        return;

      }



      totalPayable -= applyAmt;

      $('#payableAmt').text(totalPayable.toFixed(2));

      $('#invoiceBalanceText').text(totalPayable.toFixed(2));



      // Update any main payment fields

      $('#receivedAmountInput').val(totalPayable.toFixed(2));

      $('#paymentSection input[type="text"]:disabled').val(totalPayable.toFixed(2));



      $('#redeemCreditModal').modal('hide');

    });

  });
</script>

<script>
  let heldBills = [];



  $(document).ready(function() {

    // Hold Bill via Button

    $('#holdBillBtn').on('click', function() {

      holdBillAction();

    });



    // Hold Bill via F6 Key

    $(document).on('keydown', function(e) {

      if (e.keyCode === 117) { // F6

        e.preventDefault();

        holdBillAction();

      }

    });



    // Main Hold Bill Function

    function holdBillAction() {

      const cartItems = $('#membershiptable tbody tr').map(function() {

        return {

          product: $(this).find('td:eq(3)').text(),

          qty: $(this).find('.qty-input').val(),

          price: $(this).find('.price-cell').text(),

        };

      }).get();



      let fullName = 'Walk in Customer';



      // Check for Select2 data (for AJAX or dynamic select2)

      const select2Data = $('#userSelect').select2('data')[0];

      if (select2Data && (select2Data.first_name || select2Data.last_name)) {

        fullName = `${select2Data.first_name || ''} ${select2Data.last_name || ''}`.trim();

      } else {

        // Fallback: Try getting from option tag attributes

        const selectedOption = $('#userSelect').find(':selected');

        const fname = selectedOption.data('first-name');

        const lname = selectedOption.data('last-name');

        if (fname || lname) {

          fullName = `${fname || ''} ${lname || ''}`.trim();

        } else if (select2Data?.text) {

          fullName = select2Data.text;

        }

      }



      const billData = {

        customer: fullName || 'Walk in Customer',

        total: totalPayable,

        items: cartItems,

        createdAt: new Date().toLocaleString(),

      };



      heldBills.push(billData);

      renderHeldBills();

      clearCart();

      showToast('success', 'Bill hold successfully!');

    }



    // Render held bills list

    function renderHeldBills() {

      let html = '';

      heldBills.forEach((bill, index) => {

        html += `<li class="list-group-item d-flex justify-content-between align-items-center" data-index="${index}">

        ${bill.customer} - ₹${bill.total.toFixed(2)}

        <button class="btn btn-sm btn-primary loadHeldBill">Load</button>

      </li>`;

      });

      $('#heldBillList').html(html);

    }



    // Load selected held bill

    $(document).on('click', '.loadHeldBill', function() {

      const index = $(this).closest('li').data('index');

      const bill = heldBills[index];



      clearCart();



      bill.items.forEach(item => {

        addProductToCart(item.product, item.qty, item.price);

      });



      heldBills.splice(index, 1);

      renderHeldBills();

      $('#holdBillModal').modal('hide');

      showToast('success', 'Hold bill restored!');

    });



    // Clear all bill/cart data

    function clearCart() {

      $('#membershiptable tbody').empty();

      totalQty = 0;

      totalMrp = 0;

      totalTax = 0;

      totalDisc = 0;

      totalAmount = 0;

      totalPayable = 0;



      $('#chargeRows').empty();

      $('#totalAdditionalCharges').text('0.00');



      $('#totalQty').text('0');

      $('#totalMrp').text('0.00');

      $('#totalTax').text('0.00');

      $('#totalDiscount').text('0.00');

      $('#totalAmount').text('0.00');

      $('#totalPayableDisplay').text('₹ 0.00');



      $('#flatDiscount').val('0.00');

      $('#roundOff').val('0.00');

      $('#userSelect').val(null).trigger('change');

    }



    // SweetAlert toast notification

    function showToast(type, message) {

      Swal.fire({

        toast: true,

        position: 'top-end',

        icon: type,

        title: message,

        showConfirmButton: false,

        timer: 2000,

        timerProgressBar: true,

      });

    }



    // Toggle dropdown on panel click

    $('#holdBillPanel').on('click', function(e) {

      e.stopPropagation();

      $('#heldBillDropdown').toggle();

    });



    // Hide dropdown on outside click

    $(document).on('click', function() {

      $('#heldBillDropdown').hide();

    });

  });
</script>

<script>
  let partialPayments = [];



  // F2 Shortcut to open Card Payment Modal

  $(document).on('keydown', function(e) {

    // F2 key code is 113

    if (e.key === 'F2') {

      e.preventDefault();

      $('#cardBtn').click();

    }

  });



  // Open Card Payment Modal

  $('#cardBtn').on('click', function() {

    // Refresh totals before opening

    updateSummaryTotals();



    // Pre-fill card amount

    $('#cardAmount').val(totalPayable.toFixed(2));



    // Clear previous inputs

    $('#customerBankName').val('');

    $('#cardTxnNo').val('');



    $('#cardPaymentModal').modal('show');

  });



  // Finalize Card Payment

  $('#finalizeCardPayment').on('click', function() {

    const cardPaid = parseFloat($('#cardAmount').val()) || 0;



    if (cardPaid <= 0) {

      Swal.fire('Please enter a valid card amount.', '', 'warning');

      return;

    }



    if (cardPaid > totalPayable) {

      Swal.fire('Card payment exceeds total due.', '', 'error');

      return;

    }



    const bank = $('#customerBankName').val().trim();

    const txn = $('#cardTxnNo').val().trim();



    if (bank === '' || txn === '') {

      Swal.fire('Please fill all card details.', '', 'info');

      return;

    }



    // Store payment info

    partialPayments.push({

      method: 'Card',

      amount: cardPaid,

      bank: bank,

      txn: txn

    });



    // Subtract and update

    totalPayable -= cardPaid;



    $('#totalPayableDisplay').text('₹ ' + totalPayable.toFixed(2));

    $('#receivedAmountInput').val(totalPayable.toFixed(2));



    // Optionally append to a summary list

    if ($('#partialPaymentList').length) {

      $('#partialPaymentList').append(`<li class="list-group-item">Card - ₹${cardPaid.toFixed(2)}</li>`);

    }



    // Close modal

    $('#cardPaymentModal').modal('hide');



    // Toast or success message

    Swal.fire({

      toast: true,

      icon: 'success',

      title: `₹${cardPaid.toFixed(2)} received via Card`,

      position: 'top-end',

      showConfirmButton: false,

      timer: 2000

    });



    if (totalPayable <= 0) {

      Swal.fire('Payment Complete!', 'All dues are cleared.', 'success');

      // Disable payment buttons if needed here

    }

  });
</script>



@if(request()->has('category'))

<script>
  document.addEventListener("DOMContentLoaded", function() {

    var productModal = new bootstrap.Offcanvas(document.getElementById('productOffcanvas'));

    productModal.show();



    // When modal is closed, remove ?category from URL

    document.getElementById('productOffcanvas').addEventListener('hidden.bs.offcanvas', function() {

      if (window.history.replaceState) {

        const cleanUrl = "{{ route('pos_create') }}";

        window.history.replaceState({}, document.title, cleanUrl);

      }

    });

  });
</script>

@endif

<script>
  let tendered = '';

  totalPayable = 0.00; // Set dynamically from backend



  function handleKeypad(val) {

    const current = parseFloat(tendered || "0");



    if (val === "C") {

      tendered = totalPayable.toFixed(2);

    } else if (val === "⌫") {

      tendered = tendered.slice(0, -1);

      if (tendered === '' || isNaN(tendered)) {

        tendered = totalPayable.toFixed(2);

      }

    } else if (val.startsWith('+')) {

      const add = parseFloat(val.replace('+', '')) || 0;

      tendered = (current + add).toFixed(2);

    } else if (!isNaN(val)) {

      // Digit pressed (0–9) — treat like +N

      const add = parseFloat(val) || 0;

      tendered = (current + add).toFixed(2);

    } else if (val === ".") {

      // Optional: allow decimals (if needed)

      if (!tendered.includes(".")) {

        tendered += ".";

      }

    }



    document.getElementById('cashTendered').value = tendered;

    updateCashChange();

  }



  function clearLastDigit() {

    tendered = tendered.slice(0, -1);

    if (tendered === '' || isNaN(tendered)) {

      tendered = totalPayable.toFixed(2);

    }

    document.getElementById('cashTendered').value = tendered;

    updateCashChange();

  }



  function updateCashChange() {

    const due = parseFloat(document.getElementById('cashDue').value) || 0;

    const paid = parseFloat(tendered) || 0;

    const change = (paid - due).toFixed(2);

    document.getElementById('cashChange').value = change >= 0 ? change : "0.00";

  }



  function openCashModal() {

    const due = totalPayable || 0;

    tendered = due.toFixed(2);



    document.getElementById('cashDue').value = due.toFixed(2);

    document.getElementById('cashTendered').value = tendered;

    document.getElementById('cashChange').value = "0.00";



    updateCashChange();



    const modal = new bootstrap.Modal(document.getElementById('cashPaymentModal'));

    modal.show();

  }



  document.getElementById('cashBtn').addEventListener('click', openCashModal);



  document.getElementById('submitCashPayment').addEventListener('click', function() {

    Swal.fire('Cash Payment Received', `₹${tendered}`, 'success');

    totalPayable = 0;

    document.getElementById('cashPaymentModal').querySelector('.btn-close').click();

  });



  document.addEventListener('keydown', function(e) {

    if (e.key === 'F4') {

      e.preventDefault();

      openCashModal();

    }

  });
</script>

<script>
  totalPayable = 0.00; // Example initial value, you can dynamically update it



  document.getElementById('applyCouponBtn').addEventListener('click', () => {

    document.getElementById('couponModal').style.display = 'block';

    document.getElementById('invoiceBalance').innerText = totalPayable.toFixed(2);

    document.getElementById('couponCode').value = ''; // Clear previous input

    document.getElementById('couponError').innerText = ''; // Clear previous error

  });



  function applyCoupon() {

    const enteredCode = document.getElementById('couponCode').value.trim().toUpperCase();

    const couponError = document.getElementById('couponError');



    // Simulated coupons

    const validCoupons = {

      'SAVE10': 10, // 10% discount

      'FLAT200': 200, // Flat ₹200 discount

    };



    if (enteredCode in validCoupons) {

      let discountValue = validCoupons[enteredCode];

      let discountedAmount;



      if (enteredCode.startsWith('SAVE')) {

        discountedAmount = totalPayable - (totalPayable * discountValue / 100);

      } else {

        discountedAmount = totalPayable - discountValue;

      }



      // Prevent negative total

      discountedAmount = Math.max(0, discountedAmount);



      // Update amount display

      const amountField = document.getElementById('amountField');

      if (amountField) {

        amountField.innerText = discountedAmount.toFixed(2);

      }



      // Close modal and reset error

      couponError.innerText = '';

      document.getElementById('couponModal').style.display = 'none';

    } else {

      couponError.innerText = 'Invalid Coupon Code';

    }

  }

  function closeCouponModal() {

    document.getElementById('couponModal').style.display = 'none';

  }
</script>

<script>
  totalPayable = 0.00;



  // Open Pay Later Modal

  document.getElementById('payLaterBtn').addEventListener('click', openPayLaterModal);



  function openPayLaterModal() {

    document.getElementById('payLaterModal').style.display = 'block';

    document.getElementById('payLaterInvoiceAmount').innerText = totalPayable.toFixed(2);

    updatePayLaterDueDate();

  }



  // Close Pay Later Modal

  function closePayLaterModal() {

    document.getElementById('payLaterModal').style.display = 'none';

  }



  // Update Due Date in Pay Later Modal

  function updatePayLaterDueDate() {

    const days = parseInt(document.getElementById('payLaterTerms').value);

    const today = new Date();

    today.setDate(today.getDate() + days);

    const dueDate = today.toISOString().split('T')[0];

    document.getElementById('payLaterDueDate').value = dueDate;

  }



  // Proceed from Pay Later

  function proceedPayLater() {

    const terms = document.getElementById('payLaterTerms').value;

    const dueDate = document.getElementById('payLaterDueDate').value;

    const reminder = document.querySelector('input[name="payLaterReminder"]:checked').value;



    alert(`Terms: ${terms} days\nDue Date: ${dueDate}\nReminder: ${reminder}`);

    closePayLaterModal();



    // You can trigger print/save logic here

  }



  // 🔹 Listen for F11 key press

  document.addEventListener('keydown', function(e) {

    if (e.key === 'F11') {

      e.preventDefault(); // Prevent fullscreen toggle

      openPayLaterModal(); // Open modal

    }

  });
</script>

<script>
  function toggleFullscreen(button) {

    if (!document.fullscreenElement) {

      document.documentElement.requestFullscreen().catch(err => {

        alert(`Error attempting fullscreen: ${err.message}`);

      });

    } else {

      document.exitFullscreen();

    }

  }


  // Initialize Bootstrap tooltips

  document.addEventListener('DOMContentLoaded', function() {

    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));

    tooltipTriggerList.map(function(tooltipTriggerEl) {

      return new bootstrap.Tooltip(tooltipTriggerEl);

    });

  });
</script>


























<!-- Ankit js -->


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
  // Switching between Advance Payment and Against Bill
  document.getElementById('sales_radio').addEventListener('change', function() {
    document.getElementById('sales_section').style.display = 'block';
    document.getElementById('purchase_section').style.display = 'none';
    document.getElementById('expense_section').style.display = 'none';
  });
  document.getElementById('purchase_radio').addEventListener('change', function() {
    document.getElementById('sales_section').style.display = 'none';
    document.getElementById('purchase_section').style.display = 'block';
    document.getElementById('expense_section').style.display = 'none';
  });
  document.getElementById('expense_radio').addEventListener('change', function() {
    document.getElementById('sales_section').style.display = 'none';
    document.getElementById('purchase_section').style.display = 'none';
    document.getElementById('expense_section').style.display = 'block';
  });


  // Sales inner checkboxes

  document.getElementById('advancePaymentt').addEventListener('change', function() {
    document.getElementById('advanceSection').style.display = 'block';
    document.getElementById('billSection').style.display = 'none';
  });
  document.getElementById('againstBill').addEventListener('change', function() {
    document.getElementById('advanceSection').style.display = 'none';
    document.getElementById('billSection').style.display = 'block';
  });


  // Purchase inner checkboxes

  document.getElementById('advancePayment2').addEventListener('change', function() {
    document.getElementById('advanceSection2').style.display = 'block';
    document.getElementById('billSection2').style.display = 'none';
  });
  document.getElementById('againstBill2').addEventListener('change', function() {
    document.getElementById('advanceSection2').style.display = 'none';
    document.getElementById('billSection2').style.display = 'block';
  });


  // Cash Control Modal
  document.getElementById("openingRadio").addEventListener("change", function() {
    document.getElementById("openingSection").style.display = "block";
    document.getElementById("addMoneySection").style.display = "none";
  });

  document.getElementById("addMoneyRadio").addEventListener("change", function() {
    document.getElementById("openingSection").style.display = "none";
    document.getElementById("addMoneySection").style.display = "block";
  });





  function validateInput(input) {
    const container = input.closest('.validates');
    if (!input.value.trim()) {
      container.classList.add('empty');
    } else {
      container.classList.remove('empty');
    }
  }

  function validatehsn(input) {
    const container = input.closest('.validates');
    const hsn = input.value.trim();
    if ((hsn.length >= 4 && hsn.length <= 8) && /^\d+$/.test(hsn)) {
      container.classList.remove('hsnerror');
    } else {
      container.classList.add('hsnerror');
    }
  }

  // Example usage
  document.querySelectorAll('.validates input').forEach(input => {
    input.addEventListener('input', () => validateInput(input));
  });


  // hsn validates usage
  document.querySelectorAll('#HSNCode').forEach(input => {
    input.addEventListener('input', () => validateInput(input));
    input.addEventListener('input', () => validatehsn(input));
  });
</script>
<script>
  function openProducttextarea(params) {
    let textarea = document.getElementById(`producttextarea${params}`);

    textarea.classList.toggle('expanded');

  }

























  $(document).ready(function() {
    $('#membershipSelect').select2({
      placeholder: "Select a city",
      allowClear: true,
      dropdownParent: $('#SelectMembership')
    });
  });


  $(document).ready(function() {
    $('#salesman').select2({
      placeholder: "Select a city",
      allowClear: true
    });
  });



  $(document).ready(function() {
    $('#customerSelect').select2();


    $('#clearCustomer').on('click', function() {
      $('#customerSelect').val(null).trigger('change');
    });

  });

  $(document).ready(function() {
    let noResultsVisible = false;

    $('#barcodeSelect').select2({
      placeholder: "Scan Barcode/ Enter Product Name",
      allowClear: true,
      language: {
        noResults: function() {
          console.log('no result found');
          noResultsVisible = true;
          return "No results found";
        }
      }
    }).on('select2:open', function() {
      // Attach keydown listener to search input
      $('.select2-search__field').off('keydown').on('keydown', function(e) {
        if (e.key === 'Enter' && noResultsVisible) {
          e.preventDefault();
          // alert('No results found');
          var myModal = new bootstrap.Modal(document.getElementById('newProductModal'));
          myModal.show();

        }
      });
    }).on('select2:select', function(e) {
      console.log('selected value', e.params.data.text);
      add_product(e.params.data.text);
      $('#barcodeSelect').val(null).trigger('change');
      noResultsVisible = false; // reset when something is selected
    }).on('select2:close', function() {
      noResultsVisible = false; // reset when dropdown closes
    });
  });




  $(document).ready(function() {
    $('#salesManSelect').select2({
      placeholder: 'Select Sales Man',
      dropdownParent: $('#updateSalesManModal') // Attach dropdown to modal
    });
  });


  $(document).ready(function() {
    $('.select2Dropdown').select2({
      placeholder: "Select",
      allowClear: true,
      dropdownParent: $('#newProductModal')
    });

    // Validate on change
    $('.select2Dropdown').on('change', function() {
      const container = $(this).closest('.validates');
      if (!$(this).val()) {
        container.addClass('dropdownempty');
      } else {
        container.removeClass('dropdownempty');
      }
    });

    // Trigger validation on page load (optional)
    $('.select2Dropdown').trigger('change');
  });


  $(document).ready(function() {
    $('.select2addpayment').select2({
      placeholder: "Select",
      allowClear: true,
      dropdownParent: $('#paymentModal')
    });

    // Validate on change
    $('.select2addpayment').on('change', function() {
      const container = $(this).closest('.validates');
      if (!$(this).val()) {
        container.addClass('dropdownempty');
      } else {
        container.removeClass('dropdownempty');
      }
    });

    // Trigger validation on page load (optional)
    $('.select2addpayment').trigger('change');
  });



  // Scan Sales invoice input modal open

  document.getElementById('scansalesInvoice').addEventListener('keydown', function(event) {
    if (event.key === 'Enter') {
      event.preventDefault(); // prevents form submission if inside a form
      let modal = new bootstrap.Modal(document.getElementById('scansalesInvoiceModal'));
      modal.show();
    }
  });
</script>






</html>
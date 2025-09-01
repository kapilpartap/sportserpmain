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

  <!-- <link rel="stylesheet" href="css/menu.css"> -->

  <!-- <link rel="stylesheet" href="pos_new_order.css"> -->



   <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



  <title>Pos new order</title>



</head>



<style>

  .sidebar {   

    width: 0px;

    overflow: hidden;

  }



  .lower_side_menus {

    display: none;

  }



  .sss {

    padding-left: 0px;

  }

  /* Align Select2 container height with Bootstrap inputs */

.select2-container--default .select2-selection--single {

  height: 38px !important;           /* Match Bootstrap input height */

  padding: 6px 12px;

  border: 1px solid #ced4da;

  border-radius: 0.375rem;

}



/* Vertically center text */

.select2-container--default .select2-selection--single .select2-selection__rendered {

  line-height: 24px !important;

  padding-top: 2px;

}



.select2-container--default .select2-selection--single .select2-selection__arrow {

  height: 38px !important;

  top: 1px;

}



 .side_menu_container .active {

        background-color: #1f9fd3;

       /* border-left: 4px solid #1f9fd3; */

    }



    .side_menu_container li a {

        color: white;

    }



    .side_menu_container li.active a p {

        font-weight: bold;

    }



</style>

<body>

  <div class="d-flex min-vh-100">

    <div class="sidebar bg-primary d-flex flex-column position-fixed h-100 colapse_sidebar w-0">

     @php

    $isMasterActive = Route::is('taxes', 'accountgroups', 'paymentterms', 'employeestype', 'membership');

    $isBranchActive = Route::is('branches_create', 'branches');

    $isInventoryActive = Route::is(

        'productpage',

        'stock',

        'categoriesbrand',

        'stocktransfer',

        'department',

        'recipe',

        'productb2bmapping',

    );

    $isPOSActive = Route::is('pos_create', 'pos');

    $isSettingsActive = Route::is('settings_general');



    $isDashboardActive = Route::is('index');

    $isContactActive = Route::is('contactpage');

    $isEmployeeActive = Route::is('employee'); // extend with more settings routes if needed

@endphp

<div class="profile_bar d-flex align-items-center justify-content-between px-2 ">

    <div class="d-flex align-items-center profile_details">

        <div class="logo_container overflow-hidden">

            <img src={{asset ('images/logoinlogo.png') }} alt="profie">

        </div>

        <h1 class="fs-5 ps-1 mb-0 text-white">Sports 360</h1>

    </div>

    <div class="dropdown me-2" onclick="toggle_sidebar()">

       <img src={{asset ('images/full_hamburger.png') }} alt="hamburger">

    </div>

</div>

<div class="side_menus h-100">

    <div class="side_menu_container d-flex flex-column h-100 justify-content-between">

        <div class="upper_side_menus" style="overflow: auto">

            <ul>

                <li class="p-2 ps-5 {{ $isDashboardActive ? 'active' : '' }}"><a href="{{ route('index') }}"

                        class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/dashboard.png') }}

                            alt="">

                        <p class="text-white ps-3 fs-7">Dashboard</p>

                    </a></li>

                <li class="p-2 ps-5 {{ $isMasterActive ? 'active' : '' }}" onclick="toggle_master_data()">

                    <a class="d-flex align-items-center justify-content-between text-decoration-none">



                        <!-- Left side: icon and label -->

                        <div class="d-flex align-items-center">

                            <img src={{asset ('images/pos.png') }} alt="">

                            <p class="text-white ps-3 fs-7 mb-0">Master Data</p>

                        </div>


                        <!-- Right side: chevron icon -->

                        <i class="bi bi-chevron-right text-white pe-2"></i>

                    </a>

                </li>



                <div class="master_data_dropdown ps-3">

                    <ul>

                        <li class="p-2 ps-5"><a href="{{ route('taxes') }}"

                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/new_order.png') }}

                                    alt="">

                                <p class="text-white ps-3 fs-7">Taxes</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href="{{ route('accountgroups') }}"

                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/new_order.png') }}

                                    alt="">

                                <p class="text-white ps-3 fs-7">Account Group</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href="{{ route('paymentterms') }}"

                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/stock.png') }}

                                    alt="">

                                <p class="text-white ps-3 fs-7">Payment Terms</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href="{{ route('employeestype') }}"

                                class="d-flex align-items-center text-decoration-none "><img

                                    src={{asset ('images/new_order.png') }}  alt="">

                                <p class="text-white ps-3 fs-7">Employees Type</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href="{{ route('membership') }}"

                                class="d-flex align-items-center text-decoration-none "><img

                                   src={{asset ('images/order_list.png') }} alt="">

                                <p class="text-white ps-3 fs-7">Membership List</p>

                            </a></li>

                              <li class="p-2 ps-5"><a href="{{route('additionalcharges')}}"

                                            class="d-flex align-items-center text-decoration-none "><img

                                                src={{asset ('images/order_list.png') }} alt="">

                                            <p class="text-white ps-3 fs-7">Additional Charges</p>

                                        </a></li>

                    </ul>

                </div>



                <li class="p-2 ps-5 {{ $isBranchActive ? 'active' : '' }}" onclick="toggle_branch()">

                    <a class="d-flex align-items-center justify-content-between text-decoration-none">



                        <!-- Left side: icon and label -->

                        <div class="d-flex align-items-center">

                            <img src={{asset ('images/pos.png') }} alt="">

                            <p class="text-white ps-3 fs-7 mb-0">Manage Branches</p>

                        </div>
                        <!-- Right side: chevron icon -->

                        <i class="bi bi-chevron-right text-white pe-2"></i>

                    </a>

                </li>



                <div class="branch_dropdown ps-3">

                    <ul>

                        <li class="p-2 ps-5"><a href="{{ route('branches_create') }}"

                                class="d-flex align-items-center text-decoration-none "><img  src={{asset ('images/new_order.png') }} alt="">

                           

                                <p class="text-white ps-3 fs-7">Add New</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href="{{ route('branches') }}"

                                class="d-flex align-items-center text-decoration-none "><img

                                   src={{asset ('images/order_list.png') }} alt="">

                                <p class="text-white ps-3 fs-7">View</p>

                            </a></li>

                    </ul>

                </div>



                <li class="p-2 ps-5 {{ $isContactActive ? 'active' : '' }}"><a href="{{ route('contactpage') }}"

                        class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/contact.png') }}

                            alt="">

                       

                        <p class="text-white ps-3 fs-7">Contact</p>

                    </a></li>

                <li class="p-2 ps-5 {{ $isEmployeeActive ? 'active' : '' }}"><a href="{{ route('employee') }}"

                        class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/employee.png') }}

                            alt="">

                        <p class="text-white ps-3 fs-7">Employee</p>

                    </a></li>

                <li class="p-2 ps-5 {{ $isInventoryActive ? 'active' : '' }}" onclick="toggle_inventory()">

                    <a class="d-flex align-items-center justify-content-between text-decoration-none">



                        <!-- Left: Icon and Label -->

                        <div class="d-flex align-items-center">

                             <img src={{asset ('images/Inventory.png') }} alt="">

                            <p class="text-white ps-3 fs-7 mb-0">Inventory</p>

                        </div>

                        <!-- Right: Chevron Icon -->

                        <i class="bi bi-chevron-right text-white pe-2"></i>

                    </a>

                </li>



                <div class="inventory_dropdown ps-3">

                    <ul>

                        <li class="p-2 ps-5"><a href="{{ route('productpage') }}"

                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/product.png') }}

                                    alt="">

                                <p class="text-white ps-3 fs-7">Product</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href="{{ route('stock') }}"

                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/stock.png') }}

                                    alt="">

                                <p class="text-white ps-3 fs-7">Stock</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href="{{ route('categoriesbrand') }}"

                                class="d-flex align-items-center text-decoration-none "><img

                                    src={{asset ('images/catagpry-brand.png') }} alt="">

                                <p class="text-white ps-3 fs-7">Catagory/Brand</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href="{{ route('stocktransfer') }}"

                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/product.png') }}

                                    alt="">

                                <p class="text-white ps-3 fs-7">Stock Transfer</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href="{{ route('department') }}"

                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/product.png') }}

                                    alt="">

                                <p class="text-white ps-3 fs-7">Department</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href="{{ route('recipe') }}"

                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/product.png') }}

                                    alt="">

                                <p class="text-white ps-3 fs-7">Recipe</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href="{{ route('productb2bmapping') }}"

                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/product.png') }}

                                    alt="">

                                <p class="text-white ps-3 fs-7">B2B Product Price Mapping</p>

                            </a></li>

                    </ul>

                </div>

                <li class="p-2 ps-5 {{ $isPOSActive ? 'active' : '' }}" onclick="toggle_pos()">

                    <a class="d-flex align-items-center justify-content-between text-decoration-none">



                        <!-- Left: Icon and Text -->

                        <div class="d-flex align-items-center">

                            <img src={{asset ('images/pos.png') }} alt="">

                            <p class="text-white ps-3 fs-7 mb-0">POS</p>

                        </div>



                        <!-- Right: Chevron Icon -->

                        <i class="bi bi-chevron-right text-white pe-2"></i>



                    </a>

                </li>





                <div class="pos_dropdown ps-3">

                    <ul>

                        <li class="p-2 ps-5"><a href="{{ route('pos_create') }}"

                                class="d-flex align-items-center text-decoration-none "><img

                                    src={{asset ('images/new_order.png') }} alt="">

                                <p class="text-white ps-3 fs-7">New Order</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href="{{ route('pos') }}"

                                class="d-flex align-items-center text-decoration-none "><img

                                    src={{asset ('images/order_list.png') }} alt="">

                                <p class="text-white ps-3 fs-7">Order List</p>

                            </a></li>

                    </ul>

                </div>



                <li class="p-2 ps-5 {{ $isSettingsActive ? 'active' : '' }}" onclick="toggle_settings()">

                    <a href="#" class="d-flex align-items-center justify-content-between text-decoration-none">



                        <!-- Left: Icon and Text -->

                        <div class="d-flex align-items-center">

                             <img src={{asset ('images/setting.png') }} alt="">

                            <p class="text-white ps-3 fs-7 mb-0">Settings</p>

                        </div>



                        <!-- Right: Chevron Icon -->

                        <i class="bi bi-chevron-right text-white pe-2"></i>



                    </a>

                </li>



                <div class="settings_dropdown ps-3">

                    <ul>

                        <li class="p-2 ps-5"><a href="{{ route('settings_general') }}"

                                class="d-flex align-items-center text-decoration-none "> <img src="{{ asset('images/product.png') }}" alt="">

                                <p class="text-white ps-3 fs-7">General</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href=""

                                class="d-flex align-items-center text-decoration-none ">

                                   <img src="{{ asset('images/stock.png') }}" alt="">

                                <p class="text-white ps-3 fs-7">Inventory</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href=""

                                class="d-flex align-items-center text-decoration-none ">

                                    <img src="{{ asset('images/catagpry-brand.png') }}" alt="">

                                <p class="text-white ps-3 fs-7">Pos</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href=""

                                class="d-flex align-items-center text-decoration-none ">

                                    <img src="{{ asset('images/catagpry-brand.png') }}" alt="">

                                <p class="text-white ps-3 fs-7">Notification</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href=""

                                class="d-flex align-items-center text-decoration-none ">

                                   <img src="{{ asset('images/catagpry-brand.png') }}" alt="">

                                <p class="text-white ps-3 fs-7">Purchase</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href=""

                                class="d-flex align-items-center text-decoration-none ">

                                    <img src="{{ asset('images/catagpry-brand.png') }}" alt="">

                                <p class="text-white ps-3 fs-7">Sales</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href=""

                                class="d-flex align-items-center text-decoration-none ">

                                    <img src="{{ asset('images/catagpry-brand.png') }}" alt="">

                                <p class="text-white ps-3 fs-7">Integration</p>

                            </a></li>

                        <li class="p-2 ps-5"><a href=""

                                class="d-flex align-items-center text-decoration-none ">

                                    <img src="{{ asset('images/catagpry-brand.png') }}" alt="">

                                <p class="text-white ps-3 fs-7">Logs</p>

                            </a></li>

                    </ul>

                </div>

            </ul>

        </div>



        <div class="lower_side_menus display-absolute bottom-0 w-100 fs-5 p-3 ps-5">

            <a href="#" class="text-decoration-none text-white fs-7"> <i

                    class="fa-solid fa-question text-white ms-2 me-3 fs-7"></i>Help</a>

        </div>

    </div>

</div>
    </div>



    <div class="d-flex flex-column contect-area flex-grow-1 bg-danger w-100">

      <nav class="d-flex bg-primary justify-content-between align-items-center position-fixed ms-0 nav ">





        <div class="nav-left d-flex h-100 justify-content-between align-items-center">

          <div class="profile_bar d-flex align-items-center justify-content-between px-2 border-0">



            <div class="dropdown ms-2" onclick="toggle_sidebar()">

              <img src="{{ asset('images/full_hamburger.png') }}" alt="">

            </div>

            <div class="d-flex align-items-center profile_details">

              <div class="logo_container overflow-hidden">

                <img src="{{ asset('images/logo.png') }}" alt="">
              </div>

              <h1 class="fs-5 ps-1 mb-0 text-white">Sports 360</h1>

            </div>

          </div>

          <div class="d-none d-lg-flex">

            <i class="fa-solid fa-magnifying-glass fs-6 text-white m-1"></i>

            <p class="text-white fs-7 pb-1">Quick search</p>

          </div>

        </div>

        <div class="nav-right d-flex h-100 g-1">

          <div class="d-none d-md-flex align-items-center ">

            <div class="bg-primary p-3 d-flex align-items-center justify-content-center rounded-0 rounded-bottom"

              style="max-width: 900px;">

              <!-- Wi-Fi Icon -->

              <div class="text-white me-4 fs-5"> <!-- fs-1 for larger font size -->

                <i class="fas fa-wifi"></i>

              </div>



              <!-- Tools Section -->

              <div class="d-flex">

                <!-- Printer Icon -->

                <button

                  class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-6 mx-1 rounded-0 rounded-bottom border-0">

                  <i class="fas fa-print"></i>

                </button>



                <!-- Gear Icon -->

                <button

                  class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-6 mx-1 rounded-0 rounded-bottom border-0">

                  <i class="fas fa-cog"></i>

                </button>



                <!-- Cubes Icon (using fa-cubes for a similar look) -->

               <button

                                    class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-6 mx-1 rounded-0 rounded-bottom border-0"

                                    type="button" data-bs-toggle="offcanvas" data-bs-target="#productOffcanvas"

                                    aria-controls="productOffcanvas">

                                    <i class="fas fa-cubes"></i>

                                </button>


                <button

                  class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-6 mx-1 rounded-0 rounded-bottom border-0"

                  data-bs-toggle="modal" data-bs-target="#discardModal">

                  <i class="fas fa-trash-alt"></i>

                </button>

                <!-- Puzzle Piece Icon (using fa-puzzle-piece for a similar look) -->

               <button

                  class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-6 mx-1 rounded-0 rounded-bottom border-0"
                
                  onclick="toggleFullscreen(this)" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Toggle Fullscreen">
                
                  <i class="fas fa-expand"></i>
                
                </button>



                <!-- Times (X) Icon -->

                <button

                  class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-6 mx-1 rounded-0 rounded-bottom border-0">

                  <i class="fas fa-times"></i>

                </button>

                <!-- Right Arrow Icon -->

                <form action="{{ route('logout') }}" method="POST" class="d-inline">

                  @csrf
                
                  <button type="submit"
                
                    class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-6 mx-1 rounded-0 rounded-bottom border-0">  <i class="fas fa-arrow-right"></i>
                
                  </button>
                
                </form>

              </div>

            </div>

          </div>

        </div>

      </nav>


      <div class="sss d-flex flex-grow-1 w-100 justify-content-center bg-white">

        <div class="row w-100">


          <div class="col-9 p-3">

            <div class="container d-flex flex-column vh-100">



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

                  </div>

                </div>

                <div class="col-md-4">

                  <input type="text" class="form-control" placeholder="Scan Sales Invoice">

                </div>

              </div>



              <div class="table-responsive flex-grow-1 overflow-y-scroll">

                <table class="table table-dark table-sm mb-0">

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
                        <option   value="{{ $charge->id }}"  data-value="{{ $charge->default_value ?? 0 }}" data-tax="{{ $charge->tax_id }}" data-group="{{ $charge->group_id }}"  >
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

<div class="modal fade" id="redeemCreditModal" tabindex="-1" aria-labelledby="redeemCreditModalLabel" aria-hidden="true">

  <div class="modal-dialog" style="max-width:350px;">

    <div class="modal-content">

      <div class="modal-header">

        <h5 class="modal-title fw-bold">Redeem Credit</h5>

        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

      </div>



      <div class="modal-body">

        <div class="mb-3">

          <div class="form-check form-check-inline">

            <input class="form-check-input" type="radio" name="creditType" id="creditNote" value="credit_note" checked>

            <label class="form-check-label" for="creditNote">Credit Note</label>

          </div>

          <div class="form-check form-check-inline">

            <input class="form-check-input" type="radio" name="creditType" id="advancePayment" value="advance_payment">

            <label class="form-check-label" for="advancePayment">Advance Payment</label>

          </div>

        </div>



        <div class="mb-3">

          <span class="badge bg-dark fs-6">Invoice Balance: ₹<span id="invoiceBalanceText">0.00</span></span>

        </div>



        <div id="creditNoteSection">

          <input type="text" class="form-control mb-2" placeholder="Sales Return" id="creditBarcodeInput">

          <p>Credit Note Date: <span>N/A</span></p>

          <p>Credit Amount: ₹<span>0.00</span></p>

          <p>Credit Available: ₹<span>0.00</span></p>

          <input type="number" class="form-control mt-2" placeholder="Apply Credit" id="applyCreditAmount" />

        </div>



        <div id="advancePaymentSection" style="display:none;">

          <input type="text" class="form-control mb-2" placeholder="Advance payment" id="advanceBarcodeInput">

          <p>Adv Payment Date: <span>N/A</span></p>

          <p>Adv Payment Amt: ₹<span>0.00</span></p>

          <p>Amount Available: ₹<span>0.00</span></p>

          <input type="number" class="form-control mt-2" placeholder="Apply Amount" id="applyAdvanceAmount" />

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

          <select id="paymentAccount" class="form-select" style="width: 100%; font-size: 14px; padding: 6px 10px;">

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

          <label style="display: block; font-weight: 500; margin-bottom: 4px;">Card Transaction No.</label>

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

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('1')">1</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('2')">2</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('3')">3</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('+05')">+05</button></div>



          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('4')">4</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('5')">5</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('6')">6</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('+10')">+10</button></div>



          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('7')">7</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('8')">8</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('9')">9</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('+20')">+20</button></div>



          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('C')">C</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('0')">0</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('.')">.</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('+50')">+50</button></div>



          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('+100')">+100</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('+500')">+500</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="handleKeypad('+2000')">+2000</button></div>

          <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="clearLastDigit()">⌫</button></div>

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





<div id="couponModal" style="display: none; font-family: sans-serif; width: 300px; padding: 20px; border: 1px solid #ccc; border-radius: 6px; box-shadow: 0 0 10px rgba(0,0,0,0.2); background: #fff;">

  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">

    <h3 style="margin: 0;">Apply Coupon</h3>

    <span style="cursor: pointer; font-weight: bold;" onclick="closeCouponModal()">×</span>

  </div>



  <!-- Invoice Balance Badge -->

  <div style="text-align: center; margin-bottom: 15px;">

    <span style="background-color: black; color: white; padding: 6px 12px; border-radius: 4px; font-weight: bold;">

      Invoice Balance: <span id="invoiceBalance">1999</span>

    </span>

  </div>



  <!-- Input field -->

  <input type="text" id="couponCode" placeholder="Enter coupon code" style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;" />



  <!-- Fake Labels -->

  <div style="background: #f0f2f7; padding: 10px; font-weight: bold; margin-bottom: 5px;">Coupon Name</div>

  <div style="background: #f0f2f7; padding: 10px; font-weight: bold; margin-bottom: 10px;">Customer Coupon</div>



  <!-- Button -->

  <button onclick="applyCoupon()" style="width: 100%; padding: 8px; background-color: #007bff; color: white; border: none; border-radius: 4px; font-weight: bold;">

    Apply

  </button>



  <!-- Error Message -->

  <div id="couponError" style="color: red; margin-top: 10px;"></div>

</div>



              <div class="container-fluid p-0 py-2 border-top border-bottom">



                <div class="form-group mb-3">

                  <label for="remarksInput" class="form-label visually-hidden">Remarks</label>

                  <input type="text" class="form-control border-primary border-2" id="remarksInput"

                    placeholder="Remarks">

                </div>

                <div class="row align-items-center g-2">

                  <div class="col text-center border-start border-end">

                    <h5 class="mb-0" id="totalQty">0</h5>

                    <small class="text-muted">Quantity</small>

                  </div>



                  <div class="col text-center border-end">

                    <h5 class="mb-0" id="totalMrp">0</h5>

                    <small class="text-muted">MRP</small>

                  </div>



                  <div class="col text-center border-end">

                    <h5 class="mb-0" id="totalTax">0</h5>

                    <small class="text-muted">Tax Amount</small>

                  </div>



                  <div class="col-auto text-center border-end">

                    <h5 class="mb-0" id="totalAdditionalCharges">0.00</h5>

                    <button class="btn btn-dark btn-sm px-3 py-1" id="showAdditionalCharges">Add. Charges+</button>



                  </div>



                  <div class="col text-center border-end">

                    <h5 class="mb-0" id="totalDiscount">0</h5>

                    <small class="text-muted">Discount</small>

                  </div>



                  <div class="col-auto border-end">

                    <div class="input-group input-group-sm">

                      <span class="input-group-text bg-dark text-white border-0">%</span>

                      <input type="text" class="form-control text-end" id="flatDiscount"value="0.00">

                    </div>

                    <small class="text-muted d-block text-center mt-1">Flat Discount</small>

                  </div>



                  <div class="col-auto border-end">

                    <input type="text" class="form-control form-control-sm text-end" placeholder="Round Off">

                    <small class="text-muted d-block text-center mt-1" id="roundOff">Round OFF</small>

                  </div>



                  <div class="col-auto text-end border-end">

                    <h5 class="mb-0 text-primary" id="totalAmount">0</h5>

                    <small class="text-muted">Amount</small>

                  </div>

                </div>

              </div>







              <div class="container-fluid p-0 py-2">

                <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-6 g-2">

                  <!-- Row 1 -->

                  <div class="col">

                    <button

                     id="multiplePayBtn"

                      class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white">

                      <i class="fas fa-money-check-alt fs-7 me-1"></i>

                      <span class="fs-8">Multiple Pay (F12)</span>

                    </button>

                  </div>

                  <div class="col">

                    <button id="redeemCreditBtn"

                      class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white">

                      <i class="fas fa-redo-alt fs-7 me-1"></i>

                      <span class="fs-8">Redeem Credit</span>

                    </button>

                  </div>

                  <div class="col">

                    <button id="holdBillBtn"

                      class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white">

                      <i class="fas fa-pause-circle fs-7 me-1"></i>

                      <span class="fs-8">Hold (F6)</span>

                    </button>

                  </div>

                  <div class="col">

                    <button

                      class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white">

                      <i class="fas fa-qrcode fs-7 me-1"></i>

                      <span class="fs-8">UPI (F5)</span>

                    </button>

                  </div>

                  <div class="col">

                    <button  id="cardBtn"

                      class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white">

                      <i class="fas fa-credit-card fs-7 me-1"></i>

                      <span class="fs-8">Card (F3)</span>

                    </button>

                  </div>

                  <div class="col">

                    <button id="cashBtn"

                      class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white">

                      <i class="fas fa-rupee-sign fs-7 me-1"></i>

                      <span class="fs-8">Cash (F4)</span>

                    </button>

                  </div>



                  <!-- Row 2 -->

                  <div class="col mt-2">

                    <button id="applyCouponBtn"

                      class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white">

                      <i class="fas fa-ticket-alt fs-7 me-1"></i>

                      <span class="fs-8">Apply Coupon</span>

                    </button>

                  </div>

                  <div class="col mt-2">

                    <button id="payLaterBtn"

                      class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white">

                      <i class="fas fa-clock fs-7 me-1"></i>

                      <span class="fs-8">Pay Later (F11)</span>

                    </button>

                  </div>

                  <div class="col mt-2">

                    <button

                      class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white">

                      <i class="fas fa-file-invoice fs-7 me-1"></i>

                      <span class="fs-8">Hold & Print (F7)</span>

                    </button>

                  </div>

                  <div class="col mt-2">

                    <button

                      class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white">

                      <i class="fas fa-print fs-7 me-1"></i>

                      <span class="fs-8">UPI & Print (F10)</span>

                    </button>

                  </div>

                  <div class="col mt-2">

                    <button

                      class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white">

                      <i class="fas fa-credit-card fs-7 me-1"></i>

                      <span class="fs-8">Card & Print (F9)</span>

                    </button>

                  </div>

                  <div class="col mt-2">

                    <button

                      class="btn btn-dark w-100 px-0 py-2 d-flex align-items-center justify-content-center text-white">

                      <i class="fas fa-cash-register fs-7 me-1"></i>

                      <span class="fs-8">Cash & Print (F8)</span>

                    </button>

                  </div>

                </div>

              </div>









            </div>

          </div>







          <div class="col-3 ps-0 py-3">

            <div class="container card-container rounded shadow-none border">

              <div class="row">

               <div class="col-6 col-md-4 p-0 m-0">



  <!-- Hold Bill Button Styled Like Others -->

  <div id="holdBillPanel" class="d-flex flex-column align-items-center justify-content-center bg-white border p-3 rounded text-center position-relative" style="height: 100px; cursor: pointer;">

    <i class="fas fa-pause fs-2 text-dark mb-1"></i>

    <span class="text-dark fw-semibold small">Hold Bill</span>



    <!-- Held Bills Dropdown -->

    <div id="heldBillDropdown" class="position-absolute bg-white border rounded shadow-sm mt-2 p-2" style="top: 100%; left: 0; width: 250px; z-index: 1000; display: none; max-height: 200px; overflow-y: auto;">

      <ul class="list-group small" id="heldBillList">

        <li class="text-center text-muted">No Data Available</li>

      </ul>

    </div>

  </div>









                </div>

                <div class="col-6 col-md-4 p-0 m-0">

                  <div class="payment-option d-flex flex-column align-items-center p-3 rounded-lg"

                    data-bs-toggle="modal" data-bs-target="#paymentsModal" style="cursor: pointer;">

                    <i class="fas fa-money-check-alt fs-3"></i>

                    <span class="fs-8">Payments</span>

                  </div>



                </div>

                <div class="col-6 col-md-4 p-0 m-0">

                  <div class="payment-option d-flex flex-column align-items-center p-3 rounded-lg">

                    <i class="fas fa-gift fs-3"></i>

                    <span class="fs-8">Redeem Loyalty</span>

                  </div>

                </div>

                <div class="col-6 col-md-4 p-0 m-0">

                  <div class="payment-option d-flex flex-column align-items-center p-3 rounded-lg"

                    data-bs-toggle="modal" data-bs-target="#paymentModal" style="cursor: pointer;">

                    <i class="fas fa-plus-circle fs-3"></i>

                    <span class="fs-8">Add Payment</span>

                  </div>

                </div>

                <div class="col-6 col-md-4 p-0 m-0">

                  <div class="payment-option d-flex flex-column align-items-center p-3 rounded-lg"

                    onclick="showCreditNoteModal()" style="cursor: pointer;">

                    <i class="fas fa-file-invoice fs-3"></i>

                    <span class="fs-8">Credit Notes</span>

                  </div>

                </div>

                <div class="col-6 col-md-4 p-0 m-0">

                  <div class="payment-option d-flex flex-column align-items-center p-3 rounded-lg">

                    <i class="fas fa-list fs-3"></i>

                    <span class="fs-8">Order</span>

                  </div>

                </div>

                <div class="col-6 col-md-4 p-0 m-0">

                  <div class="payment-option d-flex flex-column align-items-center p-3 rounded-lg">

                    <i class="fas fa-cash-register fs-3"></i>

                    <span class="fs-8">Cash Control</span>

                  </div>

                </div>

              </div>

            </div>

            <div class="card my-2">

              <div class="card-header border-0">

                <h5 class="mb-0">Customer Details</h5>

              </div>

              <div class="card-body py-1">

                <dl class="row mb-0">

                  <dt class="col-sm-8">Last Visited</dt>

                  <dd class="col-sm-4"></dd>



                  <dt class="col-sm-8">Last Bill Amount</dt>

                  <dd class="col-sm-4">0</dd>



                  <dt class="col-sm-8">Most Purchased Item</dt>

                  <dd class="col-sm-4">0</dd>



                  <dt class="col-sm-8">Payment Mode</dt>

                  <dd class="col-sm-4">N/A</dd>



                  <dt class="col-sm-8">Due Payment</dt>

                  <dd class="col-sm-4">0</dd>



                  <dt class="col-sm-8">Total Purchase</dt>

                  <dd class="col-sm-4">0</dd>



                  <dt class="col-sm-8">Loyalty Points</dt>

                  <dd class="col-sm-4">0</dd>



                  <dt class="col-sm-8">Member Ship</dt>

                  <dd class="col-sm-4">N/A</dd>



                  <dt class="col-sm-8">Member Ship Discount</dt>

                  <dd class="col-sm-4">

                    <i class="fas fa-plus-circle"></i> 0

                  </dd>

                </dl>

              </div>

            </div>

            <div class="card">

              <div class="card-body">

                <div class="mb-3">

                  <h6 class="mb-0">Last Bill No.: ORD59</h6>

                </div>

                <div class="mb-4">

                  <h6 class="mb-0">Last Bill Amount: ₹</h6>

                </div>

                <div class="d-grid">

                  <button class="btn btn-primary btn-lg py-1">

                    <i class="fas fa-print me-2"></i> Last Bill Print

                  </button>

                </div>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>











  </div>

  </div>

  <!-- modal for credit notes -->

  <div id="creditNoteModal" class="modal d-none" tabindex="-1">

    <div class="modal-dialog modal-xl">

      <div class="modal-content rounded-0">

        <div class="modal-header">

          <h5 class="modal-title">Credit Note Details</h5>

          <button type="button" class="btn-close" onclick="hideCreditNoteModal()" aria-label="Close"></button>

        </div>

        <div class="modal-body">

          <div class="d-flex justify-content-between mb-3">

            <div>

              <label for="entriesSelect" class="form-label me-2">Display</label>

              <select class="form-select w-auto" id="entriesSelect">

                <option>10</option>

                <option>25</option>

                <option>50</option>

              </select>

            </div>

            <div>

              <label for="searchInput" class="form-label me-2">Search:</label>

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

                <td colspan="9">No data available in table</td>

              </tr>

            </tbody>

          </table>



          <div>

            <div>Showing 0 to 0 of 0 entries</div>

            <div class="d-flex justify-content-center">

              <button class="btn btn-outline-secondary rounded-0 btn-sm">&lt;</button>

              <button class="btn btn-outline-secondary rounded-0 btn-sm">&gt;</button>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

  <!-- modal end -->

  <!-- Modal add payment-->

  <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">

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

  </div>

  <!-- modal end  -->



  <!-- Payments Modal -->

  <div class="modal fade" id="paymentsModal" tabindex="-1" aria-labelledby="paymentsModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-xl">

      <div class="modal-content">

        <div class="modal-header">

          <h5 class="modal-title" id="paymentsModalLabel">Payments</h5>

          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

        </div>



        <div class="modal-body">

          <div class="d-flex align-items-center mb-3">

            <div class="form-check me-3">

              <input class="form-check-input" type="radio" name="paymentType" id="receipt" checked>

              <label class="form-check-label" for="receipt">Receipt</label>

            </div>

            <div class="form-check">

              <input class="form-check-input" type="radio" name="paymentType" id="payment">

              <label class="form-check-label" for="payment">Payment</label>

            </div>

            <input type="text" class="form-control ms-auto search-input" placeholder="Search List...">

          </div>



          <div class="table-responsive">

            <table class="table table-bordered align-middle text-center">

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

                <!-- Sample Rows -->

                <tr>

                  <td>1</td>

                  <td><a href="#" class="tablea">PAY247</a></td>

                  <td>anmika</td>

                  <td>Cash</td>

                  <td>AgainstBill</td>

                  <td>28/05/2025</td>

                  <td>2099.00</td>

                  <td>Swimming Pool Kurukshetra</td>

                  <td><span class="action-dots">⋮</span></td>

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

                  <td><span class="action-dots">⋮</span></td>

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

                  <td><span class="action-dots">⋮</span></td>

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

                  <td><span class="action-dots">⋮</span></td>

                </tr>

              </tbody>

            </table>

          </div>



          <nav>

            <ul class="pagination justify-content-end">

              <li class="page-item disabled">

                <a class="page-link">‹</a>

              </li>

              <li class="page-item active"><a class="page-link bg-primary-custom" href="#">1</a></li>

              <li class="page-item"><a class="page-link" class="tablea" href="#">2</a></li>

              <li class="page-item"><a class="page-link" class="tablea" href="#">3</a></li>

              <li class="page-item"><a class="page-link" class="tablea" href="#">4</a></li>

              <li class="page-item"><a class="page-link" class="tablea" href="#">5</a></li>

              <li class="page-item"><a class="page-link" class="tablea" href="#">…</a></li>

              <li class="page-item"><a class="page-link" class="tablea" href="#">26</a></li>

              <li class="page-item">

                <a class="page-link" href="#">›</a>

              </li>

            </ul>

          </nav>

          <div class="text-start small">Showing 1 to 10 of 256 entries</div>

        </div>

      </div>

    </div>

  </div>

  <!-- modal end -->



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

            <label>Select State<span class="text-danger">*</span></label>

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

              <label>Select City<span class="text-danger">*</span></label>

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

             <select class="form-select form-select-sm" name="gst_type" id="gstTypeSelect" required>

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





</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>

<script>



  window.addEventListener("resize", function () {

    refresh_graphs();

  });



  function refresh_graphs() {

    let sidebar = document.querySelector(".side_menus");

    let sss = document.querySelector(".sss");

    let nav = document.querySelector(".nav");

    // let computedWidth = window.getComputedStyle(sidebar).width;



    function repeatFunctionWithInterval(intervalInSeconds, durationInSeconds) {

      const intervalMs = intervalInSeconds * 1000;

      const durationMs = durationInSeconds * 1000;

      const startTime = performance.now();



      const intervalId = setInterval(() => {

        let computedWidth = window.getComputedStyle(sidebar).width;

        // sss.style.paddingLeft = computedWidth;

        nav.style.marginLeft = computedWidth;

        // nav.style.width = `calc(100% - ${computedWidth})`;

        nav.style.width = `calc(100%)`;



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



  



  function colapse_sidebar() {

    let sidebar = document.querySelector(".sidebar");

    let profile_details = document.querySelector(".profile_details");

    let sidebar_list_items = document.querySelectorAll(".side_menus li");

    let hamburger = document.querySelector(".dropdown");

    let lower_side_menus = document.querySelector(".lower_side_menus");



    sidebar.style.width = "0px";

    // lower_side_menus.style.display="none"



    profile_details.classList.remove("d-flex");

    profile_details.classList.add("d-none");



    sidebar_list_items.forEach((item) => {

      item.classList.remove("ps-5");

      item.classList.add("px-4");

      // item.style.display="none";

      let link = item.querySelector("a");

      if (link) {

        let textSpan = link.querySelector("span:not(.icon)");

        if (textSpan) {

          textSpan.style.display = "none";

        }

      }



      let p = item.querySelector("p");

      if (p) {

        p.classList.add("d-none");

      }

    });



    hamburger.classList.add("mx-3");



    let lowerSideMenuLink = lower_side_menus.querySelector("a");

    if (lowerSideMenuLink) {

      lowerSideMenuLink.dataset.originalHtml = lowerSideMenuLink.innerHTML;

      lowerSideMenuLink.innerHTML =

        '<i class="fa-solid fa-question text-white ms-2 me-3 fs-7"></i>';

      lower_side_menus.classList.remove("ps-5");

      lower_side_menus.classList.add("ps-4");

    }



    refresh_graphs();

  }



  function open_sidebar() {

    console.log('open sidebar');



    let sidebar = document.querySelector(".sidebar");

    let profile_details = document.querySelector(".profile_details");

    let sidebar_list_items = document.querySelectorAll(".side_menus li");

    let hamburger = document.querySelector(".dropdown");

    let upper_side_menus = document.querySelector(".upper_side_menus");

    let lower_side_menus = document.querySelector(".lower_side_menus");



    upper_side_menus.style.display = "block";

    lower_side_menus.style.display = "block";



    sidebar.style.width = "250px";



    profile_details.classList.remove("d-none");

    profile_details.classList.add("d-flex");



    sidebar_list_items.forEach((item) => {

      item.classList.remove("px-4");

      item.classList.add("ps-5");

      let link = item.querySelector("a");

      if (link) {

        let textSpan = link.querySelector("span:not(.icon)");

        if (textSpan) {

          textSpan.style.display = "";

        }

      }



      let p = item.querySelector("p");

      if (p) {

        p.classList.remove("d-none");

      }

    });



    hamburger.classList.remove("mx-3");



    let lowerSideMenuLink = lower_side_menus.querySelector("a");

    if (lowerSideMenuLink) {

      if (lowerSideMenuLink.dataset.originalHtml) {

        lowerSideMenuLink.innerHTML = lowerSideMenuLink.dataset.originalHtml;

      } else {

        lowerSideMenuLink.innerHTML = `<i class="fa-solid fa-question text-white ms-2 me-3 fs-7"></i><span>Help & Support</span>`;

      }

      lower_side_menus.classList.remove("ps-4");

      lower_side_menus.classList.add("ps-5");

    }



    refresh_graphs();

  }





  let sidebar = document.querySelector(".sidebar");

  let computedWidth = window.getComputedStyle(sidebar).width

  console.log("ddddd: " + computedWidth);



  function toggle_sidebar() {

    console.log('toggel');



    let sidebar = document.querySelector(".sidebar");

    let computedWidth = window.getComputedStyle(sidebar).width

    console.log(computedWidth);





    if (sidebar.style.width == "0px" || parseFloat(computedWidth) < 10) {

      open_sidebar();

    } else {

      colapse_sidebar();

    }

  }













  const mediaQuery = window.matchMedia('(max-width: 1100px)');





  function handleMediaQueryChange(e) {

    if (e.matches) {

      // The media query is active (screen width is 1100px or less)

      colapse_sidebar();

    } else {



      // console.log('Screen is greater than 1100px. Media query is inactive.');

      open_sidebar();

    }

  }



  // 1. Add the event listener for changes to the media query state

  // mediaQuery.addEventListener('change', handleMediaQueryChange);



  // 2. Call the function once initially to check the current state on page load

  // handleMediaQueryChange(mediaQuery);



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



function toggle_inventory() {

  let inventory_dropdown = document.querySelector(".inventory_dropdown");

  inventory_dropdown.style.overflow = "hidden";

  inventory_dropdown.style.transition = "0.3s ease";

  let computedHeight = window.getComputedStyle(inventory_dropdown).height;



  if (computedHeight === "0px") {

    inventory_dropdown.style.height = "300px";

    document.querySelector(".pos_dropdown").style.height = "0px";

    document.querySelector(".settings_dropdown").style.height = "0px";

    document.querySelector(".branch_dropdown").style.height = "0px";

    document.querySelector(".master_data_dropdown").style.height = "0px";

  } else {

    inventory_dropdown.style.height = "0px";

  }

}



function toggle_pos() {

  let pos_dropdown = document.querySelector(".pos_dropdown");

  pos_dropdown.style.overflow = "hidden";

  pos_dropdown.style.transition = "0.2s ease";

  let computedHeight = window.getComputedStyle(pos_dropdown).height;



  if (computedHeight === "0px") {

    pos_dropdown.style.height = "80px";

    document.querySelector(".inventory_dropdown").style.height = "0px";

    document.querySelector(".settings_dropdown").style.height = "0px";

  } else {

    pos_dropdown.style.height = "0px";

  }

}



function toggle_settings() {

  let pos_dropdown = document.querySelector(".settings_dropdown");

  pos_dropdown.style.overflow = "hidden";

  pos_dropdown.style.transition = "0.6s ease";

  let computedHeight = window.getComputedStyle(pos_dropdown).height;

  



  if (computedHeight === "0px") {

    pos_dropdown.style.height = "320px";

    document.querySelector(".inventory_dropdown").style.height = "0px";

    document.querySelector(".pos_dropdown").style.height = "0px";

  } else {

    pos_dropdown.style.height = "0px";

  }

}

function toggle_master_data() {

  let master_data_dropdown = document.querySelector(".master_data_dropdown");

  master_data_dropdown.style.overflow = "hidden";

  master_data_dropdown.style.transition = "0.3s ease";

  let computedHeight = window.getComputedStyle(master_data_dropdown).height;



  if (computedHeight === "0px") {

    master_data_dropdown.style.height = "240px";

    document.querySelector(".inventory_dropdown").style.height = "0px";

    document.querySelector(".settings_dropdown").style.height = "0px";

  } else {

    master_data_dropdown.style.height = "0px";

  }

}

function toggle_branch() {

  let branch_dropdown = document.querySelector(".branch_dropdown");

  branch_dropdown.style.overflow = "hidden";

  branch_dropdown.style.transition = "0.2s ease";

  let computedHeight = window.getComputedStyle(branch_dropdown).height;



  if (computedHeight === "0px") {

    branch_dropdown.style.height = "80px";

    document.querySelector(".inventory_dropdown").style.height = "0px";

    document.querySelector(".settings_dropdown").style.height = "0px";

  } else {

    branch_dropdown.style.height = "0px";

  }

}

toggle_inventory();

toggle_pos();

toggle_settings();

toggle_branch();

toggle_master_data()





$(document).ready(function () {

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

      data: function (params) {

        return { q: params.term };

      },

      processResults: function (data) {

        let results = $.map(data, function (item) {

          return {

            id: item.id,

            first_name: item.first_name,

            last_name: item.last_name,

            phone: item.mobile_no,

            text: item.company_name

          };

        });



        // ✅ Push Add New Contact to end

        results.push({

          id: '__add_new__',

          text: '➕ Add New Contact',

          is_add_option: true

        });



        return { results: results };

      },

      cache: true

    },

    templateResult: formatUser,

    templateSelection: formatUserSelection,

    escapeMarkup: function (markup) { return markup; }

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

    return `${user.first_name || ''} ${user.last_name || ''}`.trim();

  }



  // ✅ Handle Add Contact trigger

  $('#userSelect').on('select2:select', function (e) {

    const data = e.params.data;

    if (data.is_add_option || data.id === '__add_new__') {

      $('#addContactModal').modal('show');

      $('#userSelect').val('0').trigger('change'); // Reset to Walk-in

    }

  });



  // ✅ WhatsApp auto-fill

  $('input[name="whatsapp"]').on('input', function () {

    whatsappManuallyEdited = true;

  });



  $('#mobileInput').on('input', function () {

    const mobile = $(this).val();

    if (!whatsappManuallyEdited) {

      $('input[name="whatsapp"]').val(mobile);

    }



    const isValid = /^[6-9]\d{9}$/.test(mobile);

    $('#mobileError').toggleClass('d-none', isValid);

  });



  // ✅ Contact Form Submission

  $('#addContactForm').on('submit', function (e) {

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

      success: function (response) {

        $('#addContactModal').modal('hide');

        $('#addContactForm')[0].reset();

        whatsappManuallyEdited = false;



        const newOption = new Option(response.contact_name, response.contact_id, true, true);

        $('#userSelect').append(newOption).trigger('change');



        alert(response.message);

      },

      error: function (xhr) {

        const errors = xhr.responseJSON?.errors || { error: ['Something went wrong.'] };

        alert(Object.values(errors).flat().join('\n'));

      }

    });

  });



  // ✅ Manual open Add Contact Modal

  $('#selectCustomer').on('click', function () {

    $('#addContactModal').modal('show');

  });

});





</script>

  <script>

  const stateCityMap = {

AndhraPradesh:['Visakhapatnam', 'Vijayawada', 'Guntur', 'Nellore', 'Kurnool', 'Rajahmundry', 'Tirupati', 'Kadapa', 'Kakinada', 'Anantapur', 'Eluru', 'Ongole', 'Chittoor', 'Machilipatnam', 'Srikakulam', 'Vizianagaram', 'Tenali', 'Adoni', 'Madanapalle', 'Nandyal', 'Proddatur', 'Hindupur', 'Bhimavaram', 'Gudivada', 'Tadepalligudem', 'Narasaraopet', 'Dharmavaram', 'Guntakal', 'Tadipatri', 'Bapatla', 'Samalkot', 'Amalapuram', 'Markapur', 'Jaggaiahpet', 'Tanuku', 'Ponnur', 'Chilakaluripet', 'Rayachoti', 'Rajampet', 'Palacole', 'Repalle', 'Jammalamadugu', 'Vinukonda', 'Mangalagiri'],

HimachalPradesh:['Shimla', 'Dharamshala', 'Mandi', 'Solan', 'Kullu', 'Chamba', 'Una', 'Hamirpur', 'Bilaspur', 'Kangra', 'Palampur', 'Nahan', 'Sundernagar'],	

Kerala:['Thiruvananthapuram', 'Kochi', 'Kozhikode', 'Kollam', 'Thrissur', 'Alappuzha', 'Kannur', 'Palakkad', 'Malappuram', 'Wayand', 'Kottayam', 'Idukki', 'Pathanamthitta', 'Kasargod', 'Ernakulam'],

MadhyaPradesh:['Indore', 'Bhopal', 'Jabalpur', 'Gwalior', 'Ujjain', 'Sagar', 'Ratlam', 'Rewa', 'Satna', 'Singrauli', 'Vidisha', 'Dewas', 'Chhindwara', 'Mandsaur', 'Morena', 'Sehore', 'Pithampur', 'Hoshangabad', 'Burhanpur', 'Khandwa', 'Narsinghpur', 'Neemuch'],

Maharashtra:['Mumbai', 'Pune', 'Nagpur', 'Nashik', 'Thane', 'Aurangabad', 'Solapur', 'Kalyan-Dombivli', 'Vasai-Virar', 'Kolhapur', 'Navi Mumbai', 'Ulhasnagar', 'Amravati', 'Nanded', 'Sangli-Miraj & Kupwad', 'Malegaon', 'Jalgaon', 'Akola', 'Bhusawal', 'Latur', 'Chandrapur', 'Jalna', 'Parbhani', 'Ahmednagar'],

Manipur:['Imphal', 'Thoubal', 'Lilong', 'Mayang Imphal', 'Kakching', 'Jiribam', 'Moreh', 'Bishnupur', 'Kangpokpi', 'Nongpok Sekmai'],	

Meghalaya:['Shillong', 'Tura', 'Jowai', 'Nongstoin'],

Mizoram:['Aizawl', 'Lunglei', 'Serchhip', 'Champhai', 'Kolasib', 'Mamit', 'Lawngtlai', 'Saitual', 'Siaha', 'Hnahthial', 'Khawzawl'],

Nagaland:['Kohima', 'Dimapur', 'Mokokchung', 'Tuensang', 'Wokha', 'Zunheboto', 'Mon', 'Phek', 'Longleng', 'Kiphire', 'Noklak'],

Odisha:['Cuttack', 'Bhubaneswar', 'Rourkela', 'Berhampur', 'Sambalpur', 'Puri', 'Balasore', 'Baripada', 'Bhadrak', 'Jharsuguda', 'Jajpur', 'Keonjhar', 'Koraput', 'Dhenkanal', 'Nabarangpur', 'Malkangiri', 'Sundargarh', 'Angul', 'Mayurbhanj'],

Rajasthan:['Jaipur', 'Jodhpur', 'Udaipur', 'Kota', 'Bikaner', 'Ajmer', 'Alwar', 'Bharatpur', 'Sikar', 'Bhilwara', 'Tonk', 'Chittorgarh', 'Barmer', 'Jhalawar', 'Pali', 'Dholpur', 'Hanumangarh', 'Sawai Madhopur', 'Rajsamand', 'Nagaur', 'Banswara', 'Dungarpur'],

Sikkim:['Gangtok', 'Namchi', 'Gyalshing', 'Mangan', 'Pakyong', 'Rangpo'],

TamilNadu:['Chennai', 'Coimbatore', 'Madurai', 'Tiruchirappalli', 'Salem', 'Erode', 'Tirunelveli', 'Vellore', 'Thanjavur', 'Dindigul', 'Thoothukudi', 'Nagercoil', 'Karur', 'Ranipet', 'Tiruppur', 'Nagapattinam', 'Cuddalore', 'Villupuram', 'Kanchipuram', 'Kumbakonam'],

Telangana:['Hyderabad', 'Warangal', 'Nizamabad', 'Karimnagar', 'Ramagundam', 'Khammam', 'Mahbubnagar', 'Nalgonda', 'Suryapet', 'Adilabad', 'Jagtial', 'Kamareddy', 'Mancherial', 'Medak', 'Nagarkurnool', 'Sangareddy', 'Vikarabad', 'Yadadri Bhuvanagiri'],	

Tripura:['Agartala', 'Udaipur', 'Dharmanagar', 'Kailashahar', 'Belonia', 'Ambassa', 'Dhalai', 'Teliamura'],

UttarPradesh:['Lucknow', 'Kanpur', 'Ghaziabad', 'Agra', 'Meerut', 'Varanasi', 'Allahabad (Prayagraj)', 'Bareilly', 'Aligarh', 'Moradabad', 'Saharanpur', 'Jhansi', 'Firozabad', 'Noida', 'Gorakhpur', 'Mathura', 'Muzaffarnagar', 'Shahjahanpur', 'Ayodhya', 'Rampur'],	

Uttarakhand:['Dehradun', 'Haridwar', 'Roorkee', 'Haldwani', 'Rishikesh', 'Nainital', 'Kashipur', 'Rudrapur', 'Pithoragarh', 'Almora', 'Bageshwar', 'Chamoli', 'Tehri', 'Pauri', 'Uttarkashi'],	

WestBengal:['Kolkata', 'Howrah', 'Durgapur', 'Asansol', 'Siliguri', 'Haldia', 'Malda', 'Bardhaman', 'Darjeeling', 'Kharagpur', 'Barrackpore', 'Jalpaiguri', 'Santipur', 'Balurghat', 'Krishnanagar', 'North 24 Parganas', 'South 24 Parganas', 'Diamond Harbour'],

Jharkhand:['Ranchi', 'Jamshedpur', 'Dhanbad', 'Bokaro Steel City', 'Deoghar', 'Hazaribagh', 'Giridih', 'Ramgarh', 'Medininagar', 'Phusro', 'Bharno', 'Chaibasa', 'Jamtara', 'Lohardaga', 'Madhupur', 'Manoharpur', 'Tatanagar'],	

Karnataka:['Bengaluru', 'Mysuru', 'Hubballi', 'Mangaluru', 'Belagavi', 'Davangere', 'Ballari', 'Vijayapura', 'Raichur', 'Shivamogga', 'Udupi', 'Bidar', 'Gulbarga', 'Dharwad', 'Kalaburagi', 'Kolar', 'Tumakuru', 'Chikkamagaluru', 'Hospet', 'Hassan', 'Mandya', 'Karwar', 'Shimoga'],

ArunachalPradesh:['Itanagar', 'Tawang', 'Pasighat', 'Ziro', 'Naharlagun', 'Bomdila', 'Changlang', 'Along (Aalo)', 'Khonsa', 'Seppa', 'Daporijo', 'Yingkiong', 'Tezu', 'Deomali'],

Chhattisgarh:['Raipur', 'Bhilai', 'Durg', 'Bilaspur', 'Korba', 'Raigarh', 'Rajnandgaon', 'Jagdalpur', 'Ambikapur', 'Dhamtari', 'Chirmiri', 'Mahasamund', 'Kanker', 'Durgukondal'],

Goa:['Panaji', 'Margao', 'Vasco da Gama', 'Mapusa', 'Ponda', 'Bicholim', 'Curchorem', 'Sanquelim', 'Valpoi', 'Canacona'],

Gujarat:['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Bhavnagar', 'Jamnagar', 'Gandhinagar', 'Junagadh', 'Anand', 'Navsari', 'Morbi', 'Nadiad', 'Mehsana', 'Bharuch', 'Porbandar', 'Gondal', 'Veraval', 'Godhra', 'Palanpur', 'Valsad'],

Bihar:['Patna', 'Gaya', 'Bhagalpur', 'Muzaffarpur', 'Darbhanga', 'Purnia', 'Ara', 'Begusarai', 'Katihar', 'Munger', 'Chhapra', 'Bettiah', 'Sasaram', 'Hajipur', 'Siwan', 'Motihari', 'Samastipur', 'Dehri', 'Jehanabad', 'Nawada'],

Assam:['Guwahati', 'Silchar', 'Dibrugarh', 'Jorhat', 'Nagaon', 'Tinsukia', 'Tezpur', 'Bongaigaon', 'Diphu', 'Karimganj', 'Golaghat', 'Sivasagar', 'Lakhimpur', 'North Lakhimpur', 'Barpeta', 'Dhubri', 'Goalpara', 'Hailakandi', 'Morigaon', 'Kokrajhar'],

Haryana: ['Gurugram', 'Faridabad', 'Panipat', 'Ambala', 'Yamunanagar', 'Rohtak', 'Hisar', 'Karnal', 'Sonipat', 'Panchkula', 'Bahadurgarh', 'Rewari', 'Sirsa', 'Jind', 'Bhiwani', 'Kaithal', 'Palwal', 'Kurukshetra', 'Jhajjar', 'Fatehabad', 'Charkhi Dadri', 'Mahendragarh', 'Nuh'],

Punjab: ['Amritsar', 'Ludhiana', 'Jalandhar', 'Patiala', 'Bathinda', 'Mohali', 'Hoshiarpur', 'Pathankot', 'Moga', 'Barnala', 'Firozpur', 'Kapurthala', 'Faridkot', 'Rupnagar', 'Sangrur', 'Khanna', 'Phagwara', 'Batala', 'Malerkotla', 'Tarn Taran', 'Fazilka', 'Gurdaspur', 'Nawanshahr', 'Muktsar']

  };



    document.getElementById('state-select').addEventListener('change', function () {

    const selectedState = this.value;

    const citySelect = document.getElementById('city-select');

    citySelect.innerHTML = '<option value="">-- Select City --</option>'; // Clear existing



    if (selectedState && stateCityMap[selectedState]) {

      stateCityMap[selectedState].forEach(function (city) {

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

        $('#membershiptable tr').each(function () {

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

        $('#chargeRows tr').each(function () {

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

    $('#membershipSearch').on('input', function () {   //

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

    $(document).on('click', '.search-result-item', function () {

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

    $(document).on('input', '.qty-input, .disc1-input, .disc2-input', function () {

        const row = $(this).closest('tr');

        updateRowTotal(row);

        updateSummaryTotals();

    });



    // +/- buttons

    $(document).on('click', '.btn-plus, .btn-minus', function () {

        const input = $(this).siblings('input.qty-input');

        let qty = parseInt(input.val()) || 1;

        qty += $(this).hasClass('btn-plus') ? 1 : (qty > 1 ? -1 : 0);

        input.val(qty);

        const row = $(this).closest('tr');

        updateRowTotal(row);

        updateSummaryTotals();

    });



    // Remove membership row

    $(document).on('click', '.btn-remove', function () {

        $(this).closest('tr').remove();

        updateSummaryTotals();

    });



    // Remove additional charge row

    $(document).on('click', '.remove-row', function () {

        $(this).closest('tr').remove();

        updateSummaryTotals();

    });



    // Changes in additional charges (value or tax)

    $(document).on('input change', '.value-field, .tax-dropdown', function () {

        const row = $(this).closest('tr');

        updateChargeRowTotal(row);

        updateSummaryTotals();

    });



    // On flat or round change

    $('#flatDiscount, #roundOff').on('input', function () {

        updateSummaryTotals();

    });



    // Hide search result on outside click

    $(document).click(function (e) {

        if (!$(e.target).closest('#membershipSearch, #membershipSuggestions').length) {

            $('#membershipSuggestions').hide();

        }

    });

    </script>

<script>

$(document).ready(function () {

    let chargeIndex = 1;



    // Show/Hide additional charge section

    $('#showAdditionalCharges').on('click', function () {

        $('#additionalChargesSection').css('display', 'block');

        $('html, body').animate({

            scrollTop: $('#additionalChargesSection').offset().top - 100

        }, 500);

    });



    $('#closeAdditionalCharges').on('click', function () {

        $('#additionalChargesSection').hide();

    });



    // Add new charge row

    $('#addMoreCharge').click(function () {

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

                data: function (params) {

                    return { q: params.term };

                },

                processResults: function (data) {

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



                    return { results };

                }

            },

            templateResult: function (data) {

                if (data.is_add_option) return `<div class="text-primary">${data.text}</div>`;

                return `<div>${data.text}</div>`;

            },

            templateSelection: function (data) {

                if (data.is_add_option) return 'Add New Charge';

                return data.text;

            },

            escapeMarkup: function (markup) {

                return markup;

            }

        });

    }



    // Initialize Select2 for any pre-existing rows

    initSelect2();



    // When a charge is selected, autofill value/tax/group

    $(document).on('select2:select', '.charge-name-select2', function (e) {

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

    $(document).on('click', '.remove-row', function () {

        $(this).closest('tr').remove();

        updateSummaryTotals();

    });



    // Recalculate on value/tax change

    $(document).on('input change', '.value-field, .tax-dropdown', function () {

        const row = $(this).closest('tr');

        updateRowTotal(row);

        updateSummaryTotals();

    });



    // Update totals when "Update Charges" is clicked

    $('#updateChargesButton').on('click', function () {

        let grandTotal = 0;



        $('#chargeRows tr').each(function () {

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

  $(document).ready(function () {

    // Mouse click handler

    $('#multiplePayBtn').on('click', function () {

        openMultiplePaySection();

    });



    // Keyboard F12 handler

    $(document).on('keydown', function (e) {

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

$(document).on('click', '#closePaymentSectionBtn', function () {

    $('#paymentSection').hide();

});





});



  </script>

  <script>

   totalPayable = parseFloat($('#totalPayableDisplay').text()?.replace('₹', '')?.trim()) || 0;





$(document).ready(function () {

  // Open modal on button click

  $('#redeemCreditBtn').on('click', function () {

    $('#invoiceBalanceText').text(totalPayable.toFixed(2));

    $('#payableAmt').text(totalPayable.toFixed(2));

    $('#redeemCreditModal').modal('show');

  });



  // Toggle sections

  $('input[name="creditType"]').on('change', function () {

    if (this.value === 'credit_note') {

      $('#creditNoteSection').show();

      $('#advancePaymentSection').hide();

    } else {

      $('#creditNoteSection').hide();

      $('#advancePaymentSection').show();

    }

  });



  // Apply Credit logic

  $('#applyCreditBtn').on('click', function () {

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



$(document).ready(function () {

  // Hold Bill via Button

  $('#holdBillBtn').on('click', function () {

    holdBillAction();

  });



  // Hold Bill via F6 Key

  $(document).on('keydown', function (e) {

    if (e.keyCode === 117) { // F6

      e.preventDefault();

      holdBillAction();

    }

  });



  // Main Hold Bill Function

  function holdBillAction() {

    const cartItems = $('#membershiptable tbody tr').map(function () {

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

  $(document).on('click', '.loadHeldBill', function () {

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

  $('#holdBillPanel').on('click', function (e) {

    e.stopPropagation();

    $('#heldBillDropdown').toggle();

  });



  // Hide dropdown on outside click

  $(document).on('click', function () {

    $('#heldBillDropdown').hide();

  });

});

</script>

<script>

let partialPayments = [];



// F2 Shortcut to open Card Payment Modal

$(document).on('keydown', function (e) {

    // F2 key code is 113

    if (e.key === 'F2') {

        e.preventDefault();

        $('#cardBtn').click();

    }

});



// Open Card Payment Modal

$('#cardBtn').on('click', function () {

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

$('#finalizeCardPayment').on('click', function () {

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

    document.addEventListener("DOMContentLoaded", function () {

        var productModal = new bootstrap.Offcanvas(document.getElementById('productOffcanvas'));

        productModal.show();



        // When modal is closed, remove ?category from URL

        document.getElementById('productOffcanvas').addEventListener('hidden.bs.offcanvas', function () {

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



  document.getElementById('submitCashPayment').addEventListener('click', function () {

    Swal.fire('Cash Payment Received', `₹${tendered}`, 'success');

    totalPayable = 0;

    document.getElementById('cashPaymentModal').querySelector('.btn-close').click();

  });



  document.addEventListener('keydown', function (e) {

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

      'SAVE10': 10,   // 10% discount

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

  document.addEventListener('keydown', function (e) {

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

  document.addEventListener('DOMContentLoaded', function () {

    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));

    tooltipTriggerList.map(function (tooltipTriggerEl) {

      return new bootstrap.Tooltip(tooltipTriggerEl);

    });

  });

</script>



</html>


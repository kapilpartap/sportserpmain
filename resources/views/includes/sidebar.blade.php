

<style>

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

    width: 80px;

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

  .sidebar .nav-link.active,
  .sidebar .nav-item.active {

    background-color: #1f95d3 !important;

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

</style>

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





<!--<div class="profile_bar d-flex align-items-center justify-content-between px-2 ">-->

<!--    <div class="d-flex align-items-center profile_details">-->

<!--        <div class="logo_container overflow-hidden">-->

<!--            <img src={{asset ('images/logo.png') }} alt="profile">-->

<!--        </div>-->

<!--        <h1 class="fs-5 ps-1 mb-0 text-white">Sports 360</h1>-->

<!--    </div>-->

<!--    <div class="dropdown me-2" onclick="toggle_sidebar()">-->

<!--        <img src={{asset ('images/hamburger.png') }} alt="">-->

<!--    </div>-->

<!--</div>-->

<!--<div class="side_menus h-100">-->

<!--    <div class="side_menu_container d-flex flex-column h-100 justify-content-between">-->

<!--        <div class="upper_side_menus" style="overflow: auto">-->

<!--            <ul>-->

<!--                <li class="p-2 ps-5 {{ $isDashboardActive ? 'active' : '' }}"><a href="{{ route('index') }}"-->

<!--                        class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/dashboard.png') }}-->

<!--                            alt="">-->

<!--                        <p class="text-white ps-3 fs-7">Dashboard</p>-->

<!--                    </a></li>-->

<!--                <li class="p-2 ps-5 {{ $isMasterActive ? 'active' : '' }}" onclick="toggle_master_data()">-->

<!--                    <a class="d-flex align-items-center justify-content-between text-decoration-none">-->



                        <!-- Left side: icon and label -->

<!--                        <div class="d-flex align-items-center">-->

<!--                            <img src={{asset ('images/pos.png') }} alt="">-->

<!--                            <p class="text-white ps-3 fs-7 mb-0">Master Data</p>-->

<!--                        </div>-->



                        <!-- Right side: chevron icon -->

<!--                        <i class="bi bi-chevron-right text-white pe-2"></i>-->



<!--                    </a>-->

<!--                </li>-->



<!--                <div class="master_data_dropdown ps-3">-->

<!--                    <ul>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('taxes') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/new_order.png') }}-->

<!--                                    alt="">-->  

<!--                                <p class="text-white ps-3 fs-7">Taxes</p>-->

<!--                            </a></li>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('accountgroups') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/new_order.png') }}-->

<!--                                    alt="">-->

<!--                                <p class="text-white ps-3 fs-7">Account Group</p>-->

<!--                            </a></li>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('paymentterms') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/stock.png') }}-->

<!--                                    alt="">-->

<!--                                <p class="text-white ps-3 fs-7">Payment Terms</p>-->

<!--                            </a></li>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('employeestype') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img-->

<!--                                    src={{asset ('images/new_order.png') }} alt="">-->

<!--                                <p class="text-white ps-3 fs-7">Employees Type</p>-->

<!--                            </a></li>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('membership') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img-->

<!--                                    src={{asset ('images/order_list.png') }} alt="">-->

<!--                                <p class="text-white ps-3 fs-7">Membership List</p>-->

<!--                            </a></li>-->

<!--                              <li class="p-2 ps-5"><a href="{{route('additionalcharges')}}"-->

<!--                                            class="d-flex align-items-center text-decoration-none "><img-->

<!--                                                src={{asset ('images/order_list.png') }} alt="">-->

<!--                                            <p class="text-white ps-3 fs-7">Additional Charges</p>-->

<!--                                        </a></li>-->

<!--                    </ul>-->

<!--                </div>-->



<!--                <li class="p-2 ps-5 {{ $isBranchActive ? 'active' : '' }}" onclick="toggle_branch()">-->

<!--                    <a class="d-flex align-items-center justify-content-between text-decoration-none">-->



                        <!-- Left side: icon and label -->

<!--                        <div class="d-flex align-items-center">-->

<!--                            <img src={{asset ('images/pos.png') }} alt="">-->

<!--                            <p class="text-white ps-3 fs-7 mb-0">Manage Branches</p>-->

<!--                        </div>-->



                        <!-- Right side: chevron icon -->

<!--                        <i class="bi bi-chevron-right text-white pe-2"></i>-->



<!--                    </a>-->

<!--                </li>-->



<!--                <div class="branch_dropdown ps-3">-->

<!--                    <ul>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('branches_create') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img  src={{asset ('images/new_order.png') }} alt="">-->

                            

<!--                                <p class="text-white ps-3 fs-7">Add New</p>-->

<!--                            </a></li>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('branches') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img-->

<!--                                    src={{asset ('images/order_list.png') }} alt="">-->

<!--                                <p class="text-white ps-3 fs-7">View</p>--> 

<!--                            </a></li>-->

<!--                    </ul>-->

<!--                </div>-->



<!--                <li class="p-2 ps-5 {{ $isContactActive ? 'active' : '' }}"><a href="{{ route('contactpage') }}"-->

<!--                        class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/contact.png') }}-->

<!--                            alt="">-->

<!--                        <p class="text-white ps-3 fs-7">Contact</p>-->

<!--                    </a></li>-->

<!--                <li class="p-2 ps-5 {{ $isEmployeeActive ? 'active' : '' }}"><a href="{{ route('employee') }}"-->

<!--                        class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/employee.png') }}-->

<!--                            alt="">-->

<!--                        <p class="text-white ps-3 fs-7">Employee</p>-->

<!--                    </a></li>-->

<!--                <li class="p-2 ps-5 {{ $isInventoryActive ? 'active' : '' }}" onclick="toggle_inventory()">-->

<!--                    <a class="d-flex align-items-center justify-content-between text-decoration-none">-->



                        <!-- Left: Icon and Label -->

<!--                        <div class="d-flex align-items-center">-->

<!--                            <img src={{asset ('images/Inventory.png') }} alt="">-->

<!--                            <p class="text-white ps-3 fs-7 mb-0">Inventory</p>-->

<!--                        </div>-->



                        <!-- Right: Chevron Icon -->

<!--                        <i class="bi bi-chevron-right text-white pe-2"></i>-->



<!--                    </a>-->

<!--                </li>-->



<!--                <div class="inventory_dropdown ps-3">-->

<!--                    <ul>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('productpage') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/product.png') }}-->

<!--                                    alt="">-->

<!--                                <p class="text-white ps-3 fs-7">Product</p>-->

<!--                            </a></li>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('stock') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/stock.png') }}-->

<!--                                    alt="">-->

<!--                                <p class="text-white ps-3 fs-7">Stock</p>-->

<!--                            </a></li>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('categoriesbrand') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img-->

<!--                                    src={{asset ('images/catagpry-brand.png') }} alt="">-->

<!--                                <p class="text-white ps-3 fs-7">Catagory/Brand</p>-->

<!--                            </a></li>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('stocktransfer') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/product.png') }}-->

<!--                                    alt="">-->

<!--                                <p class="text-white ps-3 fs-7">Stock Transfer</p>-->

<!--                            </a></li>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('department') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/product.png') }}-->

<!--                                    alt="">-->

<!--                                <p class="text-white ps-3 fs-7">Department</p>-->

<!--                            </a></li>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('recipe') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/product.png') }}-->

<!--                                    alt="">-->

<!--                                <p class="text-white ps-3 fs-7">Recipe</p>-->

<!--                            </a></li>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('productb2bmapping') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img src={{asset ('images/product.png') }}-->

<!--                                <p class="text-white ps-3 fs-7">B2B Product Price Mapping</p>-->

<!--                            </a></li>-->

<!--                    </ul>-->

<!--                </div>-->

                

<!--                  <li class="p-2 ps-5 {{ $isPOSActive ? 'active' : '' }}" onclick="toggle_purchase()">-->

<!--                    <a class="d-flex align-items-center justify-content-between text-decoration-none">-->



                        <!-- Left: Icon and Text -->

<!--                        <div class="d-flex align-items-center">-->

<!--                            <img src={{asset ('images/pos.png') }} alt="">-->

<!--                            <p class="text-white ps-3 fs-7 mb-0">Purchase</p>-->

<!--                        </div>-->



                        <!-- Right: Chevron Icon -->

<!--                        <i class="bi bi-chevron-right text-white pe-2"></i>-->



<!--                    </a>-->

<!--                </li>-->





<!--                <div class="purchase_dropdown ps-3">-->

<!--                    <ul>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('purchase_order') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img-->

<!--                                    src={{asset ('images/new_order.png') }} alt="">-->

<!--                                <p class="text-white ps-3 fs-7">Purchase Order</p>-->

<!--                            </a></li>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('pos') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img-->

<!--                                    src={{asset ('images/order_list.png') }} alt="">-->

<!--                                <p class="text-white ps-3 fs-7">Supplier Bill</p>-->

<!--                            </a></li>-->

<!--                    </ul>-->

<!--                </div>-->





<!--                <li class="p-2 ps-5 {{ $isPOSActive ? 'active' : '' }}" onclick="toggle_pos()">-->

<!--                    <a class="d-flex align-items-center justify-content-between text-decoration-none">-->



                        <!-- Left: Icon and Text -->

<!--                        <div class="d-flex align-items-center">-->

<!--                            <img src={{asset ('images/pos.png') }} alt="">-->

<!--                            <p class="text-white ps-3 fs-7 mb-0">POS</p>-->

<!--                        </div>-->



                        <!-- Right: Chevron Icon -->

<!--                        <i class="bi bi-chevron-right text-white pe-2"></i>-->



<!--                    </a>-->

<!--                </li>-->





<!--                <div class="pos_dropdown ps-3">-->

<!--                    <ul>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('pos_create') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img-->

<!--                                    src={{asset ('images/new_order.png') }} alt="">-->

<!--                                <p class="text-white ps-3 fs-7">new order</p>-->

<!--                            </a></li>-->

<!--                        <li class="p-2 ps-5"><a href="{{ route('pos') }}"-->

<!--                                class="d-flex align-items-center text-decoration-none "><img-->

<!--                                    src={{asset ('images/order_list.png') }} alt="">-->

<!--                                <p class="text-white ps-3 fs-7">order list</p>-->

<!--                            </a></li>-->

<!--                    </ul>-->

<!--                </div>-->



<!--                <li class="p-2 ps-5 {{ $isSettingsActive ? 'active' : '' }}" onclick="toggle_settings()">-->

<!--                    <a href="#" class="d-flex align-items-center justify-content-between text-decoration-none">-->



                        <!-- Left: Icon and Text -->

<!--                        <div class="d-flex align-items-center">-->

<!--                            <img src={{asset ('images/setting.png') }} alt="">-->

<!--                            <p class="text-white ps-3 fs-7 mb-0">Settings</p>-->

<!--                        </div>-->



                        <!-- Right: Chevron Icon -->

<!--                        <i class="bi bi-chevron-right text-white pe-2"></i>-->



<!--                    </a>-->

<!--                </li>-->



<!--                <div class="settings_dropdown ps-3">-->

<!--    <ul>-->

<!--        <li class="p-2 ps-5">-->

<!--            <a href="{{ route('settings_general') }}" class="d-flex align-items-center text-decoration-none">-->

<!--                <img src="{{ asset('images/product.png') }}" alt="">-->

<!--                <p class="text-white ps-3 fs-7">General</p>-->

<!--            </a>-->

<!--        </li>-->

<!--        <li class="p-2 ps-5">-->

<!--            <a href="" class="d-flex align-items-center text-decoration-none">-->

<!--                <img src="{{ asset('images/stock.png') }}" alt="">-->

<!--                <p class="text-white ps-3 fs-7">Inventory</p>-->

<!--            </a>-->

<!--        </li>-->

<!--        <li class="p-2 ps-5">-->

<!--            <a href="{{route('settings_pos')}}" class="d-flex align-items-center text-decoration-none">-->

<!--                <img src="{{ asset('images/catagpry-brand.png') }}" alt="">-->

<!--                <p class="text-white ps-3 fs-7">Pos</p>-->

<!--            </a>-->

<!--        </li>-->

<!--        <li class="p-2 ps-5">-->

<!--            <a href="" class="d-flex align-items-center text-decoration-none">-->

<!--                <img src="{{ asset('images/catagpry-brand.png') }}" alt="">-->

<!--                <p class="text-white ps-3 fs-7">Notification</p>-->

<!--            </a>-->

<!--        </li>-->

<!--        <li class="p-2 ps-5">-->

<!--            <a href="" class="d-flex align-items-center text-decoration-none">-->

<!--                <img src="{{ asset('images/catagpry-brand.png') }}" alt="">-->

<!--                <p class="text-white ps-3 fs-7">Purchase</p>-->

<!--            </a>-->

<!--        </li>-->

<!--        <li class="p-2 ps-5">-->

<!--            <a href="" class="d-flex align-items-center text-decoration-none">-->

<!--                <img src="{{ asset('images/catagpry-brand.png') }}" alt="">-->

<!--                <p class="text-white ps-3 fs-7">Sales</p>-->

<!--            </a>-->

<!--        </li>-->

<!--        <li class="p-2 ps-5">-->

<!--            <a href="" class="d-flex align-items-center text-decoration-none">-->

<!--                <img src="{{ asset('images/catagpry-brand.png') }}" alt="">-->

<!--                <p class="text-white ps-3 fs-7">Integration</p>-->

<!--            </a>-->

<!--        </li>-->

<!--        <li class="p-2 ps-5">-->

<!--            <a href="" class="d-flex align-items-center text-decoration-none">-->

<!--                <img src="{{ asset('images/catagpry-brand.png') }}" alt="">-->

<!--                <p class="text-white ps-3 fs-7">Logs</p>-->

<!--            </a>-->

<!--        </li>-->

<!--    </ul>-->

<!--</div>-->



<!--            </ul>-->

<!--        </div>-->

        

        



<!--        <div class="lower_side_menus display-absolute bottom-0 w-100 fs-5 p-3 ps-5">-->

<!--            <a href="#" class="text-decoration-none text-white fs-7"> <i-->

<!--                    class="fa-solid fa-question text-white ms-2 me-3 fs-7"></i>Help</a>-->

<!--        </div>-->

<!--    </div>-->

<!--</div>-->

 <div id="sidebar" class="sidebar">

      <div class="brand bg-primary">

        <div class="d-flex align-items-center">

          <div class="logo_container overflow-hidden">

            <img src={{asset ('images/logo.png') }} alt="profie">

          </div>

          <span class="fw-bold ms-2">Sports 360</span>

        </div>

        <button class="btn btn-sm text-white" onclick="toggleSidebar()">

          <img src={{asset ('images/hamburger.png') }} alt="">

        </button>

      </div>



      <!-- Sidebar Body -->

      <div id="sidebarBody">

        <ul class=" flex-column mt-2" id="sidebarAccordion">



          <li class="nav-item {{ $isDashboardActive ? 'active' : '' }}">

            <a class="nav-link" href="{{ route('index') }}"><i class="bi bi-grid-fill pe-1"></i> <span>Dashboard</span></a>

          </li>





          <!-- Master Data -->

          <li class="nav-item ">

            <a class="nav-link d-flex justify-content-between align-items-center {{ $isMasterActive ? 'active' : '' }}" data-bs-toggle="collapse"

              href="#masterSubmenu" role="button" aria-expanded="false">

              <div class="d-flex"><i class="bi bi-gear-fill"></i> <span>Master Data</span></div>

              <i class="bi bi-chevron-down toggle-icon fs-8" id="icon-master"></i>

            </a>

            <div class="collapse submenu" id="masterSubmenu" data-bs-parent="#sidebarAccordion">

              <a class="nav-link" href="{{ route('taxes') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> Taxes

              </a>

              <a class="nav-link" href="{{ route('accountgroups') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> Account Group

              </a>

              <a class="nav-link" href="{{ route('paymentterms') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> Payment Terms

              </a>

               <a class="nav-link" href="{{ route('paymentterms') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> Employees Type

              </a>

               <a class="nav-link" href="{{ route('membership') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> Membership List

              </a>

               <a class="nav-link" href="{{route('additionalcharges')}}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> Additional Charges

              </a>

            </div>

          </li>

          

         <li class="nav-item">

            <a class="nav-link d-flex justify-content-between align-items-center {{ $isBranchActive ? 'active' : '' }}" data-bs-toggle="collapse"

              href="#mas" role="button" aria-expanded="false">

              <div class="d-flex"><i class="bi bi-gear-fill"></i> <span>Manage Branches</span></div>

              <i class="bi bi-chevron-down toggle-icon fs-8" id="icon-master"></i>

            </a>

            <div class="collapse submenu" id="mas" data-bs-parent="#sidebarAccordion">

              <a class="nav-link" href="{{ route('branches_create') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> Add New

              </a>
 <a class="nav-link" href="{{ route('branches') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> View

              </a>

           

            </div>

          </li>



          <li class="nav-item  {{ $isContactActive ? 'active' : '' }}">

            <a class="nav-link" href="{{ route('contactpage') }}"><i class="bi bi-person-fill pe-1"></i> <span>Contact</span></a>

          </li>

          <!-- Employees -->

          <li class="nav-item {{ $isEmployeeActive ? 'active' : '' }}">

            <a class="nav-link" href="{{ route('employee') }}"><i class="bi bi-person-fill pe-1"></i> <span>Employees</span></a>

          </li>









          <!-- Inventory -->

          <li class="nav-item ">

            <a class="nav-link d-flex justify-content-between align-items-center {{ $isInventoryActive ? 'active' : '' }}" data-bs-toggle="collapse"

              href="#inventorySubmenu" role="button" aria-expanded="false">

              <div class="d-flex"><i class="bi bi-box-fill"></i> <span>Inventory</span></div>

              <i class="bi bi-chevron-down toggle-icon fs-8" id="icon-inventory"></i>

            </a>

            <div class="collapse submenu" id="inventorySubmenu" data-bs-parent="#sidebarAccordion">

              <a class="nav-link" href="{{ route('stock') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> Stock

              </a>

              <a class="nav-link" href="{{ route('productpage') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>Products

              </a>

              <a class="nav-link" href="{{ route('categoriesbrand') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>Category/Brand

              </a>

              <a class="nav-link" href="{{ route('stocktransfer') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>Stock Transfer

              </a>

              <a class="nav-link" href="{{ route('department') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>Departments

              </a>

              <!--<a class="nav-link" href="#">-->

              <!--  <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>Stock Transfer Request-->

              <!--</a>-->

              <!--<a class="nav-link" href="#">-->

              <!--  <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>Bill of Materials-->

              <!--</a>-->

              <a class="nav-link" href="{{ route('productb2bmapping') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>B2B Product Proce

                Mapping

              </a>

              <a class="nav-link" href="{{ route('recipe') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>Recipe

              </a>

              <!--<a class="nav-link" href="#">-->

              <!--  <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>Material Consumption-->

              <!--</a>-->

              <!--<a class="nav-link" href="#">-->

              <!--  <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>Stock Verification-->

              <!--</a>-->

              <!--<a class="nav-link" href="#">-->

              <!--  <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>Material Creation-->

              <!--</a>-->

            </div>

          </li>





          <!-- Purchase -->

          <li class="nav-item">

            <a class="nav-link d-flex justify-content-between align-items-center {{ $isPOSActive ? 'active' : '' }}" data-bs-toggle="collapse"

              href="#purchase_submenu" role="button" aria-expanded="false">

              <div class="d-flex"><i class="fa fa-shopping-bag"></i> <span>Purchase</span></div>

              <i class="bi bi-chevron-down toggle-icon fs-8" id="icon-inventory"></i>

            </a>

            <div class="collapse submenu" id="purchase_submenu" data-bs-parent="#sidebarAccordion">

              <a class="nav-link" href="{{ route('purchase_order') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> Purchase Order

              </a>

              <!--<a class="nav-link" href="#">-->

              <!--  <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> Material Inwards-->

              <!--</a>-->

              <a class="nav-link" href="{{ route('pos') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> Supplier Bill

              </a>

              <a class="nav-link" href="#">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> Debit Note

              </a>

            </div>

          </li>



          <!-- POS -->

          <li class="nav-item">

            <a class="nav-link d-flex justify-content-between align-items-center {{ $isPOSActive ? 'active' : '' }}" data-bs-toggle="collapse"

              href="#posSubmenu" role="button" aria-expanded="false">

              <div class="d-flex"><i class="fa fa-fax"></i> <span>POS</span></div>

              <i class="bi bi-chevron-down toggle-icon fs-8" id="icon-pos"></i>

            </a>

            <div class="collapse submenu" id="posSubmenu" data-bs-parent="#sidebarAccordion">

              <a class="nav-link" href="{{ route('pos_create') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>New

              </a>

              <a class="nav-link" href="{{ route('pos') }}">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>Order List

              </a>

              <a class="nav-link" href="#">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>Credit Note

              </a>

              <a class="nav-link" href="#">

                <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div>Sales Register

              </a>

            </div>

          </li>





          <!-- Settings -->

          <li class="nav-item {{ $isSettingsActive ? 'active' : '' }}">

            <a class="nav-link" href="#"><i class="bi bi-gear pe-1"></i> <span>Settings</span></a>

          </li>



        </ul>



        <div class="bottom-link z-3">

          <a class="nav-link text-white" href="#"><i class="fa-solid fa-question"></i> <span>Help & Support</span></a>

        </div>

      </div>

    </div>

    

 <script>

    const sidebar = document.getElementById('sidebar');

    const sidebarBody = document.getElementById('sidebarBody');

    let hoverExpanded = false;



    function toggleSidebar() {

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

          const instance = bootstrap.Collapse.getOrCreateInstance(el, { toggle: false });

          instance.hide();

        });



        count++;

        if (count < 5) {

          setTimeout(run, 150);

        }

      }



      run();

    }

  </script>
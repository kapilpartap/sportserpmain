<style>
  .nav-link:hover {
    background: #1f95d3 !important;
  }

  .active {
    background: #1f95d3 !important;
    /* border-radius: 0.6rem; */
  }
</style>




<div id="sidebar" class="sidebar collapsed">
  <div class="brand bg-primary">
    <div class="d-flex align-items-center">
      <div class="logo_container overflow-hidden">
        <img src="assets\images\logo.png" alt="profie">
      </div>
      <span class="fw-bold ms-2">Sports 360</span>
    </div>
    <button class="btn btn-sm text-white" onclick="toggleSidebar()">
      <img src="assets/images/hamburger.png" alt="">
    </button>
  </div>

  <!-- Sidebar Body -->
  <div id="sidebarBody">
    <ul class=" flex-column mt-2" id="sidebarAccordion">

      <li class="nav-item ">
        <a class="nav-link" href="{{ route('index') }}"><i class="bi bi-grid-fill pe-1"></i> <span>Dashboard</span></a>
      </li>


      <!-- Master Data -->
      <li class="nav-item ">
        <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
          href="#masterSubmenu" role="button" aria-expanded="false">
          <div class="d-flex"><i class="bi bi-gear-fill"></i> <span>Master Data</span></div>
          <i class="bi bi-chevron-down toggle-icon fs-8" id="icon-master"></i>
        </a>
        <div class="collapse submenu" id="masterSubmenu" data-bs-parent="#sidebarAccordion">
          <a class="nav-link" href="#">
            <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> Taxes
          </a>
          <a class="nav-link" href="#">
            <div class="bg-white rounded-circle me-2" style="width: 5px; height: 5px;"></div> Payment Terms
          </a>
        </div>
      </li>


      <li class="nav-item">

        <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse"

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

      <li class="nav-item ">
        <a class="nav-link" href="{{ route('contactpage') }}"><i class="bi bi-person-fill pe-1"></i> <span>Contact</span></a>
      </li>
      <!-- Employees -->
      <li class="nav-item">
        <a class="nav-link" href="{{ route('employee') }}"><i class="bi bi-person-fill pe-1"></i> <span>Employees</span></a>
      </li>




      <!-- Inventory -->
      <li class="nav-item ">
        <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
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
      <li class="nav-item ">
        <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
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
        <a class="nav-link d-flex justify-content-between align-items-center active" data-bs-toggle="collapse"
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
      <li class="nav-item ">
        <a class="nav-link" href="#"><i class="bi bi-gear pe-1"></i> <span>Settings</span></a>
      </li>

    </ul>

    <div class="bottom-link z-3">
      <a class="nav-link text-white" href="#"><i class="fa-solid fa-question"></i> <span>Help & Support</span></a>
    </div>
  </div>
</div>